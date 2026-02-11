<?php
// /ipad/api/weather.php
declare(strict_types=1);
require __DIR__ . '/common.php';

$lat = (float)($_GET['lat'] ?? 0);
$lon = (float)($_GET['lon'] ?? 0);

if ($lat === 0.0 || $lon === 0.0) {
  json_out(['ok'=>false,'error'=>'lat/lon required'], 400);
}

$url = 'https://api.open-meteo.com/v1/forecast'
     . '?latitude=' . rawurlencode((string)$lat)
     . '&longitude=' . rawurlencode((string)$lon)
     . '&current=temperature_2m,relative_humidity_2m,weather_code'
     . '&timezone=auto';

[$ok, $status, $body, $err] = http_get($url, 10);
if (!$ok) json_out(['ok'=>false,'error'=>"weather fetch fail","status"=>$status,'err'=>$err], 502);

$j = json_decode($body, true);
if (!is_array($j) || !isset($j['current'])) json_out(['ok'=>false,'error'=>'bad json'], 502);

json_out(['ok'=>true] + $j);
 