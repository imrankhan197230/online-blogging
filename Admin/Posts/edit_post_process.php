<?php
require_once("../../require/auth.php");
require_login(ROLE_ADMIN);
 

require_once("../../require/connection.php");
date_default_timezone_set("Asia/Karachi");
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'edit_post')
{
	$select_category = "SELECT * FROM category";
	$results = mysqli_query($connection,$select_category); 

	$select_post = "SELECT * FROM post P INNER JOIN post_category PC ON P.`post_id` = PC.`post_id`
	INNER JOIN  category C ON C.`category_id` = PC.`category_id` WHERE P.`post_id` = ? AND P.`blog_id` IN (SELECT blog_id FROM blog WHERE user_id = ?)";
	$result = db_query($connection,$select_post,"ii",[isset($_SESSION['post_id']) ? (int)$_SESSION['post_id'] : 0, (int)$_SESSION['user_info']['user_id']]);
	if($result->num_rows)
	{
		$rows = mysqli_fetch_assoc($result);
		?>
		<center> 
			<form action="edit_post_process.php" method="POST" enctype="multipart/form-data">           
                  <h3 class="text-center mt-3">Edit Post</h3>
                  <table class="table table-bordered table-hover">
                    <tr>
                      <th>Post Title:</th>
                      <td><input type="text" name="post_title" id="post_title" value="<?php echo e($rows['post_title']) ?>" class="form-control" required></td>
                    </tr>
                    <tr>
                      <th>Post Summary:</th>
                      <td><input type="text" name="post_summary" id="post_summary" value="<?php echo e($rows['post_summary']) ?>" class="form-control" required></td>
                    </tr>
                    <tr>
                      <th>Post Description:</th>
                      <td><textarea name="post_description" id="post_description" cols="30" rows="10" class="form-control" required>
                      	<?php echo e($rows['post_description']) ?>
                      </textarea></td>
                    </tr>
                    <tr>
                      <th>Select Category</th>
                      <td>
                        <select name="select_category" id="select_category" class="form-select"
                         required>
                          <option value="<?php echo e($rows['category_id']) ?>"><?php echo e($rows['category_title']) ?></option>
                          <option value="">...SELECT CATEGORY...</option>
                          <?php 
                          	while($row= mysqli_fetch_assoc($results))
                          	{ ?>

                          	<option value="<?php echo e($row['category_id']) ?>"> <?php echo e($row['category_title']) ?></option>

                          		<?php
                          	}
                          ?>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <th>Post Image</th>
                      <td>
                      	<img src="../../Images/<?php echo e($rows['featured_image']) ?>" width="60px" height="60px" alt="no image">
                        <fieldset>
                          <legend>Upload Image</legend>
                          <input type="file" name="post_image" id="post_image" class="form-control">
                        </fieldset>
                      </td>
                    </tr>
                    <tr>
                      <th>Comments</th>
                      <td>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="comment_box" id="comment_box"
							<?php if(isset($rows['is_comment_allowed']) && $rows['is_comment_allowed'] == 1) echo "checked";  ?>
                          >
                          <label class="form-check-label" for="comment_box">Allow Comment</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="no_comment" id="no_comment"
                          <?php if(isset($rows['is_comment_allowed']) && $rows['is_comment_allowed'] == 0) echo "checked";  ?>

                          >
                          <label class="form-check-label" for="no_comment">No Comments</label>
                        </div>
                      </td>
                    </tr>
                     <tr>
                      <th>Post Status</th>
                      <td>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="active_post" id="active_post" 
                          <?php if(isset($rows['post_status']) && $rows['post_status'] == 'Active')  echo "checked";  ?>
                          >
                          <label class="form-check-label" for="active_post">Active Post</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="deactive_post" id="deactive_post"
                          <?php if(isset($rows['post_status']) && $rows['post_status'] == 'InActive')  echo "checked";  ?>
                          >
                          <label class="form-check-label" for="deactive_post">Deactive post</label>
                        </div>
                      </td>
                    </tr>
                    <tr>
										<td></td>
                      	<td>
                      		<button type="submit" value="Edit" name="edit_post" class="btn btn-outline-dark ">Edit Post</button>							
												</td>
                    </tr>
                  </table>
                </form>
              </center>
              <?php
	}
}

if(isset($_POST['edit_post']))
{
	$post_id = isset($_SESSION['post_id']) ? (int)$_SESSION['post_id'] : 0;

	// the post must belong to one of the logged-in admin's blogs
	$own_post = db_query($connection,
		"SELECT P.post_id FROM post P INNER JOIN blog B ON B.blog_id = P.blog_id WHERE P.post_id = ? AND B.user_id = ?",
		"ii", [$post_id, (int)$_SESSION['user_info']['user_id']]);
	if(!$own_post || $own_post->num_rows == 0)
	{
		redirect_msg("posts.php", "Post not found");
	}

	$post_title       = trim(input('post_title'));
	$post_summary     = trim(input('post_summary'));
	$post_description = trim(input('post_description'));
	$category_id      = input_int('select_category');
	$back             = "edit_post.php?post_id=" . $post_id . "&message=";

	if($post_title === '' || $post_summary === '' || $post_description === '')
	{
		redirect($back . rawurlencode("Please fill in all fields"));
	}
	$category_ok = db_query($connection, "SELECT category_id FROM category WHERE category_id = ?", "i", [$category_id]);
	if(!$category_ok || $category_ok->num_rows == 0)
	{
		redirect($back . rawurlencode("Select a category"));
	}

	// same choices as before: Allow Comment / No Comments  x  Active Post / Deactive post
	if(isset($_POST['comment_box']))       { $comment = 1; }
	elseif(isset($_POST['no_comment']))    { $comment = 0; }
	else { redirect($back . rawurlencode("Select Allow Comment or No Comments")); }

	if(isset($_POST['active_post']))       { $status = 'Active'; }
	elseif(isset($_POST['deactive_post'])) { $status = 'InActive'; }
	else { redirect($back . rawurlencode("Select Active Post or Deactive post")); }

	$updated_at = date('Y-m-d H:i:s');
	$sql    = "UPDATE post SET post_title = ?, post_summary = ?, post_description = ?, post_status = ?, is_comment_allowed = ?, updated_at = ?";
	$types  = "ssssis";
	$params = [$post_title, $post_summary, $post_description, $status, $comment, $updated_at];

	// a new image is optional; the file is validated and stored before the row is touched
	$image = null;
	if(upload_present(isset($_FILES['post_image']) ? $_FILES['post_image'] : null))
	{
		$image = save_uploaded_image($_FILES['post_image'], __DIR__ . "/../../Images", $upload_error);
		if($image === false)
		{
			redirect($back . rawurlencode($upload_error));
		}
		$sql .= ", featured_image = ?";
		$types .= "s";
		$params[] = $image;
	}
	$sql .= " WHERE post_id = ?";
	$types .= "i";
	$params[] = $post_id;

	$updated = db_query($connection, $sql, $types, $params);
	if(!$updated)
	{
		if($image !== null) { @unlink(__DIR__ . "/../../Images/" . $image); }
		redirect($back . rawurlencode("Post did not update"));
	}

	$result_update = db_query($connection, "UPDATE post_category SET category_id = ? WHERE post_id = ?", "ii", [$category_id, $post_id]);
	redirect($back . rawurlencode($result_update ? "Post updated Successfully" : "Post updated, but its category was not changed"));
}
