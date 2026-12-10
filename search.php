<?php
session_start();
$id = $_SESSION['id'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Search the Feane menu" />
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  <title>Search | Feane</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/all.min.css" rel="stylesheet" />

  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="Feane restaurant">
    </div>

    <?php include "./layout/header.php" ?>

    <main class="shop_page">
      <div class="container">
        <div class="search_heading">
          <h1>Search Our Menu</h1>
          <p>Find your favorite meal</p>
        </div>

        <form id="searchForm" class="search_box" role="search">
          <i class="fa fa-search"></i>
          <input id="searchInput" type="search" placeholder="Search pizza, burger, pasta..."
            aria-label="Search menu" autocomplete="off">
          <button type="submit">Search</button>
        </form>

        <div id="searchResults" class="search_results"></div>
      </div>
    </main>
  </div>

  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/all.min.js">
  </script>
  <script src="js/common.js"></script>
  <script src="js/search.js"></script>
</body>

</html>