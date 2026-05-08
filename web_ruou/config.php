<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = ''; // Đổi password nếu XAMPP/WAMP của bạn có pass
$db = 'web_ruou';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Hàm Helper để format tiền
function format_vnd($number)
{
    return number_format($number, 0, ',', '.') . ' ₫';
}
?>