<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "birthday_db";

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

$message = $_POST['message'];

$sql = "INSERT INTO wishes (message) VALUES (?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $message);

if ($stmt->execute()) {
    echo "<div class='success'>پیام شما با موفقیت ارسال شد! 🌸</div>";
} else {
    echo "خطا در ذخیره پیام!";
}
?>
