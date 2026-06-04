<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
if ($connection->error == false) {
        if (isset($_GET['id'])) {
        $news_id = $_GET['id'];
        $sql = "UPDATE news SET status = 'deleted' WHERE id = $news_id";
       if ($connection->query($sql) === TRUE) {
            header("Location: view_news.php");
        } else {
            echo "Fail ";
        }
    } else {
        header("Location: view_news.php");
    }
}
?>