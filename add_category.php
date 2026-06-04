<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <title>إضافة قسم </title>
</head>
<body>

    <center>
        <h2>إضافة قسم جديد</h2>
        
        <form action="add_category_logic.php" method="POST">
            
            <label>اسم القسم</label><br>
            <input type="text" name="name" required><br><br>

            <button type="submit" name="save_category">حفظ القسم</button>
            
        </form>
        <br>
        <a href="view_categories.php">عرض كل الأقسام </a> <br>
        <a href="view_news.php">الذهاب للوحة تحكم الأخبار</a>
    </center>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<script>alert('تم إضافة القسم بنجاح');</script>";
        echo "<script>window.location.href='add_category.php';</script>";
    }
    ?>

</body>
</html>