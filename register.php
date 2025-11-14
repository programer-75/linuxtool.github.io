<?php
session_start();
if ($_POST) {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $users = json_decode(file_get_contents('users.json'), true) ?: [];

  if ($email === 'admin@linuxhub.com') {
      $error = "این ایمیل برای ادمین محفوظ است!";
      goto show_form;
  }

  foreach ($users as $u) {
    if ($u['email'] === $email) {
      $error = "ایمیل قبلاً ثبت شده!";
      goto show_form;
    }
  }

  $users[] = ['name' => $name, 'email' => $email, 'password' => $pass];
  file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
  $_SESSION['user'] = ['name' => $name, 'email' => $email];
  header('Location: index.php');
  exit;
}

show_form:
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>ثبت‌نام</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="form-container">
    <h2>ثبت‌نام در LinuxHub</h2>
    <?php if (isset($error)) echo "<p style='color:#ef4444; text-align:center;'>$error</p>"; ?>
    <form method="POST">
      <input type="text" name="name" placeholder="نام کامل" required>
      <input type="email" name="email" placeholder="ایمیل" required>
      <input type="password" name="password" placeholder="رمز عبور" required>
      <button type="submit" class="btn-full">ثبت‌نام</button>
    </form>
    <p style="text-align:center; margin-top:1rem;">
      <a href="login.php" style="color:#58a6ff;">قبلاً ثبت‌نام کردی؟ وارد شو</a>
    </p>
  </div>
</body>
</html>