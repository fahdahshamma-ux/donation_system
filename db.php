<?php

$conn = mysqli_connect("localhost", "root", "", "donation_system");

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}

?>