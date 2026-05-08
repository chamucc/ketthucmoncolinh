<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $conn->query("INSERT INTO contacts (email, message) VALUES ('$email', '$message')");

    echo "<script>alert('Gửi liên hệ thành công. Chúng tôi sẽ sớm phản hồi!'); window.location.href='index.php';</script>";
} else {
    header("Location: index.php");
}
?>
