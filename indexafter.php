<?php
if ((isset($_SERVER['HTTP_USER_AGENT']) && empty($_SERVER['HTTP_USER_AGENT'])) || !isset($_SERVER['HTTP_USER_AGENT'])) {
    header('Location: /');
    exit();
}

if (!function_exists('str_contains')) {
    die('Please upgrade your PHP version to 8 or above');
}

$isTextHTML = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'text/html');

const BASE_URL = 'https://pane.tsteamb1.top:8443';

$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$url = BASE_URL . $requestUri;
$url .= $isTextHTML ? '/info' : '';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 17);
curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);

if (curl_error($ch)) {
    http_response_code(502);
    die('Error !' . __LINE__ . '<br>Please check <a href="https://github.com/AC-Lover/AC-Subcription/wiki/Error-!27">this</a>');
}

$httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 200;
curl_close($ch);

$headerText = substr($response, 0, strpos($response, "\r\n\r\n"));
$body = trim(str_replace($headerText, '', $response));

if (!$isTextHTML) {
    http_response_code($httpStatus);
    header('Content-Type: application/json');
    echo $body;
    exit();
}

$data = json_decode($body, true) ?: [];
$initialData = [
    'user' => $data['user'] ?? null,
    'links' => $data['links'] ?? null,
    'apps' => $data['apps'] ?? null,
];

$titleUser = $initialData['user']['username'] ?? 'Sub Info';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <title><?= htmlspecialchars($titleUser) ?> - Sub Info</title>
  </head>
  <body>
    <div id="root"></div>
    <script>
      const BASE_URL = "<?= BASE_URL ?>";
      window.__INITIAL_DATA__ = <?= json_encode($initialData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script type="module" src="/src/main.tsx"></script>
  </body>
</html>
