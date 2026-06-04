<?php
include 'connection.php';
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    
    $delete_query = "DELETE FROM news WHERE id = $id_to_delete";
    
    if ($connection->query($delete_query) === TRUE) {
        header("Location: view_news.php");

    } else {
        echo "خطأ في الحذف" . $connection->error;
    }
}

$query = "SELECT news.*, categories.category_name FROM news INNER JOIN categories ON news.category_id = categories.id  WHERE news.status = 'active'";
$result = $connection->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الأخبار</title>
</head>
<body>

    <center>
        <h2>لوحة تحكم الأخبار </h2>
        
        <a href="add_news.php">إضافة خبر جديد</a> <br>
        <a href="view_categories.php">إدارة الأقسام</a>
        <br> <br>

        <table border="1" cellpadding="10" cellspacing="0" width="80%">
            <thead>
                <tr style="background-color: #aa99ff;">
                    <th>رقم الخبر</th>
                    <th>عنوان الخبر</th>
                    <th>القسم</th>
                    <th>المحتوى</th>
                    <th>الصورة</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { 
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><b><?php echo $row['category_name']; ?></b></td>
                    <td><?php echo $row['details']; ?></td>
                    <td>
                <?php if(!empty($row['image'])) { ?>
                    <img src="uploads/<?php echo $row['image']; ?>" width="80" height="60" style="object-fit: cover; border-radius: 4px;">
                <?php } else { ?>
                    <span style="color: gray; font-size: 12px;">لا توجد صورة</span>
                <?php } ?>
            </td>
                    <td>
                        <a href="edit_news.php?id=<?php echo $row['id']; ?>" style="color: blue; text-decoration: none; font-weight: bold;">تعديل</a> 
                        <a href="delete_news.php?delete_id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('هل أنت متأكد من حذف هذا الخبر؟')" 
                           style="color: red; text-decoration: none; font-weight: bold;">حذف</a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='5' align='center'>لا توجد أخبار منشورة حالياً</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </center>
</body>
</html>