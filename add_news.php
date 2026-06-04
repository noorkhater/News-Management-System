<?php 
include 'connection.php'; 

$cat_query = "SELECT * FROM categories";
$cat_result = $connection->query($cat_query);
?>

<!DOCTYPE html>
<html lang="ar" >
<head>
    <meta charset="UTF-8">
    <title>إضافة خبر جديد</title>
</head>
<body>

    <center>
        <h2>إضافة خبر جديد للموقع</h2>
        
        <a href="view_news.php">عرض كل الأخبار</a> 
        <a href="view_categories.php">إدارة الأقسام</a>
        <br><br>

        <form action="add_news_logic.php" method="POST" enctype="multipart/form-data">
            
            <label>عنوان الخبر</label><br>
            <input type="text" name="title" required style="width: 50%;"><br><br>

            <label>اختر قسم الخبر</label><br>
            <select name="category_id" required>
                <option value="">-- اختر القسم --</option>
                <?php 
                if ($cat_result->num_rows > 0) {
                    while($cat = $cat_result->fetch_assoc()) {
                        echo "<option value='".$cat['id']."'>".$cat['category_name']."</option>";
                    }
                }
                ?>
            </select><br><br>

            <label>محتوى الخبر وتفاصيله</label><br>
            <textarea name="content" rows="6" cols="40" required></textarea><br><br>

            <label>صورة الخبر</label><br>
            <input type="file" name="image" required><br><br>

            <button type="submit" name="save_news">حفظ ونشر الخبر</button>
            
        </form>
    </center>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<script>alert('تم إضافة الخبر بنجاح'); window.location.href='add_news.php';</script>";
    }
    ?>

</body>
</html>