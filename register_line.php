
<?php
require_once __DIR__ . '/db.php';
if (!isset($_SESSION['line_id'])) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname   = trim($_POST['fullname'] ?? '');
  $position   = trim($_POST['position'] ?? '');
  $department = trim($_POST['department'] ?? '');

  if ($fullname === '') {
    $error = 'กรุณากรอกชื่อ-นามสกุล';
  } else {
    $stmt = $mysqli->prepare('INSERT INTO users(line_id, fullname, position, department) VALUES(?,?,?,?)');
    $stmt->bind_param('ssss', $_SESSION['line_id'], $fullname, $position, $department);
    if ($stmt->execute()) {
      $uid = $stmt->insert_id;
      session_regenerate_id(true);
      $_SESSION['user_id'] = (int)$uid;
      $_SESSION['fullname'] = $fullname;
      $_SESSION['department'] = $department;
      $_SESSION['role'] = 'user';
      header('Location: welcome.php');
      exit;
    } else {
      $error = 'ลงทะเบียนไม่สำเร็จ (line_id ซ้ำหรือปัญหาอื่น)';
    }
  }
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ลงทะเบียนด้วย LINE</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container auth">
    <h1>ลงทะเบียน (Login ด้วย LINE)</h1>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error"><?=h($error)?></div>
    <?php endif; ?>

    <form method="post" class="card">
      <label>ชื่อ-นามสกุล
        <input type="text" name="fullname" required>
      </label>
      <label>ตำแหน่ง
        <input type="text" name="position">
      </label>
      <label>กลุ่มงาน/งาน
        <input type="text" name="department">
      </label>
      <button type="submit">ลงทะเบียน</button>
    </form>
  </div>
</body>
</html>
