<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// سعر الصرف 
$api_url = "https://open.er-api.com/v6/latest/USD";

$response = file_get_contents($api_url);

$data = json_decode($response, true);

$syp = $data['rates']['SYP'];

if (isset($_POST['donate'])) {

    $type = $_POST['donation_type'];
    $amount = $_POST['amount'];
    $date = date("Y-m-d");

    $sql = "INSERT INTO donations (user_id, donation_type, amount, donation_date)
            VALUES ('$user_id', '$type', '$amount', '$date')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ تم التبرع بنجاح";
    } else {
        $msg = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>التبرعات - جمعية البيان</title>

<style>

body{
    font-family:Arial,sans-serif;
    margin:0;
    padding:20px;
    text-align:center;
    color:white;

    background:linear-gradient(
        135deg,
        #0b2e13,
        #145a2a,
        #1e7a3a
    );
}

/* NAVBAR */
.navbar{

    background:rgba(0,0,0,.35);

    backdrop-filter:blur(10px);

    padding:15px;

    border-radius:15px;

    margin-bottom:25px;
}

.navbar a{

    color:white;

    text-decoration:none;

    margin:0 10px;

    font-weight:bold;
}

.navbar a:hover{
    color:#d4af37;
}

/* TITLES */
h2,h3{
    color:#d4af37;
}

/* CARD */
.card{

    width:380px;

    margin:20px auto;

    padding:25px;

    border-radius:20px;

    background:rgba(0,0,0,.35);

    backdrop-filter:blur(12px);

    border:1px solid rgba(212,175,55,.25);

    box-shadow:0 10px 30px rgba(0,0,0,.4);
}

/* INPUTS */
input{

    width:90%;

    padding:12px;

    margin:10px 0;

    border:none;

    border-radius:10px;

    outline:none;

    color:white;

    background:rgba(255,255,255,.1);

    border:1px solid rgba(212,175,55,.2);
}

input::placeholder{
    color:rgba(255,255,255,.7);
}

input:focus{

    border:1px solid #d4af37;

    box-shadow:0 0 10px rgba(212,175,55,.4);
}

/* BUTTON */
button{

    width:95%;

    padding:12px;

    border:none;

    border-radius:30px;

    cursor:pointer;

    color:white;

    font-weight:bold;

    background:linear-gradient(
        135deg,
        #d4af37,
        #1e7a3a
    );

    transition:.3s;
}

button:hover{

    transform:scale(1.05);

    box-shadow:0 15px 30px rgba(212,175,55,.3);
}

/* MESSAGE */
.msg{

    color:#d4af37;

    font-weight:bold;

    margin-bottom:15px;
}

/* DONATIONS */
.box{

    width:320px;

    margin:15px auto;

    padding:15px;

    border-radius:15px;

    background:rgba(255,255,255,.08);

    border:1px solid rgba(212,175,55,.2);

    box-shadow:0 8px 20px rgba(0,0,0,.25);

    transition:.3s;
}

.box:hover{

    transform:translateY(-5px);

    border-color:#d4af37;
}

/* RESPONSIVE */
@media(max-width:500px){

    .card,
    .box{
        width:90%;
    }
}

</style>

</head>
<body>

<div class="navbar">

    <a href="index.php">🏠 الرئيسية</a>

    <a href="logout.php">🚪 تسجيل الخروج</a>

</div>

<h2>
🌿 مرحباً
<?php echo $_SESSION['name']; ?>
</h2>
<div class="card">

    <h3>💱 سعر الصرف الحالي</h3>

    <p>
        1 دولار أمريكي =
        <?php echo number_format($syp, 2); ?>
        ليرة سورية
    </p>

</div>
<div class="card">

    <h3>إضافة تبرع جديد</h3>

    <?php
    if(isset($msg)){
        echo "<p class='msg'>$msg</p>";
    }
    ?>

    <form method="POST" onsubmit="return confirmDonate()">

        <input
            type="text"
            name="donation_type"
            placeholder="نوع التبرع"
            required>

        <input
            type="number"
            name="amount"
            placeholder="قيمة التبرع"
            required>

        <button
            type="submit"
            name="donate">

            💚 تبرع الآن

        </button>

    </form>

</div>

<h3>سجل تبرعاتك</h3>

<?php

$sql = "SELECT * FROM donations
        WHERE user_id='$user_id'
        ORDER BY donation_id DESC";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

echo "

<div class='box'>

<p><b>نوع التبرع:</b> {$row['donation_type']}</p>

<p><b>المبلغ:</b> {$row['amount']} $</p>

<p><b>التاريخ:</b> {$row['donation_date']}</p>

</div>

";
}

?>

<script>

function confirmDonate(){

    return confirm(
        'هل أنت متأكد من إتمام عملية التبرع؟ 💚'
    );
}

</script>

</body>
</html>
```
