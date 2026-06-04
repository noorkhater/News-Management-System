<?php

include 'connection.php';

if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    
    $delete_query = "DELETE FROM categories WHERE id = $id_to_delete";
    
    if ($connection->query($delete_query) === TRUE) {
        header("Location: view_categories.php");

    } else {
        echo "خطأ في الحذف "
    }
} 

$query = "SELECT * FROM categories";
$result = $connection->query($query);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض الأقسام</title>
</head>
<body>

    <center>
        <h2>لوحة التحكم بالأقسام </h2>
        
        <a href="add_category.php">إضافة قسم جديد</a> <br>
        <a href="view_news.php">الذهاب للوحة تحكم الأخبار</a>
        <br><br>

        <table border="1" cellpadding="10" cellspacing="0" width="50%">
            <thead>
                    <th>رقم القسم</th>
                    <th>اسم القسم</th>
                    <th>الحذف</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { 
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['category_name']; ?></td>
                    <td>
                        <a href="view_categories.php?delete_id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('هل أنت متأكد من حذف هذا القسم؟')" 
                           style="color: red; text-decoration: none; font-weight: bold;">حذف</a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='3' align='center'>لا توجد أقسام مضافة حالياً</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </center>

</body>
</html>