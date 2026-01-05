
<?php
require_once __DIR__ . '/db.php';
require_login();
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ยินดีต้อนรับ</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <header class="topbar">
      <div>ผู้ใช้: <strong><?=h(current_user_fullname())?></strong> • กลุ่มงาน: <strong><?=h(current_user_department())?></strong></div>
      <nav><a href="logout.php">ออกจากระบบ</a></nav>
    </header>

    <h1>เข้าสู่ระบบสำเร็จ 🎉</h1>
    <p>นี่คือหน้าเริ่มต้น (welcome) สำหรับส่วนที่ 1–2 เพื่อทดสอบการ Login และการลงทะเบียนด้วย LINE.</p>
    <p>ในโปรเจกต์จริง คุณสามารถเปลี่ยนปลายทางไปยังหน้าแจ้งซ่อม (report.php) และฟีเจอร์อื่น ๆ ต่อได้เลย</p>
  </div>
</body>
</html>
