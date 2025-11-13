<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Page</title>
     <link rel="stylesheet" href="../css/adminpage.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<?php 
@include 'config.php'; // Moved config up

if(isset($_POST['add_to_cart'])){
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name'") or die('query failed');

   if(mysqli_num_rows($select_cart) > 0){
      $message[] = 'Product already added to cart';
   }else{
      $insert_product = mysqli_query($conn, "INSERT INTO `cart`(name, price, image, quantity) VALUES('$product_name', '$product_price', '$product_image', '$product_quantity')") or die('query failed');
      $message[] = 'Product added to cart successfully';
   }
}

@include 'header.php';

if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message"><span>'.$msg.'</span><i class="fas fa-times" onclick="this.parentElement.style.display=`none`;"></i></div>';
   }
}
?>
  <div class="container">
    <section class="products">
        <h1 class="heading">Latest Products</h1> 
        <div class="box-container">
            <?php
            $select_products = mysqli_query($conn,"SELECT * FROM `products`") or die('query failed');
            if(mysqli_num_rows($select_products) > 0){
                while($fetch_product = mysqli_fetch_assoc($select_products)){   
            ?>
            <form action="" method="post">
                <div class="box">
                    <img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="">
                    <h3><?php echo $fetch_product['name'];?> </h3>
                    <div class="price">₹<?php echo $fetch_product['price'];?>/-</div>
                    <input type="hidden" name="product_name" value="<?php echo $fetch_product['name'];?>">
                    <input type="hidden" name="product_price" value="<?php echo $fetch_product['price'];?>">
                    <input type="hidden" name="product_image" value="<?php echo $fetch_product['image'];?>">
                    <!-- <input type="number" min="1" name="p_qty" value="1" class="qty"-->
                    <input type="submit" value="add to cart" name="add_to_cart" class="btn">
                </div>
            </form>
            <?php 
                };
            };
            ?>
        </div>
    </section>
  </div>  
</body>
</html>