<?php
session_start();
$errors = $_SESSION['ErrorLogin'] ?? [];
unset($_SESSION["ErrorLogin"]);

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
  <meta name="description" content="Sign in to Feane" />
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  <title>Sign In | Feane</title>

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

    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.php">
            <span>Feane</span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
              <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
              <li class="nav-item"><a class="nav-link" href="book.php">Book Table</a></li>
            </ul>
            <div class="user_option">
              <a href="login.php" class="user_link" aria-label="Account">
                <i class="fa fa-user" aria-hidden="true"></i>
              </a>
              <a class="order_online" href="menu.php">Order Online</a>
            </div>
          </div>
        </nav>
      </div>
    </header>

    <main class="login_section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-5 col-md-8">
            <div class="login_card">
              <div class="login_heading">
                <span class="login_icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                <div class='edito' style="font-size: 30px;"><?= $_GET["Mess"] ?? "" ?></div>
                <h1>Welcome Back</h1>
                <p>Sign in to continue with your orders and reservations</p>
              </div>

              <form action="backendLogin.php" method="POST" id="loginForm" novalidate>
                <div class="form-group">
                  <label for="email">Email Address</label>
                  <div class="login_input">
                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" placeholder="name@example.com" autocomplete="email" required>

                  </div>
                  <?= $errors["emailLogin"] ?? '' ?>
                </div>

                <div class="form-group">
                  <div class="login_label_row">
                    <label for="password">Password</label>
                    <a href="forgot-password.php">Forgot Password?</a>
                  </div>
                  <div class="login_input">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" minlength="6" required>
                  </div>
                  <?= $errors["passLogin"] ?? '' ?>
                </div>

                <button type="submit" name="loginbtn" class="login_submit">Sign In</button>
                <p id="loginMessage" class="login_message" aria-live="polite"></p>
              </form>

              <p class="signup_text">Don't have an account? <a href="register.php">Create Account</a></p>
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