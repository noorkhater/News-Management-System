<?php
include 'connection.php';

if (isset($_POST['save_category'])) {
    $category_name = $_POST['name'];

    $query = "INSERT INTO categories (category_name) VALUES ('$category_name')";
    
    if ($connection->query($query) === TRUE) {
        header("Location: add_category.php?status=success");

    } else {
        echo " fail ";}
}
?>