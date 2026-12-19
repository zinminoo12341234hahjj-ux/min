<?php include('connection.php'); ?>

<?php 
    $id = $_GET['id'];

    $conn->query("DELETE FROM products WHERE id=$id");
    header("location:product_list.php");
?>