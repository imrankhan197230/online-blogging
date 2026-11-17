<?php 

require_once("require/auth.php");          // starts the session (public page: no login required)
require_once("require/connection.php");
require_once("require/mail.php");
date_default_timezone_set("Asia/Karachi");
if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'show_slider_posts')
{
  $select = "SELECT * FROM post WHERE post_status = 'Active' ORDER BY post_id DESC LIMIT 5";
  $result = mysqli_query($connection,$select);

  ?>
  <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php 
  while($row = mysqli_fetch_assoc($result))
  {
    ?>
    <a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>" class="text-dark"></a>
    <div class="carousel-item active">
      <a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>">
        <img src="Images/<?php echo e($row['featured_image']) ?>" class="d-block w-100" alt="no images" style="height: 500px; padding-top: 10px;">
    </a>
      <div class="card-body" >
        <h5 class="card-title"> <a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>" style="text-decoration: none;"> <?php echo e($row['post_title']) ?></a></h5>
      <p class="card-text"><a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>" style="text-decoration: none;">
    <?php
        $postSummary = $row['post_summary'];
        if (strlen($postSummary) > 150) {
            $postSummary = substr($postSummary, 0, 150) . '...';
        }
        echo e($postSummary);
    ?>
</a></p>
      </div>
    </div>
    <?php
  }
    ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
  <?php
}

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
		    while($row = mysqli_fetch_assoc($result))
                                    {
                                    	?>
                                     <div class="card mt-3" style="font-family: Poppins, Arial, sans-serif; 
                                     border-radius: 10px;
                                     box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);" >
                                    <div class="card-header" style="background-color: #3e64ff;
                                     border-radius: 10px;
                                     box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
                                    ">
                                      
                                    <h6 class="text-white">Published by | <a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>" style="text-decoration:none; color:white; font-size: 20px;"><?php echo e($row['first_name']." ".$row['last_name'])?></a> | <?php echo e($row['created_at']) ?></h6>
                                      </div>
                                    <div class="card-body">
                                        <img src="Images/<?php echo e($row['featured_image']) ?>" height="400px" width="100%" class="card-img-top" alt="No Image">
                                        <h5 class="card-title" style="color: #000000;"><?php echo e($row['post_title']) ?></h5>
                                        <p class="card-text" style="color: #000000;"><?php echo e($row['post_summary']) ?>........<a href="view_posts.php?post_id=<?php echo e($row['post_id']) ?>" class="text-dark">Read More</a></p>
                                        <h6>Blog:<a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>" style="text-decoration:none; font-size: 20px;"><?php echo e($row['blog_title'])?></a> </h6>
                                    </div>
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
// (the 'admin_pages' action was an Admin-only widget that does not belong on the public endpoint)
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
                               
                                <h4  class="text-center text-dark fw-bold"><?php echo e($row['blog_title'])?></h4>  
                           </div>
                              <img src="Images/<?php echo e($row['featured_image']) ?>" height="500px" width="100%" class="card-img-top" alt="...">
                              <div class="card-body">
                                <h5 class="card-title fw-bolder"><?php echo e($row['post_title']) ?></h5>
                                <h5 class="card-title fw-bold mt-3"><?php echo e($row['post_summary']) ?></h5>
                                <p class="card-text mt-3"><?php  echo e($row['post_description'])   ?></p>
                                
                              </div>
                            </div>                       
                          </div>
                          <div id="show_comments"></div>
               <?php 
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
                                        <div class="card-header" >

                               <a href="person_posts.php?user_id=<?php echo e($row['user_id'])?>&blog_id=<?php echo e($row['blog_id']) ?>"  style="text-decoration:none; font-size: 20px;"><?php echo e($row['blog_title'])?></a> 
                                        </div>
                                        <div class="card-body text-center"  >
                                        <img src="Images/<?php echo e($row['featured_image']) ?>" height="300px" width="100%" class="card-img-top" alt="...">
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
                                     <?php
  
    }
    else
    {
      echo "No Such Record Found";
    }
  }
  if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'contact_us')
  {
    $name    = trim(input('name'));
    $email   = trim(input('email'));
    $message = trim(input('message'));

    if($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
      echo "Please fill in all fields with a valid email";
    }
    else
    {
      $save_data = db_query($connection,
        "INSERT INTO user_feedback(user_name,user_email,feedback) VALUES(?,?,?)",
        "sss", [$name, $email, $message]);
      if($save_data)
      {
        // The feedback is stored first; notifying the admins by e-mail is best effort.
        $admins = db_query($connection, "SELECT email FROM user WHERE role_id = 1");
        while($admins && ($admin = mysqli_fetch_assoc($admins)))
        {
          send_mail($admin['email'], 'New Feedback', "<b> Dear Admin, " . e($name) . " has sent you feedback. Please check it out. </b>");
        }
        echo "feedback Submitted Successfully";
      }
      else
      {
        echo "Feedback could not be saved";
      }
    }
  }

?>
