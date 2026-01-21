<?php
$servername = "localhost";
$username = "root"; // ปกติของ XAMPP/MAMP คือ root
$password = "";     // ปกติของ XAMPP คือว่างไว้
$dbname = "pakkorn_hotel";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่าภาษาไทยให้รองรับ
$conn->set_charset("utf8");
?>