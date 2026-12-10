<?php
require_once __DIR__ . "/models/information.php";
session_start();
if (isset($_SESSION['id'])){
  $result = users($_SESSION['id'])['data'];
}else{

header("location:index.php");

};

$errorpass = $_SESSION['PasswordErrors'] ?? [];
$errors = $_SESSION['Errors'] ?? [];
$passSucess = $_SESSION['PasswordSuccess'] ?? [];
unset($_SESSION['Errors']);
unset($_SESSION['PasswordErrors']);
unset($_SESSION['PasswordSuccess']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Manage your Feane profile, orders, reservations, and account preferences." />
  <link rel="shortcut icon" href="images/favicon.png" type="image/png" />
  <title>My Profile | Feane</title>
  <link rel="stylesheet" href="css/bootstrap.css" />
  <link rel="stylesheet" href="css/font-awesome.min.css" />
  <link href="css/all.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/responsive.css" />
  <link rel="stylesheet" href="css/my-profile.css" />
  <link rel="stylesheet" href="css/editor.css" />

</head>

<body class="sub_page profile_page">

  <?php include "./layout/header.php" ?>

  <main>
    <section class="profile-hero" aria-labelledby="profileName">
      <div class="profile-hero-shade"></div>
      <div class="container profile-hero-content">
        <div class="profile-avatar-wrap">
          <img id="headerAvatar" class="profile-avatar" src="<?= $result->img_profile ?>" alt="Profile of Alex Morgan" />
          <span class="profile-account-label"><i class="fa fa-check-circle" aria-hidden="true"></i> MY ACCOUNT</span>
        </div>
        <div class="profile-hero-copy">
          <p class="profile-eyebrow">WELCOME BACK</p>
          <h1 id="profileName"><?= $result->first_name . " " . $result->last_name ?></h1>
          <p id="profileEmail" class="profile-hero-email"><?= $result->email ?></p>
          <button type="button" class="profile-button profile-button-gold" id="editProfileButton">
            <i class="fa fa-pencil" aria-hidden="true"></i> Edit Profile
          </button>
        </div>
      </div>
    </section>

    <div class="profile-content container">
      <section class="profile-section" aria-labelledby="personalHeading">
        <div class="profile-section-heading">
          <div>
            <p class="profile-eyebrow">YOUR DETAILS</p>
            <h2 id="personalHeading">Personal Information</h2>
          </div>
          <span class="profile-section-icon" aria-hidden="true"><i class="fa-solid fa-pen-to-square"></i></span>
        </div>
        <div class="profile-card">
          <div id="personalDetails" class="personal-details">
            <div class="detail-item"><span>First Name</span><strong id="firstNameDisplay"><?= $result->first_name ?></strong></div>
            <div class="detail-item"><span>Last Name</span><strong id="lastNameDisplay"><?= $result->last_name ?></strong></div>
            <div class="detail-item"><span>Email Address</span><strong id="emailDisplay"><?= $result->email ?></strong></div>
            <div class="detail-item"><span>Phone Number</span><strong id="phoneDisplay"><?= $result->phone1 ?></strong></div>
            <div class="detail-item detail-item-wide"><span>Address</span><strong id="addressDisplay"><?= $result->Address ?></strong></div>
          </div>

          <?= $errors['Errorsss'] ?? "" ?>

          <form id="profileForm" action="backendProfile.php" method="post" class="profile-form" enctype="multipart/form-data" hidden>
            <div class="profile-form-grid">
              <label class="profile-field">First Name
                <input id="firstName" name="firstName" type="text" autocomplete="given-name" maxlength="60"  />
              </label>
              <?= $errors['firstname'] ?? "" ?>
              <label class="profile-field">Last Name
                <input id="lastName" name="lastName" type="text" autocomplete="family-name" maxlength="60"  />
              </label>
              <?= $errors['lastname'] ?? "" ?>
              <label class="profile-field">Email Address
                <input id="email" name="email" type="email" autocomplete="email" maxlength="120"  />
              </label>
              <?= $errors['emailError'] ?? "" ?>
              <label class="profile-field">Phone Number
                <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="30" title="Enter a phone number using digits and common phone symbols."  />
              </label>
              <?= $errors['phone'] ?? "" ?>
              <label class="profile-field profile-field-wide">Address
                <input id="address" name="address" type="text" autocomplete="street-address" maxlength="180"  />
              </label>
              <?= $errors['address'] ?? "" ?>
              <label class="profile-field profile-field-wide">Profile Picture
                <input id="avatarUpload" name="avatar" type="file" accept="image/*"/>
                <span class="profile-field-hint">Choose an image file up to 1 MB. This preview is saved only in this browser.</span>
              </label>
              <?= $errors['img'] ?? "" ?>
            </div>
            <div class="profile-form-actions">
              <button type="submit" name="profile_edit" class="profile-button profile-button-gold"><i class="fa fa-check" aria-hidden="true"></i> Save Changes</button>
              <button type="button" class="profile-button profile-button-light" id="cancelEditButton">Cancel</button>
            </div>
          </form>
          <p class="profile-feedback" id="profileMessage" role="status" aria-live="polite"></p>
        </div>
      </section>

      <section class="profile-section" aria-labelledby="ordersHeading">
        <div class="profile-section-heading">
          <div>
            <p class="profile-eyebrow">A TASTE OF YOUR HISTORY</p>
            <h2 id="ordersHeading">My Orders</h2>
          </div>
          <a class="profile-text-link" href="menu.php">Explore menu <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="orders-list">
          <article class="profile-card order-card">
            <div class="order-main">
              <div class="order-symbol" aria-hidden="true"><i class="fa fa-cutlery"></i></div>
              <div class="order-summary">
                <span class="order-id">Order #FN-2048</span>
                <span class="order-date">October 18, 2025</span>
                <span class="order-items">Classic Burger, French Fries, Lemonade</span>
              </div>
              <div class="order-total"><span>Total</span><strong>$28.50</strong></div>
              <span class="status-badge status-completed"><i class="fa fa-check-circle" aria-hidden="true"></i> Completed</span>
              <button type="button" class="order-details-button" aria-expanded="false" aria-controls="orderDetails2048">View Details</button>
            </div>
            <div class="order-details" id="orderDetails2048" hidden>Order placed October 18, 2025 · 6:42 PM. 3 items · Pickup order.</div>
          </article>
          <article class="profile-card order-card">
            <div class="order-main">
              <div class="order-symbol" aria-hidden="true"><i class="fa fa-cutlery"></i></div>
              <div class="order-summary">
                <span class="order-id">Order #FN-1982</span>
                <span class="order-date">September 29, 2025</span>
                <span class="order-items">Classic Burger, Onion Rings</span>
              </div>
              <div class="order-total"><span>Total</span><strong>$21.00</strong></div>
              <span class="status-badge status-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Pending</span>
              <button type="button" class="order-details-button" aria-expanded="false" aria-controls="orderDetails1982">View Details</button>
            </div>
            <div class="order-details" id="orderDetails1982" hidden>Order placed September 29, 2025 · 7:15 PM. 2 items · Awaiting pickup. Sample order status only.</div>
          </article>
          <article class="profile-card order-card">
            <div class="order-main">
              <div class="order-symbol" aria-hidden="true"><i class="fa fa-cutlery"></i></div>
              <div class="order-summary">
                <span class="order-id">Order #FN-1841</span>
                <span class="order-date">August 12, 2025</span>
                <span class="order-items">Chicken Burger, Chocolate Shake</span>
              </div>
              <div class="order-total"><span>Total</span><strong>$24.75</strong></div>
              <span class="status-badge status-cancelled"><i class="fa fa-times-circle" aria-hidden="true"></i> Cancelled</span>
              <button type="button" class="order-details-button" aria-expanded="false" aria-controls="orderDetails1841">View Details</button>
            </div>
            <div class="order-details" id="orderDetails1841" hidden>Order placed August 12, 2025 · 1:08 PM. 2 items · Cancelled. Sample order history only.</div>
          </article>
        </div>
      </section>

      <section class="profile-section" aria-labelledby="reservationsHeading">
        <div class="profile-section-heading">
          <div>
            <p class="profile-eyebrow">SAVE YOUR SEAT</p>
            <h2 id="reservationsHeading">My Reservations</h2>
          </div>
          <a class="profile-text-link" href="book.php">Book a table <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="reservation-grid">
          <article class="profile-card reservation-card">
            <div class="reservation-card-top"><span class="reservation-icon"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></span><span class="status-badge status-completed"><i class="fa fa-check-circle" aria-hidden="true"></i> Confirmed</span></div>
            <span class="order-id">Reservation #RS-0316</span>
            <h3>Friday, December 11, 2026</h3>
            <p><i class="fa fa-clock-o" aria-hidden="true"></i> 7:30 PM <span class="reservation-divider">·</span> <i class="fa fa-users" aria-hidden="true"></i> 4 guests</p>
          </article>
          <article class="profile-card reservation-card">
            <div class="reservation-card-top"><span class="reservation-icon"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></span><span class="status-badge status-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Pending</span></div>
            <span class="order-id">Reservation #RS-0289</span>
            <h3>Sunday, December 20, 2026</h3>
            <p><i class="fa fa-clock-o" aria-hidden="true"></i> 6:00 PM <span class="reservation-divider">·</span> <i class="fa fa-users" aria-hidden="true"></i> 2 guests</p>
          </article>
        </div>
        <p class="profile-sample-note"><i class="fa fa-info-circle" aria-hidden="true"></i> Orders and reservations shown are realistic sample data for this front-end demo.</p>
      </section>

      <section class="profile-section" aria-labelledby="settingsHeading">
        <div class="profile-section-heading">
          <div>
            <p class="profile-eyebrow">MAKE IT YOURS</p>
            <h2 id="settingsHeading">Account Settings</h2>
          </div>
          <span class="profile-section-icon" aria-hidden="true"><i class="fa fa-sliders"></i></span>
        </div>
        <div class="settings-grid">
          <section class="profile-card settings-card" aria-labelledby="passwordHeading">
            <div class="settings-card-heading"><span class="settings-icon"><i class="fa fa-lock" aria-hidden="true"></i></span>
              <div>
                <h3 id="passwordHeading">Change Password</h3>
                <p>Front-end demo only; no password is changed.</p>
              </div>
            </div>
            <form id="passwordForm" action="backendProfile.php" method="post" class="password-form">
              <label class="profile-field">Current Password<input name="oldPassword" type="password" autocomplete="current-password"/></label>
              <?= $errorpass['oldPassword'] ?? '' ?>
              <label class="profile-field">New Password<input id="newPassword" name="newPassword" type="password" autocomplete="new-password"/></label>
              <?= $errorpass['newPassword'] ?? '' ?>
              <label class="profile-field">Confirm New Password<input id="confirmPassword" name="confirmPassword" type="password" autocomplete="new-password"   /></label>
              <?= $errorpass['confirmPassword'] ?? '' ?>
              <button type="submit" name="Btnpass" class="profile-button profile-button-dark">Update Password</button>
              <?= $passSucess['errorpass']  ?? '' ?>
            </form>
            <p id="passwordMessage" class="profile-feedback" role="status" aria-live="polite"></p>
          </section>
          <section class="profile-card settings-card" aria-labelledby="notificationsHeading">
            <div class="settings-card-heading"><span class="settings-icon"><i class="fa fa-bell-o" aria-hidden="true"></i></span>
              <div>
                <h3 id="notificationsHeading">Notifications</h3>
                <p>Choose the updates you would like to see.</p>
              </div>
            </div>
            <label class="preference-row"><span><strong>Order updates</strong><small>Updates about your order status</small></span><input id="orderNotifications" type="checkbox" checked /><span class="toggle-control" aria-hidden="true"></span></label>
            <label class="preference-row"><span><strong>Offers and news</strong><small>Occasional Feane news and special offers</small></span><input id="offerNotifications" type="checkbox" /><span class="toggle-control" aria-hidden="true"></span></label>
            <p id="preferencesMessage" class="profile-feedback" role="status" aria-live="polite"></p>
          </section>
          <section class="profile-card settings-card account-info-card" aria-labelledby="accountInfoHeading">
            <div class="settings-card-heading"><span class="settings-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>
              <div>
                <h3 id="accountInfoHeading">Account Information</h3>
                <p>Demo account details</p>
              </div>
            </div>
            <div class="account-info-row"><span>Account type</span><strong>Guest demo</strong></div>
            <div class="account-info-row"><span>Member since</span><strong>January 2024</strong></div>
            <div class="account-info-row"><span>Security</span><strong><i class="fa fa-info-circle" aria-hidden="true"></i> No authentication enabled</strong></div>
          </section>
        </div>
      </section>
    </div>
  </main>

  <?php include "./layout/footer.php" ?>

  <script src="js/common.js"></script>
  <script src="js/all.min.js">
  </script>
  <script src="js/profile.js"></script>
</body>

</html>