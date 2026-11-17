<?php
require_once("../../require/auth.php");
require_login(ROLE_ADMIN);
 


$users = $_SESSION['user_info'];
require_once("../../require/connection.php");
date_default_timezone_set("Asia/Karachi");
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'blog_form')
{
	$select_category = "SELECT * FROM category";
	$result = mysqli_query($connection,$select_category); 
?>			
			<center> 
			<form action="blog_page_process.php" method="POST" enctype="multipart/form-data">           
                  <h3 class="text-center mt-3">Create Post For Blog</h3>
                  <table class="table table-bordered table-hover">
                    <tr>
                      <th>Post Title:</th>
                      <td><input type="text" name="post_title" id="post_title" class="form-control" required></td>
                    </tr>
                    <tr>
                      <th>Post Summary:</th>
                      <td><input type="text" name="post_summary" id="post_summary" class="form-control" required></td>
                    </tr>
                    <tr>
                      <th>Post Description:</th>
                      <td><textarea name="post_description" id="post_description" cols="30" rows="10" class="form-control" required></textarea></td>
                    </tr>
                    <tr>
                      <th>Select Category</th>
                      <td>
                        <select name="select_category" id="select_category" class="form-select" required>
                          <option value="">...Select Category...</option>
                          <?php 
                          	while($row= mysqli_fetch_assoc($result))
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
                        <fieldset>
                          <legend>Upload Image</legend>
                          <input type="file" name="post_image" id="post_image" class="form-control" required>
                        </fieldset>
                      </td>
                    </tr>
                    <tr>
                      <th>Comments</th>
                      <td>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="comment_box" id="comment_box">
                          <label class="form-check-label" for="comment_box">Allow Comment</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="no_comment" id="no_comment">
                          <label class="form-check-label" for="no_comment">No Comments</label>
                        </div>
                      </td>
                    </tr>
                     <tr>
                      <th>Post Status</th>
                      <td>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="active_post" id="active_post">
                          <label class="form-check-label" for="active_post">Active Post</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="deactive_post" id="deactive_post">
                          <label class="form-check-label" for="deactive_post">Deactive post</label>
                        </div>
                      </td>
                    </tr>
                    <tr>
						<td></td>
                      	<td>
                      		<button type="submit" value="submit" name="add_post" class="btn btn-outline-warning ">Add Post</button>							
						</td>
                    </tr>
                  </table>
                </form>
              </center>
              <?php


}
if(isset($_POST['add_post']))
{
	$blog_id = isset($_SESSION['page']) ? (int)$_SESSION['page'] : 0;

	// the blog must belong to the logged-in admin
	$own_blog = db_query($connection, "SELECT blog_id FROM blog WHERE blog_id = ? AND user_id = ?", "ii", [$blog_id, (int)$users['user_id']]);
	if(!$own_blog || $own_blog->num_rows == 0)
	{
		redirect_msg("blog_page.php", "Blog not found", "page_id=" . $blog_id);
	}

	$post_title       = trim(input('post_title'));
	$post_summary     = trim(input('post_summary'));
	$post_description = trim(input('post_description'));
	$category_id      = input_int('select_category');

	if($post_title === '' || $post_summary === '' || $post_description === '')
	{
		redirect_msg("blog_page.php", "Please fill in all fields", "page_id=" . $blog_id);
	}
	$category_ok = db_query($connection, "SELECT category_id FROM category WHERE category_id = ?", "i", [$category_id]);
	if(!$category_ok || $category_ok->num_rows == 0)
	{
		redirect_msg("blog_page.php", "Select a category", "page_id=" . $blog_id);
	}

	// same choices as before: Allow Comment / No Comments  x  Active Post / Deactive post
	if(isset($_POST['comment_box']))       { $comment = 1; }
	elseif(isset($_POST['no_comment']))    { $comment = 0; }
	else { redirect_msg("blog_page.php", "Select Allow Comment or No Comments", "page_id=" . $blog_id); }

	if(isset($_POST['active_post']))       { $status = 'Active'; }
	elseif(isset($_POST['deactive_post'])) { $status = 'InActive'; }
	else { redirect_msg("blog_page.php", "Select Active Post or Deactive post", "page_id=" . $blog_id); }

	$image = save_uploaded_image(isset($_FILES['post_image']) ? $_FILES['post_image'] : null, __DIR__ . "/../../Images", $upload_error);
	if($image === false)
	{
		redirect_msg("blog_page.php", $upload_error, "page_id=" . $blog_id);
	}

	$updated_at = date('Y-m-d H:i:s');
	$inserted_data = db_query($connection,
		"INSERT INTO post (blog_id,post_title,post_summary,post_description,featured_image,post_status,is_comment_allowed,updated_at)
		VALUES(?,?,?,?,?,?,?,?)",
		"isssssis", [$blog_id, $post_title, $post_summary, $post_description, $image, $status, $comment, $updated_at]);
	if(!$inserted_data)
	{
		@unlink(__DIR__ . "/../../Images/" . $image);
		redirect_msg("blog_page.php", "Post could not be saved", "page_id=" . $blog_id);
	}

	$post_id = db_last_insert_id();
	$inserted_category = db_query($connection,
		"INSERT INTO post_category (post_id,category_id,updated_at) VALUES(?,?,?)",
		"iis", [$post_id, $category_id, $updated_at]);
	redirect_msg("blog_page.php", $inserted_category ? "Blog Posted Successfully" : "Post saved, but its category could not be saved", "page_id=" . $blog_id);
}

if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_page_posts')
{
	$select = "SELECT * FROM blog WHERE blog_status = 'Active' AND blog_id = ? AND user_id = ?";
	$result = db_query($connection,$select,"ii",[isset($_SESSION['page']) ? (int)$_SESSION['page'] : 0, (int)$users['user_id']]);
	if($result->num_rows)
	{
		$rows = mysqli_fetch_assoc($result);
		?> 	
				<div class="b-example-divider">
                    <h3 class="text-center" style="background: #0286bd repeat-x bottom left;padding: 10px 0; color:white">
                    <?php echo e($rows['blog_title']) ?> </h3>  
            </div>
				<div id="page" style="background-image: url(../../Images/<?php echo e($rows['blog_background_image']) ?>);
					 background-size: cover;
					 height: 680px;
					 background-position: center;
					  background-repeat: no-repeat;
					  overflow: auto;
					  ">
					  <?php  
					  $select_post = "SELECT * FROM post WHERE  blog_id = ?";
					  $results = db_query($connection,$select_post,"i",[(int)$rows['blog_id']]);
					  if($results->num_rows)
					  {
					  	while($row = mysqli_fetch_assoc($results))
					  	{
					  		?>
					  		  <div class="preview-card">
                                  <div class="preview-card__wrp">
                                      <div class="preview-card__item">
                                      <div class="preview-card__img" style="height: 250px; width: 100%;">
                                          <img src="../../Images/<?php echo e($row['featured_image'])?>" alt="No image">
                                      </div>
                                      <div class="preview-card__content">                                    
                                          <span class="preview-card__code"><?php echo e($row['created_at']) ?></span>                                  
                                          <div class="preview-card__title"><?php echo e($row['post_title']) ?></div>
                                          <div class="preview-card__text"><?php echo e($row['post_summary'])  ?></div>
                                          <div class="preview-card__title"><?php echo e("Status"." ".$row['post_status']) ?></div>
                                          <a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>" class="btn btn-outline-info">READ MORE</a>
                                          <a href="edit_post.php?post_id=<?php echo e($row['post_id']) ?>" class="btn btn-outline-danger">Edit Post</a>
                                          <a href="post_comments.php?post_id=<?php echo e($row['post_id']) ?>" class="btn btn-outline-primary">Post Comments</a>
                                          </div>
                                      </div>
                                  </div>
                              </div>

					  		<?php
					  	}
					  }


					  ?>
				</div>


		 <?php
	}
}

if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'post_comments')
{
	$post_comment = "SELECT U.`first_name`,U.`last_name`,P.`post_id`,P.`post_title`,PC.`comment`,PC.`is_active`,PC.`post_comment_id` FROM USER U INNER JOIN post_comment PC ON U.`user_id` = PC.`user_id`INNER JOIN post P ON P.`post_id` = PC.`post_id` INNER JOIN blog B ON B.`blog_id` = P.`blog_id` WHERE PC.`post_id` = ? AND B.`user_id` = ?";
$result = db_query($connection,$post_comment,"ii",[isset($_SESSION['post_id']) ? (int)$_SESSION['post_id'] : 0, (int)$users['user_id']]);
if($result->num_rows > 0)
{
	?>
	<div class="table-responsive">
  <table class="table table-borderless table-hover">
    <tr class="bg-secondary text-white fw-bold">
    	<th>SNO</th>
    	<th>Full Name</th>
    	<th>Post Title</th>
    	<th>Comment</th>
    	<th>Comment Status</th>
    	<th>Comment Action</th>
    </tr>
    <?php 
    $sno = 0;
    while($row = mysqli_fetch_assoc($result))
    {
    	?>
    	<tr >
    		<td> <?php echo ++$sno; ?> </td>
    		<td><?php echo e($row['first_name']." ".$row['last_name']) ?></td>
    		<td><?php echo e($row['post_title']) ?></td>
    		<td><?php echo e($row['comment']) ?></td>
    		<td><?php echo e($row['is_active']) ?></td>
    		<td>
    			<?php 
    			if($row['is_active'] == 'Active')
    			{
    				?>
    					<button type="button" class="btn btn-outline-primary" onclick="reject_comment(<?php echo e($row['post_id'])?>,<?php echo e($row['post_comment_id']) ?>)"> Deactive Comment</button>
					<?php
    			}
    			else
    			{
    					?>
    				<button type="button" class="btn btn-outline-primary" onclick="accept_comment(<?php echo e($row['post_id'])?>,<?php echo e($row['post_comment_id']) ?>)"> Accept Comment</button>
					<?php
    			}

    			?>

    		</td>
    	</tr>


    	<?php
    }

    ?>
  </table>
</div>
	<?php
}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'accept_comment')
{
	$post_id = input_int('post_id');
	$post_comment_id = input_int('post_comment_id');
	// only comments on posts of the logged-in admin's own blogs can be moderated
	$update = "UPDATE post_comment PC INNER JOIN post P ON P.`post_id` = PC.`post_id` INNER JOIN blog B ON B.`blog_id` = P.`blog_id`
		SET PC.is_active = 'Active' WHERE PC.post_id = ? AND PC.post_comment_id = ? AND B.user_id = ?";
	$result = db_query($connection,$update,"iii",[$post_id, $post_comment_id, (int)$users['user_id']]);
	if($result && db_last_affected_rows() > 0)
	{
		echo "Comment Accepted";
	}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'reject_comment')
{
	$post_id = input_int('post_id');
	$post_comment_id = input_int('post_comment_id');
	// only comments on posts of the logged-in admin's own blogs can be moderated
	$update = "UPDATE post_comment PC INNER JOIN post P ON P.`post_id` = PC.`post_id` INNER JOIN blog B ON B.`blog_id` = P.`blog_id`
		SET PC.is_active = 'InActive' WHERE PC.post_id = ? AND PC.post_comment_id = ? AND B.user_id = ?";
	$result = db_query($connection,$update,"iii",[$post_id, $post_comment_id, (int)$users['user_id']]);
	if($result && db_last_affected_rows() > 0)
	{
		echo "Comment Declined";
	}
}

?>