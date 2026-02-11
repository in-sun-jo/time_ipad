<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

date_default_timezone_set('Asia/Seoul');

// ✅ 백지 방지: 에러는 화면에 안 뿌리고 파일로 남김
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/api_error.log');

set_error_handler(function($severity, $message, $file, $line){
  throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function($e){
  http_response_code(200);
  echo json_encode([
    'ok' => false,
    'error' => $e->getMessage(),
    'type' => get_class($e),
    'file' => basename($e->getFile()) . ':' . $e->getLine(),
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
});

function q(string $key, $default=null) {
  return $_GET[$key] ?? $default;
}

function clamp_int($v, int $min, int $max, int $default): int {
  $n = filter_var($v, FILTER_VALIDATE_INT);
  if ($n === false) return $default;
  return max($min, min($max, $n));
}

function http_get(string $url, int $timeoutMs=8000): string {
  if (!function_exists('curl_init')) {
    throw new RuntimeException('cURL 미지원(phpinfo 확인 필요)');
  }

  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 5,
    CURLOPT_CONNECTTIMEOUT_MS => $timeoutMs,
    CURLOPT_TIMEOUT_MS => $timeoutMs,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_HTTPHEADER => [
      'Accept: */*',
      'Accept-Language: ko-KR,ko;q=0.9,en-US;q=0.6,en;q=0.5',
      'User-Agent: ipad24-dashboard/1.0 (+https://ipad24.mycafe24.com)'
    ],
  ]);

  $body = curl_exec($ch);
  $errno = curl_errno($ch);
  $err  = curl_error($ch);
  $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($errno) throw new RuntimeException("cURL errno={$errno} {$err}");
  if ($code < 200 || $code >= 300) throw new RuntimeException("HTTP {$code}");

  if (!is_string($body) || $body === '') throw new RuntimeException('빈 응답');
  return $body;
}
