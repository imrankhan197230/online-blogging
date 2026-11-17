<?php
require_once("../require/auth.php");
require_login(ROLE_ADMIN);
require_once("../require/connection.php");
$users = $_SESSION['user_info'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Models</title>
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
	<div class="modal fade" id="insert_setting" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
      <span class="input-group-text" id="validationTooltipUsernamePrepend">Color</span>
      <input type="color" class="form-control" id="validationTooltipUsername" aria-describedby="validationTooltipUsernamePrepend" required>
    </div>
  </div>
  <div class="col-md-12 position-relative">
    <label for="validationTooltipPassword" class="form-label">Background Color</label>
    <div class="input-group has-validation">
      <input type="color" class="form-control" id="validationTooltipPassword" aria-describedby="validationTooltipUsernamePrepend" required>
    </div>
  </div>
  <div class="col-md-12 position-relative">
    <label for="validationTooltipFontFamily" class="form-label">Font Family</label>
    <div class="input-group has-validation">
      <select class="form-select" name="font_family" id="font_family">
        <option value="">Choose a font family</option>
        <option value="Arial">Arial</option>

                                       <option value="Arial Black">Arial Black</option>
                                       <option value="Georgia">Georgia</option>
                                       <option value="cursive">cursive</option>
                                       <option value="fantasy">fantasy</option>
                                       <option value="serif">serif</option>
                                       <option value="Impact">Impact</option>
                                       <option value="Lucida Console">Lucida Console</option>
        <option value="Times New Roman">Times New Roman</option>
        <option value="Verdana">Verdana</option>
        <option value="Courier New">Courier New</option>
        <option value="Helvetica">Helvetica</option>
        <option value="Trebuchet MS">Trebuchet MS</option>
        <option value="Roboto">Roboto</option>
        <!-- Add more font family options here -->
      </select>
    </div>
  </div>
  <div class="col-md-12 position-relative">
    <label for="validationTooltipFontStyle" class="form-label">Font Style</label>
    <div class="input-group has-validation">
      <select class="form-select" name="font_style" id="font_style">
        <option value="">Choose a font style</option>
        <option value="normal">Normal</option>
        <option value="italic">Italic</option>
        <option value="oblique">Oblique</option>
      </select>
    </div>
  </div>
  <div class="col-md-12 position-relative">
    <label for="validationTooltipFontSize" class="form-label">Font Size</label>
    <div class="input-group has-validation">
      <select class="form-select"name="title_size" id="title_size" required>
        <option value="">..Select..</option>
             <option value="x-small">X Small</option>
                                        <option value="small">Small</option>
                                        <option value="smaller">Smaller</option>
                                        <option value="medium">Medium</option>
                                        <option value="large">Large</option>
                                        <option value="larger">Larger</option>
                                        <option value="x-large">X Large</option>
      </select>
    </div>
  </div>
  <div class="col-md-12 position-relative">
    <label for="validationTooltipFontWeight" class="form-label">Font Weight</label>
    <div class="input-group has-validation">
      <select class="form-select"  name="title_weight" id="title_weight" required>
        <option value="">Choose a font weight</option>
        <option value="normal">Normal</option>
        <option value="bold">Bold</option>
        <option value="bolder">Bolder</option>
        <option value="lighter">Lighter</option>
        <!-- Add more font weight options here -->
      </select>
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
                           <div class="modal fade" id="update_setting" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Apply Here</h1>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">                                  
                                  <form action="apply_theme.php" method="POST" class="row g-3 needs-validation" novalidate>
                                    
                                <div class="col-md-12 position-relative">
                                  <label for="validationTooltipUsername" class="form-label">Title Color</label>
                                  <div class="input-group has-validation">
                                    <span class="input-group-text" id="validationTooltipUsernamePrepend"></span>
                                    <input type="color" class="form-control" id="validationTooltipUsername" name="title_color"
                                     aria-describedby="validationTooltipUsernamePrepend" required>
                                  </div>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <label for="validationTooltipPassword" class="form-label">Background Color</label>
                                  <div class="input-group has-validation">
                                    <span class="input-group-text" id="validationTooltipUsernamePrepend"></span>
                                    <input type="color" class="form-control" name="background_color" id="validationTooltipPassword" aria-describedby="validationTooltipUsernamePrepend" required>
                                    
                                  </div>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Title Weight</th>
                                    <td>
                                      <select name="title_weight" id="title_weight">
                                        <option value="">..Select..</option>
                                        <option value="light">Light</option>
                                        <option value="normal">Normal</option>
                                        <option value="bold">Bold</option>
                                        <option value="bolder">Bolder</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Title Size</th>
                                    <td>
                                      <select name="title_size" id="title_size">
                                        <option value="">..Select..</option>
                                        <option value="x-small">X Small</option>
                                        <option value="small">Small</option>
                                        <option value="smaller">Smaller</option>
                                        <option value="medium">Medium</option>
                                        <option value="large">Large</option>
                                        <option value="larger">Larger</option>
                                        <option value="x-large">X Large</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Font Style</th>
                                    <td>
                                      <select name="font_style" id="font_style">
                                        <option value="">..Select..</option>
                                       <option value="normal">Normal</option>
                                       <option value="italic">Italic</option>
                                       <option value="oblique">Oblique</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Font Family</th>
                                    <td>
                                      <select name="font_family" id="font_family">
                                        <option value="">..Select..</option>
                                       <option value="Arial">Arial</option>
                                       <option value="Arial Black">Arial Black</option>
                                       <option value="Georgia">Georgia</option>
                                       <option value="cursive">cursive</option>
                                       <option value="fantasy">fantasy</option>
                                       <option value="serif">serif</option>
                                       <option value="Impact">Impact</option>
                                       <option value="Lucida Console">Lucida Console</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                  <button class="btn btn-primary" name="update_setting" type="submit">Apply</button>
                                </div>
                              
                                </form>
                              </div>
                            </div>
                          </div>
                          
                            <?php
                            
                        $result = db_query($connection, "SELECT * FROM setting WHERE user_id = ?", "i", [$users['user_id']]);
                        if($result && $result->num_rows>0)
                        {
                          $row = mysqli_fetch_assoc($result);
                          $_SESSION['setting_id'] = $row['setting_id'];
                          $apply_theme = load_theme($row['setting_value']);
                          $title_color      = $apply_theme['title_color'];
                          $background_color = $apply_theme['background_color'];
                          $title_weight     = $apply_theme['title_weight'];
                          $title_size       = $apply_theme['title_size'];
                          $font_style       = $apply_theme['font_style'];
                          $font_family      = $apply_theme['font_family'];
                         ?>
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
                                  <label for="validationTooltipUsername" class="form-label">Title Color</label>
                                  <div class="input-group has-validation">
                                    <span class="input-group-text" id="validationTooltipUsernamePrepend"></span>
                                    <input type="color" class="form-control" id="validationTooltipUsername" name="title_color" value="<?php echo $title_color ?>" 
                                     aria-describedby="validationTooltipUsernamePrepend" required>
                                  </div>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <label for="validationTooltipPassword" class="form-label">Background Color</label>
                                  <div class="input-group has-validation">
                                    <input type="color" class="form-control" name="background_color" id="validationTooltipPassword" value="<?php echo $background_color ?>" 
                                    aria-describedby="validationTooltipUsernamePrepend" required>
                                    
                                  </div>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Title Weight</th>
                                    <td>
                                      <select name="title_weight" id="title_weight">
                                        <option value="<?php echo $title_weight ?>"><?php echo $title_weight ?></option>
                                        <option value="">..Select..</option>
                                        <option value="light">Light</option>
                                        <option value="normal">Normal</option>
                                        <option value="bold">Bold</option>
                                        <option value="bolder">Bolder</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Title Size</th>
                                    <td>
                                      <select name="title_size" id="title_size">
                                        <option value="<?php echo $title_size?>"><?php echo $title_size ?></option>
                                        <option value="">..Select..</option>
                                        <option value="x-small">X Small</option>
                                        <option value="small">Small</option>
                                        <option value="smaller">Smaller</option>
                                        <option value="medium">Medium</option>
                                        <option value="large">Large</option>
                                        <option value="larger">Larger</option>
                                        <option value="x-large">X Large</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Font Style</th>
                                    <td>
                                      <select name="font_style" id="font_style">
                                        <option value="<?php echo $font_style ?>"><?php echo $font_style ?></option>
                                        <option value="">..Select..</option>
                                       <option value="normal">Normal</option>
                                       <option value="italic">Italic</option>
                                       <option value="oblique">Oblique</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                <div class="col-md-12 position-relative">
                                  <tr>
                                    <th>Font Family</th>
                                    <td>
                                      <select name="font_family" id="font_family">
                                        <option value="<?php echo $font_family ?>"><?php echo $font_family ?></option>
                                        <option value="">..Select..</option>
                                       <option value="Arial">Arial</option>
                                       <option value="Arial Black">Arial Black</option>
                                       <option value="Georgia">Georgia</option>
                                       <option value="cursive">cursive</option>
                                       <option value="fantasy">fantasy</option>
                                       <option value="serif">serif</option>
                                       <option value="Impact">Impact</option>
                                       <option value="Lucida Console">Lucida Console</option>
                                      </select>
                                    </td>
                                  </tr>
                                </div>
                                </div>

                                <div class="modal-footer">
                                  <button class="btn btn-secondary" type="submit" name="reset_setting">Reset</button>
                                  <button class="btn btn-primary" name="change_theme" type="submit">Apply</button>
                                </div>
                                </form>
                              </div>
                            </div>
                          </div>
                          <?php
                        }
                        ?>
                            <script src="../bootstrap/js/bootstrap.bundle.js"></script>
    <script src="../bootstrap/js/index.js"></script>
    <script src="../bootstrap/js/jquery.min.js"></script>
    <script src="../bootstrap/js/popper.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../bootstrap/js/main.js"></script>
</body>
</html>