<?php
require_once("require/connection.php");

$token      = input('token');
$token_hash = hash('sha256', $token);
$message    = '';
$done       = false;

function find_reset_request($connection, $token_hash)
{
	$result = db_query($connection,
		"SELECT reset_id, user_id FROM password_reset WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()",
		"s", [$token_hash]);
	return ($result && $result->num_rows > 0) ? mysqli_fetch_assoc($result) : null;
}

$reset_request = ($token !== '') ? find_reset_request($connection, $token_hash) : null;

if ($reset_request && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	$password         = input('password');
	$confirm_password = input('confirm_password');
	$password_pattern = "/^(?=.*[!@#$%^&*?)(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/";

	if (!preg_match($password_pattern, $password))
	{
		$message = "Password should be atleast 8 character and have atleast one uppercase,lowercase and special case";
	}
	elseif ($password !== $confirm_password)
	{
		$message = "Passwords do not match";
	}
	else
	{
		// Claim the token first; the WHERE clause makes sure only one request can ever use it.
		db_query($connection,
			"UPDATE password_reset SET used_at = NOW() WHERE reset_id = ? AND used_at IS NULL AND expires_at > NOW()",
			"i", [$reset_request['reset_id']]);
		if (db_last_affected_rows() === 1)
		{
			db_query($connection, "UPDATE user SET password = ?, updated_at = NOW() WHERE user_id = ?", "si",
				[hash_password($password), $reset_request['user_id']]);
			$done = true;
		}
		else
		{
			$reset_request = null;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Reset Password</title>
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body style="background-color: wheat">
<div class="container py-5">
	<div class="row justify-content-center">
		<div class="col-md-6">
			<div class="card" style="border-radius: 1rem;">
				<div class="card-body p-4">
					<h4 class="mb-3">Reset Password</h4>
					<?php if ($done) { ?>
						<div class="alert alert-success">Your password has been changed.</div>
						<a class="btn btn-dark" href="login.php">Go to Login</a>
					<?php } elseif (!$reset_request) { ?>
						<div class="alert alert-danger">This reset link is invalid or has expired.</div>
						<a class="btn btn-dark" href="forget_password.php">Request a new link</a>
					<?php } else { ?>
						<?php if ($message !== '') { ?><div class="alert alert-danger"><?php echo e($message); ?></div><?php } ?>
						<form method="POST" action="reset_password.php">
							<input type="hidden" name="token" value="<?php echo e($token); ?>">
							<div class="mb-3">
								<label class="form-label" for="password">New password</label>
								<input type="password" class="form-control" id="password" name="password" required>
							</div>
							<div class="mb-3">
								<label class="form-label" for="confirm_password">Confirm new password</label>
								<input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
							</div>
							<button type="submit" class="btn btn-dark">Change password</button>
						</form>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>
