<?php
session_start();
require_once 'db.php';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAKKORN HOTEL - ความหรูหราใจกลางเมือง</title>
    
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* --- 1. การตั้งค่าพื้นฐานและฟอนต์ --- */
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8f9fa; /* สีพื้นหลังขาวควันบุหรี่ */
            color: #333;
        }

        /* --- 2. ชุดสี Luxury (Navy & Gold) --- */
        :root {
            --primary-color: #43474D; /* น้ำเงินเข้ม (Navy Blue) */
            --accent-color: #c5a059;  /* สีทอง (Gold) */
            --text-light: #f8f9fa;
        }

        /* --- 3. Navbar ปรับแต่งพิเศษ --- */
        .navbar-custom {
            background-color: var(--primary-color);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
            color: var(--accent-color) !important;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 400;
        }
        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        /* --- 4. Hero Slider (ส่วนแบนเนอร์รูปภาพ) --- */
        .carousel-item {
            height: 550px; /* ความสูงของแบนเนอร์ */
        }
        .carousel-item img {
            height: 100%;
            object-fit: cover; /* ป้องกันรูปเบี้ยว */
            filter: brightness(0.6); /* ทำให้รูปมืดลงนิดนึง เพื่อให้ตัวหนังสือเด่น */
        }
        .carousel-caption {
            bottom: 35%;
        }
        .carousel-caption h1 {
            font-size: 3.5rem;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            letter-spacing: 2px;
        }
        .btn-booking-main {
            background-color: var(--accent-color);
            color: #fff;
            padding: 12px 30px;
            border-radius: 0; /* ปุ่มเหลี่ยมดูทางการ */
            font-size: 1.1rem;
            border: none;
            transition: 0.3s;
        }
        .btn-booking-main:hover {
            background-color: #b08d4b;
            color: #fff;
            transform: translateY(-2px);
        }

        /* --- 5. Room Cards (การ์ดห้องพัก) --- */
        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            position: relative;
            display: inline-block;
            margin-bottom: 3rem;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: var(--accent-color);
            margin: 10px auto 0;
        }
        .card-custom {
            border: none;
            border-radius: 0; /* ไม่เอามุมมน เพื่อความ Modern */
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }
        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .card-img-top {
            height: 250px;
            object-fit: cover;
            transition: 0.5s;
        }
        .card-custom:hover .card-img-top {
            transform: scale(1.05); /* รูปขยายเมื่อเอาเมาส์ชี้ */
        }
        .room-price {
            color: var(--primary-color);
            font-size: 1.4rem;
            font-weight: 600;
        }
        .btn-outline-custom {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 0;
            padding: 8px 20px;
        }
        .btn-outline-custom:hover {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-building"></i> PAKKORN HOTEL
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item me-3">
                            <span class="text-white">ยินดีต้อนรับ, <?php echo $_SESSION['user_name']; ?></span>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="my_bookings.php">ประวัติการจอง</a></li>
                        <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2 rounded-0" href="logout.php">LOGOUT</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">เข้าสู่ระบบ</a></li>
                        <li class="nav-item"><a class="btn btn-booking-main btn-sm ms-2" href="register.php">สมัครสมาชิก</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/banner1.jpg" class="block w-100" > 
            </div>
            <div class="carousel-item">
                <img src="images/banner2.jpg" class="d-block w-100" >
            </div>
            <div class="carousel-item">
                <img src="images/banner3.jpg" class="d-block w-100">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container mt-5 mb-5" id="rooms-section">
        <div class="text-center">
            <h2 class="section-title">ห้องพักและราคา</h2>
            <p class="text-muted">เลือกห้องพักที่เหมาะกับไลฟ์สไตล์ของคุณ</p>
        </div>
        
        <div class="row mt-4">
            <?php
            $sql = "SELECT * FROM rooms WHERE room_status = 'available' ORDER BY room_price ASC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-custom h-100">
                        <div class="overflow-hidden position-relative">
                            <img src="uploads/<?php echo $row['room_image']; ?>" class="card-img-top" alt="<?php echo $row['room_name']; ?>">
                            <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 fw-bold">
                                ว่าง
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-dark"><?php echo $row['room_name']; ?></h5>
                            <p class="text-muted small mb-2"><i class="bi bi-tag-fill"></i> <?php echo $row['room_type']; ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <span class="room-price"><?php echo number_format($row['room_price']); ?></span>
                                    <span class="text-muted small"> THB / คืน</span>
                                </div>
                            </div>
                            <hr class="my-3" style="opacity: 0.1;">
                            <a href="room_details.php?id=<?php echo $row['room_id']; ?>" class="btn btn-outline-custom w-100">ดูรายละเอียด</a>
                        </div>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<div class='col-12 text-center py-5'><p class='text-muted'>- ขณะนี้ห้องพักเต็มหมดแล้ว -</p></div>";
            }
            ?>
        </div>
    </div>

    <footer style="background-color: var(--primary-color); color: white; padding: 60px 0 30px;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-warning mb-3">PAKKORN HOTEL</h5>
                    <p class="small text-white-50">โรงแรมหรูใจกลางเมือง ที่มอบประสบการณ์การพักผ่อนที่ดีที่สุด พร้อมการบริการระดับพรีเมียม</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">ติดต่อเรา</h5>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 2GGJ+G7 เลขที่ 7 ถ. แสงชูโต ตำบล บ้านเหนือ อำเภอเมืองกาญจนบุรี กาญจนบุรี 71000</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> 098-398-1520</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> 66202040038@kanvc.ac.th</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-md-end">
                    <h5 class="text-white mb-3">ติดตามเรา</h5>
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-line"></i></a>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center small text-white-50">
                &copy; 66202040038@kanvc.ac.th
            </div>
        </div>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>