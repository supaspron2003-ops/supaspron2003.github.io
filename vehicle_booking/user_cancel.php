<?php
include 'db.php';
session_start();

if(!isset($_SESSION['citizen_id'])){
    die("ไม่สามารถเข้าถึงได้");
}

$id = $_GET['id'];
$citizen_id = $_SESSION['citizen_id'];

// อัปเดตสถานะเป็นยกเลิกเฉพาะการจองของผู้ใช้งาน
$stmt = $mysqli->prepare("UPDATE bookings SET status='ยกเลิก' WHERE id=? AND citizen_id=?");
$stmt->bind_param("is",$id,$citizen_id);
$stmt->execute();

header("Location: user_dashboard.php");
?>
