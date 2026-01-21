<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$room_id = $_GET['room_id'];
$check_in = $_GET['check_in'];
$check_out = $_GET['check_out'];

// 1. ดึงข้อมูลห้องพัก
$sql_room = "SELECT * FROM rooms WHERE room_id = '$room_id'";
$room = $conn->query($sql_room)->fetch_assoc();
$total_stock = $room['room_stock'];

// 2. เช็คห้องว่าง (ใช้ชื่อตัวแปร bk_ ตามฐานข้อมูลคุณ)
$sql_count = "SELECT COUNT(*) as booked_count FROM bookings 
              WHERE room_id = '$room_id' 
              AND bk_status != 'cancelled' 
              AND (bk_check_in < '$check_out' AND bk_check_out > '$check_in')";

$result_count = $conn->query($sql_count);
$row_count = $result_count->fetch_assoc();
$remaining_room = $total_stock - $row_count['booked_count'];

// คำนวณราคา
$days = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
$total_price = $days * $room['room_price'];

// --- ส่วนบันทึกและเปลี่ยนหน้า ---
if (isset($_POST['confirm_booking'])) {
    if ($remaining_room > 0) {
        $user_id = $_SESSION['user_id'];
        
        // INSERT ลงฐานข้อมูล (ใช้ bk_...)
        $sql_insert = "INSERT INTO bookings (user_id, room_id, bk_check_in, bk_check_out, bk_total_price, bk_status) 
                       VALUES ('$user_id', '$room_id', '$check_in', '$check_out', '$total_price', 'pending')";
        
        if ($conn->query($sql_insert)) {
            // *** จุดสำคัญ: ดึง ID ล่าสุด แล้วเด้งไปหน้าจ่ายเงินทันที ***
            $last_id = $conn->insert_id;
            header("Location: payment.php?booking_id=" . $last_id);
            exit(); 
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<script>alert('ห้องเต็มแล้ว');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการจอง</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
            <h3 class="text-center mb-4">ยืนยันรายละเอียด</h3>
            
            <div class="mb-3">
                <h5>ห้อง: <?php echo $room['room_name']; ?></h5>
                <p>เช็คอิน: <?php echo date('d/m/Y', strtotime($check_in)); ?></p>
                <p>เช็คเอาท์: <?php echo date('d/m/Y', strtotime($check_out)); ?></p>
                <p>จำนวน: <?php echo $days; ?> คืน</p>
                <h4 class="text-success">รวม: <?php echo number_format($total_price); ?> บาท</h4>
            </div>

            <form method="post">
                <button type="submit" name="confirm_booking" class="btn btn-primary w-100 btn-lg">
                    ยืนยันและชำระเงิน
                </button>
                <a href="index.php" class="btn btn-link w-100 mt-2">ยกเลิก</a>
            </form>
        </div>
    </div>
</body>
</html>