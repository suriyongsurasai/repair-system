
<?php
require_once __DIR__ . '/db.php';

if (!isset($_GET['code'], $_GET['state']) || $_GET['state'] !== ($_SESSION['oauth_state'] ?? '')) {
  die('Invalid state');
}
$code = $_GET['code'];

// แลกเปลี่ยน code เป็น token + id_token
$tokenUrl = 'https://api.line.me/oauth2/v2.1/token';
$postFields = [
  'grant_type'    => 'authorization_code',
  'code'          => $code,
  'redirect_uri'  => $LINE_REDIRECT_URI,
  'client_id'     => $LINE_CLIENT_ID,
  'client_secret' => $LINE_CLIENT_SECRET,
];

$ch = curl_init($tokenUrl);
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => http_build_query($postFields),
]);
$response = curl_exec($ch);
if ($response === false) {
  die('cURL error: ' . curl_error($ch));
}
curl_close($ch);
$data = json_decode($response, true);

$id_token = $data['id_token'] ?? null;
if (!$id_token) {
  die('LINE login failed: no id_token');
}

// ถอด JWT แบบไม่ตรวจลายเซ็น (Starter): production ควรตรวจ signature ด้วย
$parts = explode('.', $id_token);
$payload = json_decode(base64_decode(strtr($parts[1] ?? '', '-_', '+/')), true);
$line_user_id = $payload['sub'] ?? null; // LINE unique user id
$display_name = $payload['name'] ?? '';

if (!$line_user_id) {
  die('Cannot parse LINE user id');
}

$_SESSION['line_id'] = $line_user_id;

// มีผู้ใช้ที่ผูก line_id แล้วหรือไม่?
$stmt = $mysqli->prepare('SELECT id, fullname, department, role FROM users WHERE line_id = ?');
$stmt->bind_param('s', $line_user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($user = $res->fetch_assoc()) {
  session_regenerate_id(true);
  $_SESSION['user_id'] = (int)$user['id'];
  $_SESSION['fullname'] = $user['fullname'];
  $_SESSION['department'] = $user['department'];
  $_SESSION['role'] = $user['role'];
  header('Location: welcome.php');
  exit;
}

// ยังไม่เคยลงทะเบียน -> พาไปหน้ากรอกข้อมูลเพิ่มเติม
header('Location: register_line.php');
exit;
