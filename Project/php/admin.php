<?php 
@include 'config.php';  
@include 'header.php';  

if(isset($_POST['add_product'])){
  $p_name = $_POST['p_name'];
  $p_price = $_POST['p_price'];
  $p_image = $_FILES['p_img']['name'];
  $p_image_tmp_name = $_FILES['p_img']['tmp_name'];
  $p_image_folder = 'uploaded_img/'.$p_image;

  $insert_query = mysqli_query($conn, "INSERT INTO products(name, price, image) VALUES('$p_name', '$p_price', '$p_image')") or die('query1 failed');
  
  if($insert_query){
    move_uploaded_file($p_image_tmp_name, $p_image_folder);
    $message[] = 'Product added successfully';
  } else {
    $message[] = 'Could not add the product'; 
  }
}
if(isset($_POST['update_product'])){
  $update_p_id = $_POST['update_p_id'];
  $update_p_name = $_POST['update_p_name'];
  $update_p_price = $_POST['update_p_price'];

  mysqli_query($conn, "UPDATE `products` SET name = '$update_p_name', price = '$update_p_price' WHERE id = '$update_p_id'") or die('query2 failed');

  $update_p_image = $_FILES['update_p_img']['name'];
  $update_p_image_tmp_name = $_FILES['update_p_img']['tmp_name'];
  $update_p_image_folder = 'uploaded_img/'.$update_p_image;

  if(!empty($update_p_image)){
    mysqli_query($conn, "UPDATE `products` SET image = '$update_p_image' WHERE id = '$update_p_id'") or die('query3 failed');
    move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
  }

  $message[] = 'Product updated successfully';
}
if(isset($_GET['delete'])){ 
  $delete_id = $_GET['delete'];
  $delete_query = mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id") or die('query2 failed');
  if($delete_query){
    header('location:admin.php');
    $message[] = 'Product deleted successfully';
  }else{
    $message[] = 'Could not delete the product';    
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head> 
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Page</title>
  <link rel="stylesheet" href="../css/adminpage.css">
</head>
<body>
    <?php
  if(isset($message)){
    foreach($message as $msg){
      echo '<div class="message"><span>'.$msg.'</span><i class="fas fa-times" onclick="this.parentElement.style.display=`none`;"></i></div>';
    }
  }
  ?>
  <div class="container">
    <section>
      <form action="" method="post" class="admin-product-form" enctype="multipart/form-data">
        <h3>Add a new product</h3>
        <input type="text" name="p_name" placeholder="Enter the Product Name" class="box" required>
        <input type="number" name="p_price" min="0" placeholder="Price" class="box" required>
        <input type="file" name="p_img" accept="image/png, image/jpeg" class="box" required>
        <button type="submit" name="add_product" class="btn">Add Product</button>
      </form>
    </section>
    <section class="display-product-table">
      <table>
        <thead>
          <th>product image</th>
          <th>product name</th>
          <th>product price</th>
          <th>action</th>
        </thead>
        <tbody>
          <?php
          $select_products = mysqli_query($conn, "SELECT * FROM products") or die('query failed');
          if(mysqli_num_rows($select_products) > 0){
            while($row = mysqli_fetch_assoc($select_products)){
          ?>
          <tr>
            <td><img src="uploaded_img/<?php echo $row['image'];?>" height="100" alt=""></td>
            <td><?php echo $row['name'];?></td>
            <td><?php echo $row['price'];?></td>
            <td>
             <a href="admin.php?delete=<?php echo $row['id']?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this ?');">
                <i class="fas fa-trash"></i> delete
              </a>
             <a href="admin.php?edit=<?php echo $row['id']?>" class="option-btn">
                <i class="fas fa-edit"></i> Update
              </a>
            </td>
            <!-- <td><a href="admin.php?delete=$ class="delete-btn" onclick="return confirm('Are you sure you want to delete this ?');"<i class="fas fa-trash"></i>delete</a></td> -->
          </tr>
          <?php
            };
          }else{
            echo "<div class='empty'>No products added yet!</div>";
          }
          ?>
        </tbody>
      </table>
    </section>
    <section class="edit-form-container">
      <?php
      if(isset($_GET['edit'])){
        $edit_id = $_GET['edit'];
        $edit_query = mysqli_query($conn, "SELECT * FROM products WHERE id = $edit_id") or die('query3 failed');
        if(mysqli_num_rows($edit_query) > 0){
          while($fetch_edit = mysqli_fetch_assoc($edit_query)){
      ?> 
      <form action="" method="post" enctype="multipart/form-data">
        <img src="uploaded_img/<?php echo $fetch_edit['image'];?>" height="100" alt="">
        <input type="hidden"  class="box"name="update_p_id" value="<?php echo $fetch_edit['id'];?>">
        <input type="text" name="update_p_name" value="<?php echo $fetch_edit['name'];?>" class="box" required placeholder="Enter the Product Name">
        <input type="number" name="update_p_price" value="<?php echo $fetch_edit['price'];?>" min="0" class="box" required placeholder="Enter the Product Price">
        <input type="file" class="box" name="update_p_img" accept="image/png, image/jpeg, image/jpg">
        <button type="submit" name="update_product" class="btn">Update</button>
        <input type="reset" value="Cancel" id="close-edit" class="option-btn">
        <?php
          };
        };
      };
      ?>
    </section>
  </div>


  
  <script src="./js/admin.js"></script>  <!-- external file only -->

<script>
  const editForm = document.querySelector('.edit-form-container');
  const closeBtn = document.querySelector('#close-edit');

  // Show form only if ?edit=... is present
  <?php if(isset($_GET['edit'])): ?>
    if (editForm) editForm.style.display = 'flex';
  <?php endif; ?>

  // Hide when cancel clicked
  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      if (editForm) editForm.style.display = 'none';
      window.location.href = 'admin.php'; // reset the ?edit parameter
    });
  }
</script>

</body>
</html>
<!-- 
require_once 'helpers.php';
require_once 'db.php';
require_auth();
if (empty($_SESSION['is_admin'])) respond(['success' => false, 'message' => 'Admin only']);

$action = $_GET['action'] ?? 'stats';

if ($action === 'stats') {
  $r1 = $pdo->query('SELECT COUNT(*) as users FROM users')->fetch();
  $r2 = $pdo->query('SELECT COUNT(*) as orders, SUM(total) as revenue FROM orders')->fetch();
  respond(['success' => true, 'users' => $r1['users'], 'orders' => $r2['orders'], 'revenue' => $r2['revenue']]);
}

respond(['success' => false, 'message' => 'Unknown action']); -->