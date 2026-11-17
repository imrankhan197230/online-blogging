<?php

require_once("require/connection.php");

if (!isset($_POST['submit']))
{
	redirect_msg("registration.php", "Please Register First");
}

$first_name       = trim(input('first_name'));
$last_name        = trim(input('last_name'));
$email            = trim(input('email'));
$confirm_email    = trim(input('confirm_email'));
$password         = input('password');
$confirm_password = input('confirm_password');
$gender           = input('gender');
$address          = trim(input('address'));
$date_of_birth    = input('date_of_birth');

$name             = "/^[A-Z]{1}[a-z]{2,}$/";
$email_pattern    = "/^\w+@[a-zA-Z_]+?.[a-zA-Z]{2,3}$/";
$password_pattern = "/^(?=.*[!@#$%^&*?)(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/";

if ($first_name == "")
{
	redirect_msg("registration.php", "First name is required");
}
if (!preg_match($name, $first_name))
{
	redirect_msg("registration.php", "Name should be like Thomas");
}

if ($last_name == "")
{
	redirect_msg("registration.php", "Last name is required");
}
if (!preg_match($name, $last_name))
{
	redirect_msg("registration.php", "Name should be like Shelby");
}

if ($email == "")
{
	redirect_msg("registration.php", "Email is required");
}
if (!preg_match($email_pattern, $email))
{
	redirect_msg("registration.php", "Email should be like thomasshelby@xyzexample.com");
}

if ($confirm_email == "")
{
	redirect_msg("registration.php", "Confirm Email is required");
}
if (!preg_match($email_pattern, $confirm_email))
{
	redirect_msg("registration.php", "Email should be like thomasshelbyxyzexample.com");
}

if ($password == "")
{
	redirect_msg("registration.php", "Password is required");
}
if (!preg_match($password_pattern, $password))
{
	redirect_msg("registration.php", "Password should be atleast 8 character and have atleast one uppercase,lowercase and special case");
}

if ($confirm_password == "")
{
	redirect_msg("registration.php", "Confirm password is required");
}

if (!in_array($gender, ['Male', 'Female'], true))
{
	redirect_msg("registration.php", "Select Gender ");
}
if ($address == "")
{
	redirect_msg("registration.php", "Address is required");
}
if ($date_of_birth == "")
{
	redirect_msg("registration.php", "Date of birth is required");
}
if (!isset($_POST['policy']))
{
	redirect_msg("registration.php", "Policy is requird");
}
if ($email !== $confirm_email || $password !== $confirm_password)
{
	redirect_msg("registration.php", "Email/Password Not Matched");
}

$result_select_query = db_query($connection, "SELECT user_id FROM user WHERE email = ?", "s", [$email]);
if ($result_select_query && $result_select_query->num_rows > 0)
{
	redirect_msg("registration.php", "Email Already Exits");
}

// Validate and store the image first; only then write the row.
$profile_image = save_uploaded_image(isset($_FILES['profile_image']) ? $_FILES['profile_image'] : null, __DIR__ . "/Images", $upload_error);
if ($profile_image === false)
{
	redirect_msg("registration.php", $upload_error);
}

$result = db_query($connection,
	"INSERT INTO user (first_name,last_name,email,password,gender,date_of_birth,user_image,address)
	VALUES(?,?,?,?,?,?,?,?)",
	"ssssssss",
	[$first_name, $last_name, $email, hash_password($password), $gender, $date_of_birth, $profile_image, $address]);

if ($result)
{
	redirect_msg("index.php", "Dear User Thank You For Your Registered.Your Request Is Under Review");
}

@unlink(__DIR__ . "/Images/" . $profile_image);
redirect_msg("registration.php", "Not Registered Due To Some Errors");
