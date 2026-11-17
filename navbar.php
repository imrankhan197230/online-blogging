<?php require_once("require/connection.php")?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
      <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
  <style>
    
    .navbar-brand {
  font-weight: bold;
  font-size: 20px;
  margin-bottom: 20px;
}

.dropdown .dropdown-menu {
    display: none;
  }
  .dropdown:hover > .dropdown-menu,
  .dropend:hover > .dropdown-menu {
    display: block;
    margin-top: 0.125em;
    margin-left: 0.125em;
  }
  @media screen and (min-width: 769px) {
    .dropend:hover > .dropdown-menu {
    
      top: 0;
      left: 100%;
    }
    .dropend .dropdown-toggle {
      margin-left: 0.5em;
    }
  }
  
.navbar {
  top: 0;
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -ms-flex-wrap: wrap;
  flex-wrap: wrap;
  -webkit-box-align: center;
  -ms-flex-align: center;
  align-items: center;
  -webkit-box-pack: justify;
  -ms-flex-pack: justify;
  justify-content: space-between;
  padding: 0.5rem 1rem; }
  .navbar > .container,
  .navbar > .container-fluid {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: justify;
    -ms-flex-pack: justify;
    justify-content: space-between; }

    
    .navbar-light .navbar-nav .nav-link {
      color: white;
      font-family: 'Open Sans', sans-serif;
    }

    .navbar-light .navbar-nav .nav-link:hover,
    .navbar-light .navbar-nav .dropdown-item:hover {
      color: #ffd700;
    }

    .navbar-light .navbar-nav .dropdown-item {
      color: white;
    }

    .dropdown-menu {
      background-color: #3e64ff;
    }

    .dropdown-divider {
      background-color: white;
    }

    /* Default navbar color */
    .navbar-light {
      background-color: #3e64ff;
      
    }

    /* Navbar color for screens with a maximum width of 767px */
    @media (max-width: 767px) {
      .navbar-light {
        background-color: #ff3e6d;
      background-color: #3e64ff;

      }

      .navbar-light .navbar-nav .nav-link {
        background-color: #3e64ff;
        color: white;

        
      }
 
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-expand-md navbar-light sticky-top" style="background-color: #3e64ff; color:white; border-radius:10px">
  <div class="container-fluid" style="height:50px">
    <div class="d-flex align-items-center">
      <a class="navbar-brand" style="color:white" href="#">Blogging</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="blogs.php">Blog</a>
        </li>
        <?php  
            $select_category = "SELECT * FROM category ";
            $result = mysqli_query($connection,$select_category);
            ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Category
          </a>
          <ul class="dropdown-menu">
            <li>
                 <?php 
                    while($row = mysqli_fetch_assoc($result)) 
                      {
                        ?>
                          <a class="dropdown-item" href="view_category_posts.php?category_id=<?php echo e($row['category_id']) ?>">
                          <?php echo e($row['category_title']) ?>
                          </a>
                        <?php
                      }
                 ?> 
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
            <a class="dropdown-item" href="view_category_posts.php">More</a>
            </li>           
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#about_us">About US</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#contact_us">Contact US</a>
        </li>
      </ul>
    </div>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a href="login.php" class="btn btn-primary" type="button">Login</a>
        <a href="registration.php" class="btn btn-primary" type="button">Register</a>
      </li>
    </ul>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
    
  </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
      <div id="slider"></div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
      
    </div>
  </div>
</div>





<script src="bootstrap/js/bootstrap.bundle.js"></script>
<script src="bootstrap/js/index.js"></script>

</body>
</html>