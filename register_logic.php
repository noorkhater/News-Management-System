<?php include 'connection.php'; 
?>

<?php
if ($connection -> error ==false){
    if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password =$_POST['password'];

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if ($connection->query($sql) === TRUE) {
        header("Location: login.php");
        echo "insertion done";
    }else {
        echo "insertion fail ";
    }
}
}
?>