<?php
// /ipad/api/common.php

function json_out($data, $code = 200){
  http_response_code((int)$code);
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
  header('Pragma: no-cache');
  header('X-Content-Type-Options: nosniff');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

function install_fatal_json_guard(){
  register_shutdown_function(function(){
    $e = error_get_last();
    if (!$e) return;
    $fatal = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
    if (!in_array($e['type'], $fatal, true)) return;

    while (ob_get_level() > 0) { @ob_end_clean(); }
    json_out([
      'ok' => false,
      'fatal' => true,
      'type' => $e['type'],
      'message' => $e['message'],
      'file' => $e['file'],
      'line' => $e['line'],
    ], 500);
  });
}

function http_get($url, $timeout = 10){
  $ua = 'ipad-standby-dashboard/1.0 (+https://ipad24.mycafe24.com)';

  if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_MAXREDIRS => 5,
      CURLOPT_CONNECTTIMEOUT => $timeout,
      CURLOPT_TIMEOUT => $timeout,
      CURLOPT_SSL_VERIFYPEER => true,
      CURLOPT_SSL_VERIFYHOST => 2,
      CURLOPT_ENCODING => '',
      CURLOPT_HTTPHEADER => [
        'User-Agent: '.$ua,
        'Accept: */*',
      ],
    ]);
    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    $body = is_string($body) ? $body : '';
    $ok = ($code >= 200 && $code < 300 && $body !== '');
    return [$ok, $code, $body, $err ?: ''];
  }

  // curl 없을 때 fallback
  $ctx = stream_context_create([
    'http' => [
      'method' => 'GET',
      'timeout' => $timeout,
      'header' => "User-Agent: {$ua}\r\nAccept: */*\r\n",
    ],
    'ssl' => [
      'verify_peer' => true,
      'verify_peer_name' => true,
    ],
  ]);
  $body = @file_get_contents($url, false, $ctx);
  $ok = is_string($body) && $body !== '';
  return [$ok, $ok ? 200 : 0, $ok ? $body : '', $ok ? '' : 'file_get_contents failed'];
}

function strip_html($html){
  return trim(preg_replace('/\s+/u', ' ', strip_tags((string)$html)));
}

function cut_text($text, $max = 520){
  $text = (string)$text;
  if ($text === '') return '';
  if (function_exists('mb_substr')) {
    return mb_substr($text, 0, $max, 'UTF-8');
  }
  // mbstring 없으면 안전하게 substr (UTF-8이 깨질 수 있지만 “죽는 것”보다 낫게)
  return substr($text, 0, $max);
}

function safe_date_iso($s){
  if (!$s) return null;
  $ts = strtotime($s);
  if ($ts === false) return null;
  return gmdate('c', $ts);
}
