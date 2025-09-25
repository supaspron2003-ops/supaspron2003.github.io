<?php
session_start();
include 'db.php';

// ตรวจสอบ login
$user_logged_in = isset($_SESSION['user_id']);
$username = $user_logged_in ? $_SESSION['username'] : '';
$first_name = '';
$last_name = '';

if($user_logged_in){
    $stmt = $mysqli->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($first_name, $last_name);
    $stmt->fetch();
    $stmt->close();
}

// ดึงข้อมูลรถ
$vehicles = $mysqli->query("SELECT * FROM vehicles");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ฟอร์มจองรถสำนักงาน</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { 
    font-family: 'Sarabun', sans-serif;
    background: linear-gradient(135deg, #FFFFCC, #FFFF66, #FFDDAA);
    min-height: 100vh;
    display: flex;
    justify-content: center; 
    align-items: center;     
    padding: 20px;
}

/* Sidebar */
#sidebar { 
    position: fixed; 
    left: -250px; 
    top: 0; 
    width: 250px; 
    height: 100%; 
    background: linear-gradient(135deg, #5088c1ff, #da84e6ff); 
    color: white; 
    transition: 0.3s; 
    padding-top: 60px; 
    display:flex; 
    flex-direction:column; 
    justify-content:space-between; 
    z-index:1000; 
}
#sidebar.active { left:0; }
#sidebar .nav-link { 
    color:white; 
    font-weight:500; 
    margin:10px 0; 
    display:flex; 
    align-items:center; 
}
#sidebar .nav-link:hover { 
    background: rgba(255,255,255,0.2); 
    border-radius:8px; 
}

/* เพิ่มขนาดตัวหนังสือ Logout */
#sidebar .nav-link.logout {
    font-size: 1.2rem; /* ตัวใหญ่ขึ้น */
    font-weight: 600;
}

/* ปุ่มแฮมเบอร์เกอร์ */
#sidebarCollapse { 
    position: fixed; 
    top:15px; 
    left:15px; 
    z-index:1100; 
    background-color: #FF99CC; 
    border:none; 
    color:white; 
    padding:10px 15px; 
    border-radius:8px; 
    cursor:pointer; 
    transition: 0.2s;
}
#sidebarCollapse:hover {
    background-color: #6e85c9ff;
}
#sidebarCollapse:active {
    background-color: #7a6fcdff;
    transform: translateY(2px);
}

/* Content / ฟอร์ม */
#content { 
    width: 100%;
    max-width: 700px;
    z-index: 1;        
}

/* Card ฟอร์ม */
.card-custom { 
    border-radius:20px; 
    background: rgba(255,255,255,0.6);
    box-shadow: 0 10px 30px rgba(0,0,0,0.25); 
    padding:30px; 
    margin-bottom:30px; 
}
.section-title { 
    text-align:center; 
    font-weight:700; 
    font-size:1.6rem; 
    margin-bottom:20px; 
    color:#5a2d82; 
}
.form-label { font-weight:600; color:#333; }
.form-control, .form-select { 
    border-radius:12px; 
    padding:12px; 
    border:1px solid #ddd; 
    transition:0.3s; 
}
.form-control:focus, .form-select:focus { 
    border-color:#7f00ff; 
    box-shadow:0 0 8px rgba(135, 62, 208, 0.3); 
}
.btn-custom { 
    border-radius:15px; 
    font-weight:600; 
    background: linear-gradient(135deg, #6cf593ff, #4ebd6dff); 
    color:white; 
    border:none; 
    padding:12px; 
    transition:0.3s; 
}
.btn-custom:hover { 
    transform:translateY(-3px); 
    box-shadow:0 8px 25px rgba(223, 111, 235, 0.4); 
}
</style>
</head>
<body>

<button type="button" id="sidebarCollapse">☰ MENU</button>

<div id="sidebar">
    <div class="px-3">
        <h4 class="text-center mb-4">ระบบจองรถ</h4>
        <a class="nav-link" href="index.php"><i class="bi bi-house-door-fill me-2"></i> ฟอร์มจองรถ</a>
        <?php if($user_logged_in): ?>
            <a class="nav-link" href="my-bookings.php"><i class="bi bi-journal-bookmark-fill me-2"></i> รายการของฉัน</a>
        <?php endif; ?>
    </div>
    <?php if($user_logged_in): ?>
        <div class="px-3 mb-3">
            <a class="nav-link logout" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout (<?= htmlspecialchars($username) ?>)</a>
        </div>
    <?php endif; ?>
</div>

<div id="content" class="container mt-4">
    <div class="card card-custom">
        <h2 class="section-title">📌 ฟอร์มจองรถสำนักงาน</h2>
        <form action="book.php" method="post">
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" name="first_name" class="form-control" 
                           placeholder="กรอกชื่อ" 
                           value="<?= htmlspecialchars($first_name) ?>" 
                           <?= $user_logged_in ? 'readonly' : 'required' ?>>
                </div>
                <div class="col">
                    <label class="form-label">นามสกุล</label>
                    <input type="text" name="last_name" class="form-control" 
                           placeholder="กรอกนามสกุล" 
                           value="<?= htmlspecialchars($last_name) ?>" 
                           <?= $user_logged_in ? 'readonly' : 'required' ?>>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">เบอร์โทร</label>
                <input type="text" name="phone" class="form-control" placeholder="เช่น 0812345678" required>
            </div>
            <div class="mb-3">
                <label class="form-label">เลือกรถ</label>
                <select name="vehicle_id" class="form-select" required>
                    <option value="">-- เลือกรถ --</option>
                    <?php
                    $grouped = [];
                    while($v = $vehicles->fetch_assoc()){
                        $grouped[$v['name']][] = $v;
                    }
                    foreach($grouped as $type => $list): ?>
                        <optgroup label="<?= $type ?>">
                            <?php foreach($list as $car): ?>
                                <option value="<?= $car['id'] ?>"><?= $type ?> (<?= $car['license_plate'] ?>)</option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>
        <div class="mb-3">
            <label class="form-label">วันที่จอง</label>
            <input type="date" name="date" class="form-control" 
             required 
             min="<?= date('Y-m-d') ?>"
             value="<?= date('Y-m-d') ?>">
            </div>

            <div class="row mb-4">
                <div class="col">
                    <label class="form-label">เวลาเริ่มต้น</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="col">
                    <label class="form-label">เวลาสิ้นสุด</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-custom"> ยืนยันการจอง</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('sidebarCollapse');
toggleBtn.addEventListener('click', ()=> sidebar.classList.toggle('active'));
</script>

<?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
<script>
document.addEventListener("DOMContentLoaded", function(){
    let alertBox = document.createElement("div");
    alertBox.className = "alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3";
    alertBox.style.zIndex = "2000";
    alertBox.innerHTML = `
        <strong>สำเร็จ!</strong> การจองรถของคุณถูกบันทึกเรียบร้อยแล้ว
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertBox);
    setTimeout(()=> {
        let alert = bootstrap.Alert.getOrCreateInstance(alertBox);
        alert.close();
    }, 5000);
});
</script>
<?php endif; ?>
</body>
</html>
