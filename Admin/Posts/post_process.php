<?php
require_once("../../require/auth.php");
require_login(ROLE_ADMIN);
 

$users = $_SESSION['user_info'];
require_once("../../require/connection.php");
if(isset($_REQUEST['action']) && $_REQUEST['action'] == "show_category")
{
	$select_category = "SELECT * FROM category";
	$result = mysqli_query($connection,$select_category);
	if($result->num_rows > 0)
	{
		 ?>
		 	<div class="table-responsive">
				<table class="table table-hover">
				<tr>
					<th>SNO</th>
					<th>Category Title</th>
					<th>Category Description</th>
					<th>Status</th>
					<th>Active</th>
					<th>Deactive</th>
					
				</tr>
		 <?php
			  $sno = 0;
			  while ($rows = mysqli_fetch_assoc($result)) {
				?>
					<tr>
						<td><?php echo ++$sno ?></td>
						<td><?php  echo e($rows['category_title']);  ?></td>
						<td><?php echo e($rows['category_description']) ?></td>
						<td><?php echo e($rows['category_status']) ?></td>
						<td>
						<button type="button" class="btn btn-outline-success" onclick="active_category(<?php echo e($rows['category_id']) ?>)">Active</button>
					</td>
					<td>
							<button type="button" class="btn btn-outline-danger" onclick="deactive_category(<?php echo e($rows['category_id']) ?>)">Deactive</button>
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
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'active_category')
{
	$update_category = "UPDATE category SET category_status = 'Active' WHERE category_id = ?";
	$result = db_query($connection,$update_category,"i",[input_int('category_id')]);
	if($result)
	{
		echo "Category Activated";
	}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'deactive_category')
{
	$update_category = "UPDATE category SET category_status = 'InActive' WHERE category_id = ?";
	$result = db_query($connection,$update_category,"i",[input_int('category_id')]);
	if($result)
	{
		echo "Category Deactivated";
	}
}

if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_page_data')
{
	$select_blog = "SELECT * FROM blog WHERE user_id = ?";
	$result = db_query($connection,$select_blog,"s",[$users['user_id']]);
	if($result->num_rows > 0)
	{
		?>
		<div class="table-responsive">
			<table class="table table-hover">
				<tr>
					<th>SNO</th>
					<th>Name</th>
					<th>Status</th>
					<th>Active</th>
					<th>Deactive</th>
					<th>Edit</th>
				</tr>
				<?php $sno = 0; 
				while($row = mysqli_fetch_assoc($result))
				{
					?>
					<tr>
						<td> <?php echo  ++$sno ?></td>
						<td><?php echo e($row['blog_title']) ?></td>
						<td><?php echo e($row['blog_status']) ?></td>
						<td>
							<button type="button" class="btn btn-outline-success btn-sm " onclick="active_blog(<?php echo e($row['blog_id']) ?>)">Active</button>
						</td>
						</td>
						<td>
							<button type="button" class="btn btn-outline-danger btn-sm" onclick="deactive_blog(<?php echo e($row['blog_id']) ?>)">Deactive</button>
						</td>
						<td>
						<a href="edit_page.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-info btn-sm" target="_blank">Edit</a>
						</td>						
					</tr>
					<?php
				}				
				?>
			</table>
		</div>
		<?php
	}
	else
	{
		echo "<h3 class='mt-3'> Please Create Page To </h3><br>";
		?><p>Click Here To Create Page <a href="create_page.php" class="btn btn-dark">Create Page</a></p>    <?php

	}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'my_page_data')
{
	$select_blog = "SELECT * FROM blog WHERE user_id = ?  ";
	$result = db_query($connection,$select_blog,"s",[$users['user_id']]);
	if($result->num_rows > 0)
	{
		?>
		<div class="table-responsive">
			<table class="table table-hover table-borderless">
				<tr>
					<th>SNO</th>
					<th>Blog Name</th>
					<th>Status</th>
					<th>Add Post</th>
					<th>Page Posts</th>
					
				</tr>
				<?php $sno = 0; 
				while($row = mysqli_fetch_assoc($result))
				{
				?>
				<tr>
					<td> <?php echo  ++$sno ?></td>
					<td><?php echo e($row['blog_title']) ?></td>
					<td><?php echo e($row['blog_status']) ?></td>
					<td>
						<?php 
						if($row['blog_status'] == 'Active')
						{
							?>
					<a href="blog_page.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-success btn-sm" target="_blank">Add Post</a>
							<?php
						}
						else
						{
							?>
							<button  a href="blog_page.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-success btn-sm" target="_blank" disabled>Add Post</button>
						
							<?php
						}
						?>
					</td>						
					<td>
						<?php 
						if($row['blog_status'] == 'InActive')
						{
							?>
							<button  href="page_posts.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-info btn-sm" target="_blank" disabled>Posts</button>
						
							<?php
						}
						else
						{
							?>
						<a href="page_posts.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-info btn-sm" target="_blank">Posts</a>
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
	else
	{
		echo "<h3 class='mt-3'> Please Create Page To </h3><br>";
		?><p>Click Here To Create Page <a href="create_page.php" class="btn btn-dark">Create Page</a></p>    <?php

	}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'manage_my_page')
{
	$select_blog = "SELECT * FROM blog WHERE user_id = ?  ";
	$result = db_query($connection,$select_blog,"s",[$users['user_id']]);
	if($result->num_rows > 0)
	{
		?>
		<div class="table-responsive">
			<table class="table table-hover table-borderless">
				<tr>
					<th>SNO</th>
					<th>Blog Name</th>
					<th>Status</th>
					<th>Change Status</th>
					<th>Edit</th>
				</tr>
				<?php $sno = 0; 
				while($row = mysqli_fetch_assoc($result))
				{
				?>
				<tr>
					<td> <?php echo  ++$sno ?></td>
					<td><?php echo e($row['blog_title']) ?></td>
					<td><?php echo e($row['blog_status']) ?></td>
					<td>
						<?php 
						if($row['blog_status'] == 'InActive')
						{
							?>
						<button class="btn btn-outline-dark" type="button" onclick="active_blog(<?php echo e($row['blog_id']) ?>)">Active</button>
							<?php
						}
						else
						{
							?>
							<button class="btn btn-outline-dark" type="button" onclick="deactive_blog(<?php echo e($row['blog_id']) ?>)">Deactive</button>

						
							<?php
						}
						?>
					</td>	
					
						<td>
						<a href="edit_page.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-info btn-sm" target="_blank">Edit</a>
						</td>
											
							
					</tr>
					<?php
				}				
				?>
			</table>
		</div>
		<?php
	}
	else
	{
		echo "<h3 class='mt-3'> Please Create Page To </h3><br>";
		?><p>Click Here To Create Page <a href="create_page.php" class="btn btn-dark">Create Page</a></p>   
		 <?php

	}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'active_blog')
{
	$update_category = "UPDATE blog SET blog_status = 'Active' WHERE blog_id = ? AND user_id = ?";
	$result = db_query($connection,$update_category,"ii",[input_int('blog_id'), (int)$users['user_id']]);
	if($result && db_last_affected_rows() > 0)
	{
		echo "Category Activated";
	}
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'deactive_blog')
{
	$update_category = "UPDATE blog SET blog_status = 'InActive' WHERE blog_id = ? AND user_id = ?";
	$result = db_query($connection,$update_category,"ii",[input_int('blog_id'), (int)$users['user_id']]);
	if($result && db_last_affected_rows() > 0)
	{
		echo "Category Deactivated";
	}
}

?>