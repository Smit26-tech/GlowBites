<?php
@include 'config.php'; // or write your connection code
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GlowBites Admin</title>

  <!-- Link your external CSS -->
  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/adminpage.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<header class="header">
  <div class="container">
    <div class="flex-between">
      <!-- Logo -->
      <a href="../index.php" class="logo">GlowBites food delivery</a>

      <!-- Navigation -->
      <nav id="mynav">
        <ul id="navul">
          <li id="navli"> <a href="../Home.html">Home</a></li>
          <li id="navli"> <a href="admin.php">Add Products</a></li>
          <li id="navli"><a href="products.php">View Products</a></li>
          <?php
          $query = "SELECT * FROM `cart`";
          $select_rows = mysqli_query($conn, $query) or die('Query failed: ' . mysqli_error($conn));
          $row_count = mysqli_num_rows($select_rows);
          ?>
          <li id="navli"><a href="cart.php">Cart <span><?php echo $row_count;?></span></a></li>
        </ul>
        <div id="menu-btn" class="fas fa-bars"></div>
      </nav>
    </div>
  </div>
</header>