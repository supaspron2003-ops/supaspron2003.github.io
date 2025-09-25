<?php
session_start();
include 'db.php';

// ตรวจสอบการล็อกอิน admin
$admin_logged_in = isset($_SESSION['admin_id']); 

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// ถ้า login แล้ว ดึงข้อมูลสถิติและการจอง
if($admin_logged_in){
    $total_records = $mysqli->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
    $total_pages = ceil($total_records / $limit);

    $total = $total_records;
    $pending = $mysqli->query("SELECT COUNT(*) as c FROM bookings WHERE status='รออนุมัติ'")->fetch_assoc()['c'];
    $approved = $mysqli->query("SELECT COUNT(*) as c FROM bookings WHERE status='อนุมัติแล้ว'")->fetch_assoc()['c'];
    $returned = $mysqli->query("SELECT COUNT(*) as c FROM bookings WHERE status='คืนแล้ว'")->fetch_assoc()['c'];

    $bookings = $mysqli->query("
        SELECT b.*, v.name as vehicle_name, v.license_plate 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id
        ORDER BY b.date DESC, b.start_time ASC
        LIMIT $limit OFFSET $offset
    ");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard การจองรถสำนักงาน</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    font-family: 'Sarabun', sans-serif; 
    background: linear-gradient(150deg, #B3CEE5) ;
    padding-top:70px; 
}
.navbar { 
    background: rgba(255,255,255,0.8); 
    backdrop-filter: blur(12px); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
}
.card-stats { 
    background: rgba(255, 255, 255, 0.6); 
    backdrop-filter: blur(12px); 
    border-radius:15px; 
    box-shadow:0 8px 20px rgba(0,0,0,0.2); 
    transition:0.3s; 
}
.card-stats:hover { 
    transform: translateY(-5px); 
}
.table-container {
    background: rgba(255,255,255,0.7); 
    backdrop-filter: blur(12px); 
    border-radius:15px; 
    box-shadow:0 8px 20px rgba(0,0,0,0.25); 
    padding:15px; 
    overflow:hidden; 
}
.table { 
    margin:0; 
    border-collapse:separate; 
    border-spacing:0; 
    width:100%; 
    border:2px solid rgba(0,0,0,0.15); 
    border-radius:12px; 
    overflow:hidden; 
}
/* จัดข้อความทุกคอลัมน์ตรงกลาง */
.table th, .table td {
    text-align:center;
    vertical-align:middle;
}

.table thead th { 
    background: rgba(0,196,255,0.85); 
    color:white; 
    font-size:1rem; 
    text-transform:uppercase; 
    letter-spacing:1px; 
    border:none !important; 
    padding:12px; 
}
.table tbody tr { 
    background: rgba(255,255,255,0.6); 
    transition:0.3s; 
}
.table tbody tr:hover { 
    background: rgba(179,255,224,0.8); 
}
.status-badge { 
    font-weight:bold; 
    font-size:0.9rem; 
    padding:5px 12px; 
    border-radius:15px; 
    box-shadow:0 2px 5px rgba(0,0,0,0.2); 
}
.btn-sm { 
    font-weight:bold; 
    transition:0.3s; 
}
.btn-sm:hover { 
    transform: scale(1.05); 
}
h2 { 
    color:black; 
    text-shadow:1px 1px 3px rgba(255,255,255,0.7); 
    margin-bottom:30px; 
    display:flex; 
    justify-content:center; 
    align-items:center; 
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar fixed-top navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🚗 Admin Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav me-auto"></ul>
      <?php if($admin_logged_in): ?>
        <form class="d-flex" action="logout-admin.php" method="POST">
            <button class="btn btn-outline-danger" type="submit">Logout</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>📊 การจองรถสำนักงาน</h2>

    <?php if($admin_logged_in): ?>
        <!-- Cards สถิติ -->
        <div class="row mb-4">
            <div class="col-md-3"><div class="card-stats p-3 text-center"><h5 class="card-title">รวมการจอง</h5><p class="fs-3"><?= $total ?></p></div></div>
            <div class="col-md-3"><div class="card-stats p-3 text-center"><h5 class="card-title">รออนุมัติ</h5><p class="fs-3 text-warning"><?= $pending ?></p></div></div>
            <div class="col-md-3"><div class="card-stats p-3 text-center"><h5 class="card-title">อนุมัติแล้ว</h5><p class="fs-3 text-success"><?= $approved ?></p></div></div>
            <div class="col-md-3"><div class="card-stats p-3 text-center"><h5 class="card-title">คืนแล้ว</h5><p class="fs-3 text-primary"><?= $returned ?></p></div></div>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            กรุณาเข้าสู่ระบบ Admin เพื่อดูรายละเอียด <br>
            <a href="login-admin.php" class="btn btn-primary mt-2">ไปหน้าเข้าสู่ระบบ Admin</a>
        </div>
    <?php endif; ?>

    <!-- ตารางรายการจอง -->
    <div class="table-container">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>ชื่อ-นามสกุล</th>
                    <th>รถ (ป้ายทะเบียน)</th>
                    <th>วันที่</th>
                    <th>เวลายืม - เวลาคืน</th>
                    <th>สถานะ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
            <?php if($admin_logged_in && $bookings->num_rows > 0): ?>
                <?php while($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?= $b['first_name'] ?> <?= $b['last_name'] ?></td>
                        <td><?= $b['vehicle_name'] ?> (<?= $b['license_plate'] ?>)</td>
                        <td><?= $b['date'] ?></td>
                        <td><?= date("H:i", strtotime($b['start_time'])) ?> - <?= date("H:i", strtotime($b['end_time'])) ?></td>
                        <td>
                            <?php 
                            switch($b['status']){
                                case 'รออนุมัติ': echo '<span class="badge bg-warning status-badge">รออนุมัติ</span>'; break;
                                case 'อนุมัติแล้ว': echo '<span class="badge bg-success status-badge">อนุมัติแล้ว</span>'; break;
                                case 'ยกเลิก': echo '<span class="badge bg-danger status-badge">ยกเลิก</span>'; break;
                                case 'คืนแล้ว': echo '<span class="badge bg-info text-dark status-badge">คืนแล้ว</span>'; break;
                            }
                            ?>
                        </td>
                        <td>
                            <?php if($b['status']=='รออนุมัติ'): ?>
                                <a href="update_status.php?id=<?= $b['id'] ?>&status=อนุมัติแล้ว" class="btn btn-success btn-sm">อนุมัติ</a>
                                <a href="update_status.php?id=<?= $b['id'] ?>&status=ยกเลิก" class="btn btn-danger btn-sm">ยกเลิก</a>
                            <?php elseif($b['status']=='อนุมัติแล้ว'): ?>
                                <a href="update_status.php?id=<?= $b['id'] ?>&status=คืนแล้ว" class="btn btn-primary btn-sm">คืนรถ</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php elseif($admin_logged_in && $bookings->num_rows == 0): ?>
                <tr><td colspan="6">ไม่มีรายการจอง</td></tr>
            <?php else: ?>
                <tr></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if($admin_logged_in): ?>
    <nav aria-label="Page navigation" class="mt-3">
      <ul class="pagination justify-content-center">
        <?php if($page > 1): ?>
            <li class="page-item"><a class="page-link" href="?page=<?= $page-1 ?>">ก่อนหน้า</a></li>
        <?php endif; ?>

        <?php for($i=1; $i<=$total_pages; $i++): ?>
            <li class="page-item <?= ($i==$page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <?php if($page < $total_pages): ?>
            <li class="page-item"><a class="page-link" href="?page=<?= $page+1 ?>">ถัดไป</a></li>
        <?php endif; ?>
      </ul>
    </nav>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
