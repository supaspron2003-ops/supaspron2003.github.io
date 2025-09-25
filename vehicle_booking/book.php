<?php
session_start();
include 'db.php';

// ต้อง login ก่อน
if(!isset($_SESSION['user_id'])){
    die("⚠️ กรุณาเข้าสู่ระบบก่อน");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $citizen_id = $_SESSION['user_id']; // ใช้ citizen_id แทน user_id
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $vehicle_id = $_POST['vehicle_id'];
    $date = $_POST['date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $status = "รออนุมัติ";

    // insert ลง bookings
    $stmt = $mysqli->prepare("INSERT INTO bookings 
        (citizen_id, first_name, last_name, phone, vehicle_id, date, start_time, end_time, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssissss", $citizen_id, $first_name, $last_name, $phone, $vehicle_id, $date, $start_time, $end_time, $status);

    if($stmt->execute()){
        // ✅ กลับไปหน้า index.php พร้อมข้อความสำเร็จ
        header("Location: index.php?success=1");
        exit;
    }else{
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }

    $stmt->close();
    $mysqli->close();
}
