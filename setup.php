<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

if ($conn->connect_error) {
    die("❌ เชื่อมต่อฐานข้อมูลไม่ได้: " . $conn->connect_error);
}

// บังคับลบทุกอย่างในตาราง admins
$conn->query("DELETE FROM admins"); 
$conn->query("ALTER TABLE admins AUTO_INCREMENT = 1"); // รีเซ็ต ID เป็น 1

$username = 'prik'; 
$password = 'prik1234'; 
$fullname = 'nooprik'; 
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// เพิ่มข้อมูลใหม่
$sql = "INSERT INTO admins (ad_username, ad_password, ad_fullname) 
        VALUES ('$username', '$hashed_password', '$fullname')";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='color:blue;'>--- สั่งงานสำเร็จแล้ว ---</h2>";
}

// --- ส่วนตรวจสอบ: ดึงข้อมูลออกมาดูเดี๋ยวนี้เลยว่าในตารางมีใคร ---
$result = $conn->query("SELECT * FROM admins");
echo "<h3>ข้อมูลล่าสุดที่อยู่ในฐานข้อมูล (ตาราง admins):</h3>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "✅ พบข้อมูล -> ID: " . $row['ad_id'] . " | Username: " . $row['ad_username'] . " | Name: " . $row['ad_fullname'] . "<br>";
    }
} else {
    echo "<b style='color:red;'>⚠️ ไม่พบข้อมูลใดๆ ในตารางเลย (ตารางว่างเปล่า)</b>";
}

$conn->close();
?>