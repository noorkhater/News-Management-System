<?php
include 'connection.php';

$category = ['id' => '', 'category_name' => ''];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = "SELECT * FROM categories WHERE id = $id";
    $result = $connection->query($query);
    
    if ($result && $result->num_rows > 0) {
        $category = $result->fetch_assoc();
    }
}

if (isset($_POST['update_category'])) {
    $category_id = $_POST['id'];
    $new_name = $_POST['category_name'];

    $update_query = "UPDATE categories SET category_name = '$new_name' WHERE id = $category_id";
    
    if ($connection->query($update_query) === TRUE) {
        header("Location: view_categories.php");
    } else {
        echo "fail";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل القسم</title>
</head>
<body>

    <center>
        <h2>تعديل بيانات القسم</h2>
        
        <form action="edit_category.php" method="POST">
            
            <input type="hidden" name="id" value="<?php echo $category['id']; ?>">

            <label>اسم القسم الحالي</label><br>
            <input type="text" name="category_name" value="<?php echo $category['category_name']; ?>" required><br><br>

            <button type="submit" name="update_category">تحديث البيانات</button>
            
        </form>
        <br>
        <a href="view_categories.php">إلغاء والعودة للخلف</a>
    </center>

</body>
</html>