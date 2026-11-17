<?php
require_once("../../require/auth.php");
$users = require_login(ROLE_ADMIN);
require_once("../../require/connection.php");
date_default_timezone_set("Asia/Karachi");

/* ---------------- Create a blog ---------------- */
if(isset($_POST['create_blog']))
{
	$blog_title    = trim(input('blog_title'));
	$post_per_blog = input_int('post_per_blog');

	if($blog_title === '' || strlen($blog_title) > 20)
	{
		redirect_msg("create_page.php", "Blog name is required (maximum 20 characters)");
	}
	if($post_per_blog < 1)
	{
		redirect_msg("create_page.php", "Posts per page must be at least 1");
	}
	if(isset($_POST['active_blog']))        { $status = "Active"; }
	elseif(isset($_POST['deactive_blog']))  { $status = "InActive"; }
	else { redirect_msg("create_page.php", "Select Active or Deactive"); }

	$exists = db_query($connection, "SELECT blog_id FROM blog WHERE blog_title = ?", "s", [$blog_title]);
	if($exists && $exists->num_rows > 0)
	{
		redirect_msg("create_page.php", "Page Name Already Taken");
	}

	$image = save_uploaded_image(isset($_FILES['background_image']) ? $_FILES['background_image'] : null, __DIR__ . "/../../Images", $upload_error);
	if($image === false)
	{
		redirect_msg("create_page.php", $upload_error);
	}

	$inserted_data = db_query($connection,
		"INSERT INTO blog (user_id,blog_title,post_per_page,blog_background_image,blog_status,updated_at) VALUES(?,?,?,?,?,NOW())",
		"isiss", [(int)$users['user_id'], $blog_title, $post_per_blog, $image, $status]);
	if($inserted_data)
	{
		redirect_msg("create_page.php", "Page Created Successfully");
	}
	@unlink(__DIR__ . "/../../Images/" . $image);
	redirect_msg("create_page.php", "Page could not be created");
}

/* ---------------- Update a blog (only the owner's own blog) ---------------- */
if(isset($_POST['update_blog']))
{
	$page_id       = isset($_SESSION['page_id']) ? (int)$_SESSION['page_id'] : 0;
	$blog_title    = trim(input('blog_title'));
	$post_per_blog = input_int('post_per_blog');

	$own_blog = db_query($connection, "SELECT blog_id FROM blog WHERE blog_id = ? AND user_id = ?", "ii", [$page_id, (int)$users['user_id']]);
	if(!$own_blog || $own_blog->num_rows == 0)
	{
		redirect_msg("manage_blog.php", "Blog not found");
	}
	if($blog_title === '' || strlen($blog_title) > 20)
	{
		redirect_msg("edit_page.php", "Blog name is required (maximum 20 characters)", "page_id=" . $page_id);
	}
	if($post_per_blog < 1)
	{
		redirect_msg("edit_page.php", "Posts per page must be at least 1", "page_id=" . $page_id);
	}
	$taken = db_query($connection, "SELECT blog_id FROM blog WHERE blog_title = ? AND blog_id <> ?", "si", [$blog_title, $page_id]);
	if($taken && $taken->num_rows > 0)
	{
		redirect_msg("edit_page.php", "Page Name Already Taken", "page_id=" . $page_id);
	}

	if(upload_present(isset($_FILES['background_image']) ? $_FILES['background_image'] : null))
	{
		$image = save_uploaded_image($_FILES['background_image'], __DIR__ . "/../../Images", $upload_error);
		if($image === false)
		{
			redirect_msg("edit_page.php", $upload_error, "page_id=" . $page_id);
		}
		$result = db_query($connection,
			"UPDATE blog SET blog_title = ?, post_per_page = ?, blog_background_image = ?, updated_at = NOW() WHERE blog_id = ? AND user_id = ?",
			"sisii", [$blog_title, $post_per_blog, $image, $page_id, (int)$users['user_id']]);
	}
	else
	{
		$result = db_query($connection,
			"UPDATE blog SET blog_title = ?, post_per_page = ?, updated_at = NOW() WHERE blog_id = ? AND user_id = ?",
			"siii", [$blog_title, $post_per_blog, $page_id, (int)$users['user_id']]);
	}
	redirect_msg("edit_page.php", $result ? "blog updated Successfully" : "blog did not  updated Successfully", "page_id=" . $page_id);
}
