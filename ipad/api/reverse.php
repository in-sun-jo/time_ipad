<?php
require __DIR__ . '/_bootstrap.php';

$lat = (float)q('lat', 0);
$lon = (float)q('lon', 0);

if ($lat === 0.0 || $lon === 0.0) {
  echo json_encode(['ok'=>false,'error'=>'lat/lon 필요'], JSON_UNESCAPED_UNICODE);
  exit;
}

// Nominatim은 User-Agent 필수 + 과도 호출 금지
$url = 'https://nominatim.openstreetmap.org/reverse'
  . '?format=jsonv2'
  . '&lat=' . rawurlencode((string)$lat)
  . '&lon=' . rawurlencode((string)$lon)
  . '&accept-language=ko';

$raw = http_get($url, 9000);
$j = json_decode($raw, true);

$addr = $j['address'] ?? [];
$parts = array_filter([
  $addr['state'] ?? null,
  $addr['city'] ?? ($addr['county'] ?? null),
  $addr['suburb'] ?? null,
  $addr['neighbourhood'] ?? null,
]);

$place = trim(str_replace('서울특별시','서울시', implode(' ', $parts)));
if ($place === '') $place = '현재 위치';

echo json_encode([
  'ok' => true,
  'place' => $place
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
