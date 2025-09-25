<?php
session_start();

// ถ้า admin login อยู่แล้ว ให้ไปหน้า dashboard เลย
if(isset($_SESSION['admin_id'])){
    header("Location: admin.php"); // หรือ admin_dashboard.php ตามชื่อไฟล์ของคุณ
    exit;
}

// ลบ session ของผู้ใช้ปกติ (ถ้ามี)
unset($_SESSION['user_id']);
unset($_SESSION['citizen_id']);

// กำหนด admin username และ password
$admin_username = "admin";
$admin_password = "1234";

$message = "";

// ตรวจสอบเมื่อกด login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $admin_username && $password === $admin_password) {
        // Login สำเร็จ
        $_SESSION['admin_id'] = 1; // กำหนด ID ให้ตรงกับ session key ของ dashboard
        $_SESSION['admin_name'] = $username;
        header("Location: admin.php"); // ไปหน้า dashboard
        exit;
    } else {
        $message = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        background: linear-gradient(150deg, #90D5FF , #57B9FF , #77B1D4 , #517891) ;
            font-family: 'Sarabun', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            display: flex;
            width: 900px;
            height: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            background: white;
        }

        .left-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff;
        }

        .left-side img {
            max-width: 70%;
            height: auto;
            border-radius: 15px;
        }

        .right-side {
            flex: 1;
            background: rgba(255,255,255,0.95);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        h2 {
            margin-bottom: 30px;
            color: #5a2d82;
            font-weight: 700;
            font-size: 1.6rem;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border-radius: 12px;
            border: 1px solid #ddd;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #7f00ff;
            box-shadow: 0 0 8px rgba(127,0,255,0.3);
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border-radius: 15px;
            border: none;
            font-weight: 600;
            font-size: 16px;
            background: linear-gradient(135deg, #7f00ff, #e100ff);
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(127,0,255,0.4);
        }

        .message {
            margin-top: 15px;
            font-weight: 600;
            color: red;
        }

        .register-link {
            display: block;
            margin-top: 20px;
            color: #7f00ff;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link:hover {
            text-decoration: underline;
        }
</style>
</head>
<body>
<div class="container">
    <div class="left-side">
        <img src="A.jpg" alt="Car Image">
    </div>
    <div class="right-side">
        <h2>เข้าสู่ระบบสำหรับ Admin</h2>
        <?php if($message != ''): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="login" value="Login">
        </form>
    </div>
</div>
</body>
</html>
