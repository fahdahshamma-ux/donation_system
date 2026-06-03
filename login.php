<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['full_name'];

        header("Location: donate.php");
        exit();

    } else {
        $error = "خطأ في البريد الإلكتروني أو كلمة المرور";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول - جمعية البيان</title>

<style>

/* ===== BODY ===== */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;

    background: linear-gradient(135deg, #0b2e13, #145a2a, #1e7a3a);

    color: white;
}

/* ===== TITLE ===== */
h2 {
    color: #d4af37;
    margin-bottom: 25px;
    font-size: 32px;
    text-shadow: 0 5px 15px rgba(0,0,0,.4);
}

/* ===== FORM ===== */
form {

    background: rgba(0,0,0,.35);

    backdrop-filter: blur(12px);

    width: 340px;

    padding: 30px;

    border-radius: 20px;

    border: 1px solid rgba(212,175,55,.25);

    box-shadow: 0 10px 30px rgba(0,0,0,.4);

    text-align: center;

    animation: fadeUp .8s ease;
}

/* ===== INPUT ===== */
input {

    width: 90%;

    padding: 12px;

    margin: 10px 0;

    border-radius: 10px;

    border: 1px solid rgba(212,175,55,.2);

    background: rgba(255,255,255,.1);

    color: white;

    outline: none;
}

input::placeholder {
    color: rgba(255,255,255,.7);
}

input:focus {

    border: 1px solid #d4af37;

    box-shadow: 0 0 10px rgba(212,175,55,.4);
}

/* ===== BUTTON ===== */
button {

    width: 95%;

    padding: 12px;

    margin-top: 12px;

    border: none;

    border-radius: 30px;

    background: linear-gradient(135deg,#d4af37,#1e7a3a);

    color: white;

    font-weight: bold;

    cursor: pointer;

    transition: .3s;
}

button:hover {

    transform: scale(1.05);

    box-shadow: 0 15px 30px rgba(212,175,55,.3);
}

/* ===== ERROR ===== */
.error {

    color: #ffb3b3;

    margin-bottom: 15px;

    font-size: 14px;
}

/* ===== REGISTER LINK ===== */
.register-link {

    margin-top: 18px;

    font-size: 14px;

    color: #eee;
}

.register-link a {

    color: #d4af37;

    text-decoration: none;

    font-weight: bold;
}

.register-link a:hover {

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

<h2>🌿 تسجيل الدخول</h2>

<form method="POST">

    <?php if($error != ""): ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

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

    <button type="submit" name="login">
        تسجيل الدخول
    </button>

    <p class="register-link">
        ليس لديك حساب؟
        <a href="register.php">إنشاء حساب جديد</a>
    </p>

</form>

</body>
</html>
```
