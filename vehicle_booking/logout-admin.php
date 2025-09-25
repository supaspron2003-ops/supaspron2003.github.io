<?php
session_start();

// ลบ session ของ admin
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);

// ลบ session ของผู้ใช้ (optional)
unset($_SESSION['user_id']);
unset($_SESSION['citizen_id']);

// ทำลาย session ทั้งหมด
session_destroy();

// Redirect ไปหน้า login-admin.php
header("Location: login-admin.php");
exit;
