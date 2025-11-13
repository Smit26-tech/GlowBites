<?php
$conn = mysqli_connect('localhost','root','','shop_db') or die('connection failed');
if(!$conn){
    die('Connection failed: ' . mysqli_connect_error());
}
?> 