<?php
require_once("../require/auth.php");
$user = require_login(ROLE_USER);
require_once("../require/connection.php");
date_default_timezone_set("Asia/Karachi");

/*
 * A normal user can only edit THEIR OWN profile (the user id always comes from the
 * session). Adding users / editing other users is an Admin-only feature and lives in
 * Admin/edit_profile_process.php.
 */
$password_pattern = "/^(?=.*[!@#$%^&*?)(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/";

/* "male"/"female" (any case) -> the ENUM value stored in the database, or false */
function normalize_gender($gender)
{
	$gender = ucfirst(strtolower(trim((string)$gender)));
	return in_array($gender, ['Male', 'Female'], true) ? $gender : false;
}

if(isset($_POST['edit_profile']))
{
	$first_name       = trim(input('first_name'));
	$last_name        = trim(input('last_name'));
	$gender           = normalize_gender(input('gender'));
	$address          = trim(input('address'));
	$date_of_birth    = input('dateOfBirth');
	$password         = input('password');
	$confirm_password = input('confirmPassword');

	if($first_name == "" || $last_name == "" || $gender === false || $address == "" || $date_of_birth == "")
	{
		redirect_msg("edit_profile.php", "Please fill in all fields");
	}

	// A blank password means "keep the current one".
	if($password !== "" || $confirm_password !== "")
	{
		if($password !== $confirm_password) { redirect_msg("edit_profile.php", "Please Check Password"); }
		if(!preg_match($password_pattern, $password)) { redirect_msg("edit_profile.php", "Password should be atleast 8 character and have atleast one uppercase,lowercase and special case"); }
	}

	$sql    = "UPDATE user SET first_name = ?, last_name = ?, gender = ?, date_of_birth = ?, address = ?, updated_at = NOW()";
	$types  = "sssss";
	$params = [$first_name, $last_name, $gender, $date_of_birth, $address];

	if($password !== "")
	{
		$sql .= ", password = ?";
		$types .= "s";
		$params[] = hash_password($password);
	}
	if(upload_present(isset($_FILES['profileImage']) ? $_FILES['profileImage'] : null))
	{
		$image = save_uploaded_image($_FILES['profileImage'], __DIR__ . "/../Images", $upload_error);
		if($image === false) { redirect_msg("edit_profile.php", $upload_error); }
		$sql .= ", user_image = ?";
		$types .= "s";
		$params[] = $image;
	}
	$sql .= " WHERE user_id = ?";
	$types .= "i";
	$params[] = $user['user_id'];

	$ok = db_query($connection, $sql, $types, $params);
	if($ok)
	{
		refresh_session_user($connection);
	}
	redirect_msg("edit_profile.php", $ok ? "Changes Saved" : "Changes could not be saved");
}

redirect("edit_profile.php");
