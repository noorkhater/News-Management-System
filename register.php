
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
</head>
<body>

    <center>
        <h2>إنشاء حساب جديد </h2>

        <form  action="register_logic.php"  method="POST">

            <label>الاسم </label><br>
            <input type="text" name="name" placeholder="Name" required><br><br>

            <label>البريد الإلكتروني</label><br>
            <input type="email" name="email" placeholder="Email" required><br><br>

            <label>كلمة المرور</label><br>
            <input type="password" name="password" placeholder="Password" required><br><br>

            <button type="submit" name="register">تسجيل </button>

        </form>
        <br>
        <a href="login.php">لديك حساب بالفعل؟ سجل دخولك هنا</a>
    </center>

</body>
</html>

