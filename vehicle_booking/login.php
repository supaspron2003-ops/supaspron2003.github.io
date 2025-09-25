<?php
session_start();
include 'db.php'; // เชื่อมต่อฐานข้อมูล

$message = '';

// ตรวจสอบว่ามีการส่งฟอร์มหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

   $stmt = $mysqli->prepare("SELECT id, password, first_name, citizen_id 
                          FROM users 
                          WHERE username=? 
                          LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $hashed_password, $first_name, $citizen_id);

if ($stmt->num_rows > 0) {
    $stmt->fetch();
    if (password_verify($password, $hashed_password)) {
        // ✅ เก็บ session ให้ครบ
        $_SESSION['user_id']     = $id;
        $_SESSION['username']    = $username;
        $_SESSION['first_name']  = $first_name;
        $_SESSION['citizen_id']  = $citizen_id; 

        header("Location: index.php");
        exit;
        
    } else {
            $message = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $message = "ไม่มี Username นี้ในระบบ";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(100deg, #FFFFCC , #FFFFE6, #CCB366 ) ;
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
        <img src="car.png" alt="Car Image">
    </div>

    <div class="right-side">
        <h2>เข้าสู่ระบบ</h2>
        <?php if($message != ''): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <a class="register-link" href="register.php">ยังไม่มีบัญชี? สมัครสมาชิกที่นี่</a>
    </div>
</div>
</body>
</html>
