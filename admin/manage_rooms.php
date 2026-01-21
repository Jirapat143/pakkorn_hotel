<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

// --- 1. สร้างตัวแปรสำหรับ "แปลชื่อประเภทห้อง" (Mapping) ---
// Format: "ค่าใน DB" => "ชื่อที่จะโชว์"
$room_type_map = [
    'Standard'   => 'Superior Room',
    'Deluxe'     => 'Studio S Room',
    'Suite'      => 'Studio Room',
    'Raft House' => 'Suite Room'
];
// -----------------------------------------------------

// --- เพิ่มข้อมูล ---
if (isset($_POST['add_room'])) {
    $r_name = $_POST['room_name'];
    $r_type = $_POST['room_type']; 
    $r_stock = $_POST['room_stock'];
    $r_price = $_POST['room_price'];
    $r_desc = $_POST['room_desc'];
    
    // อัปโหลดรูปปก
    $target_dir = "../uploads/";
    $cover_name = "cover_" . time() . "_" . basename($_FILES["room_image"]["name"]);
    
    if(move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_dir.$cover_name)) {
        
        $sql = "INSERT INTO rooms (room_name, room_type, room_stock, room_price, room_desc, room_image) 
                VALUES ('$r_name', '$r_type', '$r_stock', '$r_price', '$r_desc', '$cover_name')";
        
        if ($conn->query($sql)) {
            $last_id = $conn->insert_id;
            // อัปโหลด Gallery
            if(isset($_FILES['gallery']['name'])) {
                $count = count($_FILES['gallery']['name']);
                for($i=0; $i<$count; $i++) {
                    if($_FILES['gallery']['name'][$i] != "") {
                        $new_g = "gl_" . time() . "_" . $i . "_" . basename($_FILES['gallery']['name'][$i]);
                        move_uploaded_file($_FILES['gallery']['tmp_name'][$i], "../uploads/".$new_g);
                        $conn->query("INSERT INTO room_gallery (room_id, gl_image) VALUES ('$last_id', '$new_g')");
                    }
                }
            }
            echo "<script>alert('✅ เพิ่มห้องพักเรียบร้อย'); window.location='manage_rooms.php';</script>";
        }
    }
}

// --- ลบข้อมูล ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM rooms WHERE room_id = $id");
    $conn->query("DELETE FROM room_gallery WHERE room_id = $id");
    echo "<script>alert('ลบข้อมูลเรียบร้อย'); window.location='manage_rooms.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการห้องพัก</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">PAKKORN Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active text-warning" href="manage_rooms.php">จัดการห้องพัก</a></li>
                    <li class="nav-item"><a class="nav-link" href="bookings.php">รายการจอง</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-success text-white">
                <i class="bi bi-clipboard-data"></i> สรุปสถานะห้องพักวันนี้ (Inventory Real-time)
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">ประเภทห้อง</th>
                            <th>จำนวนห้องทั้งหมด (Stock)</th>
                            <th class="text-danger">ถูกจองวันนี้</th>
                            <th class="text-success fw-bold">ว่างพร้อมขาย</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_inv = "SELECT room_type, SUM(room_stock) as total_stock FROM rooms GROUP BY room_type";
                        $res_inv = $conn->query($sql_inv);
                        $today = date('Y-m-d');

                        if($res_inv->num_rows > 0){
                            while($row = $res_inv->fetch_assoc()){
                                $type_db = $row['room_type']; // ค่าเดิมจาก DB
                                
                                // --- แปลงชื่อแสดงผล (Inventory) ---
                                $show_name = isset($room_type_map[$type_db]) ? $room_type_map[$type_db] : $type_db; 

                                $total = $row['total_stock'];

                                $sql_booked = "SELECT COUNT(*) as cnt FROM bookings b 
                                               JOIN rooms r ON b.room_id = r.room_id 
                                               WHERE r.room_type = '$type_db' 
                                               AND b.bk_status IN ('pending', 'confirmed') 
                                               AND '$today' BETWEEN b.bk_check_in AND DATE_SUB(b.bk_check_out, INTERVAL 1 DAY)";
                                
                                $booked = $conn->query($sql_booked)->fetch_assoc()['cnt'];
                                $available = $total - $booked;

                                echo "<tr>";
                                echo "<td class='text-start ps-4 fw-bold'>$show_name</td>"; // ใช้ชื่อที่แปลงแล้ว
                                echo "<td>$total</td>";
                                echo "<td class='text-danger'>$booked</td>";
                                echo "<td><span class='badge bg-success px-3'>$available</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>ยังไม่มีข้อมูลห้องพัก</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">เพิ่มห้องพักใหม่</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-2">
                                <label>ชื่อห้อง (สำหรับแสดงผล)</label>
                                <input type="text" name="room_name" class="form-control" placeholder="เช่น Deluxe Garden View" required>
                            </div>
                            
                            <div class="mb-2">
                                <label>ประเภทห้อง (สำหรับจัดกลุ่ม)</label>
                                <select name="room_type" class="form-select" required>
                                    <option value="">-- เลือกประเภท --</option>
                                    <option value="Standard">Superior Room</option>
                                    <option value="Deluxe">Studio S Room</option>
                                    <option value="Suite">Studio Room</option>
                                    <option value="Raft House">Suite Room</option>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="fw-bold text-danger">จำนวนห้อง (Stock)</label>
                                <input type="number" name="room_stock" class="form-control" placeholder="เช่น 5" required>
                            </div>
                            <div class="mb-2"><label>ราคา</label><input type="number" name="room_price" class="form-control" required></div>
                            <div class="mb-2"><label>รายละเอียด</label><textarea name="room_desc" class="form-control"></textarea></div>
                            <div class="mb-2"><label>รูปปก</label><input type="file" name="room_image" class="form-control" required></div>
                            <div class="mb-3"><label>รูป Gallery</label><input type="file" name="gallery[]" class="form-control" multiple></div>

                            <button type="submit" name="add_room" class="btn btn-primary w-100">บันทึกข้อมูล</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ห้องพัก</th>
                                    <th>ประเภท</th>
                                    <th>โควต้า</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT * FROM rooms ORDER BY room_type ASC");
                                while($row = $res->fetch_assoc()) {
                                    $type_db = $row['room_type'];
                                    
                                    // --- แปลงชื่อแสดงผล (ตารางรายการ) ---
                                    $show_name = isset($room_type_map[$type_db]) ? $room_type_map[$type_db] : $type_db;

                                    echo "<tr>";
                                    echo "<td>
                                            <div class='d-flex align-items-center'>
                                                <img src='../uploads/".$row['room_image']."' width='50' class='rounded me-2'>
                                                <div>
                                                    <b>".$row['room_name']."</b><br>
                                                    <small>".number_format($row['room_price'])." บ.</small>
                                                </div>
                                            </div>
                                          </td>";
                                    // แสดงชื่อประเภทห้องที่แปลงแล้ว
                                    echo "<td><span class='badge bg-secondary'>".$show_name."</span></td>";
                                    echo "<td><span class='badge bg-info text-dark'>".$row['room_stock']."</span></td>";
                                    echo "<td>
                                            <a href='edit_room.php?id=".$row['room_id']."' class='btn btn-sm btn-warning'><i class='bi bi-pencil'></i></a>
                                            <a href='?delete_id=".$row['room_id']."' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"ยืนยันลบ?\")'><i class='bi bi-trash'></i></a>
                                          </td>";
                                    echo "</tr>";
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