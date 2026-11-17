<?php
require_once("../require/auth.php");
require_login(ROLE_USER);
 


require_once("../require/connection.php");
date_default_timezone_set("Asia/Karachi");
$users = $_SESSION['user_info'];
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_index_posts')
{
  $start =  $_SESSION['start'];
  $post_per_page =  $_SESSION['post_per_page'];
    $select = "SELECT U.`user_id`,U.`first_name`,U.`last_name`,U.`user_image`,B.`blog_id`,B.`blog_title`,
    P.`post_id`, P.`post_title`,P.`post_summary`,P.`featured_image`,P.`created_at` FROM USER U INNER JOIN blog B ON U.`user_id` = B.`user_id`
    INNER JOIN post P ON P.`blog_id` = B.`blog_id` ORDER BY P.`post_id` DESC LIMIT ?, ?";
    	$result = db_query($connection,$select,"ii",[(int)$start, (int)$post_per_page]);
    	if($result->num_rows)
    	{
      $time_format = date('F-d-Y');
		    while($row = mysqli_fetch_assoc($result))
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
                                          
                                          <h5><a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>"  style="text-decoration:none; color:black; font-size: 20px;"><?php echo e($row['first_name']." ".$row['last_name'])?></a>| Published <?php echo $time_format ?> </h5>
                                       
                                        </div>
                                      </div> 										             
                                    	<?php 
                                    }
                                     ?>
                                    <div class="button text-center">
                              <a href="#" class="btn btn-primary active" role="button" data-bs-toggle="button" aria-pressed="true">Show All Posts</a>
                            </div>                           
                      
		<?php
	}
}	
            
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_post_links')
{
  $post_title = "SELECT P.`post_id`, P.`post_title` FROM post P ORDER BY post_id DESC LIMIT 5";

  $result = mysqli_query($connection,$post_title);
  if($result->num_rows)
  {
    ?>
             <div class="announcement">
                          <div class="b-example-divider">
                            <h1>Headline</h1>  
                          </div>
    <?php
    while($title = mysqli_fetch_assoc($result))
    {
      ?>
           <ul class="navbar-nav flex-column">
             <li class="nav-item">    
             <a class="nav-link1" href="view_posts.php?post_id=<?php echo e($title['post_id']) ?>"><?php echo e($title['post_title']) ?></a>
             </li>                                           
          </ul>
     <?php
    }
    ?>
    </div>
  </div>
    <?php
  }
}
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'admin_pages')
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
          <th>Name</th>
          <th>Status</th>
          <th>Add Post</th>
          <th>Page Posts</th>
          
        </tr>
        <?php $sno = 0; 
        while($row = mysqli_fetch_assoc($result))
        {
          if($row['blog_status'] == 'Active')
          {
             ?>
          <tr>
            <td> <?php echo  ++$sno ?></td>
            <td><?php echo e($row['blog_title']) ?></td>
            <td><?php echo e($row['blog_status']) ?></td>
            <td>
            <a href="Posts/blog_page.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-success btn-sm" target="_blank">Add Post</a>
            </td>           
            <td>
            <a href="Posts/page_posts.php?page_id=<?php echo e($row['blog_id']) ?>" class="btn btn-outline-info btn-sm" target="_blank">Posts</a>
            </td>           
          </tr>
          <?php
          }
         
        }       
        ?>
      </table>
    </div>
    <?php
  }
  else
  {
    echo "<h3 class='mt-3'> Please Create Page To </h3><br>";
    ?><p>Click Here To Create Page <a href="Posts/create_page.php" class="btn btn-dark">Create Page</a></p>    <?php

  }
}


if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_post')
{
  $post_id = $_SESSION['post_id'];
  $select_post = "SELECT U.`user_id`,U.`first_name`,U.`last_name`,U.`user_image`,B.`blog_id`,B.`blog_title`,
P.`post_id`, P.`post_title`,P.`post_summary`,P.`featured_image`,P.`created_at`,P.`post_description`,P.`is_comment_allowed` 
FROM USER U INNER JOIN blog B ON U.`user_id` = B.`user_id` 
INNER JOIN post P ON P.`blog_id` = B.`blog_id` WHERE post_id =  ?";
  $result = db_query($connection,$select_post,"s",[$post_id]);
  if($result->num_rows)
  {
    $row = mysqli_fetch_assoc($result);
    $time = $row['created_at'];
    $time_format = date('F-d-Y');
    ?>
    <div class="b-example-divider col-ms-12">
         <h6 style="background: #0286bd repeat-x bottom left;padding: 10px 0; color:white"> 
          <a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>"  style="text-decoration:none;
          color: white;">
            <?php echo e($row['first_name']." ".$row['last_name'])?></a> 
           | Published <?php echo e($row['created_at']) ?>   </h6> 
    </div>
    <div class="card mb-3">
       <div class="card-header">
                               <?php 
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
                                <h4  class="text-center text-dark fw-bold"><?php echo e($row['blog_title'])?></h4>  
                           </div>
                              <img src="../Images/<?php echo e($row['featured_image']) ?>" height="500px" width="100%" class="card-img-top" alt="...">
                              <div class="card-body">
                                <h5 class="card-title fw-bolder"><?php echo e($row['post_title']) ?></h5>
                                <h5 class="card-title fw-bold mt-3"><?php echo e($row['post_summary']) ?></h5>
                                <p class="card-text mt-3"><?php  echo e($row['post_description'])   ?></p>
                                <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                              </div>
                            </div>                       
                          </div>
                          <div id="show_comments"></div>
               <?php 
    }
  }

  if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_comment'){

      $select_quert = "SELECT * FROM post WHERE post_id = ? ";
    $quert_result = db_query($connection,$select_quert,"s",[$_SESSION['post_id']]);
    if($quert_result){
      $row = mysqli_fetch_assoc($quert_result);     
        if($row['is_comment_allowed'] == 1)
          {
            ?>
              <section style="background-color: #eee;">
                 <div class="container my-5 py-5">
                    <div class="row d-flex justify-content-center">
                        <h3 class="fw-bold text-dark mb-1">Comment Section:</h3>
                          <div class="col-md-12 col-lg-10 col-xl-8">
                            <div class="card">
                              <div class="card-footer py-3 border-0" style="background-color: #f8f9fa;">
                                <div class="d-flex flex-start w-100">
                                  <img class="rounded-circle shadow-1-strong me-3"src="../Images/<?php echo e($users['user_image']) ?>" alt="avatar" width="40" height="40" />
                                    <div class="form-outline w-100">
                                      <textarea class="form-control" id="add_comment" rows="4" style="background: #fff;" placeholder="Comment Here"></textarea>
                                         <label class="form-label" for="textAreaExample">Message</label>
                                          </div>
                                           </div>
                                             <div class="float-end mt-2 pt-1">
                                              <button type="button" class="btn btn-primary btn-sm" onclick="post_comment(<?php echo e($row['post_id']) ?>)">Post comment</button>
                                              <button type="button" class="btn btn-outline-primary btn-sm" onclick="reset()">Cancel</button>
                                            </div>
                                          </div>
                                          <div id="show_user_comments">
                                            
                                          </div>
                                          <?php 
                                          
                                          ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                           </section>
                          <?php 
                         }else
                         {
                          ?>  
                            <section style="background-color: #eee;">
                                <div class="container my-5 py-5">
                                  <div class="row d-flex justify-content-center">
                                      <h3 class="fw-bold text-dark mb-1">Comment Section:</h3>
                                    <div class="col-md-12 col-lg-10 col-xl-8">
                                        <div class="card-body">   
                                          <h3 class="text-danger"> Admin Has Turn off comments</h3>                                     
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                           </section>
          <?php

                 }


      
    }
      else
      {
        echo "error";
      }

  }

if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'add_comment'){

  $post_id = input_int('post_id');
  $comment = trim(input('comment'));
  $user_id = $users['user_id'];
  $status = 'InActive';

  // comments are only accepted on posts that allow them (and are held for moderation)
  $comment_allowed = db_query($connection, "SELECT post_id FROM post WHERE post_id = ? AND is_comment_allowed = 1", "i", [$post_id]);
  if($comment !== '' && $comment_allowed && $comment_allowed->num_rows > 0)
  {
    $insert_comment = db_query($connection,
      "INSERT INTO post_comment (post_id,user_id, post_comment.`comment`,is_active) VALUE(?,?,?,?)",
      "iiss", [$post_id, $user_id, $comment, $status]);
    if($insert_comment)
    {
      echo "comment added";
    }
  }

}


  if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_user_comments')
{
  $select_comment = "SELECT U.`first_name`,U.`last_name`,U.`user_image`,PC.`comment`,PC.`is_active`,PC.`created_at`
                                            FROM USER U INNER JOIN post_comment PC ON U.`user_id` = PC.`user_id` WHERE PC.`post_id` = ?";
                                          $result_comment = db_query($connection,$select_comment,"s",[$_SESSION['post_id']]);
                                          if($result_comment->num_rows > 0)
                                          {
                                            ?>
                                        <div class="card-body" style="overflow:auto">
                                            <?php
                                            while($show_comment = mysqli_fetch_assoc($result_comment))
                                            {
                                              if($show_comment['is_active'] == 'Active')
                                              {
                                                ?>
                                              <div class="d-flex flex-start align-items-center">
                                                <img class="rounded-circle shadow-1-strong me-3"
                                                  src="../Images/<?php echo e($show_comment['user_image']) ?>" alt="avatar" width="60"
                                                  height="60" />
                                                <div>
                                                  <h6 class="fw-bold text-primary mb-1"><?php echo e($show_comment['first_name']." ". $show_comment['last_name'])  ?></h6>
                                                  <p class="text-muted small mb-0">
                                                    Shared publicly - <?php echo e($show_comment['created_at']) ?>
                                                  </p>
                                                </div>
                                              </div>
                                              <p class="mt-3 mb-4 pb-2">
                                                <?php echo e($show_comment['comment'])  ?>
                                              </p>
                                                <?php
                                              }
                                            }
                                        ?>                                         
                                        </div>
                                        <?php
                                          }

}
  if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'follow_blog')
  {
    $follower_id  = (int)$users['user_id'];
    $blog_id  = input_int('blog_id');
    $status = "Followed";
    $update_time = date('Y-m-d H:i:s');
    $existing = db_query($connection, "SELECT follow_id FROM following_blog WHERE follower_id = ? AND blog_following_id = ?", "ii", [$follower_id, $blog_id]);
    if($existing && $existing->num_rows > 0)
    {
      echo "Followed ";
    }
    else
    {
      $inserted = db_query($connection,
        "INSERT INTO following_blog (follower_id,blog_following_id,following_blog.`status`,updated_at) VALUES(?,?,?,?)",
        "iiss", [$follower_id, $blog_id, $status, $update_time]);
      echo $inserted ? "Followed " : "Not Followed";
    }
  }


 if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'unfollow_blog')
  {
    $blog_id  = ($_REQUEST['blog_id']);
    $status = "Unfollowed";
    $time = time();
    $update_time = date('Y-m-d H:i:s', $time);
     $update = "UPDATE following_blog SET STATUS = ? WHERE follow_id = ? AND blog_following_id = ? AND follower_id = ?";
    $result = db_query($connection,$update,"siii",[$status, input_int('follow_id'), input_int('blog_id'), (int)$users['user_id']]);
    if($result && db_last_affected_rows() > 0)
    {
      echo "Unfollowed Successfully";
    }
    else
    {
      echo "Error";
    }
    
  }

  if(isset($_REQUEST['action']) && $_REQUEST['action'] ==  'again_follow_blog')
  {
    $status = "Followed";
    $update = "UPDATE following_blog SET STATUS = ? WHERE follow_id = ? AND blog_following_id = ? AND follower_id = ?";
    $result = db_query($connection,$update,"siii",[$status, input_int('follow_id'), input_int('blog_id'), (int)$users['user_id']]);
    if($result && db_last_affected_rows() > 0)
    {
      echo "Followed Successfully";
    }

  }


  if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_search')
  {
    $search = ($_REQUEST['search']);
    $select = "SELECT U.`user_id`,U.`first_name`,U.`last_name`,U.`user_image`,B.`blog_id`,B.`blog_title`,
    P.`post_id`, P.`post_title`,P.`post_summary`,P.`featured_image`,P.`created_at` FROM USER U INNER JOIN blog B ON U.`user_id` = B.`user_id`
    INNER JOIN post P ON P.`blog_id` = B.`blog_id`   WHERE U.`user_id` = ? OR first_name LIKE ? OR last_name LIKE ? 
    OR post_title LIKE ? OR blog_title LIKE ? OR P.`created_at` LIKE ?

    ORDER BY P.`post_id` DESC   ";
    $result = db_query($connection,$select,"ssssss",[$search, '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', '%'.$search.'%', '%'.$search.'%']);
    if($result->num_rows > 0)
    {
     
    $time_format = date('F-d-Y');
                   while($row = mysqli_fetch_assoc($result))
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
                                          
                                          <h5><a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>"  style="text-decoration:none; color:black; font-size: 20px;"><?php echo e($row['first_name']." ".$row['last_name'])?></a>| Published <?php echo $time_format ?> </h5>
                                       
                                        </div>
                                      </div>                                 
                                      <?php 
                                    }
                                     ?>                                   
    <?php
  
    }
    else
    {
      echo "No Such Record Found";
    }
  }

      if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_button')
      {
        $setting = "SELECT * FROM setting S WHERE S.`user_id` = ?";
        $result = db_query($connection,$setting,"s",[$users['user_id']]);
        if($result->num_rows > 0)
        {
          $row = mysqli_fetch_assoc($result);
          if($row['setting_status'] == 'Active')
          {
            ?>
            <button type="submit" data-bs-toggle="modal" data-bs-target="#staticBackdropLogin" class="btn btn-primary">
                  Reset Theme 
             </button>
            <?php
          }
          else
          {

          ?>
        
        <button type="submit" data-bs-toggle="modal" data-bs-target="#staticBackdropLogin" class="btn btn-primary"> Theme  </button>
         
         <?php

          }
        }
        else
        {
        ?>
        <button type="submit" data-bs-toggle="modal" data-bs-target="#staticBackdropLogin" class="btn btn-primary">
         Theme 
          </button>
         <?php

        }


      }

?>