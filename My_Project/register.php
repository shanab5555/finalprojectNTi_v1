<?php
session_start();
$errors = $_SESSION['Error'] ?? [];
unset($_SESSION["Error"]);

if (isset($_SESSION['id'])) {
  header("Location:index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Create a Feane account" />
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  <title>Create Account | Feane</title>

  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/editor.css">
</head>

<body class="sub_page login_page">
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="Feane restaurant">
    </div>

    <?php include "./layout/header.php" ?>


    <main class="login_section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-6 col-md-9">
            <div class="login_card register_card">
              <div class="login_heading">
                <span class="login_icon"><i class="fa fa-user-plus" aria-hidden="true"></i></span>
                <h1>Create Account</h1>
                <p>Join Feane to order food and reserve your table</p>
              </div>

              <form id="registerForm" action="backendRegister.php" method="POST">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="firstName">First Name</label>
                      <div class="login_input">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <input type="text" id="firstName" name="firstname" placeholder="First name">
                      </div>
                      <?php echo $errors["firstname"] ?? '' ?>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="lastName">Last Name</label>
                      <div class="login_input">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <input type="text" id="lastName" name="lastname" placeholder="Last name"
                          autocomplete="family-name">

                      </div>
                      <?php echo $errors["lastname"] ?? '' ?>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label for="email">Email Address</label>
                  <div class="login_input">
                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" placeholder="name@example.com"
                      autocomplete="email">

                  </div>
                  <?php echo $errors["emailError"] ?? '' ?>
                </div>

                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <div class="login_input">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <input type="tel" id="phone" name="phone" placeholder="+1 123 456 7890"
                      autocomplete="tel" pattern="[0-9+ ()-]{7,20}">


                  </div>
                  <?php echo $errors["phone"] ?? '' ?>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="password">Password</label>
                      <div class="login_input">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <input type="password" id="password" name="password"
                          placeholder="At least 6 characters" autocomplete="new-password"
                          minlength="6">

                        <button type="button" class="password_toggle register_password_toggle"
                          aria-label="Show password" data-target="password">
                        </button>
                      </div>
                      <?php echo $errors["pass"] ?? '' ?>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="confirmPassword">Confirm Password</label>
                      <div class="login_input">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                        <input type="password" id="confirmPassword" name="confirmPassword"
                          placeholder="Repeat password" autocomplete="new-password" minlength="6">

                        <button type="button" class="password_toggle register_password_toggle"
                          aria-label="Show password" data-target="confirmPassword">
                        </button>
                      </div>
                      <?php echo $errors["pass2"] ?? '' ?>
                    </div>
                  </div>
                </div>

                <label class="remember_me register_terms">
                  <input type="checkbox" id="terms" name="terms" value="1">

                  <span>I agree to the Terms and Privacy Policy</span>
                  <?php echo $errors["terms"] ?? '' ?>
                </label>

                <button type="submit" name="register" class="login_submit">Create Account</button>
                <p id="registerMessage" class="login_message"></p>
              </form>

              <p class="signup_text">Already have an account? <a href="login.php">Sign In</a></p>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/common.js"></script>
</body>

</html>