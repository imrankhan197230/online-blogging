<?php
require_once("require/auth.php");          // starts the session
require_once("require/connection.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit']))
{
    redirect_msg("login.php", "Please Login First");
}

$email    = trim(input('email'));
$password = input('password');

$result = db_query($connection, "SELECT * FROM user WHERE email = ?", "s", [$email]);
$users  = ($result && $result->num_rows > 0) ? mysqli_fetch_assoc($result) : null;

// One generic message for "no such e-mail" and "wrong password" so the form cannot be used to probe accounts.
if (!$users || !check_password($password, $users['password'], $needs_rehash))
{
    redirect_msg("login.php", "Email/Password Invalid");
}

if ($users['is_approved'] == 'Pending')
{
    redirect_msg("login.php", "Dear Users currently your request is under process. Soon you will be notified through email.Thank you ");
}

if ($users['is_active'] != 'Active' || !in_array((int)$users['role_id'], [ROLE_ADMIN, ROLE_USER], true))
{
    redirect_msg("login.php", "Email/Password Invalid");
}

// Upgrade a legacy plain-text password to a real hash now that we know the plain value.
if ($needs_rehash)
{
    db_query($connection, "UPDATE user SET password = ? WHERE user_id = ?", "si", [hash_password($password), $users['user_id']]);
}

session_regenerate_id(true);               // new session id after login (session fixation)
unset($users['password']);                 // never keep the password (hash) in the session
$_SESSION['user_info'] = $users;

db_query($connection, "UPDATE user SET is_online = 'Online' WHERE user_id = ?", "i", [$users['user_id']]);

if ((int)$users['role_id'] === ROLE_ADMIN)
{
    redirect("Admin/index.php");
}
redirect("Users/index.php");
