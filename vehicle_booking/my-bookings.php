<?php
session_start();
include 'db.php';

// ตรวจสอบว่าผู้ใช้ล็อกอินแล้วหรือยัง
if(!isset($_SESSION['user_id'])){
    die("⚠️ กรุณาเข้าสู่ระบบก่อน");
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? "";

// ดึงรายการจองของผู้ใช้งาน
$sql = "SELECT b.*, v.name AS vehicle_name, v.license_plate
        FROM bookings b
        JOIN vehicles v ON b.vehicle_id = v.id
        WHERE b.citizen_id = ?
        ORDER BY b.date DESC, b.start_time ASC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายการจองของฉัน</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body {
    font-family: 'Sarabun', sans-serif;
    background: linear-gradient(135deg, #c9eaff, #e6d4ff, #ffe6f7);
    min-height: 100vh;
}

/* Sidebar */
#sidebar { 
    position: fixed; 
    left: -250px; 
    top: 0; 
    width: 250px; 
    height: 100%; 
    background: linear-gradient(135deg, #7f00ff, #e100ff); 
    color: white; 
    transition: 0.3s; 
    padding-top: 60px; 
    display:flex; 
    flex-direction:column; 
    justify-content:space-between; 
    z-index:1000; 
}
#sidebar.active { left:0; }
#sidebar .nav-link { color:white; font-weight:500; margin:10px 0; display:flex; align-items:center; }
#sidebar .nav-link:hover { background: rgba(255,255,255,0.2); border-radius:8px; }

/* ปุ่มแฮมเบอร์เกอร์ */
#sidebarCollapse { 
    position: fixed; 
    top:15px; 
    left:15px; 
    z-index:1100; 
    background: linear-gradient(135deg, #7f00ff, #e100ff); 
    border:none; 
    color:white; 
    padding:10px 15px; 
    border-radius:8px; 
    cursor:pointer; 
}

/* ตาราง */
.table-container {
    border-radius: 15px;       /* มุมโค้งรอบเดียว */
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.table {
    width: 100%;
    border-collapse: collapse;
}

/* ส่วนหัว */
.table thead th {
    background-color: #00c4ff;
    color: #fff;
    text-align: center;
    padding: 12px;
    border: 1px solid #dee2e6;
}

/* แถวสลับสี */
.table tbody tr:nth-of-type(odd) {
    background-color: #35707eff; /* ฟ้าอ่อน */
}
.table tbody tr:nth-of-type(even) {
    background-color: #a0cdf5ff; /* ฟ้าเข้มอ่อน */
}

/* hover */
.table tbody tr:hover {
    background-color: #b3ffe0 !important; /* เขียวมิ้นต์ */
}

/* ช่อง */
.table td {
    padding: 10px;
    border: 1px solid #dee2e6; /* เส้นแบ่งช่องภายใน */
    text-align: center;
    vertical-align: middle;
}

/* Badge */
.status-badge { 
    font-weight: bold; 
    font-size: 0.9rem; 
    padding: 5px 12px;
    border-radius: 15px;
}

/* ปุ่ม */
.btn-sm { font-weight: bold; transition: 0.3s; }
.btn-sm:hover { transform: scale(1.05); }

/* หัวข้อ */
h2 {
    color: black;
    text-shadow: 1px 1px 3px rgba(255,255,255,0.7);
    margin-bottom: 30px;
    display:flex;
    justify-content:center;
    align-items:center;
}
</style>
</head>
<body>

<!-- ปุ่ม MENU -->
<button type="button" id="sidebarCollapse">☰ MENU</button>

<!-- Sidebar -->
<div id="sidebar">
    <div class="px-3">
        <h4 class="text-center mb-4">ระบบจองรถ</h4>
        <a class="nav-link" href="index.php"><i class="bi bi-house-door-fill me-2"></i> ฟอร์มจองรถ</a>
        <a class="nav-link" href="my-bookings.php"><i class="bi bi-journal-bookmark-fill me-2"></i> รายการของฉัน</a>
    </div>
    <div class="px-3 mb-3">
        <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout (<?= htmlspecialchars($username) ?>)</a>
    </div>
</div>

<div class="container mt-4">
    <h2 class="mb-4">🚗 รายการจองของฉัน</h2>

    <?php if($bookings->num_rows == 0): ?>
        <div class="alert alert-info">คุณยังไม่มีการจองรถ</div>
    <?php else: ?>
    <div class="table-container">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>รถ</th>
                    <th>ป้ายทะเบียน</th>
                    <th>วันที่</th>
                    <th>เวลา</th>
                    <th>สถานะ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while($b = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($b['vehicle_name']) ?></td>
                    <td><?= htmlspecialchars($b['license_plate']) ?></td>
                    <td><?= htmlspecialchars($b['date']) ?></td>
                    <td><?= date("H:i", strtotime($b['start_time'])) ?> - <?= date("H:i", strtotime($b['end_time'])) ?></td>
                    <td>
                        <?php 
                        switch($b['status']){
                            case 'รออนุมัติ': 
                                echo '<span class="badge bg-warning status-badge">รออนุมัติ</span>'; break;
                            case 'อนุมัติแล้ว': 
                                echo '<span class="badge bg-success status-badge">อนุมัติแล้ว</span>'; break;
                            case 'ยกเลิก': 
                                echo '<span class="badge bg-danger status-badge">ยกเลิก</span>'; break;
                            case 'คืนแล้ว': 
                                echo '<span class="badge bg-info text-dark status-badge">คืนแล้ว</span>'; break;
                        }
                        ?>
                    </td>
                    <td>
                        <?php if($b['status']=='รออนุมัติ'): ?>
                            <a href="user_cancel.php?id=<?= $b['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('ยืนยันยกเลิกการจองนี้?')">ยกเลิก</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('sidebarCollapse');
toggleBtn.addEventListener('click', ()=> sidebar.classList.toggle('active'));
</script>
</body>
</html>
