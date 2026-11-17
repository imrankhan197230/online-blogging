<?php
require_once("../require/auth.php");
require_login(ROLE_ADMIN);
require_once("../require/connection.php");
date_default_timezone_set("Asia/Karachi");
$users = $_SESSION['user_info'];
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Add User</title>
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
    <link rel="stylesheet" href="../bootstrap/css/style1.css">
    <link rel="stylesheet" href="mycss.css">
    <link rel="stylesheet" href="../bootstrap/css/navbar.css">
    
  </head>
  <body>

    
    <div class="wrapper d-flex align-items-stretch">  
    <nav id="sidebar" class="active bg-dark" style=" white-space: nowrap; /* Prevent text from wrapping */
         overflow: hidden; /* Hide overflowing text */">
        <h1><a href="index.html" class="logo text-center"><img src="../Images/<?php echo e($users['user_image']) ?>" width="50px" height="50px" class="img-fluid rounded-circle" alt=""></a></h1>
        <ul class="list-unstyled components mb-5">
          <li class="active">
            <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">
            <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
          </svg></span> User </a>
            <ul class="collapse list-unstyled" id="homeSubmenu">
              <li>
                  <a href="admin_users.php">Add Users</a>
              </li>
              <li>
                  <a href="all_users.php">All Users</a>
              </li> 
              <li>
                  <a href="online_users.php">Online Users</a>
              </li>
              <li>
                  <a href="offline_users.php">Offline Users</a>
              </li>              
            </ul>
          </li>
            <li class="active">
            <a href="#manage_user" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">
            <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
          </svg></span> Manage User </a>
             <ul class="collapse list-unstyled" id="manage_user">

               <li>
                  <a href="pending_request.php">Pending Users</a>
              </li> 
              <li>
                  <a href="approved_requests.php">Approved Users </a>
              </li>
               <li>
                  <a href="rejected_requests.php">Rejected Users</a>
              </li> 
                          
            </ul>
          </li>
       
          <li>
             <a href="#category" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bookmark" viewBox="0 0 16 16">
              <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1H4z"/>
            </svg></span> Category </a>
            <ul class="collapse list-unstyled" id="category">

              <li>
                  <a href="Posts/add_category.php">Create Category</a>
              </li>
              <li>
                  <a href="Posts/manage_category.php">Manage Category</a>
              </li>             
            </ul>
          </li>
           <li>
             <a href="#myblog" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bookmark" viewBox="0 0 16 16">
              <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1H4z"/>
            </svg></span> Blog </a>
            <ul class="collapse list-unstyled" id="myblog">
               <li>
                  <a href="Posts/my_blogs.php">My Blog</a>
              </li>             
              <li>
                  <a href="Posts/create_page.php">Create Blog</a>
              </li>
              <li>
                  <a href="Posts/manage_blog.php">Manage Blog</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="Posts/posts.php"><span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-post" viewBox="0 0 16 16">
            <path d="M4 3.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-8z"/>
            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
          </svg></span> Posts</a>
          </li>
            <li>
            <a href="edit_profile.php"><span>
             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-square" viewBox="0 0 16 16">
              <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
              <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1v-1c0-1-1-4-6-4s-6 3-6 4v1a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12z"/>
            </svg>
            </span> Edit Profile</a>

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
                <li class="nav-item">
                <a class="nav-link fw-bold active text-white" aria-current="page" href="#">Home</a>

                </li>
                <li class="nav-item">
                  <a class="nav-link active text-white fw-bold" aria-current="page" href="admin_panel.php">Admin Panel</a>

                </li>
              </ul>    
              <button type="button" id="sidebarCollapse" class="btn btn-primary">
                <i class="fa fa-bars"></i>   
            </div> 
          </nav>
                <?php $select_role = "SELECT * FROM `role`" ;
                    $result = mysqli_query($connection,$select_role);              
              ?>
                <div class="b-example-divider text-white mt-2" style="background: #0286bd repeat-x bottom left; padding: 10px 0;" >
                <h4 class="text-center">ADD USERS</h4>  
                 </div>         
                 <form action="edit_profile_process.php" method="POST" enctype="multipart/form-data">
                  <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Register Form</h5>
                  <h5 class="fw-bold mb-3 pb-3" style="letter-spacing: 1px; color:red;">* Fields are required</h5>
                  <?php if(isset($_REQUEST['msg'])) 
                  {?>
                      <div class="card">
                      <div class="card-body fw-bolder text-danger text-center">
                      <?php  echo e($_REQUEST['msg']); ?>
                      </div>
                      </div>
                      <br>
                      <?php
                    
                    }
                    ?>  
                    <div class="mb-3">
                        <label for="name" class="form-label"><span>First Name *</span></label>
                        <input type="text" class="form-control" id="first_name" name="first_name">
                        <span id="error_message_first_name"></span>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Last Name *</label>
                        <input type="text" class="form-control" id="last_name" name="last_name">
                        <span id="error_message_last_name"></span>

                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address *</label>
                        <input type="email" class="form-control" id="email" name="email">
                        <span id="error_message_email"></span>

                    </div>
                    <div class="mb-3">
                        <label for="confirm_email" class="form-label">Confirm Email address * </label>
                        <input type="confirm_email" class="form-control" id="confirm_email" name="confirm_email">
                        <span id="error_message_confirm_email"></span>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password *</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <span id="msg_password"></span>

                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        <span id="error_message_confirm_password"></span>

                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender *</label>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                      <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                      <label class="form-check-label" for="female">Female</label>
                      <span id="error_message_gender"></span>

                    </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address *</label>
                        <input type="text" class="form-control" id="address" name="address">
                        <span id="error_message_address"></span>
                    </div>
                     <div class="mb-3">
                        <label for="role" class="form-label me-4">Role *</label>
                        <select name="role" id="role" required>
                          <option value="">...SELECT ROLE...</option>
                         <?php 
                         while($row = mysqli_fetch_assoc($result))
                         {
                          ?>
                          <option value="<?php echo e($row['role_id']) ?>">
                          <?php echo e($row['role_type']) ?>                          
                          </option>
                          <?php
                         }                         
                         ?>
                        </select>
                        <span id="error_message_address"></span>
                    </div>
                    <div class="mb-3">
                        <label for="dateOfBirth" class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                        <span id="error_message_date_of_birth"></span>

                    </div>
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Profile Image * </label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image">
                        <span id="error_message_profile_image"></span>

                    </div>
                    <div class="form-check d-flex justify-content mb-3">
                  <input class="form-check-input me-2" type="checkbox"  name="policy" id="policy" />
                  <label class="form-check-label" for="form2Example3g">
                   Policy *
                  </label>
                  <span id="error_message_policy"></span>

                </div>
                    <div class="mb-3">
                        <button type="submit" id="register" name="register" value="register" onclick= "return form_validation()"  class="btn btn-primary w-100">Register</button>
                    </div>
                </form>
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
    <script src="../bootstrap/js/jquery.min.js"></script>
    <script src="../bootstrap/js/popper.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../bootstrap/js/main.js"></script>
  </body>
</html>