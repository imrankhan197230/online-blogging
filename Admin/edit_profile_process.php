<?php
require_once("../require/auth.php");
$user = require_login(ROLE_ADMIN);
require_once("../require/connection.php");
date_default_timezone_set("Asia/Karachi");

$name             = "/^[A-Z]{1}[a-z]{2,}$/";
$email_pattern    = "/^\w+@[a-zA-Z_]+?.[a-zA-Z]{2,3}$/";
$password_pattern = "/^(?=.*[!@#$%^&*?)(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/";

/* "male"/"female" (any case) -> the ENUM value stored in the database, or false */
function normalize_gender($gender)
{
	$gender = ucfirst(strtolower(trim((string)$gender)));
	return in_array($gender, ['Male', 'Female'], true) ? $gender : false;
}

/* ---------------- Admin adds a new user ---------------- */
if(isset($_POST['register']))
{
	$first_name       = trim(input('first_name'));
	$last_name        = trim(input('last_name'));
	$email            = trim(input('email'));
	$confirm_email    = trim(input('confirm_email'));
	$password         = input('password');
	$confirm_password = input('confirm_password');
	$gender           = normalize_gender(input('gender'));
	$address          = trim(input('address'));
	$date_of_birth    = input('date_of_birth');
	$role             = input_int('role');

	if($first_name == "")  { redirect_msg("admin_users.php", "First name is required"); }
	if(!preg_match($name, $first_name)) { redirect_msg("admin_users.php", "Name should be like Thomas"); }
	if($last_name == "")   { redirect_msg("admin_users.php", "Last name is required"); }
	if(!preg_match($name, $last_name))  { redirect_msg("admin_users.php", "Name should be like Shelby"); }
	if($email == "")       { redirect_msg("admin_users.php", "Email is required"); }
	if(!preg_match($email_pattern, $email)) { redirect_msg("admin_users.php", "Email should be like thomasshelby@xyzexample.com"); }
	if($confirm_email == "") { redirect_msg("admin_users.php", "Confirm Email is required"); }
	if(!preg_match($email_pattern, $confirm_email)) { redirect_msg("admin_users.php", "Email should be like thomasshelbyxyzexample.com"); }
	if($password == "")    { redirect_msg("admin_users.php", "Password is required"); }
	if(!preg_match($password_pattern, $password)) { redirect_msg("admin_users.php", "Password should be atleast 8 character and have atleast one uppercase,lowercase and special case"); }
	if($confirm_password == "") { redirect_msg("admin_users.php", "Confirm password is required"); }
	if($gender === false)  { redirect_msg("admin_users.php", "Select Gender "); }
	if($address == "")     { redirect_msg("admin_users.php", "Address is required"); }
	if($date_of_birth == "") { redirect_msg("admin_users.php", "Date of birth is required"); }
	if(!isset($_POST['policy'])) { redirect_msg("admin_users.php", "Policy is requird"); }
	if($email !== $confirm_email || $password !== $confirm_password) { redirect_msg("admin_users.php", "Email/Password Not Matched"); }

	$role_check = db_query($connection, "SELECT role_id FROM role WHERE role_id = ? AND is_active = 'Active'", "i", [$role]);
	if(!$role_check || $role_check->num_rows == 0) { redirect_msg("admin_users.php", "Select a valid role"); }

	$exists = db_query($connection, "SELECT user_id FROM user WHERE email = ?", "s", [$email]);
	if($exists && $exists->num_rows > 0) { redirect_msg("admin_users.php", "Email Already Exits"); }

	$image = save_uploaded_image(isset($_FILES['profile_image']) ? $_FILES['profile_image'] : null, __DIR__ . "/../Images", $upload_error);
	if($image === false) { redirect_msg("admin_users.php", $upload_error); }

	// Admin-created users are approved and active straight away - only THIS new row (no un-scoped UPDATE).
	$inserted = db_query($connection,
		"INSERT INTO user(role_id,first_name,last_name,email,password,gender,date_of_birth,user_image,address,is_approved,is_active,updated_at)
		VALUES(?,?,?,?,?,?,?,?,?,'Approved','Active',NOW())",
		"issssssss",
		[$role, $first_name, $last_name, $email, hash_password($password), $gender, $date_of_birth, $image, $address]);
	if($inserted)
	{
		redirect_msg("admin_users.php", " User Added Successfully");
	}
	@unlink(__DIR__ . "/../Images/" . $image);
	redirect_msg("admin_users.php", "Not Registered Due To Some Errors");
}

/* ---------------- Admin edits another user (never another admin) ---------------- */
if(isset($_POST['edit_user']))
{
	$target_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
	$target = db_query($connection, "SELECT user_id, role_id FROM user WHERE user_id = ?", "i", [$target_id]);
	$target = ($target && $target->num_rows > 0) ? mysqli_fetch_assoc($target) : null;
	if(!$target || (int)$target['role_id'] === ROLE_ADMIN)
	{
		redirect_msg("all_users.php", "This user cannot be edited");
	}

	$first_name    = trim(input('first_name'));
	$last_name     = trim(input('last_name'));
	$gender        = normalize_gender(input('gender'));
	$address       = trim(input('address'));
	$date_of_birth = input('dateOfBirth');
	if($first_name == "" || $last_name == "" || $gender === false || $address == "" || $date_of_birth == "")
	{
		redirect_msg("update_user_profile.php", "Please fill in all fields", "user=" . $target_id);
	}

	if(upload_present(isset($_FILES['profileImage']) ? $_FILES['profileImage'] : null))
	{
		$image = save_uploaded_image($_FILES['profileImage'], __DIR__ . "/../Images", $upload_error);
		if($image === false) { redirect_msg("update_user_profile.php", $upload_error, "user=" . $target_id); }
		$ok = db_query($connection,
			"UPDATE user SET first_name = ?, last_name = ?, gender = ?, date_of_birth = ?, user_image = ?, address = ?, updated_at = NOW() WHERE user_id = ?",
			"ssssssi", [$first_name, $last_name, $gender, $date_of_birth, $image, $address, $target_id]);
	}
	else
	{
		$ok = db_query($connection,
			"UPDATE user SET first_name = ?, last_name = ?, gender = ?, date_of_birth = ?, address = ?, updated_at = NOW() WHERE user_id = ?",
			"sssssi", [$first_name, $last_name, $gender, $date_of_birth, $address, $target_id]);
	}
	redirect_msg("update_user_profile.php", $ok ? "Changes Saved" : "Changes could not be saved", "user=" . $target_id);
}

/* ---------------- Admin edits their own profile ---------------- */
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
