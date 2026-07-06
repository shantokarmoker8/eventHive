<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "", "mobile_service_pos");
    if ($conn->connect_error) {
        $error = "Database connection failed.";
    } else {
        $conn->set_charset("utf8mb4");
        $username = $conn->real_escape_string($_POST['username'] ?? '');
        $password = $conn->real_escape_string($_POST['password'] ?? '');
        $stmt = $conn->prepare("SELECT id, username, password, full_name, role, permissions FROM users WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'] ?? 'admin';
            $_SESSION['permissions'] = $user['permissions'] ?? '[]';
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In | Mobile Service POS</title>
<link rel="icon" type="image/png" href="assets/fevicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<style>
:root{--blue:#3b6ef5;--blue-light:#eef4ff;--ink:#1a1f2b;--gray:#6b7280;--border:#e7ebf3;--bg:#fafbfd;}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.icon{width:19px;height:19px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;}
.login-card{background:#fff;width:100%;max-width:380px;border:1px solid var(--border);border-radius:20px;box-shadow:0 8px 30px rgba(59,110,245,.08);padding:40px 32px;}
.emblem{width:64px;height:64px;border-radius:16px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;margin:0 auto 18px;overflow:hidden;}
.emblem img{width:100%;height:100%;object-fit:contain;padding:8px;}
h1{text-align:center;font-size:20px;font-weight:600;color:var(--ink);margin-bottom:4px;}
.subtitle{text-align:center;color:var(--gray);font-size:13px;margin-bottom:26px;}
.field{margin-bottom:16px;}
.field label{display:block;font-size:12.5px;color:var(--gray);margin-bottom:6px;font-weight:500;}
.input-wrap{position:relative;}
.input-wrap .icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--gray);}
.field input{width:100%;padding:11px 14px 11px 40px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;outline:none;background:var(--bg);}
.field input:focus{border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px var(--blue-light);}
.btn-login{width:100%;padding:12px;border:none;border-radius:10px;background:var(--blue);color:#fff;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:6px;}
.error-box{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:10px 14px;border-radius:10px;font-size:13px;margin-bottom:16px;}
</style>
</head>
<body>
<div class="login-card" id="loginCard">
  <div class="emblem"><img src="assets/logo.png" alt="Logo"></div>
  <h1>Mobile Service POS</h1>
  <p class="subtitle">Sign in to manage your workshop</p>
  <?php if ($error): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="POST">
    <div class="field"><label>Username</label>
      <div class="input-wrap"><svg class="icon"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg><input type="text" name="username" required autofocus></div>
    </div>
    <div class="field"><label>Password</label>
      <div class="input-wrap"><svg class="icon"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg><input type="password" name="password" required></div>
    </div>
    <button type="submit" class="btn-login">Sign In</button>
  </form>
</div>
<script>gsap.fromTo('#loginCard', {opacity:0, y:20, scale:.97}, {opacity:1, y:0, scale:1, duration:.5, ease:'power2.out'});</script>
</body>
</html>