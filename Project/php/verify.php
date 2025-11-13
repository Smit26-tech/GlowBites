<?php
$username = $_POST['username'];
$password = $_POST['password'];
// Dummy verification for demonstration purposes
if (!empty($username) && !empty($password)) {
    echo "Login successful!";
} else {
    echo "Invalid username or password.";
}
?>