<?php
session_start();

// 1. ล้างค่าตัวแปร Session ทั้งหมด
session_unset();

// 2. ทำลาย Session ทิ้ง
session_destroy();

// 3. แจ้งเตือนและดีดกลับไปหน้า Login (หรือหน้า index.php ก็ได้)
echo "<script>
    alert('ออกจากระบบเรียบร้อยแล้ว');
    window.location = 'login.php'; 
</script>";
?>