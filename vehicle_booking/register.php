<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = trim($_POST['password']);

    if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password)) {
        $message = "<span style='color:red;'>กรุณากรอกข้อมูลให้ครบทุกช่อง</span>";
    } else {
        // ตรวจสอบ username ซ้ำ
        $stmt_user = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $stmt_user->bind_param("s", $username);
        $stmt_user->execute();
        $stmt_user->store_result();

        // ตรวจสอบ email ซ้ำ
        $stmt_email = $mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $stmt_email->bind_param("s", $email);
        $stmt_email->execute();
        $stmt_email->store_result();

        if($stmt_user->num_rows > 0){
            $message = "<span style='color:red;'>Username นี้ถูกใช้แล้ว กรุณาเปลี่ยน</span>";
        } elseif($stmt_email->num_rows > 0){
            $message = "<span style='color:red;'>อีเมลนี้ถูกใช้แล้ว กรุณาใช้อีเมลอื่น</span>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $mysqli->prepare("INSERT INTO users (first_name, last_name, username, password, email) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("sssss", $first_name, $last_name, $username, $hashed_password, $email);

            if ($stmt_insert->execute()) {
                $message = "<span style='color:green;'>สมัครสมาชิกสำเร็จ!</span> <a href='login.php'>ไปหน้า Login</a>";
            } else {
                $message = "<span style='color:red;'>เกิดข้อผิดพลาด: " . $stmt_insert->error . "</span>";
            }
            $stmt_insert->close();
        }

        $stmt_user->close();
        $stmt_email->close();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Sarabun', sans-serif;
   background: linear-gradient(100deg, #FFFFCC , #FFFFE6, #CCB366 ) ;
    padding: 50px 0;
}
.card-custom {
    border-radius: 20px;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    padding: 40px;
    max-width: 400px;
    margin: auto;
}
.section-title {
    text-align: center;
    font-weight: 700;
    font-size: 1.6rem;
    margin-bottom: 25px;
    color: #5a2d82;
}
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control {
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #ddd;
    transition: 0.3s;
}
.form-control:focus {
    border-color: #7f00ff;
    box-shadow: 0 0 8px rgba(127,0,255,0.3);
}
.btn-custom {
    border-radius: 15px;
    font-weight: 600;
    background: linear-gradient(135deg, #7f00ff, #e100ff);
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    transition: 0.3s;
}
.btn-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(127,0,255,0.4);
}
.message {
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}
a {
    color: #7f00ff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="card card-custom">
    <h2 class="section-title">สมัครสมาชิก</h2>
    <?php if($message != ''): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">ชื่อ</label>
                <input type="text" name="first_name" class="form-control" placeholder="กรอกชื่อ" required>
            </div>
            <div class="col">
                <label class="form-label">นามสกุล</label>
                <input type="text" name="last_name" class="form-control" placeholder="กรอกนามสกุล" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-custom">สมัครสมาชิก</button>
        </div>
    </form>
    <p class="text-center">มีบัญชีแล้ว? <a href="login.php">Login ที่นี่</a></p>
</div>

</body>
</html>
