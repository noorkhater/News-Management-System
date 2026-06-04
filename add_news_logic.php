<?php 
session_start();
include 'connection.php'; 
?>

<?php
if ($connection->error == false) {
    if (isset($_POST['save_news'])) {

        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];
        $user_id = $_SESSION['user_id']; 


        $image_name = $_FILES['image']['name'];
        $image_tmp  = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "uploads/" . $image_name);


        $sql = "INSERT INTO news (title, details, category_id, image, user_id, status) 
                VALUES ('$title', '$content', $category_id, '$image_name', '$user_id', 'active')";

        if ($connection->query($sql) === TRUE) {
            header("Location: add_news.php?status=success");
            echo "insertion done";
        } else {
            echo "insertion fail: " . $connection->error;
        }
    }
}
?>