<?php
require_once("require/connection.php");
require_once("require/mail.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['forget_password']))
{
	redirect_msg("forget_password.php", "Please enter your email");
}

// Same answer whether or not the e-mail exists, so the form cannot be used to find out who is registered.
$generic_message = "If this email is registered, a password reset link has been sent to it.";

$email  = trim(input('email'));
$result = db_query($connection,
	"SELECT user_id, first_name FROM user WHERE email = ? AND is_approved = 'Approved' AND is_active = 'Active'",
	"s", [$email]);

if ($result && $result->num_rows > 0)
{
	$user = mysqli_fetch_assoc($result);

	// Only a hash of the token is stored; the token itself only ever exists in the e-mail.
	$token      = bin2hex(random_bytes(32));
	$token_hash = hash('sha256', $token);

	db_query($connection, "UPDATE password_reset SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL", "i", [$user['user_id']]);
	$saved = db_query($connection,
		"INSERT INTO password_reset (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))",
		"is", [$user['user_id'], $token_hash]);

	if ($saved)
	{
		$link = $app_config['base_url'] . "/reset_password.php?token=" . $token;
		$body = "<p>Dear " . e($user['first_name']) . ",</p>"
			. "<p>We received a request to reset your password. Click the link below to choose a new one. "
			. "The link works once and expires in 1 hour.</p>"
			. "<p><a href=\"" . e($link) . "\">Reset my password</a></p>"
			. "<p>If you did not ask for this, you can ignore this email - your password has not been changed.</p>";
		if (!send_mail($email, "Password reset", $body, $mail_error))
		{
			error_log("Password reset mail not sent: " . $mail_error);
		}
	}
	else
	{
		error_log("Password reset could not be stored (has migration_password_reset.sql been applied?)");
	}
}

redirect_msg("forget_password.php", $generic_message);
