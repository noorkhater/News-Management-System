<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
</head>
<body>

    <center>
        <h2>تسجيل الدخول</h2>
        
        <form  action="login_logic.php"  method="POST">
            
            <label>البريد الإلكتروني</label><br>
            <input type="email" name="email" placeholder="Email" required> <br> <br>

            <label>كلمة المرور</label><br>
            <input type="password" name="password" placeholder="Password" required> <br> <br>

            <button type="submit" name="login">دخول</button>
            
        </form>
        <br>
        <a href="register.php">ليس لديك حساب؟ سجل حساباً جديداً هنا</a>
    </center>

</body>
</html>

