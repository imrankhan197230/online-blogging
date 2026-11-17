<?php
require_once("../require/auth.php");
require_login(ROLE_USER);
require_once("../require/connection.php");
date_default_timezone_set("Asia/Karachi");
$users = $_SESSION['user_info'];
?>
<!doctype html>
<html lang="en">
  <head>
    <title>User Index Page</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500&display=swap" rel="stylesheet">

<link href="https://fonts.googleapis.com/css?family=Source+Serif+Pro:400,600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../bootstrap/fonts/icomoon/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.2.1/css/fontawesome.min.css" integrity="sha384-QYIZto+st3yW+o8+5OHfT6S482Zsvz2WfOzpFSXMF9zqeLcFV0/wlZpMtyFcZALm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../bootstrap/css/style.css">

    <link rel="stylesheet" href="../bootstrap/css/navbar.css">
  </head>
  <body>

    
    <div class="wrapper d-flex align-items-stretch">  
      <nav id="sidebar" class="active bg-dark">
        <h1><a href="index.php" class="logo text-center"><img src="../Images/<?php echo e($users['user_image']) ?>" width="50px" height="50px" class="img-fluid rounded-circle" alt=""></a></h1>

        <ul class="list-unstyled components mb-5">
          <li class="active">
              <a href="#"><span class="fa fa-home"></span> Home</a>
            
          </li>
          <li>
              <a href="#about_us"><span class="fa fa-user"></span> About</a>
          </li>
          <li>
                    <a href="#out_team"><span ><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-microsoft-teams" viewBox="0 0 16 16">
          <path d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682v.766Zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0Zm-2.238 9.488c-.04 0-.08 0-.12-.002a5.19 5.19 0 0 0 .381-2.07V6.306a1.692 1.692 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.598 2.598 0 0 1-2.598 2.598h-.013Z"/>
          <path d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.682.682 0 0 1-.682.682H.682A.682.682 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945h1.363Z"/>
        </svg></span> Our Team</a>
          </li>
          <li>
            <?php  
            $select_category = "SELECT * FROM category ";
            $result = mysqli_query($connection,$select_category);
            ?>
             <a href="#pageSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle" ><span class="fa fa-cogs"></span> Category </a>
            <ul class="collapse list-unstyled" id="pageSubmenu" >
              <li>
                <?php 
                while($row = mysqli_fetch_assoc($result))
                {
                  ?>
                  <a href="view_category_posts.php?category_id=<?php echo e($row['category_id']) ?>"><?php echo e($row['category_title']) ?></a>
                  <?php
                }

                ?>
              </li>
              <li>
                  <a href="view_category_posts.php">More</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="#contact_us"><span class="fa fa-paper-plane"></span> Contacts</a>
          </li>
              <li>
            <a href="../logout.php"><span>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
  <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
</svg>
            </span> Logout</a>

          </li>

        </ul>
    
      </nav>
      

        <!-- Page Content  -->
      <div id="content" class="p-4 p-md-5">
        <nav class="navbar navbar-expand-lg navbar-light bg-dark ">
          <div class="container-fluid">
            
            <ul class="nav justify-content-center" >
            <button class="btn btn-primary" id="sidebarCollapse" ><i class="fa fa-bars"></i> 
                                          </button> 
            
              <li class="nav-item">
                <a class="nav-link active text-white fw-bold" aria-current="page" href="edit_profile.php">Edit Profile</a>

              </li>
            </ul>   
            <button type="submit" data-bs-toggle="modal" data-bs-target="#staticBackdropLogin" class="btn btn-primary">
            Theme  </button> 
          </div> 
        </nav>
           <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                       <h2>Latest News</h2>
                          <form class="d-flex" role="search">
                    <input class="form-control me-2" id="show_search" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-dark" onclick="search()" type="button">Search</button>
                  </form>
                          <div id="search_posts" class="mt-5"></div>
                         <div id="index_posts">                            
                         </div>                         
                            <?php 
                             $select_post_pagination = "SELECT COUNT(post_id) AS 'Total Posts' FROM post;";
    $result_of_select_post_pagination =  mysqli_query($connection,$select_post_pagination);
    $total_posts = mysqli_fetch_assoc($result_of_select_post_pagination);
    $per_page = 5;
    $total_links = ceil($total_posts['Total Posts']/$per_page);
    $_GET['page'] = isset($_GET['page']) ? max(0, (int)$_GET['page']) : 0;
        $start = $_GET['page'] * $per_page;
    $_SESSION['start'] = $start;
    $_SESSION['post_per_page'] = $per_page;
?>
<nav aria-label="Page navigation example" class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item ">
                                      <?php 
                                      if($_GET['page'] > 0)
                                      {
                                        ?>
                                          <a href="index.php?page=<?php echo e($_GET['page'] - 1); ?>" class="page-link">
                                            Previous
                                          </a>
                                        <?php 
                                      }

                                      ?>                                
                                    </li>

                                      <?php
                                         for($i=1; $i<=$total_links; $i++)
                                          {
                                            if($_GET['page'] == $i-1)
                                            {
                                              ?>
                                                <li class="page-item">
                                              <a href="index.php?page=<?php echo e($i-1);?>" style="color: red;" class="page-link" >
                                                <?php echo $i; ?>
                                                  
                                              </a>
                                              <?php

                                            }else{
                                              ?>
                                              <a href="index.php?page=<?php echo e($i-1);?>" class="page-link"><?php echo $i; ?></a>
                                              <?php
                                            }
                                               ?>
                                                </li>
                                               <?php
                                          }
                                      ?>
                                      
                                    
                                    <li class="page-item">
                                      <?php

                                     if(( 1 + $_GET['page']) != $i-1)
                                          {
                                            ?>

                                            <a class="page-link" href="index.php?page=<?php echo e($_GET['page'] + 1); ?>">
                                              Next
                                            </a>
                                            <?php
                                          }
                                          


                                      ?>
                                 
                                    </li>
                                </ul>
                        </nav>
                            
              </div>
                                  <!-- End Of Main Contetn -->
                          <!-- Start Of Right Side Navbar -->
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">

                          <div id="post_links" class="mt-5"></div>
                                
                          </div>
                      </div>  
                  </div>
            </div>

      <section class="py-5 text-center container">
                  <div class="row py-lg-2">
                    <div class="col-lg-6 col-md-8 mx-auto">
                      <h1 class="fw-light" id="out_team">Our Top Admins</h1>       
                    </div>
                  </div>
                </section> 
                <div class="album py-5 bg-body-tertiary">
                  <div class="container">

                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                      <div class="col">
                        <div class="card shadow-sm">
                          <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                          <div class="card-body">
                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary">Followers</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary">Posts</button>
                              </div>
                              <small class="text-body-secondary">Last Post 9 mins ago:</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <div class="card shadow-sm">
                          <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                          <div class="card-body">
                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                            <div class="d-flex justify-content-between align-items-center">
                              <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary">Followers</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary">Posts</button>
                              </div>
                              <small class="text-body-secondary">Last Post 9 mins</small>
                            </div>
                          </div>
                        </div>
                      </div>                      
              <div class="col">
                <div class="card shadow-sm">
                  <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Thumbnail" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                  <div class="card-body">
                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-secondary">Followers</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary">Posts</button>
                      </div>
                      <small class="text-body-secondary">Last Post: 5 mins</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
  </div> 
    <!-- Start Of About US & Contact Us -->
                    <div class="container">
                      <div class="row">
                          <div class="col-lg-6 col-md-12 col-xs-12 ">
                          <h1 class="text-center" id="about_us">About Us</h1>
                          <p class="text-justify text-capitalize">Welcome to our online blogging application, where you can express yourself, share your thoughts and ideas, and connect with a global community of like-minded individuals. Our platform is designed to be user-friendly and intuitive, allowing you to focus on what matters most: creating and sharing engaging content.

At our blogging application, we believe that everyone has a unique voice and perspective to share. Whether you're a seasoned writer or just starting out, our platform provides you with the tools you need to create compelling blog posts, share them with your audience, and receive feedback from your peers. 
Join us today and become a part of our vibrant community of bloggers. With our easy-to-use platform and supportive network, you can start sharing your ideas and making your mark on the world of online writing.</p>   
                        </div>
                          <div class="col-lg-6 col-md-12 col-xs-12">
                          <h1 class="text-center text-info" id="contact_us">Contact Us</h1>
                              <form>
                                
                                <div class="mb-3">
                                  <label for="message" class="form-label">Message</label>
                                  <textarea class="form-control" id="message" rows="5" placeholder="Enter your message"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                              <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                            </svg> SEND</button>
                              </form>
                          </div>
                      </div>
                    </div>
                  <!-- END Of About US & Contact Us -->
                         <!-- Theme Model -->
    <div class="modal fade" id="staticBackdropLogin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">Apply Here</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              
              <form action="apply_theme.php" method="POST" class="row g-3 needs-validation" novalidate>
            <div class="col-md-12 position-relative">
              <label for="validationTooltipUsername" class="form-label">Font Color</label>
              <div class="input-group has-validation">
                <span class="input-group-text" id="validationTooltipUsernamePrepend">color</span>
                <input type="color" class="form-control" id="validationTooltipUsername" aria-describedby="validationTooltipUsernamePrepend" required>
              </div>
            </div>
            <div class="col-md-12 position-relative">
              <label for="validationTooltipPassword" class="form-label">Background Color</label>
              <div class="input-group has-validation"> Background
                <input type="color" class="form-control" id="validationTooltipPassword" aria-describedby="validationTooltipUsernamePrepend" required>
                
              </div>
            </div>
            <div class="col-12">
                          </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button class="btn btn-primary" type="submit">Apply</button>
            </div>
            </form>
          </div>
        </div>
      </div>
                       <!-- Start OF Footer -->
                          <!-- Font Icons -->
                         <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                        <symbol id="bootstrap" viewBox="0 0 118 94">
                          <title>Bootstrap</title>
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M24.509 0c-6.733 0-11.715 5.893-11.492 12.284.214 6.14-.064 14.092-2.066 20.577C8.943 39.365 5.547 43.485 0 44.014v5.972c5.547.529 8.943 4.649 10.951 11.153 2.002 6.485 2.28 14.437 2.066 20.577C12.794 88.106 17.776 94 24.51 94H93.5c6.733 0 11.714-5.893 11.491-12.284-.214-6.14.064-14.092 2.066-20.577 2.009-6.504 5.396-10.624 10.943-11.153v-5.972c-5.547-.529-8.934-4.649-10.943-11.153-2.002-6.484-2.28-14.437-2.066-20.577C105.214 5.894 100.233 0 93.5 0H24.508zM80 57.863C80 66.663 73.436 72 62.543 72H44a2 2 0 01-2-2V24a2 2 0 012-2h18.437c9.083 0 15.044 4.92 15.044 12.474 0 5.302-4.01 10.049-9.119 10.88v.277C75.317 46.394 80 51.21 80 57.863zM60.521 28.34H49.948v14.934h8.905c6.884 0 10.68-2.772 10.68-7.727 0-4.643-3.264-7.207-9.012-7.207zM49.948 49.2v16.458H60.91c7.167 0 10.964-2.876 10.964-8.281 0-5.406-3.903-8.178-11.425-8.178H49.948z"></path>
                        </symbol>
                        <symbol id="facebook" viewBox="0 0 16 16">
                          <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                        </symbol>
                        <symbol id="instagram" viewBox="0 0 16 16">
                            <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                        </symbol>
                        <symbol id="twitter" viewBox="0 0 16 16">
                          <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"/>
                        </symbol>
                      </svg>
                          <!-- End Of Font Icons -->
                                          <div class="b-example-divider"></div>
          <div class="container-fluid">
            <div class="row">
            <footer class="">
              <div class="col-lg-12 col-sm-12 col-xs-12 py-3 my-4 border-top">  
              <ul class="nav justify-content-center pb-3 mb-3">
                <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Home</a></li>
                <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Features</a></li>
                <li class="nav-item"><a href="#contact_us" class="nav-link px-2 text-body-secondary">Contact Us</a></li>
                <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li>
                <li class="nav-item"><a href="#about_us" class="nav-link px-2 text-body-secondary">About</a></li>
              </ul>
              </div>
              <div class="col-lg-12 col-sm-12 col-xs-12  d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
                <p>&copy; <?php echo date('Y');?> Online Blogging Application. All rights reserved.</p>
                <ul class="list-unstyled d-flex">
                  <li class="ms-3"><a class="link-body-emphasis" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#twitter"/></svg></a></li>
                  <li class="ms-3"><a class="link-body-emphasis" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#instagram"/></svg></a></li>
                  <li class="ms-3"><a class="link-body-emphasis" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#facebook"/></svg></a></li>
                </ul>
              </div>
            </footer>
            </div>
          </div>
    <script src="../bootstrap/js/bootstrap.bundle.js"></script>
    <script src="../bootstrap/js/index.js"></script>
    <script src="../bootstrap/js/jquery.min.js"></script>
    <script src="../bootstrap/js/popper.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../bootstrap/js/main.js"></script>
  </body>
</html>