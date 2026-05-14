<?php
// Pastikan tidak ada spasi atau baris kosong di atas tag <?php
session_start();

// Aktifkan laporan error untuk mencari masalah jika layar masih putih
ini_set('display_errors', 1);
error_reporting(E_ALL);

$admin_user = "admin";
$admin_pass = "12345"; 

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $admin_user && $password == $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Undangan Digital</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, #fdf5f7 0%, #e83e8c 100%);
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-box { 
            background: rgba(255, 255, 255, 0.9); 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            width: 320px; 
            text-align: center;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.5);
        }
        h2 { color: #e83e8c; margin-bottom: 25px; font-weight: 600; }
        input { 
            width: 100%; 
            padding: 12px 15px; 
            margin: 10px 0; 
            border: 1px solid #ddd; 
            border-radius: 10px; 
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }
        input:focus { border-color: #e83e8c; box-shadow: 0 0 5px rgba(232, 62, 140, 0.2); }
        button { 
            width: 100%; 
            padding: 12px; 
            background: #e83e8c; 
            color: white; 
            border: none; 
            border-radius: 10px; 
            cursor: pointer; 
            font-weight: bold;
            margin-top: 10px;
            transition: 0.3s;
        }
        button:hover { background: #d12a74; transform: translateY(-2px); }
        .error { 
            background: #f8d7da;
            color: #842029; 
            font-size: 0.85rem; 
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #f5c2c7;
        }
        .back { display: block; margin-top: 20px; font-size: 0.85rem; color: #666; text-decoration: none; }
        .back:hover { color: #e83e8c; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        
        <a href="index.php" class="back">&larr; back to the invitation</a>
    </div>
</body>
</html>