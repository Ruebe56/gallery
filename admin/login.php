<?php
require_once __DIR__ . '/../src/dbconn.php';
session_start();

if (!empty($_SESSION[ADMIN_SESSION])) {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $s = $db->prepare("SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");
    $s->bind_param('s', $username);
    $s->execute();
    $row = $s->get_result()->fetch_assoc();
    $s->close();

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION[ADMIN_SESSION] = ['id' => $row['id'], 'username' => $row['username']];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — IqbalMedia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        :root { --gold:#c9a84c; }
        body { background:#0a0a0a; min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:'Segoe UI',sans-serif; }
        .login-card { background:#1a1a1a; border-radius:14px; padding:40px 36px; width:100%; max-width:380px; box-shadow:0 8px 40px rgba(0,0,0,.6); }
        .login-card .brand { text-align:center; margin-bottom:28px; }
        .login-card .brand i { font-size:2.2rem; color:var(--gold); }
        .login-card .brand h4 { color:#fff; font-weight:700; margin-top:8px; margin-bottom:2px; }
        .login-card .brand small { color:#666; font-size:.78rem; }
        .form-control { background:#111; border:1px solid #333; color:#fff; }
        .form-control:focus { background:#111; border-color:var(--gold); color:#fff; box-shadow:0 0 0 .2rem rgba(201,168,76,.2); }
        .form-label { color:#aaa; font-size:.85rem; }
        .btn-login { background:var(--gold); color:#000; font-weight:700; width:100%; border:none; padding:10px; border-radius:8px; }
        .btn-login:hover { background:#b8923e; }
        .error-msg { background:#2a0f0f; border:1px solid #5c1a1a; color:#f87171; padding:9px 12px; border-radius:6px; font-size:.83rem; margin-bottom:14px; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="brand">
        <i class="fas fa-camera"></i>
        <h4>IqbalMedia</h4>
        <small>Admin Panel</small>
    </div>
    <?php if ($error): ?>
    <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-login">Log In</button>
    </form>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
