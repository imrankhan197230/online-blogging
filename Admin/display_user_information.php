<?php
require_once("../require/auth.php");
require_login(ROLE_ADMIN);
require_once("../require/connection.php");
require_once("../require/mail.php");
date_default_timezone_set("Asia/Karachi");
				/* Pending User Start */
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_pending_user')
	{
		$show_pending_users ="SELECT * FROM USER WHERE is_approved = 'Pending'";
		$result = mysqli_query($connection,$show_pending_users);
		if($result->num_rows > 0)
		{ ?>
			<div class="table-responsive">
			<table class="table table-hover table-borderless">
				<tr class="bg-primary">
					<th>SNO</th>
					<th>Profile Image</th>
					<th>First Name</th>
					<th>Last Name</th>
					<th>Email</th>
					<th>Gender</th>
					<th>Accept</th>
					<th>Reject</th>
				</tr>
		 <?php
			  $sno = 0;
			  while ($rows = mysqli_fetch_assoc($result)) {
				?>
					<tr>
						<td><?php echo ++$sno ?></td>
						<td><img src="../Images/<?php echo e($rows['user_image'])?>"width = "50px" height="50px"  ></td>
						<td><?php echo e($rows['first_name']);  ?></td>
						<td><?php echo e($rows['last_name']) ?></td>
						<td><?php echo e($rows['email']) ?></td>
						<td><?php echo e($rows['gender']) ?></td>
						<td >
						<button type="button" class="btn btn-outline-success" onclick="accept_user(<?php echo e($rows['user_id']) ?>)">Accept</button>
					</td>
					<td>
							<button type="button" class="btn btn-outline-danger" onclick="reject_user(<?php echo e($rows['user_id']) ?>)">Reject</button>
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
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'accept_request')
		{
			$update_time = date('Y-m-d H:i:s');
			$user_id = input_int('user_id');
			$result_select = db_query($connection, "SELECT * FROM user WHERE user_id = ?", "i", [$user_id]);
			if($result_select && $result_select->num_rows > 0)
			{
				$row = mysqli_fetch_assoc($result_select);
				$result = db_query($connection,
					"UPDATE user SET is_approved = 'Approved', role_id = 2, updated_at = ?, is_active = 'Active' WHERE user_id = ? AND is_approved = 'Pending'",
					"si", [$update_time, $user_id]);
				if($result)
				{
					echo "User Accepted";
					if(!send_mail($row['email'], 'Accepted Request', "<b>Congrulation Dear User you're request for blogging  has been accepted thank you. </b>"))
					{
						echo " (notification email could not be sent)";
					}
				}
			}
		}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'reject_request')
		{
			$update_time = date('Y-m-d H:i:s');
			$user_id = input_int('user_id');
			$result_select = db_query($connection, "SELECT * FROM user WHERE user_id = ?", "i", [$user_id]);
			if($result_select && $result_select->num_rows > 0)
			{
				$row = mysqli_fetch_assoc($result_select);
				$result = db_query($connection,
					"UPDATE user SET is_approved = 'Rejected', updated_at = ? WHERE user_id = ? AND is_approved = 'Pending'",
					"si", [$update_time, $user_id]);
				if($result)
				{
					echo "Updated Successfully";
					if(!send_mail($row['email'], 'Request Rejected', "<b>Dear User you're request for online blogging application has been rejected  thank you. </b>"))
					{
						echo " (notification email could not be sent)";
					}
				}
			}
		}
				/* Pending Users End */

		if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_search')
			{
					$search = input('search');
					$like = '%' . $search . '%';
					$select = "SELECT U.user_id,U.`first_name`,U.`last_name`,U.`email`,U.`gender`,U.`date_of_birth`,U.`user_image`,U.`address`,U.`is_active`,U.`is_approved`,R.`role_type` FROM USER U INNER JOIN role R ON U.`role_id` = R.`role_id` WHERE U.user_id = ?
					OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ?  OR address LIKE ?";
					$result = db_query($connection, $select, "issss", [(int)$search, $like, $like, $like, $like]);
				if($result->num_rows > 0)
				{?>
				<div class="table-responsive">
				<table class="table table-hover table-borderless">
					<tr>
						<th>SNO</th>
						<th>Profile Image</th>
						<th>Full Name </th>
						<th>Email</th>
						<th>Gender</th>
						<th>Address</th>
						<th>DOB</th>
						<th>Status</th>
						<th>State</th>
						<th>Status</th>
						<th>Status Action</th>
						<th>Edit Profile</th>
					</tr>
		<?php
						$sno = 0;
						while ($rows = mysqli_fetch_assoc($result)) 
				{
		?>
					<tr>
						<td><?php echo ++$sno ?></td>
						<td><img src="../Images/<?php echo e($rows['user_image'])?>"width = "50px" height="50px"  ></td>
						<td><?php echo e($rows['first_name']." ". $rows['last_name']);  ?></td>
						<td><?php echo e($rows['email']) ?></td>
						<td><?php echo e($rows['gender']) ?></td>
						<td><?php echo e($rows['address']) ?></td>
						<td><?php echo e($rows['date_of_birth']) ?></td>
						<td><?php echo e($rows['role_type']) ?></td>
						<td><?php echo e($rows['is_active'])?></td>
						<td><?php echo e($rows['is_approved'])?></td>
						<td>
							<?php 
							if($rows['is_active'] == 'Active' && $rows['role_type'] == 'User')
							{
								?>
							<button type="button" class="btn btn-outline-danger" onclick="deactive_user(<?php echo e($rows['user_id']) ?>)">Deactive</button>
							<?php
							}
							elseif($rows['is_active'] == 'InActive' && $rows['role_type'] == 'User')
							{
								?>
							<button type="button" class="btn btn-outline-success me-2" onclick="active_user(<?php echo e($rows['user_id']) ?>)">Active</button>
							<?php
							}
							else
							{ ?>
							<button type="button" class="btn btn-outline-success me-2" disabled>Active</button>
							<?php
							}

							?>
						</td>
						<td>
							<?php 
							if($rows['role_type'] == 'Admin')
							{
								?>
							<button type="button" class="btn btn-outline-success me-2" disabled>Edit</button>
								<?php
							}
							else
							{
								?>
							<a href="update_user_profile.php?user=<?php echo e($rows['user_id']) ?>" class="btn btn-outline-danger" target="_blank">Edit</a>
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
					echo "No Such Record Found";
				}
				
			
			}



				/* Approved Requests Start */
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_approved_requests')
	{
		$show_pending_users ="SELECT * FROM USER WHERE role_id = 2 AND is_approved = 'Approved'";
		$result = mysqli_query($connection,$show_pending_users);
		if($result->num_rows > 0)
		{ ?>
			<div class="table-responsive">
			<table class="table table-hover table-borderless">
				<tr>
					<th>SNO</th>
					<th>Profile Image</th>
					<th>First Name</th>
					<th>Last Name</th>
					<th>Email</th>
					<th>Gender</th>
					<th>Status</th>
					<th>State</th>
					<th>Active</th>
					<th>Edit</th>
				</tr>
				<?php
					$sno = 0;
				while ($rows = mysqli_fetch_assoc($result)) {
					?>
					<tr>
						<td><?php echo ++$sno ?></td>
						<td><img src="../Images/<?php echo e($rows['user_image'])?>"width = "50px" height="50px"  ></td>
						<td><?php echo e($rows['first_name']);  ?></td>
						<td><?php echo e($rows['last_name']) ?></td>
						<td><?php echo e($rows['email']) ?></td>
						<td><?php echo e($rows['gender']) ?></td>
						<td><?php echo e($rows['role_id']." USER") ?></td>
						<td><?php echo e($rows['is_active'])?></td>
						<td >
							<?php 
							if($rows['is_active'] == 'InActive')
							{
								?>
								<button type="button" class="btn btn-outline-success me-2" onclick="active_user(<?php echo e($rows['user_id']) ?>)">Active</button>

								<?php
							}else
							{
								?>

								<button type="button" class="btn btn-outline-danger" onclick="deactive_user(<?php echo e($rows['user_id']) ?>)">Deactive</button>
								<?php
							}
							?>
						</td>
					
						<td>
						<a href="update_user_profile.php?user=<?php echo e($rows['user_id']) ?>" class="btn btn-outline-danger" target="_blank">Edit</a>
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

if(isset($_REQUEST['action']) && $_REQUEST['action'] == "active_user")
	{
		$user_id = input_int('user_id');
		$select_result = db_query($connection, "SELECT * FROM user WHERE user_id = ?", "i", [$user_id]);
		if($select_result && $select_result->num_rows > 0)
		{
			$row = mysqli_fetch_assoc($select_result);
			if($row['role_id'] == 2)
			{
				$result = db_query($connection, "UPDATE user SET is_active = 'Active' WHERE user_id = ? AND role_id = 2", "i", [$user_id]);
				if($result)
				{
					echo "User Actived";
					if(!send_mail($row['email'], 'Account Activited', "<b>Dear User you're request for online blogging application has been activited  thank you. </b>"))
					{
						echo " (notification email could not be sent)";
					}
				}
			}
		}
	}

if(isset($_REQUEST['action']) && $_REQUEST['action'] == "deactive_user")
	{
		$user_id = input_int('user_id');
		$select_result = db_query($connection, "SELECT * FROM user WHERE user_id = ?", "i", [$user_id]);
		if($select_result && $select_result->num_rows > 0)
		{
			$row = mysqli_fetch_assoc($select_result);
			if($row['role_id'] == 2)
			{
				$result = db_query($connection, "UPDATE user SET is_active = 'InActive' WHERE user_id = ? AND role_id = 2", "i", [$user_id]);
				if($result)
				{
					echo "User Deactived";
					if(!send_mail($row['email'], 'Account Deactivited', "<b>Dear User you're request for online blogging application has been deactivited  thank you. </b>"))
					{
						echo " (notification email could not be sent)";
					}
				}
			}
		}
	}
		/* Approved Requests End */
		/* Rejected Users */
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'rejected_users')
	{
		$show_pending_users ="SELECT * FROM USER WHERE is_approved = 'Rejected'";
		$result = mysqli_query($connection,$show_pending_users);
		  if($result->num_rows > 0)
			{ ?>
			<div class="table-responsive">
				<table class="table table-hover">
						<tr>
							<th>SNO</th>
							<th>Profile Image</th>
							<th>First Name</th>
							<th>Last Name</th>
							<th>Email</th>
							<th>Address</th>
							<th>Date Of Birth</th>
							<th>Gender</th>
							<th>Status</th>
						</tr>
					 <?php
					 $sno = 0;
					 while ($rows = mysqli_fetch_assoc($result)) {
					 ?>
						<tr>
							<td><?php echo ++$sno ?></td>
							<td><img src="../Images/<?php echo e($rows['user_image'])?>" width="50px" height="50px"></td>
							<td><?php echo e($rows['first_name']);  ?></td>
							<td><?php echo e($rows['last_name']) ?></td>
							<td><?php echo e($rows['email']) ?></td>
							<td><?php echo e($rows['address']) ?></td>
							<td><?php echo e($rows['date_of_birth']) ?></td>
							<td><?php echo e($rows['gender']) ?></td>
							<td><?php echo e($rows['role_id']." USER") ?></td>
						</tr>	
						<?php				
					}
					?>
				</table>
			</div>

			<?php
				}
	}
				/* Rejected Users End */
				/* Show All Users Start */
if(isset($_REQUEST['action']) && $_REQUEST['action'] == "show_allusers")
	{
		$show_pending_users ="SELECT U.user_id,U.`first_name`,U.`last_name`,U.`email`,U.`gender`,U.`date_of_birth`,U.`user_image`,U.`address`,U.`is_active`,U.`is_approved`,R.`role_type` FROM USER U INNER JOIN role R ON U.`role_id` = R.`role_id`";
		$result = mysqli_query($connection,$show_pending_users);
			if($result->num_rows > 0)
			 { 
		?>
				<div class="table-responsive">
				<table class="table table-hover table-borderless">
					<tr>
						<th>SNO</th>
						<th>Profile Image</th>
						<th>Full Name </th>
						<th>Email</th>
						<th>Gender</th>
						<th>Address</th>
						<th>DOB</th>
						<th>Status</th>
						<th>State</th>
						<th>Status</th>
						<th>Status Action</th>
						<th>Edit Profile</th>
					</tr>
		<?php
						$sno = 0;
						while ($rows = mysqli_fetch_assoc($result)) 
				{
		?>
					<tr>
						<td><?php echo ++$sno ?></td>
						<td><img src="../Images/<?php echo e($rows['user_image'])?>"width = "50px" height="50px"  ></td>
						<td><?php echo e($rows['first_name']." ". $rows['last_name']);  ?></td>
						<td><?php echo e($rows['email']) ?></td>
						<td><?php echo e($rows['gender']) ?></td>
						<td><?php echo e($rows['address']) ?></td>
						<td><?php echo e($rows['date_of_birth']) ?></td>
						<td><?php echo e($rows['role_type']) ?></td>
						<td><?php echo e($rows['is_active'])?></td>
						<td><?php echo e($rows['is_approved'])?></td>
						<td>
							<?php 
							if($rows['is_active'] == 'Active' && $rows['role_type'] == 'User')
							{
								?>
							<button type="button" class="btn btn-outline-danger" onclick="deactive_user(<?php echo e($rows['user_id']) ?>)">Deactive</button>
							<?php
							}
							elseif($rows['is_active'] == 'InActive' && $rows['role_type'] == 'User')
							{
								?>
							<button type="button" class="btn btn-outline-success me-2" onclick="active_user(<?php echo e($rows['user_id']) ?>)">Active</button>
							<?php
							}
							else
							{ ?>
							<button type="button" class="btn btn-outline-success me-2" disabled>Active</button>
							<?php
							}

							?>
						</td>
						<td>
							<?php 
							if($rows['role_type'] == 'Admin')
							{
								?>
							<button type="button" class="btn btn-outline-success me-2" disabled>Edit</button>
								<?php
							}
							else
							{
								?>
							<a href="update_user_profile.php?user=<?php echo e($rows['user_id']) ?>" class="btn btn-outline-danger" target="_blank">Edit</a>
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
			/* Show All Users End */
			/* Online Users START */

if(isset($_REQUEST['action']) && $_REQUEST['action']  == 'show_online_users')
	{
		$show_pending_users ="SELECT U.user_id,U.`first_name`,U.`last_name`,U.`email`,U.`gender`,U.`date_of_birth`,U.`user_image`,U.`address`,U.`is_active`,U.`is_approved`,U.`is_online`,R.`role_type` FROM USER U INNER JOIN role R ON U.`role_id` = R.`role_id` WHERE is_online = 'Online'";
		$result = mysqli_query($connection,$show_pending_users);
			if($result->num_rows > 0)
			 {
	 ?>	
	 		<div class="table-responsive">
	 		<table class="table table-hover table-borderless">
							<tr>
								<th>SNO</th>
								<th>Profile Image</th>
								<th>First Name</th>
								<th>Last Name</th>
								<th>Email</th>
								<th>Gender</th>
								<th>Address</th>
								<th>DOB</th>
								<th>Status</th>
								<th>State</th>
								<th>Online</th>								
							</tr>
	<?php
						$sno = 0;
						while ($rows = mysqli_fetch_assoc($result))
						{
	?>
							<tr>
								<td><?php echo ++$sno ?></td>
								<td><img src="../Images/<?php echo e($rows['user_image'])?>"width = "50px" height="50px"  ></td>
								<td><?php echo e($rows['first_name']);  ?></td>
								<td><?php echo e($rows['last_name']) ?></td>
								<td><?php echo e($rows['email']) ?></td>
								<td><?php echo e($rows['gender']) ?></td>
								<td><?php echo e($rows['address']) ?></td>
								<td><?php echo e($rows['date_of_birth']) ?></td>
								<td><?php echo e($rows['role_type']) ?></td>
								<td><?php echo e($rows['is_active'])?></td>
								<td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle" viewBox="0 0 16 16" style="background-color: lightgreen;border-radius:45px">
								<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
								</svg></td>						
							</tr>
	<?php					
						}
	?>
				</table>
				</div>
	<?php
				}
	}
			/* Online Users END */
if(isset($_REQUEST['action']) && $_REQUEST['action']  == 'show_offline_users')
	{
		$show_pending_users ="SELECT U.user_id,U.`first_name`,U.`last_name`,U.`email`,U.`gender`,U.`date_of_birth`,U.`user_image`,U.`address`,U.`is_active`,U.`is_approved`,U.`is_online`,R.`role_type` FROM USER U INNER JOIN role R ON U.`role_id` = R.`role_id` WHERE is_online = 'Offline'";
		$result = mysqli_query($connection,$show_pending_users);
		  if($result->num_rows > 0)
			{ ?>
			<div class="table-responsive">
				<table class="table table-hover table-borderless">
					<tr>
						<th>SNO</th>
						<th>Profile Image</th>
						<th>First Name</th>
						<th>Last Name</th>
						<th>Email</th>
						<th>Gender</th>
						<th>Address</th>
						<th>DOB</th>
						<th>Status</th>
						<th>State</th>
						<th>Is Approved</th>
						<th>Offline</th>						
					</tr>
				<?php
						$sno = 0;
						while ($rows = mysqli_fetch_assoc($result)) {
				?>
					<tr>
						<td><?php echo ++$sno ?></td>
						<td><img src="../Images/<?php echo e($rows['user_image'])?>"width = "50px" height="50px"  ></td>
						<td><?php echo e($rows['first_name']);  ?></td>
						<td><?php echo e($rows['last_name']) ?></td>
						<td><?php echo e($rows['email']) ?></td>
						<td><?php echo e($rows['gender']) ?></td>
						<td><?php echo e($rows['address']) ?></td>
						<td><?php echo e($rows['date_of_birth']) ?></td>
						<td><?php echo e($rows['role_type']) ?></td>
						<td><?php echo e($rows['is_active'])?></td>
						<td><?php echo e($rows['is_approved'])?></td>
						<td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle" viewBox="0 0 16 16">
						  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
						</svg></td>						
						</tr>
				<?php					
				}
				?>
				</table>
				</div>
				<?php
			}
	}

?>