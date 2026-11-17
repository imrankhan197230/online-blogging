<?php
require_once("../../require/auth.php");
require_login(ROLE_ADMIN);
require_once("../../require/connection.php");
date_default_timezone_set("Asia/Karachi");

if(isset($_POST['add_category']))
{
	$category_title       = trim(input('category_title'));
	$category_description = trim(input('category_description'));

	if($category_title === '' || strlen($category_title) > 100)
	{
		redirect_msg("add_category.php", "Category title is required (maximum 100 characters)");
	}
	if($category_description === '')
	{
		redirect_msg("add_category.php", "Category description is required");
	}

	$result = db_query($connection, "SELECT category_id FROM category WHERE category_title = ?", "s", [$category_title]);
	if($result && $result->num_rows > 0)
	{
		redirect_msg("add_category.php", "Category already exists");
	}

	if(isset($_POST['active_category']))        { $status = "Active"; }
	elseif(isset($_POST['deactive_category']))  { $status = "InActive"; }
	else { redirect_msg("add_category.php", "Select Active or Deactive"); }

	$data_insert = db_query($connection,
		"INSERT INTO category (category_title,category_description,category_status ,updated_at) VALUES(?,?,?,NOW())",
		"sss", [$category_title, $category_description, $status]);
	redirect_msg("add_category.php", $data_insert ? "Category Added Successfully" : "Category could not be added");
}
