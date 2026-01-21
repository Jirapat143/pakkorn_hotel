<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 1. ดึงจำนวนจองที่รอตรวจสอบ
$sql_pending = "SELECT COUNT(*) as cnt FROM bookings WHERE bk_status = 'pending'";
$res_pending = $conn->query($sql_pending);
$count_pending = $res_pending->fetch_assoc()['cnt'];

// 2. ดึงจำนวนห้องว่างทั้งหมด
$sql_avail = "SELECT COUNT(*) as cnt FROM rooms WHERE room_status = 'available'";
$res_avail = $conn->query($sql_avail);
$count_avail = $res_avail->fetch_assoc()['cnt'];

// 3. ดึงจำนวนห้องว่างแยกตามประเภท
$sql_type = "SELECT room_type, COUNT(*) as qty FROM rooms WHERE room_status = 'available' GROUP BY room_type";
$res_type = $conn->query($sql_type);

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">PAKKORN Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active fw-bold text-warning" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_rooms.php">จัดการห้องพัก</a></li>
                    <li class="nav-item"><a class="nav-link" href="bookings.php">รายการจองห้องพัก</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="navbar-text text-white me-3">Admin: <?php echo $_SESSION['admin_name']; ?></span>
                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <h3 class="mb-4"><i class="bi bi-speedometer2"></i> ภาพรวมระบบ</h3>

        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-warning h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-dark">การจองรอตรวจสอบ</h6>
                                <h2 class="display-4 fw-bold text-dark"><?php echo $count_pending; ?></h2>
                            </div>
                            <i class="bi bi-clock-history text-dark" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="bookings.php" class="text-dark text-decoration-none small">ไปจัดการการจอง <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-success h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">ห้องว่าง</h6>
                                <h2 class="display-4 fw-bold"><?php echo $count_avail; ?></h2>
                            </div>
                            <i class="bi bi-house-check" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="manage_rooms.php" class="text-white text-decoration-none small">ดูห้องพักทั้งหมด <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold">
                        <i class="bi bi-pie-chart"></i> สถานะห้องว่างรายประเภท
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php 
                        if ($res_type->num_rows > 0) {
                            while($row = $res_type->fetch_assoc()) {
                        ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?php echo $row['room_type']; ?>
                                <span class="badge bg-primary rounded-pill"><?php echo $row['qty']; ?> ห้อง</span>
                            </li>
                        <?php 
                            }
                        } else {
                            echo "<li class='list-group-item text-center text-muted'>ไม่มีห้องว่าง</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <div class="col-md-8 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-list-ul"></i> การจองล่าสุด (5 รายการ)</span>
                        <a href="bookings.php" class="btn btn-sm btn-outline-primary">ดูทั้งหมด</a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ลูกค้า</th>
                                    <th>ห้องพัก</th>
                                    <th>เข้าพัก</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // ดึงแค่ 5 รายการล่าสุด
                                $sql_recent = "SELECT bookings.*, users.user_fullname, rooms.room_name 
                                               FROM bookings 
                                               JOIN users ON bookings.user_id = users.user_id
                                               JOIN rooms ON bookings.room_id = rooms.room_id
                                               ORDER BY bk_id DESC LIMIT 5";
                                $res_recent = $conn->query($sql_recent);

                                if ($res_recent->num_rows > 0) {
                                    while($row = $res_recent->fetch_assoc()) {
                                        $status_badge = "";
                                        if($row['bk_status'] == 'pending') $status_badge = "<span class='badge bg-warning text-dark'>รอตรวจสอบ</span>";
                                        elseif($row['bk_status'] == 'confirmed') $status_badge = "<span class='badge bg-success'>ยืนยัน</span>";
                                        else $status_badge = "<span class='badge bg-secondary'>ยกเลิก</span>";
                                ?>
                                    <tr>
                                        <td><?php echo $row['user_fullname']; ?></td>
                                        <td><?php echo $row['room_name']; ?></td>
                                        <td><?php echo date('d/m', strtotime($row['bk_check_in'])); ?></td>
                                        <td><?php echo $status_badge; ?></td>
                                    </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center py-3'>ยังไม่มีข้อมูล</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>