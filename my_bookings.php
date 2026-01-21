<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- ส่วนจัดการ ยกเลิกการจอง (เพิ่มใหม่) ---
if (isset($_POST['cancel_booking'])) {
    $cancel_id = $_POST['booking_id'];
    
    // อัปเดตสถานะเป็น cancelled เฉพาะที่เป็นของ User คนนี้
    $sql_cancel = "UPDATE bookings SET bk_status = 'cancelled' WHERE bk_id = ? AND user_id = ?";
    $stmt_cancel = $conn->prepare($sql_cancel);
    $stmt_cancel->bind_param("ii", $cancel_id, $user_id);
    
    if ($stmt_cancel->execute()) {
        echo "<script>alert('ยกเลิกการจองเรียบร้อยแล้ว'); window.location='my_bookings.php';</script>";
    }
}

// --- ดึงข้อมูลการจอง ---
$sql = "SELECT b.*, r.room_name, r.room_image 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.room_id 
        WHERE b.user_id = ? 
        ORDER BY b.bk_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการจองของฉัน</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">River Kwai City</a>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>ประวัติการจองของฉัน</h3>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-house-door"></i> กลับหน้าหลัก
            </a>
        </div>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="row">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-12 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="uploads/<?php echo $row['room_image']; ?>" class="img-fluid rounded" alt="Room">
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="card-title"><?php echo $row['room_name']; ?></h5>
                                        <p class="text-muted mb-1">
                                            เช็คอิน: <?php echo date('d/m/Y', strtotime($row['bk_check_in'])); ?> <br>
                                            เช็คเอาท์: <?php echo date('d/m/Y', strtotime($row['bk_check_out'])); ?>
                                        </p>
                                        <h6 class="text-primary">ราคารวม: <?php echo number_format($row['bk_total_price']); ?> บาท</h6>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        
                                        <?php if ($row['bk_status'] == 'pending'): ?>
                                            <span class="badge bg-warning text-dark mb-2">รอชำระเงิน</span><br>
                                            
                                            <div class="d-grid gap-2 d-md-block">
                                                <a href="payment.php?booking_id=<?php echo $row['bk_id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-qr-code"></i> จ่ายเงิน
                                                </a>

                                                <form method="post" style="display:inline;" onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะยกเลิกการจองนี้?');">
                                                    <input type="hidden" name="booking_id" value="<?php echo $row['bk_id']; ?>">
                                                    <button type="submit" name="cancel_booking" class="btn btn-outline-danger btn-sm">
                                                        ยกเลิก
                                                    </button>
                                                </form>
                                            </div>

                                        <?php elseif ($row['bk_status'] == 'waiting_approval'): ?>
                                            <span class="badge bg-info text-dark">รอแอดมินตรวจสอบ</span>
                                        <?php elseif ($row['bk_status'] == 'paid'): ?>
                                            <span class="badge bg-success">จองสำเร็จ (จ่ายแล้ว)</span>
                                        <?php elseif ($row['bk_status'] == 'cancelled'): ?>
                                            <span class="badge bg-secondary">ยกเลิกแล้ว</span>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-secondary text-center">คุณยังไม่มีการจองห้องพัก</div>
        <?php endif; ?>
    </div>
</body>
</html>