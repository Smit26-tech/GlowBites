<?php 
@include 'config.php';
if(isset($_POST['update_update_btn'])){
   $update_value = $_POST['update_quantity'];
   $update_id = $_POST['update_quantity_id'];
   $update_quantity_query = mysqli_query($conn, "UPDATE `cart` SET quantity = '$update_value' WHERE id = '$update_id'") or die('Query failed: ' . mysqli_error($conn));
   $message[] = 'Cart quantity updated successfully';
   if($update_quantity_query){
        header('location:cart.php');
   }
}
if(isset($_GET['remove'])){
   $remove_id = $_GET['remove'];
   mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'") or die('Query failed: ' . mysqli_error($conn));
   header('location:cart.php');
}
if(isset($_GET['delete_all'])){
   mysqli_query($conn, "DELETE FROM `cart`") or die('Query failed: ' . mysqli_error($conn));
   header('location:cart.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>

    <link rel="stylesheet" href="../css/nav.css">
    <link rel="stylesheet" href="../css/adminpage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/cart.css">
    
</head>

<body>

    <?php @include 'header.php'; ?>
    <div class="container">
        <section class="shopping-cart">
            <h1 class="heading">Shopping Cart</h1>

            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                   
                    if (!$conn) {
                        die("Database not connected.");
                    }

                    $select_cart = mysqli_query($conn, "SELECT * FROM `cart`") or die('Query failed: ' . mysqli_error($conn));
                    $grand_total = 0;

                    if (mysqli_num_rows($select_cart) > 0) {
                        while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                            $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
                            $grand_total += $sub_total;
                    ?>
                    <tr>
                        <td>
                            <img src="../uploaded_img/<?php echo $fetch_cart['image']; ?>" height="100px" alt="<?php echo $fetch_cart['name']; ?>">
                        </td>
                        <td><?php echo htmlspecialchars($fetch_cart['name']); ?></td>
                        <td>₹<?php echo $fetch_cart['price']; ?>/-</td>
                        <td>
                            <form class="cart-form"action="" method="post">
                                <input type="hidden" name="update_quantity_id" value="<?php echo $fetch_cart['id']; ?>">
                                <input type="number" min="1" name="update_quantity" value="<?php echo $fetch_cart['quantity']; ?>">
                                <input type="submit" name="update_update_btn" value="Update" class="option-btn">
                            </form>
                        </td>
                        <td>₹<?php echo number_format($sub_total); ?>/-</td> 
                        <td><a href="cart.php?remove=<?php echo $fetch_cart['id']; ?>" onclick="return confirm('Remove item from cart?')" class="delete-btn"><i class="fas fa-trash"></i> Remove</a></td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" style="text-align:center;">Your cart is empty!</td></tr>';
                    }
                    ?>
                </tbody>

                <tr class="table-bottom">
                    <td><a href="products.php" class="option-btn" style="margin-top: 0;">Continue Shopping</a></td>
                    <td colspan="3">Grand Total</td>
                    <td>₹<?php echo number_format($grand_total); ?>/-</td>
                    <td>
                        <a href="cart.php?delete_all" onclick="return confirm('Are you sure you want to delete all?')" class="delete-btn"><i class="fas fa-trash"></i>Delete All</a>
                    </td>
                    <!-- <td>
                        <a href="checkout.php" class="delete-btn<?php echo ($grand_total > 1) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
                    </td> -->
                </tr>
            </table>
            <div class="checkout-btn">
                <a href="checkout.php" class="btn<?php echo ($grand_total > 1) ? '' : ' disabled'; ?>">Proceed to Checkout</a>
            </div>
        </section>
    </div>
</body>
</html>
