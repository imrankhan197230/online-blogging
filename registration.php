<?php require_once("require/helpers.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration Form</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<section class="vh-100">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col col-xl-10">
        <div class="card" style="border-radius: 1rem;">
          <div class="row g-0">
            <div class="col-md-6 col-lg-5 d-none d-md-block" style="border-radius: 1rem 0 0 1rem; background: linear-gradient(135deg, #3e64ff 0%, #6f42c1 100%);">
            </div>
            <div class="col-md-6 col-lg-7 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

                <form action="registration_process.php" method="POST" enctype="multipart/form-data">
                    
                  <div class="d-flex align-items-center mb-3 pb-1">
                    <i class="fas fa-cubes fa-2x me-3" style="color: #ff6219;"></i>
                    <span class="h1 mb-0 fw-bold" style="color: #6f2c78;">Online Blogging Application</span>
                  </div>

                  <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Register Form</h5>
                  <h5 class="fw-bold mb-3 pb-3" style="letter-spacing: 1px; color:red;">* Fields are required</h5>
                  <?php if(isset($_REQUEST['msg'])) 
                  {?>
                      <div class="card">
                      <div class="card-body fw-bolder text-danger text-center">
                      <?php  echo e(input('msg')); ?>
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
                        <button type="submit" id="register" name="submit" value="register" onclick= "return form_validation()"  class="btn btn-primary w-100">Register</button>
                    </div>
                  <p class="mb-5 pb-lg-2" style="color: #393f81;">If you already have a account <a href="login.php"
                      style="color: #393f81;">login here</a></p>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="bootstrap/js/form_validation.js"></script>
</body>
</html>