<?php
session_start();
include 'db.php';

// Αν είναι ήδη συνδεδεμένος ο admin, πήγαινε στο admin.php
if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}

$error = "";

// Επεξεργασία φόρμας
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = "Συμπλήρωσε όλα τα πεδία.";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $admin = $res->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {
            // Επιτυχής σύνδεση
            $_SESSION['admin'] = $admin['id'];
            header("Location: admin.php");
            exit;
        } else {
            $error = "Λάθος στοιχεία σύνδεσης.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login — Φάρος</title>

  <!-- ίδιοι font με το index -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Cormorant+Garamond:wght@400;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --accent:#0a3d62;
      --muted:#666;
      --card:#ffffff;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: Georgia, serif;
      background: url('Images/background3.jpg') no-repeat center center fixed;
      background-size: cover;
      color:#222;
    }
    .overlay {
      background: rgba(255,255,255,0.60);
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:20px;
    }

    .login-card {
      width:100%;
      max-width:520px;
      background:var(--card);
      border-radius:14px;
      padding:26px;
      box-shadow:0 10px 30px rgba(2,6,23,0.12);
      border-left:6px solid var(--accent);
      animation:fadeIn 0.5s ease;
    }

    @keyframes fadeIn { from{opacity:0; transform:translateY(10px)} to{opacity:1; transform:none} }

    .login-header {
      text-align:center;
      margin-bottom:18px;
    }
    .login-header img { height:110px; display:block; margin:0 auto 8px; }
    .login-header h1 {
      margin:0;
      font-family:'Playfair Display', serif;
      color:var(--accent);
      font-size:26px;
    }
    .login-header p {
      margin:6px 0 0;
      font-family:'Cormorant Garamond', serif;
      color:var(--muted);
    }

    form { margin-top:14px; }
    .field { margin-bottom:12px; display:flex; flex-direction:column; gap:6px; }
    label { font-size:13px; color:#333; }
    input[type="text"], input[type="password"] {
      padding:10px 12px;
      border-radius:8px;
      border:1px solid #e6e6e9;
      font-size:15px;
      width:100%;
    }
    .actions { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-top:14px; }
    .btn {
      background:var(--accent);
      color:white;
      border:0;
      padding:10px 16px;
      border-radius:8px;
      cursor:pointer;
      font-size:15px;
    }
    .btn.ghost {
      background:transparent;
      color:var(--accent);
      border:1px solid rgba(10,61,98,0.12);
    }
    .error {
      margin-top:10px;
      color:#b00020;
      background:#fff0f0;
      padding:8px 10px;
      border-radius:6px;
      border:1px solid #f2c2c2;
    }

    .small {
      font-size:13px;
      color:var(--muted);
    }

    @media (max-width:520px){
      .login-card { padding:18px; border-left-width:4px; }
      .login-header h1 { font-size:20px; }
    }
  </style>
</head>
<body>
  <div class="overlay">
    <div class="login-card" role="main" aria-labelledby="loginTitle">
      <div class="login-header">
        <img src="Images/logo.png" alt="Φάρος Logo">
        <h1 id="loginTitle">Admin — Φάρος</h1>
        <p class="small">Σύνδεση διαχειριστή για αλλαγές στο μενού</p>
      </div>

      <form method="post" novalidate>
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" required autocomplete="username">
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>

        <div class="actions">
          <button type="submit" class="btn">Σύνδεση</button>
          <a href="index.php" class="btn ghost" style="text-decoration:none;line-height:1.8;">Προβολή Μενού</a>
        </div>

        <?php if (!empty($error)): ?>
          <div class="error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>
