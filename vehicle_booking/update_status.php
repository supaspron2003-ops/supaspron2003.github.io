<?php
include 'db.php';
$id = $_GET['id'];
$status = $_GET['status'];
if($status == 'คืนแล้ว'){
    $sql = "UPDATE bookings SET status=?, return_date=CURDATE() WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("si", $status, $id);
} else {
    $sql = "UPDATE bookings SET status=? WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("si", $status, $id);
}
$stmt->execute();
header("Location: admin.php");
?>