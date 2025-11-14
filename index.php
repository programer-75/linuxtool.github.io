<?php
session_start();
// آپدیت خودکار هر ۲۴ ساعت
if (!file_exists('cache-tools.json') || (time() - filemtime('cache-tools.json')) > 86400) {
    include 'update-tools-advanced.php';
}
// افزایش بازدید
$visits_file = 'visits.txt';
$visits = file_exists($visits_file) ? (int)file_get_contents($visits_file) : 0;
$visits++;
file_put_contents($visits_file, $visits);
?>

<!DOCTYPE html>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>LinuxHub Tools</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
  <!-- دکمه تم جدید — در گوشه پایین-چپ -->
<div class="theme-switcher">
  <button id="new-theme-toggle" class="theme-btn" title="تغییر تم">
    <i class="fas fa-moon"></i>
  </button>
</div>
 <header>
  <div class="header-content">
    <!-- لوگو -->
    <a href="admin.php" class="logo">
      <img src="assets/ubuntu-logo.png" alt="Ubuntu" onerror="this.src='https://assets.ubuntu.com/v1/0d1e9d2c-ubuntu-logo.png';">
    </a>
     <h1>M A H D I Y A R </h1>
    <!-- منوی راست -->
    <div class="nav-right">
      <?php if (isset($_SESSION['user'])): ?>
        <span class="user-name">سلام، <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
        <a href="logout.php" class="btn btn-outline">خروج</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline">ورود</a>
        <a href="register.php" class="btn btn-primary">ثبت‌نام</a>
      <?php endif; ?>

      
    </div>
  </div>
</header>

  <div class="container">
    <input type="text" id="search" class="search-box" placeholder="جستجو..." />
    <div class="tags">
      <div class="tag active" data-tag="all">همه</div>
      <div class="tag" data-tag="system">سیستم</div>
      <div class="tag" data-tag="terminal">ترمینال</div>
    </div>
    <div id="tools-grid" class="tools-grid"></div>
  </div>

  <footer>
    <p>© 2025 programer-75 - تمامی حقوق محفوظ است</p>
    <p class="visit-count">تعداد بازدید: <?php echo number_format($visits); ?></p>
  </footer>

  <script src="script.js"></script>
</body>
</html>