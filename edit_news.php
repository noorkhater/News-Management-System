<?php
session_start();
include 'connection.php';

$news = ['id' => '', 'title' => '', 'details' => '', 'category_id' => ''];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $_SESSION['edit_news_id'] = $id;

    $query = "SELECT * FROM news WHERE id = $id";
    $result = $connection->query($query);
    
    if ($result && $result->num_rows > 0) {
        $news = $result->fetch_assoc();
    }
}

$cat_query = "SELECT * FROM categories";
$cat_result = $connection->query($cat_query);

if (isset($_POST['update_news'])) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $category_id = $_POST['category_id'];
    
    $news_id = $_SESSION['edit_news_id'];

    $update_query = "UPDATE news SET title = '$title', details = '$details', category_id = '$category_id' WHERE id = '$news_id'";
    
    if ($connection->query($update_query) === TRUE) {
        unset($_SESSION['edit_news_id']);
        header("Location: view_news.php");
        exit();
    } else {
        echo "خطأ في التعديل " . $connection->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
    
<head>
    <meta charset="UTF-8">
    <title>تعديل الخبر</title>
</head>
<body>

    <center>
        <h2>تعديل بيانات الخبر</h2>
        
        <form action="edit_news.php" method="POST">
            
            <input type="hidden" name="id" value="<?php echo $news['id']; ?>">

            <label>عنوان الخبر</label><br>
            <input type="text" name="title" value="<?php echo $news['title']; ?>" required><br><br>

            <label>قسم الخبر</label><br>
            <select name="category_id" required>
                <option value="">-- اختر القسم --</option>
                <?php 
                if ($cat_result->num_rows > 0) {
                    while($cat = $cat_result->fetch_assoc()) {
                        $selected = ($cat['id'] == $news['category_id']) ? "selected" : "";
                        echo "<option value='".$cat['id']."' $selected>".$cat['category_name']."</option>";
                    }
                }
                ?>
            </select><br><br>

            <label>محتوى وتفاصيل الخبر</label><br>
            <textarea name="details" rows="6" cols="40" required><?php echo $news['details']; ?></textarea><br><br>

            <button type="submit" name="update_news">تحديث ونشر الخبر</button>
            
        </form>
        <br>
        <a href="view_news.php">إلغاء والعودة للخلف</a>
    </center>

</body>
</html>