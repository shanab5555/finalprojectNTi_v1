<?php
session_start();
$id = $_SESSION['id'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Your Feane shopping cart" />
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  <title>Cart | Feane</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/all.min.css" rel="stylesheet" />

  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">
  <div class="hero_area">
    <div class="bg-box"><img src="images/hero-bg.jpg" alt="Feane restaurant"></div>
    <?php include "./layout/header.php" ?>
    <main class="shop_page">
      <div class="container">
        <div class="shop_heading">
          <h1>Your Cart</h1>
          <p id="cartItemCount">0 items</p>
        </div>
        <div class="row">
          <div class="col-lg-8">
            <div class="cart_items" id="cartItems"></div>
          </div>
          <div class="col-lg-4">
            <div class="cart_summary">
              <h2>Order Summary</h2>
              <div class="summary_row"><span>Subtotal</span><strong id="cartSubtotal">$0.00</strong></div>
              <div class="summary_row"><span>Delivery</span><strong id="cartDelivery">Free</strong></div>
              <div class="summary_total"><span>Total</span><strong id="cartTotal">$0.00</strong></div>
              <button type="button" class="login_submit checkout_link" id="checkoutButton" disabled>Checkout</button>
              <a href="menu.php" class="login_submit checkout_link">Continue Shopping</a>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
    <script src="js/all.min.js">
  </script>
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/common.js"></script>
  <script src="js/cart.js"></script>
</body>

</html>