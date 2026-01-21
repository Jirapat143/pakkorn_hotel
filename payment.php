<?php
session_start();
require_once 'db.php';

if (!isset($_GET['booking_id'])) { header("Location: index.php"); exit(); }

$bk_id = $_GET['booking_id']; 

// ดึงข้อมูลการจอง
$sql = "SELECT * FROM bookings WHERE bk_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $bk_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking || $booking['bk_status'] == 'paid') {
    echo "<script>alert('ไม่พบรายการหรือชำระเงินแล้ว'); window.location='my_bookings.php';</script>";
    exit();
}

// ส่วนอัปโหลดสลิป
if (isset($_POST['upload_slip'])) {
    $target_dir = "uploads/slips/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true); 

    $ext = pathinfo($_FILES["slip_image"]["name"], PATHINFO_EXTENSION);
    $new_filename = "slip_" . $bk_id . "_" . time() . "." . $ext;
    
    if (move_uploaded_file($_FILES["slip_image"]["tmp_name"], $target_dir . $new_filename)) {
        $sql_update = "UPDATE bookings SET bk_status = 'waiting_approval', payment_slip = ? WHERE bk_id = ?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("si", $new_filename, $bk_id);
        $stmt->execute();
        
        echo "<script>alert('ส่งสลิปเรียบร้อย รอตรวจสอบ'); window.location='my_bookings.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ชำระเงิน</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="card mx-auto shadow" style="max-width: 500px;">
            <div class="card-header bg-primary text-white text-center">
                <h4>สแกน QR Code เพื่อชำระเงิน</h4>
            </div>
            <div class="card-body text-center">
                <h2 class="text-primary mb-3"><?php echo number_format($booking['bk_total_price'], 2); ?> บาท</h2>
                
                <img src="https://promptpay.io/0959919679/<?php echo $booking['bk_total_price']; ?>.png" width="250" class="mb-3 border p-2">
                <p>นางสาว ธนพร อินทรวัฒนา</p>

                <hr>
                <h5>แจ้งโอนเงิน</h5>
                <form method="post" enctype="multipart/form-data">
                    <input type="file" name="slip_image" class="form-control mb-3" required accept="image/*">
                    <button type="submit" name="upload_slip" class="btn btn-success w-100">ยืนยันการโอน</button>
                    
                    <a href="my_bookings.php" class="btn btn-outline-secondary w-100 mt-2">
                        ชำระเงินภายหลัง (เก็บไว้ในรายการจอง)
                    </a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>