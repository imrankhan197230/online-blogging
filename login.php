<?php require_once("require/helpers.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Page</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<section class="vh-100" style="background-color: wheat">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col col-xl-10">
        <div class="card" style="border-radius: 1rem;">
          <div class="row g-0">
            <div class="col-md-6 col-lg-5 d-none d-md-block" style="border-radius: 1rem 0 0 1rem; background: linear-gradient(135deg, #3e64ff 0%, #6f42c1 100%);">
            </div>
            <div class="col-md-6 col-lg-7 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

                <form action="login_process.php" method="POST">

                  <div class="d-flex align-items-center mb-3 pb-1">
                    <i class="fas fa-cubes fa-2x me-3" style="color: #ff6219;"></i>
                    <span class="h1 mb-0 fw-bold" style="color: #6f2c78;">Online Blogging Application</span>
                  </div>

                  <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign into your account</h5>
                  <?php if(isset($_GET['msg']) && !is_array($_GET['msg'])) { ?>
                  <div class="alert alert-info text-center fw-bold"><?php echo e($_GET['msg']); ?></div>
                  <?php } ?>

                  <div class="form-outline mb-4">
                    <input type="email"name="email" id="form2Example17" class="form-control form-control-lg" />
                    <label class="form-label" for="form2Example17">Email address</label>
                  </div>

                  <div class="form-outline mb-4">
                    <input type="password" name="password" id="form2Example27" class="form-control form-control-lg" />
                    <label class="form-label"  for="form2Example27">Password</label>
                  </div>
                  <div class="form-check d-flex justify-content mb-4">
                  <input class="form-check-input me-2" type="checkbox"  name="remember_me" id="form2Example3cg" />
                  <label class="form-check-label" for="form2Example3g">
                    Remember Me
                  </label>
                </div>

                  <div class="pt-1 mb-4">
                    <button class="btn btn-dark btn-lg btn-block" type="submit" name="submit" value="login">Login</button>
                  </div>

                  <a class="small text-muted" href="forget_password.php">Forgot password?</a>
                  <p class="mb-5 pb-lg-2" style="color: #393f81;">Don't have an account? <a href="registration.php"
                      style="color: #393f81;">Register here</a></p>
                  <a href="#!" class="small text-muted">Terms of use.</a>
                  <a href="#!" class="small text-muted">Privacy policy</a>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>