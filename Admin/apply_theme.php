<?php
require_once("../require/auth.php");
require_login(ROLE_ADMIN);
require_once("../require/connection.php");

$user_id = (int)$_SESSION['user_info']['user_id'];

/* Create a theme for this user */
if(isset($_POST['apply_setting']))
{
	$theme   = theme_encode(theme_from_request());
	$setting = 'Setting_Keys';
	$status  = 'Active';

	$inserted = db_query($connection,
		"INSERT INTO setting(user_id,setting_key,setting_value,setting_status) VALUES(?,?,?,?)",
		"isss", [$user_id, $setting, $theme, $status]);
	redirect($inserted ? "index.php" : "index.php?msg=error");
}

/* Change / update the existing theme (the row must belong to the logged-in user) */
if(isset($_POST['change_theme']) || isset($_POST['update_setting']))
{
	$theme      = theme_encode(theme_from_request());
	$setting_id = isset($_SESSION['setting_id']) ? (int)$_SESSION['setting_id'] : 0;

	$updated = db_query($connection,
		"UPDATE setting SET setting_value = ?, setting_status = 'Active', updated_at = NOW() WHERE setting_id = ? AND user_id = ?",
		"sii", [$theme, $setting_id, $user_id]);
	redirect($updated ? "index.php" : "index.php?msg=error");
}

/* Switch the theme off */
if(isset($_POST['reset_setting']))
{
	$setting_id = isset($_SESSION['setting_id']) ? (int)$_SESSION['setting_id'] : 0;
	$updated = db_query($connection,
		"UPDATE setting SET setting_status = 'InActive' WHERE setting_id = ? AND user_id = ?",
		"ii", [$setting_id, $user_id]);
	redirect($updated ? "index.php" : "index.php?msg=error");
}

redirect("index.php");
