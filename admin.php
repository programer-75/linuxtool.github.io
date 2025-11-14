<?php
session_start();
$admin_email = 'admin@linuxhub.com';

if (!isset($_SESSION['user']) || $_SESSION['user']['email'] !== $admin_email) {
    header('Location: login.php');
    exit;
}

$users = json_decode(file_get_contents('users.json'), true) ?: [];
$admin_exists = false;
foreach ($users as $u) {
    if ($u['email'] === $admin_email && password_verify('admin123', $u['password'])) {
        $admin_exists = true; break;
    }
}
if (!$admin_exists) {
    $users[] = ['name' => 'ادمین', 'email' => $admin_email, 'password' => password_hash('admin123', PASSWORD_DEFAULT)];
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>پنل ادمین</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="admin-panel">
    <h2>پنل مدیریت</h2>
    <p>خوش آمدی، <strong>ادمین</strong>!</p>

    <h3>افزودن ابزار</h3>
    <form action="add-tool.php" method="POST">
      <input name="name" placeholder="نام" required>
      <input name="desc" placeholder="توضیحات" required>
      <input name="github" placeholder="لینک گیت‌هاب" required>
      <input name="tags" placeholder="تگ‌ها (با کاما)" required>
      <input name="stars" type="number" placeholder="ستاره" required>
      <button type="submit" class="btn-full">افزودن</button>
    </form>

    <h3>ابزارهای فعلی</h3>
    <?php
    $tools = json_decode(file_get_contents('tools.json'), true) ?: [];
    foreach ($tools as $t) {
        echo "<div class='tool-item'>
          <div><strong>{$t['name']}</strong> - {$t['description']} ⭐ {$t['stars']}</div>
          <a href='delete-tool.php?id={$t['id']}' onclick='return confirm(\"حذف؟\")'>حذف</a>
        </div>";
    }
    ?>
    <br>
    <a href="index.php" class="btn btn-outline">بازگشت</a>
  </div>
</body>
</html>