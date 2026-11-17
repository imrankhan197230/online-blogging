<?php
require_once("../require/auth.php");
require_login(ROLE_ADMIN);
require_once("../require/connection.php");
date_default_timezone_set("Asia/Karachi");
$users  = $_SESSION['user_info'];
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_category_posts')
{
	$select_category = "SELECT * FROM category WHERE category_id = ?";
	$result = db_query($connection,$select_category,"s",[$_SESSION['category_id']]);
	if($result->num_rows > 0)
	{
		$row = mysqli_fetch_assoc($result);
		?>
			<div class="b-example-divider">
                      <h3 class="text-center" style="background: #0286bd repeat-x bottom left; padding: 10px 0; height: 55px; color:white"><?php echo e($row['category_title']) ?></h3>  
             </div>
		<?php
		$show_posts = "SELECT U.`user_id`,U.`first_name`,U.`last_name`, B.`blog_id`,B.`blog_title`,P.`post_id`,P.`post_title`,
		P.`post_summary`,P.`post_description`,P.`featured_image`,P.`created_at`,C.`category_title`,C.`category_id` 
		FROM USER U INNER JOIN blog B ON U.`user_id` = B.`user_id` INNER JOIN post P ON P.`blog_id` = B.`blog_id`
		INNER JOIN post_category PC ON PC.`post_id` = P.`post_id` INNER JOIN category C ON C.`category_id` = PC.`category_id`
		WHERE C.`category_id` = ? ORDER BY P.`post_id` DESC LIMIT 1";
		$result_of_show_posts = db_query($connection,$show_posts,"s",[$_SESSION['category_id']]);
		if($result_of_show_posts->num_rows > 0 )
		{
			$time_format = date('F-d-Y');
		               while($row = mysqli_fetch_assoc($result_of_show_posts))
                                    {
                                    	?>
                                      <div class="card  mt-3">
                                        <div class="card-header" ><?php 
                               $select_following = "SELECT * FROM following_blog FB 
                                WHERE FB.`follower_id` = ? AND FB.`blog_following_id` = ? ";
                               $result_of_following = db_query($connection,$select_following,"ss",[$users['user_id'], $row['blog_id']]);
                               if($result_of_following->num_rows > 0)
                               {
                                $blog_following = mysqli_fetch_assoc($result_of_following);
                                if($blog_following['status'] == 'Followed')
                                {
                                  ?>
                                  <button type="button" class="btn btn-primary" onclick="unfollow_blog(<?php echo e($row['blog_id'])?>,<?php echo e($blog_following['follow_id']) ?>)" style="display:inline; float:right;"> Unfollow</button>
                                
                                  <?php
                                }
                                else
                                {
                                  ?>
                                 <button type="button" class="btn btn-primary" onclick="again_follow_blog(<?php echo e($row['blog_id'])?>,<?php echo e($blog_following['follow_id']) ?> )" style="display:inline; float:right;"> Follow</button>
                                  <?php
                                }
                               }
                               else
                               {
                                ?>
                                <button type="button" class="btn btn-primary" onclick="follow_blog(<?php echo e($row['blog_id']) ?>)" style="display:inline; float:right;"> Follow</button>
                                <?php
                               }
                               ?> 
                               <a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>"  style="text-decoration:none; font-size: 20px;"><?php echo e($row['blog_title'])?></a> 
                                        </div>
                                        <div class="card-body text-center"  >
                                        <img src="../Images/<?php echo e($row['featured_image']) ?>" height="300px" width="100%" class="card-img-top" alt="...">
                                          <h5 class="card-title"><?php echo e($row['post_title']) ?></h5>
                                          <p class="card-text"><?php echo e($row['post_summary']) ?></p>
                                          <a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>" class="btn btn-primary">Read More</a>
                                        </div>
                                        <div class="card-footer text-body-secondary text-center">
                                          
                                          <h5><a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>"  style="text-decoration:none; color:black; font-size: 20px;"><?php echo e($row['first_name']." ".$row['last_name'])?></a>| Published <?php echo e($row['created_at']) ?> </h5>
                                       
                                        </div>
                                      </div> 										             
                                    	<?php 
                                    }
                                     ?>
                                    <div class="button text-center">
                              <a href="#" class="btn btn-primary active" role="button" data-bs-toggle="button" aria-pressed="true">Show All Posts</a>
                            </div>
                            <div id="pagination">                              
                            </div>	
                           <?php		
                       }

				}	
		else
			{
				echo "No Such Category Exists";
			}
	}

?>