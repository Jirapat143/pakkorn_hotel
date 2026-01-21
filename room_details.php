<?php
session_start();
require_once 'db.php';

// รับค่า ID ห้องพักจาก URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$room_id = $_GET['id'];

// ดึงข้อมูลห้องพัก
$sql = "SELECT * FROM rooms WHERE room_id = '$room_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('ไม่พบข้อมูลห้องพัก'); window.location='index.php';</script>";
    exit();
}

$room = $result->fetch_assoc();

// เตรียมดึงรูป Gallery ไว้ใช้หลายที่ (ทั้งหน้าจอและใน Popup)
$sql_gl = "SELECT * FROM room_gallery WHERE room_id = '$room_id'";
$result_gl = $conn->query($sql_gl);
$images_array = []; // เก็บพาธรูปใส่ Array ไว้เพื่อให้วนลูปง่ายๆ
if($result_gl->num_rows > 0){
    while($gl = $result_gl->fetch_assoc()){
        $images_array[] = 'uploads/' . $gl['gl_image'];
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $room['room_name']; ?> - River Kwai City Hotel</title>
    
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* --- ก๊อปปี้สไตล์ Luxury มาจากหน้า Index --- */
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        :root {
            --primary-color: #43474D; /* Navy */
            --accent-color: #c5a059;  /* Gold */
        }

        /* Navbar Style */
        .navbar-custom {
            background-color: var(--primary-color);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-weight: 600;
            color: var(--accent-color) !important;
            text-transform: uppercase;
        }
        .nav-link { color: rgba(255,255,255,0.8) !important; }
        .nav-link:hover { color: var(--accent-color) !important; }

        /* ส่วนรายละเอียดห้องพัก */
        .room-title {
            color: var(--primary-color);
            font-weight: 600;
        }
        .price-tag {
            color: var(--accent-color);
            font-size: 2rem;
            font-weight: 600;
        }
        
        /* สไตล์รูปภาพ Gallery บนหน้าจอ */
        .main-img-container {
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        .main-img-container img {
            transition: 0.5s;
        }
        .main-img-container:hover img {
            transform: scale(1.02);
        }
        /* ไอคอนแว่นขยายตรงกลางรูปหลัก */
        .zoom-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            color: white;
            opacity: 0;
            transition: 0.3s;
            background: rgba(0,0,0,0.3);
            padding: 10px 20px;
            border-radius: 5px;
        }
        .main-img-container:hover .zoom-icon {
            opacity: 1;
        }

        .thumb-img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            cursor: pointer;
            transition: 0.3s;
            border: 2px solid transparent;
        }
        .thumb-img:hover {
            opacity: 0.8;
            border-color: var(--accent-color);
        }

        /* Card & Form Style */
        .card-booking {
            border: none;
            border-radius: 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .btn-gold {
            background-color: var(--accent-color);
            color: white;
            border-radius: 0;
            border: none;
            padding: 12px;
            font-weight: 500;
        }
        .btn-gold:hover {
            background-color: #b08d4b;
            color: white;
        }
        .form-control {
            border-radius: 0;
        }

        /* --- สไตล์สำหรับ Popup Gallery (Modal) --- */
        .modal-content {
            background-color: transparent;
            border: none;
        }
        .modal-body {
            padding: 0;
            position: relative;
        }
        .carousel-item img {
            max-height: 85vh; /* ไม่ให้รูปสูงเกินหน้าจอ */
            object-fit: contain; /* ให้เห็นรูปครบถ้วน ไม่โดนตัด */
            margin: auto;
        }
        /* ปุ่มปิด Popup สีทอง */
        .btn-close-white {
            position: absolute;
            top: -30px;
            right: 0;
            background-color: var(--accent-color);
            opacity: 1;
            padding: 10px;
            border-radius: 0;
            z-index: 1060;
        }
        /* ปรับแต่งปุ่มเลื่อน ซ้าย-ขวา */
        .carousel-control-prev, .carousel-control-next {
            width: 5%;
        }
        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: rgba(197, 160, 89, 0.8); /* สีทองโปร่งแสง */
            padding: 20px;
            border-radius: 50%;
        }

        /* Footer */
        footer { background-color: var(--primary-color); color: white; padding: 30px 0; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-building"></i> PAKKORN HOTEL
            </a>
            <div class="ms-auto">
                 <a href="index.php" class="btn btn-outline-light btn-sm rounded-0">กลับหน้าหลัก</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-8">
                <div class="main-img-container mb-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#galleryModal" data-bs-slide-to="0">
                    <img src="uploads/<?php echo $room['room_image']; ?>" class="img-fluid w-100" alt="Main Image">
                    <div class="zoom-icon"><i class="bi bi-search"></i></div>
                </div>
                
                <div class="row g-2">
                    <?php
                    // วนลูปแสดงรูปย่อย
                    if(count($images_array) > 0){
                        foreach($images_array as $index => $img_path){
                            // สังเกต data-bs-slide-to="$index + 1" (เพราะรูปหลักคือ 0)
                            echo '<div class="col-3 col-md-2">';
                            echo '<img src="'.$img_path.'" class="thumb-img shadow-sm" data-bs-toggle="modal" data-bs-target="#galleryModal" data-bs-slide-to="'.($index + 1).'">';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-booking p-4 shadow-sm">
                    <h1 class="room-title h2 mb-2"><?php echo $room['room_name']; ?></h1>
                    <p class="text-muted mb-3"><i class="bi bi-tag"></i> <?php echo $room['room_type']; ?></p>
                    
                    <div class="price-tag mb-3">
                        <?php echo number_format($room['room_price']); ?>
                        <span class="text-muted fs-6 fw-normal"> THB / คืน</span>
                    </div>
                    
                    <hr style="opacity: 0.1;">
                    <p class="text-secondary small mb-4" style="line-height: 1.8;">
                        <?php echo nl2br($room['room_desc']); ?>
                    </p>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="alert alert-light border mb-4" style="border-color: var(--accent-color) !important;">
                            <small class="text-dark">คุณกำลังทำรายการในชื่อ: <br><strong><?php echo $_SESSION['user_name']; ?></strong></small>
                        </div>
                        
                        <form action="booking_confirm.php" method="get">
                            <input type="hidden" name="room_id" value="<?php echo $room['room_id']; ?>">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">วันที่เช็คอิน</label>
                                <input type="date" name="check_in" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">วันที่เช็คเอาท์</label>
                                <input type="date" name="check_out" class="form-control" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                            </div>
                            <button type="submit" class="btn btn-gold w-100 text-uppercase ls-1">จองห้องพักตอนนี้</button>
                        </form>
                        
                    <?php else: ?>
                        <div class="alert alert-warning text-center rounded-0 small">
                            <i class="bi bi-exclamation-triangle me-2"></i> กรุณาเข้าสู่ระบบก่อนทำการจอง
                        </div>
                        <a href="login.php" class="btn btn-gold w-100 text-uppercase ls-1">เข้าสู่ระบบ / สมัครสมาชิก</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-white-50 small">
        <div class="container">
            &copy; 66202040038@kanvc.ac.th
        </div>
    </footer>


    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl"> <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

                    <div id="carouselPopup" class="carousel slide Carousel-fade" data-bs-ride="false">
                        <div class="carousel-inner">
                            
                            <div class="carousel-item active">
                                <img src="uploads/<?php echo $room['room_image']; ?>" class="d-block" alt="Main Image">
                            </div>

                            <?php
                            if(count($images_array) > 0){
                                foreach($images_array as $img_path){
                                    echo '<div class="carousel-item">';
                                    echo '<img src="'.$img_path.'" class="d-block" alt="Gallery Image">';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPopup" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselPopup" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>

    <script>
        // ดึง Modal Element
        var galleryModal = document.getElementById('galleryModal');
        // ดึง Carousel Element ที่อยู่ข้างใน
        var carouselPopup = document.getElementById('carouselPopup');
        // สร้าง Instance ของ Bootstrap Carousel
        var carousel = new bootstrap.Carousel(carouselPopup);

        // เมื่อ Modal กำลังจะถูกเปิด
        galleryModal.addEventListener('show.bs.modal', function (event) {
            // ดึง Element ที่ถูกคลิก (รูปภาพบนหน้าจอ)
            var triggerElement = event.relatedTarget;
            // ดึงค่าดัชนี (index) จาก data-bs-slide-to
            var slideIndex = triggerElement.getAttribute('data-bs-slide-to');
            
            // สั่งให้ Carousel เลื่อนไปที่ดัชนีนั้นทันที
            carousel.to(slideIndex);
        });
    </script>

</body>
</html>