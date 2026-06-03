<?php
include "db.php";

if (isset($_POST['register'])) {

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, password)
            VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
        exit();
    } else {
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إنشاء حساب - جمعية البيان</title>

<style>

/* ===== BODY ===== */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

    background: linear-gradient(135deg, #0b2e13, #145a2a, #1e7a3a);
    color: white;
}

/* ===== TITLE ===== */
h2 {
    color: #d4af37;
    margin-bottom: 25px;
    font-size: 32px;
    text-align: center;
    text-shadow: 0 5px 15px rgba(0,0,0,0.4);
}

/* ===== FORM ===== */
form {

    background: rgba(0, 0, 0, 0.35);
    backdrop-filter: blur(12px);

    width: 340px;
    padding: 30px;

    border-radius: 20px;

    border: 1px solid rgba(212, 175, 55, 0.25);

    box-shadow: 0 10px 30px rgba(0,0,0,0.4);

    text-align: center;

    animation: fadeUp 0.8s ease;
}

/* ===== INPUTS ===== */
input {

    width: 90%;
    padding: 12px;
    margin: 10px 0;

    border: none;
    border-radius: 10px;

    outline: none;

    background: rgba(255,255,255,0.1);
    color: white;

    border: 1px solid rgba(212, 175, 55, 0.2);
}

input::placeholder {
    color: rgba(255,255,255,0.7);
}

input:focus {

    border: 1px solid #d4af37;

    box-shadow: 0 0 10px rgba(212,175,55,.4);
}

/* ===== BUTTON ===== */
button {

    background: linear-gradient(135deg, #d4af37, #1e7a3a);

    color: white;

    border: none;

    padding: 12px;

    width: 95%;

    border-radius: 30px;

    font-weight: bold;

    cursor: pointer;

    margin-top: 10px;

    transition: .3s ease;
}

button:hover {

    transform: scale(1.05);

    box-shadow: 0 15px 30px rgba(212,175,55,.3);
}

/* ===== LOGIN LINK ===== */
.login-link {

    margin-top: 18px;

    font-size: 14px;

    color: #eee;
}

.login-link a {

    color: #d4af37;

    text-decoration: none;

    font-weight: bold;
}

.login-link a:hover {

    text-decoration: underline;
}

/* ===== ANIMATION ===== */
@keyframes fadeUp {

    from {
        opacity: 0;
        transform: translateY(25px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== MOBILE ===== */
@media(max-width:500px){

    form{
        width:85%;
        padding:20px;
    }

    h2{
        font-size:26px;
    }
}

</style>

</head>

<body>

<h2>🌿 إنشاء حساب جديد</h2>

<form method="POST">

    <input
        type="text"
        name="full_name"
        placeholder="الاسم الكامل"
        required>

    <input
        type="email"
        name="email"
        placeholder="البريد الإلكتروني"
        required>

    <input
        type="password"
        name="password"
        placeholder="كلمة المرور"
        required>

    <button type="submit" name="register">
        إنشاء الحساب
    </button>

    <p class="login-link">
        لديك حساب بالفعل؟
        <a href="login.php">تسجيل الدخول</a>
    </p>

</form>

</body>
</html>
```
