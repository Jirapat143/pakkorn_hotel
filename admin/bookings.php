<?php
session_start();
require_once '../db.php'; 

// ตรวจสอบว่าเป็น Admin หรือไม่ (ป้องกันคนรู้ Path เข้ามา)
// if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

// --- ส่วนอัปเดตสถานะ ---
if (isset($_POST['update_status'])) {
    $bk_id = $_POST['booking_id'];
    $status = $_POST['status'];
    
    $sql_update = "UPDATE bookings SET bk_status = '$status' WHERE bk_id = '$bk_id'";
    
    if ($conn->query($sql_update)) {
        echo "<script>alert('อัปเดตสถานะเรียบร้อย'); window.location='bookings.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// --- ดึงรายการจอง ---
$sql = "SELECT b.*, u.user_fullname, r.room_name 
        FROM bookings b 
        LEFT JOIN users u ON b.user_id = u.user_id 
        LEFT JOIN rooms r ON b.room_id = r.room_id 
        ORDER BY b.bk_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการการจอง - Admin</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <a class="navbar-brand" href="index.php">PAKKORN Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_rooms.php">จัดการห้องพัก</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-bold text-warning" href="bookings.php">รายการจองห้องพัก</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="navbar-text text-white me-3">
                        Admin: <?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'; ?>
                    </span>
                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="card shadow mb-5">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 text-primary"><i class="bi bi-list-check"></i> รายการจองห้องพักทั้งหมด</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>ID</th>
                                <th>ลูกค้า</th>
                                <th>ห้องพัก</th>
                                <th>ยอดเงิน</th>
                                <th>วันที่จอง</th>
                                <th>สลิปโอนเงิน</th>
                                <th>สถานะปัจจุบัน</th>
                                <th width="200">จัดการสถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted">#<?php echo $row['bk_id']; ?></td>
                                <td><?php echo isset($row['user_fullname']) ? $row['user_fullname'] : 'ไม่ระบุ'; ?></td>
                                <td><?php echo $row['room_name']; ?></td>
                                <td class="text-end fw-bold text-success"><?php echo number_format($row['bk_total_price']); ?> ฿</td>
                                <td class="text-center" style="font-size: 0.9rem;">
                                    <span class="text-primary">เข้า:</span> <?php echo date('d/m/y', strtotime($row['bk_check_in'])); ?><br>
                                    <span class="text-danger">ออก:</span> <?php echo date('d/m/y', strtotime($row['bk_check_out'])); ?>
                                </td>
                                
                                <td class="text-center">
                                    <?php if(!empty($row['payment_slip'])): ?>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#slipModal"
                                                onclick="showSlip('../uploads/slips/<?php echo $row['payment_slip']; ?>')">
                                            ดูสลิป
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="text-center">
                                    <?php 
                                        $st = $row['bk_status'];
                                        $color = 'secondary';
                                        $text_th = $st;

                                        if($st == 'paid') { $color = 'success'; $text_th = 'ชำระแล้ว'; }
                                        elseif($st == 'waiting_approval') { $color = 'warning'; $text_th = 'รอตรวจสอบ'; }
                                        elseif($st == 'pending') { $color = 'secondary'; $text_th = 'รอชำระ'; }
                                        elseif($st == 'cancelled') { $color = 'danger'; $text_th = 'ยกเลิก'; }
                                        
                                        echo "<span class='badge bg-$color'>$text_th</span>";
                                    ?>
                                </td>
                                
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['bk_id']; ?>">
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="pending" <?php if($st=='pending') echo 'selected'; ?>>รอชำระ</option>
                                            <option value="waiting_approval" <?php if($st=='waiting_approval') echo 'selected'; ?>>รอตรวจสอบ</option>
                                            <option value="paid" <?php if($st=='paid') echo 'selected'; ?>>อนุมัติ</option>
                                            <option value="cancelled" <?php if($st=='cancelled') echo 'selected'; ?>>ยกเลิก</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-primary">บันทึก</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="slipModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> 
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">หลักฐานการโอนเงิน</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center bg-dark">
                    <img id="modalSlipImage" src="" class="img-fluid rounded" alt="Slip Image" style="max-height: 80vh;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSlip(imageUrl) {
            document.getElementById('modalSlipImage').src = imageUrl;
        }
    </script>
</body>
</html>