<?php
@include 'config.php';

$message = [];
$order_placed = false;

if (isset($_POST['order_btn'])) {

    // safely collect all POST data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $flat = mysqli_real_escape_string($conn, $_POST['flat']);
    $street = mysqli_real_escape_string($conn, $_POST['street']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $pin_code = mysqli_real_escape_string($conn, $_POST['pin_code']);

    // build full address string
    $address = "$flat, $street, $city, $state, $country - $pin_code";

    // calculate totals
    $cart_query = mysqli_query($conn, "SELECT * FROM `cart`") or die('Query failed: ' . mysqli_error($conn));
    $product_total = 0;
    $product_name = [];

    if (mysqli_num_rows($cart_query) > 0) {
        while ($product_item = mysqli_fetch_assoc($cart_query)) {
            $product_name[] = $product_item['name'] . ' (' . $product_item['quantity'] . ') ';
            $product_price = $product_item['price'] * $product_item['quantity'];
            $product_total += $product_price;
        }
    }

    $total_products = implode(', ', $product_name);
    $grand_total = $product_total;

    // 🔹 use correct columns — assuming your `order` table has NO 'address' column
    // so we’ll save each part separately
    $detail_order = mysqli_query($conn, "INSERT INTO `order`
        (name, number, email, method, flat, street, city, state, country, pin_code, total_products, total_price)
        VALUES ('$name', '$number', '$email', '$method', '$flat', '$street', '$city', '$state', '$country', '$pin_code', '$total_products', '$grand_total')")
        or die('Query failed: ' . mysqli_error($conn));

    if ($detail_order) {
        mysqli_query($conn, "DELETE FROM `cart`") or die('Query failed: ' . mysqli_error($conn));
        $order_placed = true;
    } else {
        $message[] = 'Could not place the order. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../css/nav.css">
    <link rel="stylesheet" href="../css/adminpage.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/checkout.css">
</head>
<body>

<?php @include 'header.php'; ?>

<?php
if (!empty($message)) {
    foreach ($message as $msg) {
        echo '<div class="message"><span>' . htmlspecialchars($msg) . '</span>
        <i class="fas fa-times" onclick="this.parentElement.style.display=`none`;"></i></div>';
    }
}
?>

<div class="card-container">

<?php if ($order_placed): ?>
    <div class="order-message-container">
        <div class="message-container">
            <h3>Thank you for shopping!</h3>
            <div class="order-detail">
                <span><?= htmlspecialchars($total_products); ?></span>
                <span class="total">Total : ₹<?= number_format($grand_total); ?>/-</span>
            </div>
            <div class="customer-details">
                <p>Your name : <span><?= htmlspecialchars($name); ?></span></p>
                <p>Your number : <span><?= htmlspecialchars($number); ?></span></p>
                <p>Your email : <span><?= htmlspecialchars($email); ?></span></p>
                <p>Your address : <span><?= htmlspecialchars($address); ?></span></p>
                <p>Your payment method : <span><?= htmlspecialchars($method); ?></span></p>
                <?php if ($method == 'cash on delivery'): ?>
                    <p>(* Pay when product arrives *)</p>
                <?php endif; ?>
            </div>
            <a href="products.php" class="btn">Continue Shopping</a>
        </div>
    </div>
<?php else: ?>

<section class="checkout-form">
    <h1 class="heading">Complete your order</h1>
    <form action="" method="post">
        <div class="display-order">
        <?php
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart`") or die('Query failed: ' . mysqli_error($conn));
        $grand_total = 0;   

        if (mysqli_num_rows($select_cart) > 0) {
            while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
                $grand_total += $sub_total;
                echo "<span>" . htmlspecialchars($fetch_cart['name']) . " (" . $fetch_cart['quantity'] . ")</span>";
            }
        } else {
            echo "<div class='display-order'><span>Your cart is empty</span></div>";
        }
        ?>
        <span class="grand-total"> Grand Total : ₹<?= number_format($grand_total); ?>/- </span>
        </div>

        <div class="inputBox">
            <span>Your Name</span>
            <input type="text" placeholder="Enter your name" name="name" required>
        </div>
        <div class="inputBox">
            <span>Your Number</span>
            <input type="tel" placeholder="Enter your number" name="number" required>
        </div>
        <div class="inputBox">
            <span>Your Email</span>
            <input type="email" placeholder="Enter your email" name="email" required>
        </div>
        <div class="inputBox">
            <span>Payment Method</span>
            <select name="method">
                <option value="cash on delivery" selected>Cash on Delivery</option>
                <option value="credit card">Credit Card</option>
                <option value="paypal">PayPal</option>
            </select>
        </div>
        <div class="inputBox">
            <span>Address Line 1</span>
            <input type="text" placeholder="e.g. flat no." name="flat" required>
        </div>
        <div class="inputBox">
            <span>Address Line 2</span>
            <input type="text" placeholder="e.g. street name" name="street" required>
        </div>
        <div class="inputBox">
            <span>City</span>
            <input type="text" placeholder="e.g. Surat" name="city" required>
        </div>
        <div class="inputBox">
            <span>State</span>
            <input type="text" placeholder="e.g. Gujarat" name="state" required>
        </div>
        <div class="inputBox">
            <span>Country</span>
            <input type="text" placeholder="e.g. India" name="country" required>
        </div>
        <div class="inputBox">
            <span>Pin Code</span>
            <input type="text" placeholder="e.g. 123456" name="pin_code" required>
        </div>

        <input type="submit" value="Order Now" name="order_btn" class="btn">
    </form>
</section>

<?php endif; ?>
</div>

<div id="menu-btn" class="fas fa-bars"></div>
</body>
<script src="../js/menu.js"></script>


</html>
