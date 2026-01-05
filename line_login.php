
<?php
require_once __DIR__ . '/db.php';

// สุ่มค่า state เพื่อกัน CSRF
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));

$params = [
  'response_type' => 'code',
  'client_id'     => $LINE_CLIENT_ID,
  'redirect_uri'  => $LINE_REDIRECT_URI,
  'state'         => $_SESSION['oauth_state'],
  'scope'         => 'openid profile', // ต้องการ id_token เพื่ออ่าน sub (LINE user id)
];

$authUrl = 'https://access.line.me/oauth2/v2.1/authorize?' . http_build_query($params);
header('Location: ' . $authUrl);
exit;
