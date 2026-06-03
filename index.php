<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>جمعية البيان للتنمية والإغاثة</title>

<style>

/* ===== BODY ===== */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #0b2e13, #145a2a, #1e7a3a);
    color: white;
    overflow-x: hidden;
}

/* ===== NAVBAR ===== */
.navbar {
    background: rgba(0,0,0,.35);
    backdrop-filter: blur(12px);
    padding: 16px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid rgba(212,175,55,.4);
}

.navbar .title {
    color: #d4af37;
    font-size: 22px;
    font-weight: bold;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 5px;
    padding: 8px 14px;
    border-radius: 10px;
    transition: .3s;
}

.navbar a:hover {
    background: linear-gradient(135deg,#145a2a,#d4af37);
}

/* ===== HERO ===== */
.hero {
    text-align: center;
    padding: 100px 20px;
}

.logo {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    border: 4px solid #d4af37;
    object-fit: cover;
    box-shadow: 0 0 25px rgba(212,175,55,.4);
}

.hero h1 {
    color: #d4af37;
    font-size: 55px;
    margin-top: 20px;
}

.hero p {
    font-size: 24px;
}

.years {
    color: #d4af37;
    font-size: 20px;
    font-weight: bold;
    margin: 15px 0;
}

/* ===== BUTTON ===== */
.btn {
    padding: 14px 30px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    background: linear-gradient(135deg,#d4af37,#1e7a3a);
    color: white;
    font-weight: bold;
    transition: .3s;
}

.btn:hover {
    transform: scale(1.05);
}

/* ===== SECTION ===== */
.section {
    text-align: center;
    padding: 70px 20px;
}

.section h2 {
    color: #d4af37;
    font-size: 35px;
}

/* ===== CARDS ===== */
.card {
    width: 260px;
    margin: 15px;
    padding: 25px;
    display: inline-block;

    background: rgba(255,255,255,.08);
    border: 1px solid rgba(212,175,55,.25);
    border-radius: 18px;

    backdrop-filter: blur(10px);
    transition: .3s;
}

.card:hover {
    transform: translateY(-10px);
}

.card h3 {
    color: #d4af37;
    font-size: 32px;
}

/* ===== FOOTER ===== */
.footer {
    text-align: center;
    padding: 20px;
    background: rgba(0,0,0,.3);
    margin-top: 40px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="title">
        🌿 جمعية البيان
    </div>

    <div>

        <a href="#home">الرئيسية</a>
        <a href="#about">عن الجمعية</a>
        <a href="#projects">المشاريع</a>
        <a href="#donate">التبرعات</a>

        <?php if(isset($_SESSION['user_id'])): ?>

            <a href="donate.php">لوحة التبرعات</a>
            <a href="logout.php">تسجيل خروج</a>

        <?php else: ?>

            <a href="login.php">تسجيل الدخول</a>
            <a href="register.php">إنشاء حساب</a>

        <?php endif; ?>

    </div>

</div>

<!-- HERO -->
<div class="hero" id="home">

    <img class="logo" src="photo_2026-06-02_01-46-43.jpg" alt="شعار الجمعية">

    <h1>ساهم في الخير</h1>

    <p>جمعية البيان للتنمية والإغاثة</p>

    <div class="years">
        2020 - 2025
    </div>

    <a href="donate.php">
        <button class="btn">💚 تبرع الآن</button>
    </a>

</div>

<!-- STATISTICS -->
<div class="section">

    <h2>إحصائيات الجمعية</h2>

    <div class="card">
        <h3>1500+</h3>
        <p>مستفيد</p>
    </div>

    <div class="card">
        <h3>250+</h3>
        <p>مشروع خيري</p>
    </div>

    <div class="card">
        <h3>50000$</h3>
        <p>إجمالي التبرعات</p>
    </div>

</div>

<!-- ABOUT -->
<div class="section" id="about">

    <h2>عن الجمعية</h2>

    <div class="card">
        دعم المحتاجين
    </div>

    <div class="card">
        شفافية كاملة
    </div>

    <div class="card">
        وصول سريع للتبرعات
    </div>

</div>

<!-- PROJECTS -->
<div class="section" id="projects">

    <h2>مشاريعنا الحالية</h2>

    <div class="card">
        سلال غذائية للأسر المحتاجة
    </div>

    <div class="card">
        دعم التعليم للطلاب
    </div>

    <div class="card">
        كفالة الأيتام
    </div>

</div>

<!-- DONATE -->
<div class="section" id="donate">

    <h2>التبرعات</h2>

    <p>كل تبرع يصنع فرقاً حقيقياً في حياة الآخرين 💚</p>

    <br>

    <a href="donate.php">
        <button class="btn">تبرع الآن</button>
    </a>

</div>

<!-- FOOTER -->
<div class="footer">

    جميع الحقوق محفوظة © 2026
    <br>
    جمعية البيان للتنمية والإغاثة

</div>

</body>
</html>
```
