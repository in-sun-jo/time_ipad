<?php
// /ipad/api/news.php
declare(strict_types=1);
require __DIR__ . '/common.php';

// max: 1~20
$max = (int)($_GET['max'] ?? 10);
if ($max < 1) $max = 10;
if ($max > 20) $max = 20;

/**
 * ✅ RSS 소스 확대 (서버에서 접근 가능한 것만 살아남음)
 * - 일부는 http일 수 있음(서버측 fetch는 mixed content 영향 없음)
 */
$feeds = [

  // 포털
  ['name'=>'GoogleNews','url'=>'https://news.google.com/rss?hl=ko&gl=KR&ceid=KR:ko'],

  // 통신사
  ['name'=>'연합뉴스','url'=>'https://www.yna.co.kr/rss/news.xml'],

  // 방송
  ['name'=>'SBS','url'=>'https://news.sbs.co.kr/news/rss.do'],
  ['name'=>'MBC','url'=>'https://imnews.imbc.com/rss/news/news_00.xml'],
  ['name'=>'KBS','url'=>'https://news.kbs.co.kr/rss/rss.xml'],

  // 종합 일간지
  ['name'=>'조선일보','url'=>'https://www.chosun.com/arc/outboundfeeds/rss/?outputType=xml'],
  ['name'=>'중앙일보','url'=>'https://rss.joins.com/joins_news_list.xml'],
  ['name'=>'동아일보','url'=>'https://rss.donga.com/total.xml'],
  ['name'=>'한겨레','url'=>'https://www.hani.co.kr/rss/'],
  ['name'=>'경향신문','url'=>'https://www.khan.co.kr/rss/rssdata/total_news.xml'],

  // 경제
  ['name'=>'매일경제','url'=>'https://www.mk.co.kr/rss/30000001/'],
  ['name'=>'한국경제','url'=>'https://www.hankyung.com/feed/all-news'],

];


libxml_use_internal_errors(true);

/** 간단한 HTML 제거 */
function clean_text(string $s): string {
  $s = strip_tags($s);
  $s = preg_replace('/\s+/u', ' ', $s);
  return trim($s ?? '');
}

/** pubDate/updated 파싱 */
function to_ts(string $s): int {
  $t = strtotime($s);
  return $t ? (int)$t : 0;
}

/** RSS2/Atom 파싱 */
function parse_feed(string $xmlText, string $sourceName): array {
  $xmlText = preg_replace('/^\xEF\xBB\xBF/', '', $xmlText); // BOM 제거
  $xml = simplexml_load_string($xmlText, 'SimpleXMLElement', LIBXML_NOCDATA);
  if (!$xml) throw new RuntimeException('XML parse fail');

  $items = [];

  // RSS 2.0
  if (isset($xml->channel) && isset($xml->channel->item)) {
    foreach ($xml->channel->item as $it) {
      $title = clean_text((string)($it->title ?? ''));
      $link  = trim((string)($it->link ?? ''));
      $desc  = clean_text((string)($it->description ?? ''));
      $pub   = trim((string)($it->pubDate ?? ''));

      if ($title === '' || $link === '') continue;

      $items[] = [
        'title'   => $title,
        'link'    => $link,
        'desc'    => mb_substr($desc, 0, 520),
        'source'  => $sourceName,
        'pubDate' => $pub,
        'pubTs'   => $pub ? to_ts($pub) : 0,
      ];
    }
    return $items;
  }

  // Atom
  if (isset($xml->entry)) {
    foreach ($xml->entry as $it) {
      $title = clean_text((string)($it->title ?? ''));
      $desc  = clean_text((string)($it->summary ?? $it->content ?? ''));
      $pub   = trim((string)($it->updated ?? $it->published ?? ''));

      $link = '';
      if (isset($it->link)) {
        foreach ($it->link as $lnk) {
          $href = (string)($lnk['href'] ?? '');
          if ($href !== '') { $link = $href; break; }
        }
      }

      if ($title === '' || $link === '') continue;

      $items[] = [
        'title'   => $title,
        'link'    => $link,
        'desc'    => mb_substr($desc, 0, 520),
        'source'  => $sourceName,
        'pubDate' => $pub,
        'pubTs'   => $pub ? to_ts($pub) : 0,
      ];
    }
    return $items;
  }

  return [];
}

/** 중복 제거 + 최신 정렬 */
function dedupe_sort(array $items): array {
  $seen = [];
  $out = [];
  foreach ($items as $it) {
    $k = ($it['link'] ?? '') . '|' . ($it['title'] ?? '');
    if (isset($seen[$k])) continue;
    $seen[$k] = true;
    $out[] = $it;
  }
  usort($out, function($a,$b){
    return (int)($b['pubTs'] ?? 0) <=> (int)($a['pubTs'] ?? 0);
  });
  return $out;
}

$all = [];
$errors = [];

foreach ($feeds as $f) {
  try {
    // common.php의 http_get 사용 (너가 weather에서 쓰는 동일 방식)
    [$ok, $status, $body, $err] = http_get($f['url'], 10);
    if (!$ok) throw new RuntimeException("fetch fail status={$status} err={$err}");

    $parsed = parse_feed($body, $f['name']);
    if ($parsed) $all = array_merge($all, $parsed);
  } catch (Throwable $e) {
    $errors[] = ['feed'=>$f['name'], 'msg'=>$e->getMessage()];
    // 실패는 무시하고 다음
  }
}

$merged = dedupe_sort($all);
$merged = array_slice($merged, 0, $max);

// ✅ items가 비어도 ok:true로 주되, 디버그용 meta 제공(필요시)
json_out([
  'ok'    => true,
  'count' => count($merged),
  'items' => $merged,
  'meta'  => [
    'feeds_total' => count($feeds),
    'feeds_failed'=> count($errors),
    // 'errors' => $errors, // 필요하면 주석 해제
  ],
], 200);
