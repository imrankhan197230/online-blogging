<?php
require_once("require/auth.php");          // starts the session
require_once("require/connection.php");

if (isset($_SESSION['user_info']['user_id']))
{
	db_query($connection, "UPDATE user SET is_online = 'Offline' WHERE user_id = ?", "i", [$_SESSION['user_info']['user_id']]);
}

$_SESSION = [];
if (ini_get("session.use_cookies"))
{
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
redirect("index.php");
