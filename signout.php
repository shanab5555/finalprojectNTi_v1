<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Sign out of Feane" />
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  <title>Sign Out | Feane</title>

  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/all.min.css" rel="stylesheet" />

  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page login_page">
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="Feane restaurant">
    </div>

    <main class="login_section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-5 col-md-8">
            <div class="login_card signout_card">
              <div class="login_heading">
                <span class="login_icon signout_icon">
                  <i class="fa fa-sign-out" aria-hidden="true"></i>
                </span>
                <h1>Sign Out</h1>
                <p>Are you sure you want to sign out of your account?</p>
              </div>

              <form action="logout.php" method="post">
                <div class="signout_actions">
                  <button type="submit" id="signOutButton" class="login_submit">Yes, Sign Out</button>
                  <a href="index.php" class="signout_cancel">Cancel</a>
                </div>
              </form>
              <p id="signoutMessage" class="login_message" aria-live="polite"></p>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/all.min.js">
  </script> 
  <script src="js/common.js"></script>
  <script src="js/signout.js"></script>
</body>

</html>