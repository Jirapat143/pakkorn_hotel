<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
if (!isset($_GET['id'])) { header("Location: manage_rooms.php"); exit(); }

$id = $_GET['id'];

// --- ฟังก์ชันลบรูป Gallery ทีละรูป ---
if (isset($_GET['del_gl'])) {
    $gl_id = $_GET['del_gl'];
    $conn->query("DELETE FROM room_gallery WHERE gl_id = '$gl_id'");
    echo "<script>window.location='edit_room.php?id=$id';</script>"; 
}

// --- ฟังก์ชันอัปเดตข้อมูลห้อง ---
if (isset($_POST['update_room'])) {
    $r_name = $_POST['room_name'];
    $r_type = $_POST['room_type']; // <--- 1. รับค่าประเภทห้อง
    $r_stock = $_POST['room_stock'];
    $r_price = $_POST['room_price'];
    $r_desc = $_POST['room_desc'];

    // อัปเดตรูปปก (ถ้าเลือกใหม่)
    $img_sql = "";
    if($_FILES['room_image']['name'] != "") {
        $cover_name = "cover_" . time() . "_" . basename($_FILES["room_image"]["name"]);
        move_uploaded_file($_FILES["room_image"]["tmp_name"], "../uploads/".$cover_name);
        $img_sql = ", room_image = '$cover_name'";
    }

    // 2. เพิ่ม room_type ลงในคำสั่ง SQL Update
    $sql = "UPDATE rooms SET 
            room_name='$r_name', 
            room_type='$r_type', 
            room_stock='$r_stock', 
            room_price='$r_price', 
            room_desc='$r_desc' 
            $img_sql 
            WHERE room_id='$id'";
    
    if ($conn->query($sql)) {
        // อัปโหลด Gallery เพิ่มเติม
        if(isset($_FILES['gallery']['name'])) {
            $count = count($_FILES['gallery']['name']);
            for($i=0; $i<$count; $i++) {
                if($_FILES['gallery']['name'][$i] != "") {
                    $new_gl = "gl_" . time() . "_" . $i . "_" . basename($_FILES['gallery']['name'][$i]);
                    move_uploaded_file($_FILES['gallery']['tmp_name'][$i], "../uploads/".$new_gl);
                    $conn->query("INSERT INTO room_gallery (room_id, gl_image) VALUES ('$id', '$new_gl')");
                }
            }
        }
        echo "<script>alert('✅ บันทึกการแก้ไขเรียบร้อย'); window.location='manage_rooms.php';</script>";
    }
}

$row = $conn->query("SELECT * FROM rooms WHERE room_id = '$id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขห้องพัก</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">แก้ไขข้อมูลห้องพัก</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label>ชื่อห้องพัก (Room Name)</label>
                                <input type="text" name="room_name" class="form-control" value="<?php echo $row['room_name']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>ประเภทห้อง (Room Type)</label>
                                    <select name="room_type" class="form-select" required>
                                        <option value="Standard" <?php if($row['room_type']=='Standard') echo 'selected'; ?>>Superior Room</option>
                                        <option value="Deluxe" <?php if($row['room_type']=='Deluxe') echo 'selected'; ?>>Studio S Room</option>
                                        <option value="Suite" <?php if($row['room_type']=='Suite') echo 'selected'; ?>>Studio Room</option>
                                        <option value="Raft House" <?php if($row['room_type']=='Raft House') echo 'selected'; ?>>Suite Room</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>จำนวนห้อง (Stock)</label>
                                    <input type="number" name="room_stock" class="form-control" value="<?php echo $row['room_stock']; ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>ราคาต่อคืน</label>
                                <input type="number" name="room_price" class="form-control" value="<?php echo $row['room_price']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>รายละเอียด</label>
                                <textarea name="room_desc" class="form-control" rows="4"><?php echo $row['room_desc']; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label>รูปปก (เปลี่ยนใหม่ได้)</label>
                                <input type="file" name="room_image" class="form-control">
                                <img src="../uploads/<?php echo $row['room_image']; ?>" width="150" class="mt-2 rounded border">
                            </div>

                            <hr>
                            <div class="mb-3">
                                <label class="fw-bold">จัดการรูปภาพเพิ่มเติม (Gallery)</label>
                                
                                <div class="row g-2 mb-3">
                                    <?php
                                    $gl_res = $conn->query("SELECT * FROM room_gallery WHERE room_id = '$id'");
                                    if($gl_res->num_rows > 0) {
                                        while($gl = $gl_res->fetch_assoc()) {
                                            echo '<div class="col-3 col-md-2 position-relative">';
                                            echo '<img src="../uploads/'.$gl['gl_image'].'" class="img-fluid rounded border">';
                                            echo '<a href="edit_room.php?id='.$id.'&del_gl='.$gl['gl_id'].'" class="position-absolute top-0 end-0 badge bg-danger text-decoration-none" onclick="return confirm(\'ลบรูปนี้?\')">x</a>';
                                            echo '</div>';
                                        }
                                    } else {
                                        echo '<p class="text-muted small">ยังไม่มีรูปเพิ่มเติม</p>';
                                    }
                                    ?>
                                </div>

                                <label>อัปโหลดรูปเพิ่ม (เลือกได้หลายไฟล์)</label>
                                <input type="file" name="gallery[]" class="form-control" multiple>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="manage_rooms.php" class="btn btn-secondary">ยกเลิก</a>
                                <button type="submit" name="update_room" class="btn btn-warning fw-bold">บันทึกการแก้ไข</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>