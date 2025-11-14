<?php
session_start();
if ($_POST) {
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $users = json_decode(file_get_contents('users.json'), true) ?: [];

  foreach ($users as $u) {
    if ($u['email'] === $email && password_verify($pass, $u['password'])) {
      $_SESSION['user'] = ['name' => $u['name'], 'email' => $email];
      header('Location: ' . ($email === 'admin@linuxhub.com' ? 'admin.php' : 'index.php'));
      exit;
    }
  }
  $error = "ایمیل یا رمز اشتباه است!";
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>ورود</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="form-container">
    <h2>ورود به LinuxHub</h2>
    <?php if (isset($error)) echo "<p style='color:#ef4444; text-align:center;'>$error</p>"; ?>
    <form method="POST">
      <input type="email" name="email" placeholder="ایمیل" required>
      <input type="password" name="password" placeholder="رمز عبور" required>
      <button type="submit" class="btn-full">ورود</button>
    </form>
    <p style="text-align:center; margin-top:1rem;">
      <a href="register.php" style="color:#58a6ff;">ثبت‌نام کن</a>
    </p>
  </div>
</body>
</html>