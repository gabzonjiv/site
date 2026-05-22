<?php
$host = "localhost";
$db   = "city_services";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}
?>
