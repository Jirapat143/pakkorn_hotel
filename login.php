<?php
session_start();
require_once 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // แก้ชื่อคอลัมน์ตรงนี้
    $sql = "SELECT * FROM users WHERE user_username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // แก้ชื่อคอลัมน์ตอนดึงค่ามาเช็ค
        if (password_verify($password, $row['user_password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_name'] = $row['user_fullname'];
            header("Location: index.php");
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง');</script>";
        }
    } else {
        echo "<script>alert('ไม่พบผู้ใช้งานนี้');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow"> <div class="card-header bg-success text-white">เข้าสู่ระบบลูกค้า</div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            
                            <div class="mb-2">
                                <label>Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="user_pass" class="form-control" required>
                                    <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="text-end mb-3">
                                <a href="forgot_password.php" class="text-muted small text-decoration-none">ลืมรหัสผ่าน?</a>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
                        </form>
                        <p class="mt-3 text-center">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิกใหม่</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('user_pass');
        const icon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            passwordInput.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    }
    </script>
</body>
</html>