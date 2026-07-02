<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $DB_HOST = "localhost";
    $DB_USER = "root";
    $DB_PASS = "";
    $DB_NAME = "mobile_service";
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

    if ($conn->connect_error) {
        $error = "Database connection failed.";
    } else {
        $conn->set_charset("utf8mb4");
        $username = $conn->real_escape_string($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare("SELECT id, username, password, full_name FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Georgia&display=swap');

:root{
  --primary:#0e7c86;
  --secondary:#1a8f5c;
  --gold:#c8a15a;
  --dark:#1f2937;
  --gray:#6b7280;
  --bg:#f6f4ee;
  --card:#ffffff;
  --border:#dcd6c4;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{
  font-family:Georgia, 'Times New Roman', serif;
  background:
    radial-gradient(circle at 20% 20%, rgba(14,124,134,.06), transparent 40%),
    radial-gradient(circle at 80% 80%, rgba(26,143,92,.06), transparent 40%),
    var(--bg);
  min-height:100vh;
  display:flex;align-items:center;justify-content:center;
  padding:20px;
}
.icon{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;}

.login-card{
  background:var(--card);
  width:100%;max-width:400px;
  border:1px solid var(--border);
  border-radius:6px;
  box-shadow:0 10px 40px rgba(31,41,55,.08);
  padding:44px 38px;
  position:relative;
  overflow:hidden;
}
.login-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:5px;
  background:linear-gradient(90deg,var(--primary),var(--gold),var(--secondary));
}
.emblem{
  width:64px;height:64px;border-radius:50%;
  border:2px solid var(--gold);
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 18px;
  color:var(--primary);
}
h1{
  font-family:'Playfair Display', serif;
  text-align:center;font-size:23px;color:var(--dark);margin-bottom:4px;
  letter-spacing:.3px;
}
.subtitle{text-align:center;color:var(--gray);font-size:13.5px;margin-bottom:30px;font-style:italic;}

.field{margin-bottom:20px;}
.field label{display:block;font-size:12.5px;color:var(--gray);margin-bottom:7px;letter-spacing:.4px;text-transform:uppercase;}
.input-wrap{position:relative;}
.input-wrap .icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--gray);width:17px;height:17px;}
.field input{
  width:100%;padding:12px 14px 12px 40px;
  border:1px solid var(--border);border-radius:4px;
  font-size:14.5px;font-family:Georgia, serif;outline:none;
  background:#fcfbf8;transition:.25s;
}
.field input:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(14,124,134,.08);}

.btn-login{
  width:100%;padding:13px;border:none;border-radius:4px;
  background:linear-gradient(90deg,var(--primary),var(--secondary));
  color:#fff;font-size:14.5px;letter-spacing:.6px;text-transform:uppercase;
  cursor:pointer;font-family:Georgia,serif;font-weight:bold;
  display:flex;align-items:center;justify-content:center;gap:8px;
  transition:.25s;margin-top:6px;
}
.btn-login:hover{filter:brightness(1.06);transform:translateY(-1px);}

.error-box{
  background:#fdecec;border:1px solid #f3b4b4;color:#b42323;
  padding:10px 14px;border-radius:4px;font-size:13px;margin-bottom:18px;
  display:flex;align-items:center;gap:8px;
}
.divider{text-align:center;color:var(--gray);font-size:11.5px;margin-top:24px;letter-spacing:.5px;}
</style>
</head>
<body>

<div class="login-card" id="loginCard">
  <div class="emblem">
    <svg class="icon" style="width:28px;height:28px"><use href="#icon-phone"/></svg>
  </div>
  <h1>Mobile Service POS</h1>
  <p class="subtitle">Sign in to manage your workshop</p>

  <?php if ($error): ?>
    <div class="error-box">
      <svg class="icon" style="width:16px;height:16px"><use href="#icon-alert"/></svg>
      <?php echo htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <form method="POST">
    <div class="field">
      <label>Username</label>
      <div class="input-wrap">
        <svg class="icon"><use href="#icon-user"/></svg>
        <input type="text" name="username" required autofocus>
      </div>
    </div>
    <div class="field">
      <label>Password</label>
      <div class="input-wrap">
        <svg class="icon"><use href="#icon-lock"/></svg>
        <input type="password" name="password" required>
      </div>
    </div>
    <button type="submit" class="btn-login">
      <svg class="icon" style="width:16px;height:16px;stroke:#fff"><use href="#icon-login"/></svg>
      Sign In
    </button>
  </form>
  <p class="divider">MOBILE SERVICE &amp; SALES MANAGEMENT SYSTEM</p>
</div>

<svg style="display:none">
  <symbol id="icon-phone" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="10" y1="18" x2="14" y2="18"/></symbol>
  <symbol id="icon-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></symbol>
  <symbol id="icon-lock" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
  <symbol id="icon-login" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></symbol>
  <symbol id="icon-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></symbol>
</svg>

<script>
gsap.fromTo('#loginCard', {opacity:0, y:24, scale:.97}, {opacity:1, y:0, scale:1, duration:.6, ease:'power2.out'});
</script>
</body>
</html>