<?php
session_start();
session_destroy();
header("Location: login.php"); // เด้งกลับไปหน้า login ของแอดมิน
?>