<?php
// /ipad/time.php
?>
<!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<title>iPad Standby Dashboard</title>

<style>
:root{
  --bg:#000; --fg:#fff;
  --muted:rgba(255,255,255,.72);
  --muted2:rgba(255,255,255,.55);
  --glassA:rgba(255,255,255,.10);
  --glassB:rgba(255,255,255,.05);
  --bd:rgba(255,255,255,.12);
  --padX:clamp(14px,3.5vw,44px);
  --gap:clamp(10px,1.8vw,18px);
  --radius:22px;
  --ctrlH:62px;

  --newsRowH:42px;
  --newsGap:6px;
  --newsRows:5;
  --nstatusH:18px;

  --galH: clamp(150px, 18vh, 230px);
}
html,body{height:100%;margin:0}
body{
  background:var(--bg);color:var(--fg);
  font-family:-apple-system,BlinkMacSystemFont,"Apple SD Gothic Neo","Noto Sans KR",sans-serif;
  overflow:hidden;
}
.app{
  height:100vh;height:100svh;height:100dvh;
  display:grid;
  grid-template-rows:auto 1fr auto;
  padding:calc(env(safe-area-inset-top) + 6px) var(--padX) calc(env(safe-area-inset-bottom) + 6px) var(--padX);
  box-sizing:border-box;
  gap:var(--gap);
}
.top{
  display:flex;justify-content:center;align-items:flex-start;gap:18px;
  padding-top:2px;
  overflow:hidden;
}
.ap{
  display:flex;flex-direction:column;align-items:center;opacity:.85;
  padding-top:clamp(10px,1.8vw,24px);
  min-width:64px;
}
.ap .icon{font-size:34px;line-height:1}
.ap .txt{margin-top:6px;font-size:16px;letter-spacing:.18em;color:var(--muted)}
.time{
  font-size:clamp(170px, 26vw, 200px);
  font-weight:240;letter-spacing:-0.055em;line-height:.88;white-space:nowrap;
  font-variant-numeric:tabular-nums; font-feature-settings:"tnum" 1,"lnum" 1;
  display:inline-block;width:8ch;text-align:center;
}
.main{
  min-height:0;
  display:grid;grid-template-columns:1fr 1fr;gap:var(--gap);
}
.card{
  min-height:0;
  background:linear-gradient(180deg,var(--glassA),var(--glassB));
  border:1px solid var(--bd);
  border-radius:var(--radius);
  padding:clamp(12px,1.6vw,18px);
  box-sizing:border-box;
  backdrop-filter:blur(10px);
  overflow:hidden;
}
.leftCard{display:flex;flex-direction:column;min-height:0}
.date{font-size:15px;color:var(--muted)}
.place{margin-top:8px;font-size:22px;color:rgba(255,255,255,.9)}
.weather{margin-top:12px;font-size:56px;min-height:64px}
.meta{margin-top:8px;font-size:20px;color:var(--muted);min-height:24px}
.wstatus{margin-top:10px;font-size:14px;color:var(--muted2);min-height:18px}

/* ===== Gallery ===== */
.gallery{
  margin-top:12px;
  border-radius:18px;
  border:1px solid rgba(255,255,255,.10);
  background:rgba(0,0,0,.18);
  overflow:hidden;
  min-height:var(--galH);
  display:flex;
  flex-direction:column;
  flex:1 1 auto;
}
.gHead{
  flex:0 0 auto;
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:10px;
  padding:10px 12px;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.gTitle{
  font-size:16px;
  color:rgba(255,255,255,.92);
  letter-spacing:.02em;
  display:flex;
  align-items:center;
  gap:10px;
}
.gTitle .emoji{font-size:18px; opacity:.95}
.gRight{
  display:flex;
  align-items:center;
  gap:10px;
  min-width:0;
}
.gNote{
  font-size:12px;
  color:rgba(255,255,255,.80);
  max-width: 320px;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
  opacity:.9;
}
.gTag{
  font-size:12px;
  color:rgba(255,255,255,.85);
  padding:5px 10px;
  border-radius:999px;
  background:rgba(255,255,255,.10);
  border:1px solid rgba(255,255,255,.12);
  white-space:nowrap;
}
.gBody{position:relative;flex:1 1 auto;min-height:0;cursor:pointer}
.gFallback{
  position:absolute; inset:0;
  background: radial-gradient(1200px 500px at 20% 30%, rgba(255,255,255,.10), transparent 55%),
              radial-gradient(900px 420px at 80% 70%, rgba(255,255,255,.08), transparent 60%),
              linear-gradient(180deg, rgba(255,255,255,.06), rgba(0,0,0,.20));
  display:none;
}

/* 슬라이드 애니메이션 (좌→우 이동) */
.gSlider{
  position:absolute;
  inset:0;
  display:flex;
  width:200%;
  transition:transform .8s cubic-bezier(.4,0,.2,1);
  will-change:transform;
}
.gSlide{width:50%;height:100%;flex-shrink:0}
.gSlide img{width:100%;height:100%;object-fit:cover;display:block}

/* ===== News ===== */
.newsCard{display:flex;flex-direction:column;min-height:0}
.newsHeader{
  display:flex;justify-content:space-between;align-items:center;gap:10px;
  margin-bottom:8px;font-size:22px;flex:0 0 auto;
}
.newsList{
  list-style:none;padding:0;margin:0;
  display:flex;flex-direction:column;gap:var(--newsGap);
  height:calc(var(--newsRowH) * var(--newsRows) + var(--newsGap) * (var(--newsRows) - 1));
  overflow:hidden;flex:0 0 auto;
}
.newsList li{
  padding:8px 10px;border-radius:14px;
  border:1px solid rgba(255,255,255,.08);
  background:rgba(0,0,0,.18);
  cursor:pointer;
  display:flex;align-items:center;gap:10px;
  height:var(--newsRowH);box-sizing:border-box;
}
.newsTitle{flex:1;font-size:17px;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.newsSource{
  flex:0 0 auto;font-size:12px;color:rgba(255,255,255,.85);
  padding:5px 8px;border-radius:999px;
  background:rgba(255,255,255,.10);
  border:1px solid rgba(255,255,255,.12);
}
.nstatus{
  margin-top:8px;height:var(--nstatusH);
  font-size:13px;color:var(--muted2);
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
  flex:0 0 auto;
}

/* ===== Bottom ===== */
.bottom{
  height:var(--ctrlH);
  display:flex;justify-content:center;align-items:center;gap:12px;
  background:rgba(0,0,0,.40);
  border:1px solid rgba(255,255,255,.10);
  border-radius:18px;
  backdrop-filter:blur(8px);
  padding:6px 10px;box-sizing:border-box;
}
.ctrl{
  font-size:28px;padding:8px 14px;border-radius:16px;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.10);
  user-select:none;cursor:pointer;
}
.spin{animation:spin .8s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
</head>

<body>
<div class="app">
  <div class="top">
    <div class="ap">
      <div class="icon" id="apIcon">☀️</div>
      <div class="txt" id="apTxt">AM</div>
    </div>
    <div class="time" id="time"></div>
  </div>

  <div class="main">
    <div class="card leftCard">
      <div class="date" id="date"></div>
      <div class="place" id="place">위치 확인 중…</div>
      <div class="weather" id="weather">—</div>
      <div class="meta" id="meta"></div>
      <div class="wstatus" id="wstatus"></div>

      <div class="gallery" id="gallery">
        <div class="gHead">
          <div class="gTitle"><span class="emoji">🎨</span>쉼터 갤러리</div>
          <div class="gRight">
            <div class="gNote" id="gNote">불러오는 중…</div>
            <div class="gTag" id="gTag">—</div>
          </div>
        </div>

        <div class="gBody" id="gBody" title="탭하면 다음 작품">
          <div class="gFallback" id="gFallback"></div>
          <div class="gSlider" id="gSlider">
            <div class="gSlide"><img id="gImgA" alt="갤러리 이미지 A"></div>
            <div class="gSlide"><img id="gImgB" alt="갤러리 이미지 B"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="card newsCard">
      <div class="newsHeader">
        <span>📰 오늘의 주요 뉴스</span>
        <span class="ctrl" id="btnNews" title="뉴스 새로고침" aria-label="뉴스 새로고침">🔃</span>
      </div>
      <ul class="newsList" id="news"></ul>
      <div class="nstatus" id="nstatus"></div>
    </div>
  </div>

  <div class="bottom">
    <div class="ctrl" id="btnLoc" aria-label="위치 업데이트">📍</div>
    <div class="ctrl" id="btnWeather" aria-label="날씨 업데이트">🌦</div>
    <div class="ctrl" id="btnBright" aria-label="화면 유지">🔆</div>
    <div class="ctrl" id="btnReload" aria-label="페이지 새로고침">🔄</div>
  </div>
</div>

<script>
'use strict';
const $ = (id)=>document.getElementById(id);
const setText = (id,t)=>{ const el=$(id); if(el) el.textContent=t; };

// 현재 페이지 폴더(/ipad/) 기준으로 API 경로 생성
const BASE_DIR = new URL('.', location.href).pathname;   // 예: "/ipad/"
const API = (p)=> `${BASE_DIR}api/${p}`;                 // 예: "/ipad/api/news.php"

const state = {
  lat:null, lon:null,
  clockTimer:null,
  newsItems:[]
};

const nowHM = ()=> new Date().toLocaleTimeString('ko-KR',{hour:'2-digit',minute:'2-digit'});
const fmtDate = new Intl.DateTimeFormat('ko-KR',{year:'numeric',month:'2-digit',day:'2-digit',weekday:'short'});

async function fetchJson(url, ms=12000){
  const ctrl = new AbortController();
  const t = setTimeout(()=>ctrl.abort(), ms);
  try{
    const r = await fetch(url, { cache:'no-store', signal: ctrl.signal });
    if(!r.ok) throw new Error(`HTTP ${r.status}`);
    return await r.json();
  } finally { clearTimeout(t); }
}

/* ===== CLOCK ===== */
function tick(){
  const d=new Date();
  let h=d.getHours();
  const mm=String(d.getMinutes()).padStart(2,'0');
  const ss=String(d.getSeconds()).padStart(2,'0');
  const isPM=h>=12;

  $('apIcon').textContent = isPM ? '🌙' : '☀️';
  $('apTxt').textContent  = isPM ? 'PM' : 'AM';

  h=h%12; if(h===0) h=12;
  const hh=String(h).padStart(2,'0');
  setText('time', `${hh}:${mm}:${ss}`);
  setText('date', fmtDate.format(d));
}
function startClock(){
  if(state.clockTimer) clearInterval(state.clockTimer);
  tick();
  state.clockTimer=setInterval(tick, 1000);
}

/* ===== WEATHER (PHP) ===== */
function wIcon(code){
  if(code===0) return '☀️';
  if(code<=2) return '⛅';
  if(code===3) return '☁️';
  if(code>=71 && code<=77) return '❄️';
  if(code>=61 && code<=82) return '🌧️';
  if(code>=95) return '⛈️';
  return '🌡️';
}
async function loadWeather(silent){
  if(state.lat==null||state.lon==null) return;
  if(!silent) setText('wstatus','날씨 업데이트 중…');
  try{
    const j = await fetchJson(API(`weather.php?lat=${encodeURIComponent(state.lat)}&lon=${encodeURIComponent(state.lon)}`), 12000);
    const c = j.current;
    setText('weather', `${wIcon(c.weather_code)} ${Math.round(c.temperature_2m)}°C`);
    setText('meta', `습도 ${c.relative_humidity_2m}% · ${nowHM()} 업데이트`);
    if(!silent) setText('wstatus',`날씨 업데이트 완료 · ${nowHM()}`);
  }catch{
    if(!silent) setText('wstatus','날씨 로드 실패');
  }
}

async function getLocation(){
  setText('wstatus','위치 업데이트 중…');
  if(!('geolocation' in navigator)){
    setText('wstatus','이 브라우저는 위치 기능 미지원');
    return;
  }
  navigator.geolocation.getCurrentPosition(async p=>{
    state.lat=p.coords.latitude; state.lon=p.coords.longitude;
    try{
      const j = await fetchJson(API(`reverse.php?lat=${encodeURIComponent(state.lat)}&lon=${encodeURIComponent(state.lon)}`), 12000);
      setText('place', j.place || '현재 위치');
    }catch{
      setText('place','현재 위치');
    }
    setText('wstatus',`위치 업데이트 완료 · ${nowHM()}`);
    loadWeather(true);
  }, ()=>setText('wstatus','위치 권한 필요'), {timeout:10000, maximumAge:600000});
}

/* ===== NEWS (PHP) ===== */
function setNewsButton(mode){
  const btn=$('btnNews');
  btn.classList.remove('spin');
  if(mode==='loading'){ btn.textContent='⟳'; btn.classList.add('spin'); }
  else if(mode==='fail'){ btn.textContent='⚠️'; }
  else btn.textContent='🔃';
}
function renderNews(){
  const ul=$('news'); ul.innerHTML='';
  const rows=5;
  const items=state.newsItems.slice(0, rows);
  for(let i=0;i<rows;i++){
    const li=document.createElement('li');
    if(items[i]){
      li.innerHTML=`<span class="newsTitle"></span><span class="newsSource"></span>`;
      li.querySelector('.newsTitle').textContent=items[i].title;
      li.querySelector('.newsSource').textContent=items[i].source || '뉴스';
      li.addEventListener('click', ()=>window.open(items[i].link, '_blank', 'noopener'), {passive:true});
    }else{
      li.innerHTML=`<span class="newsTitle">${i===0?'뉴스 준비 중…':'—'}</span><span class="newsSource">—</span>`;
    }
    ul.appendChild(li);
  }
}
async function loadNews(manual){
  setNewsButton('loading');
  if(manual) setText('nstatus','뉴스 업데이트 중…');
  renderNews();
  try{
    const j = await fetchJson(API(`news.php?max=10`), 12000);
    state.newsItems = Array.isArray(j.items) ? j.items : [];
    renderNews();
    if(state.newsItems.length){
      setNewsButton('idle');
      setText('nstatus', `뉴스 5개 표시 · ${nowHM()} 업데이트`);
    }else{
      setNewsButton('fail');
      setText('nstatus', `뉴스 없음 · ${nowHM()}`);
    }
  }catch(e){
    setNewsButton('fail');
    setText('nstatus', `뉴스 로드 실패 · ${nowHM()} (자동 재시도)`);
  }
}

/* ===== Gallery (낮/밤 테마 + 고급 랜덤 + 30초 자동 슬라이드) =====
   - 낮: 밝은 야외/하늘/구름/풍경
   - 밤: 은하수/우주/별/천체
   - source.unsplash.com 은 종종 503/차단/불안정 → images.unsplash.com 의 "source" CDN을 사용하지 않고,
     "https://source.unsplash.com" 대신 "https://images.unsplash.com" 직접 호출은 검색 API가 필요해서 불가.
   - 따라서 안정성을 위해:
     1) 낮/밤 키워드로 "source.unsplash.com/featured/?" 를 사용하되
     2) 실패 시 "picsum"으로 자동 폴백
*/
let currentImg = 0;
let autoSlideTimer = null;
let seen = new Set();

function isNight(){
  const h = new Date().getHours();
  return (h >= 18 || h < 6);
}
function rand(max){ return Math.floor(Math.random()*max); }
function uniqueSeed(){
  let s;
  do{ s = rand(99999999); }while(seen.has(s));
  seen.add(s);
  if(seen.size>80) seen.clear();
  return s;
}

const DAY_QUERIES = [
  'sky,clouds,blue-sky,daylight',
  'landscape,bright,outdoor,sunlight',
  'nature,meadow,forest,day',
  'sea,beach,day,sky'
];
const NIGHT_QUERIES = [
  'milky-way,galaxy,stars,night-sky',
  'space,nebula,cosmos,stars',
  'astronomy,stargazing,night',
  'universe,starfield,deep-space'
];

function setGalleryHeader(status, tag){
  setText('gTag', tag);
  if(status==='loading') setText('gNote','불러오는 중…');
  else if(status==='ok') setText('gNote','탭하면 다음');
  else setText('gNote','실패 · 탭해서 재시도');
}

function buildUnsplashUrl(){
  // featured는 키워드 기반으로 계속 새 이미지가 잘 나오고, sig로 캐시 회피
  const qArr = isNight() ? NIGHT_QUERIES : DAY_QUERIES;
  const q = qArr[rand(qArr.length)];
  const sig = uniqueSeed();
  // 고화질 고정
  return `https://source.unsplash.com/1920x1200/?${encodeURIComponent(q)}&sig=${sig}`;
}
function buildPicsumFallback(){
  const sig = uniqueSeed();
  return `https://picsum.photos/seed/${sig}/1920/1200?t=${Date.now()}`;
}

function slideToNext(){
  const slider = $('gSlider');
  const imgA = $('gImgA');
  const imgB = $('gImgB');
  const fallback = $('gFallback');
  if(!slider || !imgA || !imgB) return;

  const tag = isNight() ? '우주/은하수' : '하늘/야외';
  setGalleryHeader('loading', tag);
  if(fallback) fallback.style.display='none';

  const nextImg = (currentImg===0) ? imgB : imgA;

  const tryLoad = (url, onFail)=> {
    nextImg.onload = ()=>{
      slider.style.transform = (currentImg===0) ? 'translateX(-50%)' : 'translateX(0%)';
      currentImg = (currentImg===0) ? 1 : 0;
      setGalleryHeader('ok', tag);
    };
    nextImg.onerror = ()=> onFail && onFail();
    nextImg.src = url;
  };

  // 1차: Unsplash(키워드/테마)
  tryLoad(buildUnsplashUrl(), ()=>{
    // 2차: picsum 폴백
    tryLoad(buildPicsumFallback(), ()=>{
      setGalleryHeader('fail', tag);
      if(fallback) fallback.style.display='block';
    });
  });
}

function startAutoSlide(){
  if(autoSlideTimer) clearInterval(autoSlideTimer);
  autoSlideTimer = setInterval(()=>slideToNext(), 30000);
}

/* ===== BUTTONS ===== */
$('btnLoc').addEventListener('click', getLocation, {passive:true});
$('btnWeather').addEventListener('click', ()=>loadWeather(false), {passive:true});
$('btnReload').addEventListener('click', ()=>location.reload(), {passive:true});
$('btnNews').addEventListener('click', ()=>loadNews(true), {passive:true});

const gBody = $('gBody');
if(gBody){
  gBody.addEventListener('click', ()=>{
    slideToNext();
    startAutoSlide();
  }, {passive:true});
}

/* ===== INIT ===== */
startClock();
setText('nstatus','뉴스 준비 중…');
setText('wstatus','준비 중…');
renderNews();

slideToNext();
startAutoSlide();

getLocation();
loadNews(false);

setInterval(()=>loadNews(false), 900000);
setInterval(()=>loadWeather(true), 600000);
</script>

</body>
</html>
