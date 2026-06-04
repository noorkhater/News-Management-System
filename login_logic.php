<?php include 'connection.php';
session_start();

if ($connection -> error ==false){
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        $data= $result->fetch_assoc();
        $_SESSION['user_id'] = $data['id'];
         header("Location: view_news.php"); 
    } else {
       echo "<script> alert('الإيميل أو كلمة المرور غير صحيحة');</script>";
    }
}
}
?>