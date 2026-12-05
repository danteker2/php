<!DOCTYPE html>
<!--
  Лабораторные работы по PHP · индексная страница
  Сохраните как index.html (или index.php — PHP-кода внутри нет, файл работает как есть).
  Все ссылки ведут на реальные скрипты лабораторных 1–8.
-->
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP · Лабораторные работы — Никита Ефимов, 41ПГО</title>
<meta name="description" content="Лабораторные работы по PHP: циклы, функции, формы, файлы, HTTP, ООП и MySQL. ОГУ им. И.С. Тургенева, группа 41ПГО.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0a0c18; --bg2:#0e1124;
  --surface:#141733; --surface2:#1a1e3f; --overlay:#10132b;
  --line:#272c55; --line2:#343a6b;
  --php:#777bb4; --violet:#8b7cf8; --indigo:#5b5bd6;
  --blue:#38bdf8; --magenta:#e879f9; --green:#4ade80; --amber:#fbbf24; --red:#fb7185;
  --text:#e9ebfa; --muted:#9aa0c7; --faint:#6b7099;
  --grad:linear-gradient(92deg,#a78bfa 0%,#38bdf8 52%,#e879f9 100%);
  --grad-btn:linear-gradient(92deg,#7c6cf0,#38bdf8);
  --r:18px; --nav-h:68px;
  --mono:'JetBrains Mono',ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
  --sans:'Manrope',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  font-family:var(--sans); background:var(--bg); color:var(--text);
  line-height:1.6; overflow-x:hidden; -webkit-font-smoothing:antialiased;
}
::selection{background:rgba(139,124,248,.35); color:#fff}
/* ---- scrollbar ---- */
::-webkit-scrollbar{width:12px;height:12px}
::-webkit-scrollbar-track{background:var(--bg2)}
::-webkit-scrollbar-thumb{background:linear-gradient(#5b5bd6,#8b7cf8);border-radius:8px;border:3px solid var(--bg2)}
::-webkit-scrollbar-thumb:hover{background:linear-gradient(#38bdf8,#e879f9)}
*{scrollbar-width:thin;scrollbar-color:#5b5bd6 var(--bg2)}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit}
img,svg{display:block}
.mono{font-family:var(--mono)}

/* ---- background layers ---- */
.bg{position:fixed;inset:0;z-index:-3;background:
  radial-gradient(1200px 700px at 78% -8%,rgba(91,91,214,.28),transparent 60%),
  radial-gradient(900px 600px at 8% 12%,rgba(56,189,248,.16),transparent 60%),
  radial-gradient(1000px 800px at 50% 110%,rgba(232,121,249,.14),transparent 60%),
  var(--bg);}
.bg-grid{position:fixed;inset:0;z-index:-2;opacity:.5;
  background-image:linear-gradient(rgba(119,123,180,.07) 1px,transparent 1px),
                   linear-gradient(90deg,rgba(119,123,180,.07) 1px,transparent 1px);
  background-size:54px 54px;
  mask-image:radial-gradient(ellipse 90% 70% at 50% 30%,#000 40%,transparent 100%);}
.aurora{position:fixed;z-index:-2;border-radius:50%;filter:blur(90px);opacity:.5;pointer-events:none}
.a1{width:520px;height:520px;left:-140px;top:6%;background:radial-gradient(circle,#6d5ef0,transparent 65%);animation:drift1 26s ease-in-out infinite}
.a2{width:460px;height:460px;right:-120px;top:34%;background:radial-gradient(circle,#2f7cf6,transparent 65%);animation:drift2 32s ease-in-out infinite}
.a3{width:420px;height:420px;left:34%;bottom:-160px;background:radial-gradient(circle,#d946ef,transparent 65%);animation:drift3 38s ease-in-out infinite}
@keyframes drift1{0%,100%{transform:translate(0,0)}50%{transform:translate(90px,60px)}}
@keyframes drift2{0%,100%{transform:translate(0,0)}50%{transform:translate(-80px,-50px)}}
@keyframes drift3{0%,100%{transform:translate(0,0)}50%{transform:translate(60px,-70px)}}
.grain{position:fixed;inset:0;z-index:-1;pointer-events:none;opacity:.05;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");}
#progress{position:fixed;top:0;left:0;height:3px;width:0;z-index:60;background:var(--grad);box-shadow:0 0 14px rgba(139,124,248,.7)}

/* ---- nav ---- */
header{position:fixed;top:0;left:0;right:0;height:var(--nav-h);z-index:50;
  display:flex;align-items:center;gap:20px;padding:0 clamp(16px,4vw,44px);
  background:rgba(10,12,24,.72);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
  border-bottom:1px solid var(--line);}
header::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:1px;background:var(--grad);opacity:.55}
.logo{display:flex;align-items:center;gap:11px;font-weight:800;letter-spacing:.4px;font-size:17px}
.logo .mark{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;
  background:var(--grad-btn);font-family:var(--mono);font-weight:700;color:#0a0c18;font-size:15px;
  box-shadow:0 4px 18px rgba(91,91,214,.5)}
.logo b{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
nav.links{display:flex;gap:4px;margin-left:auto}
nav.links a{padding:8px 14px;border-radius:10px;font-size:14px;font-weight:600;color:var(--muted);transition:.2s;position:relative}
nav.links a:hover{color:var(--text);background:rgba(139,124,248,.1)}
nav.links a.active{color:#fff;background:rgba(139,124,248,.16)}
nav.links a.active::after{content:"";position:absolute;left:14px;right:14px;bottom:3px;height:2px;border-radius:2px;background:var(--grad)}
.nav-cta{display:flex;align-items:center;gap:8px;padding:9px 16px;border-radius:11px;font-weight:700;font-size:14px;
  background:var(--grad-btn);color:#08101f;box-shadow:0 4px 18px rgba(56,189,248,.35);transition:.2s;white-space:nowrap}
.nav-cta:hover{transform:translateY(-2px);box-shadow:0 8px 26px rgba(56,189,248,.5)}
.burger{display:none;margin-left:auto;width:42px;height:42px;border-radius:11px;border:1px solid var(--line2);place-items:center}
.burger span{display:block;width:18px;height:2px;background:var(--text);position:relative;transition:.25s}
.burger span::before,.burger span::after{content:"";position:absolute;left:0;width:18px;height:2px;background:var(--text);transition:.25s}
.burger span::before{top:-6px}.burger span::after{top:6px}
header.open .burger span{background:transparent}
header.open .burger span::before{top:0;transform:rotate(45deg)}
header.open .burger span::after{top:0;transform:rotate(-45deg)}

/* ---- layout ---- */
main{max-width:1200px;margin:0 auto;padding:0 clamp(16px,4vw,44px)}
section{scroll-margin-top:calc(var(--nav-h) + 18px)}
.eyebrow{font-family:var(--mono);font-size:12.5px;letter-spacing:2.5px;text-transform:uppercase;color:var(--blue);
  display:inline-flex;align-items:center;gap:9px}
.eyebrow::before{content:"";width:26px;height:2px;background:var(--grad);border-radius:2px}
h1{font-size:clamp(34px,6vw,62px);line-height:1.06;font-weight:800;letter-spacing:-1.5px;margin:18px 0}
h1 .grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
h2{font-size:clamp(26px,4vw,38px);font-weight:800;letter-spacing:-.8px;line-height:1.15}
.lead{color:var(--muted);font-size:clamp(15px,2vw,18px);max-width:560px}

/* ---- hero ---- */
.hero{min-height:100svh;display:grid;grid-template-columns:1.15fr .85fr;gap:48px;align-items:center;
  padding-top:calc(var(--nav-h) + 40px);padding-bottom:60px;position:relative}
.hero .watermark{position:absolute;right:-2%;top:8%;font-family:var(--mono);font-weight:700;font-size:clamp(120px,22vw,300px);
  color:transparent;-webkit-text-stroke:1px rgba(139,124,248,.12);z-index:-1;user-select:none;letter-spacing:-8px}
.badges{display:flex;flex-wrap:wrap;gap:9px;margin:24px 0}
.badge{display:inline-flex;align-items:center;gap:7px;padding:7px 13px;border-radius:999px;font-size:13px;font-weight:600;
  border:1px solid var(--line2);background:rgba(20,23,51,.6);color:var(--muted)}
.badge .dot{width:7px;height:7px;border-radius:50%}
.badge.php{color:#c3c6f0;border-color:rgba(139,124,248,.4)} .badge.php .dot{background:var(--violet);box-shadow:0 0 9px var(--violet)}
.badge.apache{color:#bfe6ff;border-color:rgba(56,189,248,.4)} .badge.apache .dot{background:var(--blue);box-shadow:0 0 9px var(--blue)}
.badge.mysql{color:#ffe2b8;border-color:rgba(251,191,36,.4)} .badge.mysql .dot{background:var(--amber);box-shadow:0 0 9px var(--amber)}
.badge.host{color:#c9f7d6;border-color:rgba(74,222,128,.4)} .badge.host .dot{background:var(--green);box-shadow:0 0 9px var(--green)}
.hero-cta{display:flex;flex-wrap:wrap;gap:13px;margin-top:8px}
.btn{display:inline-flex;align-items:center;gap:9px;padding:13px 22px;border-radius:13px;font-weight:700;font-size:15px;transition:.22s}
.btn.primary{background:var(--grad-btn);color:#08101f;box-shadow:0 6px 24px rgba(91,91,214,.45)}
.btn.primary:hover{transform:translateY(-3px);box-shadow:0 12px 34px rgba(56,189,248,.5)}
.btn.ghost{border:1px solid var(--line2);color:var(--text);background:rgba(20,23,51,.5)}
.btn.ghost:hover{border-color:var(--violet);background:rgba(139,124,248,.12);transform:translateY(-3px)}
.meta-line{margin-top:26px;font-family:var(--mono);font-size:13px;color:var(--faint)}
.meta-line b{color:var(--muted);font-weight:500}

/* terminal */
.terminal{border-radius:var(--r);border:1px solid var(--line2);background:linear-gradient(160deg,#12152e,#0c0f22);
  box-shadow:0 30px 70px rgba(0,0,0,.55),0 0 0 1px rgba(139,124,248,.08);overflow:hidden;position:relative}
.terminal::before{content:"";position:absolute;inset:0;background:radial-gradient(400px 200px at 80% 0,rgba(56,189,248,.12),transparent);pointer-events:none}
.term-bar{display:flex;align-items:center;gap:8px;padding:13px 16px;border-bottom:1px solid var(--line);background:rgba(10,12,24,.5)}
.term-bar i{width:11px;height:11px;border-radius:50%}
.term-bar i:nth-child(1){background:#fb7185}.term-bar i:nth-child(2){background:#fbbf24}.term-bar i:nth-child(3){background:#4ade80}
.term-bar span{margin-left:8px;font-family:var(--mono);font-size:12px;color:var(--faint)}
.term-body{padding:18px 18px 22px;font-family:var(--mono);font-size:13px;line-height:1.85;min-height:290px;color:#c7cbf0}
.term-body .ln{white-space:pre-wrap;word-break:break-word}
.term-body .p{color:var(--green)} .term-body .cmd{color:#e9ebfa}
.term-body .ok{color:var(--green)} .term-body .dim{color:var(--faint)} .term-body .acc{color:var(--blue)}
.cursor{display:inline-block;width:8px;height:15px;background:var(--violet);vertical-align:-2px;animation:blink 1s steps(1) infinite;box-shadow:0 0 8px var(--violet)}
@keyframes blink{50%{opacity:0}}

/* ---- stats ---- */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:10px 0 30px}
.stat{border:1px solid var(--line);border-radius:var(--r);padding:22px;background:linear-gradient(160deg,var(--surface),var(--overlay));position:relative;overflow:hidden}
.stat::after{content:"";position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--grad)}
.stat .num{font-size:clamp(28px,4vw,40px);font-weight:800;font-family:var(--mono);background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.stat .lbl{color:var(--muted);font-size:13.5px;font-weight:600;margin-top:4px}

/* ---- labs ---- */
.sec-head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:20px;margin:70px 0 26px}
.sec-head p{color:var(--muted);max-width:520px;margin-top:8px}
.toolbar{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:22px}
.search{flex:1;min-width:240px;display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:13px;
  border:1px solid var(--line2);background:rgba(20,23,51,.6);transition:.2s}
.search:focus-within{border-color:var(--violet);box-shadow:0 0 0 3px rgba(139,124,248,.18)}
.search svg{flex:none;color:var(--faint)}
.search input{flex:1;background:none;border:none;outline:none;color:var(--text);font-size:15px;font-family:var(--sans)}
.search input::placeholder{color:var(--faint)}
.search kbd{font-family:var(--mono);font-size:11px;color:var(--faint);border:1px solid var(--line2);border-radius:6px;padding:2px 7px}
.count{font-family:var(--mono);font-size:13px;color:var(--muted);white-space:nowrap}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:26px}
.chip{padding:8px 15px;border-radius:999px;font-size:13px;font-weight:600;border:1px solid var(--line2);color:var(--muted);background:rgba(20,23,51,.5);transition:.18s}
.chip:hover{color:var(--text);border-color:var(--violet)}
.chip.active{color:#08101f;background:var(--grad-btn);border-color:transparent;box-shadow:0 4px 16px rgba(91,91,214,.4)}

.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
.card{border:1px solid var(--line);border-radius:var(--r);background:linear-gradient(165deg,var(--surface),var(--overlay));
  padding:24px;position:relative;overflow:hidden;transition:transform .25s,border-color .25s,box-shadow .25s;
  opacity:0;transform:translateY(26px)}
.card.in{opacity:1;transform:translateY(0)}
.card::before{content:"";position:absolute;inset:0;background:radial-gradient(420px 200px at 100% 0,rgba(139,124,248,.1),transparent 60%);opacity:0;transition:.3s;pointer-events:none}
.card:hover{transform:translateY(-5px);border-color:var(--line2);box-shadow:0 22px 50px rgba(0,0,0,.45)}
.card:hover::before{opacity:1}
.card.hidden{display:none}
.card-top{display:flex;align-items:center;gap:14px;margin-bottom:14px}
.card-num{font-family:var(--mono);font-weight:700;font-size:30px;line-height:1;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.card-tag{margin-left:auto;font-size:11.5px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;padding:5px 11px;border-radius:999px;border:1px solid var(--line2);color:var(--muted)}
.card h3{font-size:19px;font-weight:800;letter-spacing:-.3px;margin-bottom:6px}
.card .desc{color:var(--muted);font-size:14px;margin-bottom:16px;min-height:42px}
.scripts{display:flex;flex-direction:column;gap:6px}
.script{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:11px;border:1px solid transparent;
  background:rgba(10,12,24,.45);font-family:var(--mono);font-size:13px;color:#c3c6f0;transition:.18s;position:relative}
.script:hover{border-color:var(--line2);background:rgba(139,124,248,.1);color:#fff;transform:translateX(3px)}
.script .ic{flex:none;width:22px;height:22px;border-radius:7px;display:grid;place-items:center;background:rgba(139,124,248,.16);color:var(--violet);font-size:11px}
.script .nm{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.script .go{opacity:0;color:var(--blue);transition:.18s;font-size:12px}
.script:hover .go{opacity:1}
.script .copy{opacity:0;flex:none;width:24px;height:24px;border-radius:7px;display:grid;place-items:center;color:var(--faint);transition:.18s}
.script:hover .copy{opacity:1}
.script .copy:hover{color:var(--green);background:rgba(74,222,128,.14)}
.card.is-collapsed .script:nth-child(n+5){display:none}
.more{margin-top:10px;font-size:13px;font-weight:700;color:var(--blue);display:inline-flex;align-items:center;gap:6px;padding:4px 0}
.more:hover{color:var(--magenta)}
.card-foot{display:flex;align-items:center;justify-content:space-between;margin-top:16px;padding-top:14px;border-top:1px solid var(--line)}
.card-foot .n{font-family:var(--mono);font-size:12.5px;color:var(--faint)}
.card-foot .open{font-size:13px;font-weight:700;color:var(--violet);display:inline-flex;gap:6px;align-items:center}
.card-foot .open:hover{color:var(--blue)}
.empty{display:none;text-align:center;padding:60px 20px;color:var(--muted)}
.empty.show{display:block}
.empty .big{font-size:40px;margin-bottom:10px}

/* ---- environment ---- */
.env{display:grid;grid-template-columns:.9fr 1.1fr;gap:44px;margin:30px 0 20px;align-items:start}
.env-sticky{position:sticky;top:calc(var(--nav-h) + 24px)}
.env-sticky p{color:var(--muted);margin-top:12px}
.env-cards{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:24px}
.env-card{border:1px solid var(--line);border-radius:14px;padding:18px;background:rgba(20,23,51,.5)}
.env-card .t{font-family:var(--mono);font-weight:700;font-size:15px;display:flex;align-items:center;gap:9px}
.env-card .t i{width:9px;height:9px;border-radius:50%}
.env-card .d{color:var(--muted);font-size:13px;margin-top:6px}
.pipeline{display:flex;flex-direction:column;gap:0}
.step{display:flex;gap:18px;position:relative;padding-bottom:26px}
.step:last-child{padding-bottom:0}
.step::before{content:"";position:absolute;left:19px;top:40px;bottom:0;width:2px;background:linear-gradient(var(--line2),transparent)}
.step:last-child::before{display:none}
.step .node{flex:none;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;font-size:17px;
  border:1px solid var(--line2);background:var(--surface);z-index:1}
.step .body h4{font-size:16px;font-weight:800}
.step .body p{color:var(--muted);font-size:13.5px;margin-top:3px}
.step .body code{font-family:var(--mono);font-size:12px;color:var(--blue);background:rgba(56,189,248,.1);padding:2px 7px;border-radius:6px}

/* ---- footer ---- */
footer{border-top:1px solid var(--line);margin-top:80px;padding:40px clamp(16px,4vw,44px);
  display:flex;flex-wrap:wrap;gap:20px;align-items:center;justify-content:space-between;max-width:1200px;margin-left:auto;margin-right:auto}
footer .who{font-weight:800}
footer .who span{display:block;color:var(--faint);font-weight:500;font-size:13px;font-family:var(--mono);margin-top:3px}
footer .fl{display:flex;gap:18px;flex-wrap:wrap}
footer .fl a{color:var(--muted);font-size:14px;font-weight:600;transition:.18s}
footer .fl a:hover{color:var(--blue)}

/* ---- misc ---- */
#toTop{position:fixed;right:22px;bottom:22px;width:48px;height:48px;border-radius:14px;z-index:55;
  background:var(--grad-btn);color:#08101f;display:grid;place-items:center;font-size:18px;
  box-shadow:0 8px 26px rgba(91,91,214,.5);opacity:0;transform:translateY(16px);pointer-events:none;transition:.28s}
#toTop.show{opacity:1;transform:translateY(0);pointer-events:auto}
#toTop:hover{transform:translateY(-3px)}
#toast{position:fixed;left:50%;bottom:28px;transform:translate(-50%,20px);z-index:70;
  padding:12px 20px;border-radius:12px;background:var(--surface2);border:1px solid var(--green);
  color:var(--green);font-weight:700;font-size:14px;opacity:0;pointer-events:none;transition:.28s;box-shadow:0 10px 30px rgba(0,0,0,.5)}
#toast.show{opacity:1;transform:translate(-50%,0)}
.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s,transform .7s}
.reveal.in{opacity:1;transform:translateY(0)}

@media (max-width:900px){
  .hero{grid-template-columns:1fr;gap:34px;min-height:auto;padding-top:calc(var(--nav-h) + 30px)}
  .hero .watermark{display:none}
  .stats{grid-template-columns:repeat(2,1fr)}
  .grid{grid-template-columns:1fr}
  .env{grid-template-columns:1fr;gap:30px}
  .env-sticky{position:static}
  nav.links{position:fixed;top:var(--nav-h);left:0;right:0;flex-direction:column;gap:2px;padding:14px clamp(16px,4vw,44px);
    background:rgba(10,12,24,.97);border-bottom:1px solid var(--line);transform:translateY(-130%);transition:.3s;margin:0}
  header.open nav.links{transform:translateY(0)}
  nav.links a{padding:13px 14px}
  .burger{display:grid}
  .nav-cta{display:none}
}
@media (max-width:520px){
  .stats{grid-template-columns:1fr 1fr;gap:12px}
  .env-cards{grid-template-columns:1fr}
  .card{padding:20px}
}
@media (prefers-reduced-motion:reduce){
  *{animation:none!important;transition:none!important;scroll-behavior:auto!important}
  .card,.reveal{opacity:1;transform:none}
}
</style>
</head>
<body>
<div class="bg"></div><div class="bg-grid"></div>
<div class="aurora a1"></div><div class="aurora a2"></div><div class="aurora a3"></div>
<div class="grain"></div><div id="progress"></div>

<header id="header">
  <a class="logo" href="#top"><span class="mark">&lt;/&gt;</span>PHP<b>·LAB</b></a>
  <nav class="links" id="navLinks">
    <a href="#top" data-sec="top">Обзор</a>
    <a href="#labs" data-sec="labs">Лабораторные</a>
    <a href="#env" data-sec="env">Окружение</a>
    <a href="#repo" data-sec="repo">Репозиторий</a>
  </nav>
  <a class="nav-cta" href="https://github.com/danteker2" target="_blank" rel="noopener">GitHub
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M7 17L17 7M9 7h8v8"/></svg>
  </a>
  <button class="burger" id="burger" aria-label="Меню"><span></span></button>
</header>

<main id="top">
  <!-- HERO -->
  <section class="hero">
    <div class="watermark">php</div>
    <div>
      <span class="eyebrow">ОГУ им. И.С. Тургенева · 41ПГО · 3 курс</span>
      <h1>Лабораторные<br>работы по <span class="grad">PHP</span></h1>
      <p class="lead">Восемь модулей — от переменных и циклов до объектно-ориентированного программирования и гостевой книги на MySQL. Каждый скрипт работает на живом сервере.</p>
      <div class="badges">
        <span class="badge php"><span class="dot"></span>PHP 8.6</span>
        <span class="badge apache"><span class="dot"></span>Apache</span>
        <span class="badge mysql"><span class="dot"></span>MySQL</span>
        <span class="badge host"><span class="dot"></span>СПРИНТХОСТ</span>
      </div>
      <div class="hero-cta">
        <a class="btn primary" href="#labs">К лабораторным
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a class="btn ghost" href="http://kreactor.xsph.ru" target="_blank" rel="noopener">Сайт на хостинге</a>
      </div>
      <p class="meta-line">// автор: <b>Никита Ефимов</b> &nbsp;·&nbsp; деплой: <b>GitHub Actions → FTP</b></p>
    </div>

    <div class="terminal reveal">
      <div class="term-bar"><i></i><i></i><i></i><span>kreactor@xsph — bash</span></div>
      <div class="term-body" id="term"></div>
    </div>
  </section>

  <!-- STATS -->
  <section class="stats reveal">
    <div class="stat"><div class="num" data-count="8">0</div><div class="lbl">лабораторных работ</div></div>
    <div class="stat"><div class="num" data-count="28" id="scriptCount">0</div><div class="lbl">рабочих скриптов</div></div>
    <div class="stat"><div class="num">8.6</div><div class="lbl">версия PHP</div></div>
    <div class="stat"><div class="num">MySQL</div><div class="lbl">база данных msgs</div></div>
  </section>

  <!-- LABS -->
  <section id="labs">
    <div class="sec-head reveal">
      <div>
        <span class="eyebrow">Каталог</span>
        <h2>Все лабораторные</h2>
        <p>Ищите по названию или имени файла, фильтруйте по теме. Ссылки открывают скрипты на рабочем сервере.</p>
      </div>
    </div>

    <div class="toolbar reveal">
      <label class="search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <input id="search" type="text" placeholder="Поиск: таблица, cookie, гостевая…" autocomplete="off">
        <kbd>/</kbd>
      </label>
      <span class="count" id="count">8 / 8</span>
    </div>
    <div class="chips reveal" id="chips"></div>

    <div class="grid" id="grid"></div>
    <div class="empty" id="empty"><div class="big">🔍</div>Ничего не найдено. Попробуйте другой запрос или сбросьте фильтр.</div>
  </section>

  <!-- ENV -->
  <section id="env">
    <div class="sec-head reveal"><div>
      <span class="eyebrow">Инфраструктура</span>
      <h2>Окружение и деплой</h2>
    </div></div>
    <div class="env">
      <div class="env-sticky reveal">
        <p>Код хранится в публичном репозитории GitHub и автоматически попадает на хостинг СПРИНТХОСТ через GitHub Actions по FTP. Загруженные данные и конфигурация с паролем остаются только на сервере.</p>
        <div class="env-cards">
          <div class="env-card"><div class="t"><i style="background:var(--violet)"></i>PHP 8.6</div><div class="d">strict_types, match, promotion свойств, namespace и autoload.</div></div>
          <div class="env-card"><div class="t"><i style="background:var(--blue)"></i>Apache</div><div class="d">.htaccess: кодировка, ошибки, сессии и защита каталогов.</div></div>
          <div class="env-card"><div class="t"><i style="background:var(--amber)"></i>MySQL</div><div class="d">Таблица msgs: id, name, email, msg. Гостевая книга на CRUD.</div></div>
          <div class="env-card"><div class="t"><i style="background:var(--green)"></i>Данные</div><div class="d">Файлы и картинки — на хостинге, config.php вне репозитория.</div></div>
        </div>
      </div>
      <div class="pipeline reveal">
        <div class="step"><div class="node" style="color:var(--violet)">⌥</div><div class="body"><h4>GitHub · репозиторий</h4><p>Исходный код лабораторных 1–8, <code>.gitignore</code> и workflow.</p></div></div>
        <div class="step"><div class="node" style="color:var(--blue)">⚙</div><div class="body"><h4>GitHub Actions</h4><p>Push в <code>main</code> запускает сборку и FTP-деплой.</p></div></div>
        <div class="step"><div class="node" style="color:var(--magenta)">⇄</div><div class="body"><h4>FTP · СПРИНТХОСТ</h4><p>Файлы загружаются в <code>public_html</code> технического домена.</p></div></div>
        <div class="step"><div class="node" style="color:var(--green)">▶</div><div class="body"><h4>Рабочий сайт</h4><p><code>kreactor.xsph.ru</code> — PHP 8.6 + Apache + MySQL.</p></div></div>
      </div>
    </div>
  </section>

  <!-- REPO -->
  <section id="repo">
    <div class="sec-head reveal"><div>
      <span class="eyebrow">Ссылки</span>
      <h2>Репозиторий и сервер</h2>
      <p>Исходный код доступен на GitHub, работающая версия — на техническом домене СПРИНТХОСТ.</p>
    </div></div>
    <div class="hero-cta reveal" style="margin-bottom:20px">
      <a class="btn primary" href="https://github.com/danteker2" target="_blank" rel="noopener">Открыть GitHub
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
      <a class="btn ghost" href="http://kreactor.xsph.ru" target="_blank" rel="noopener">kreactor.xsph.ru</a>
    </div>
  </section>
</main>

<footer>
  <div class="who">Никита Ефимов<span>41ПГО · ОГУ им. И.С. Тургенева · PHP 8.6</span></div>
  <div class="fl">
    <a href="#labs">Лабораторные</a>
    <a href="#env">Окружение</a>
    <a href="https://github.com/danteker2" target="_blank" rel="noopener">GitHub</a>
    <a href="http://kreactor.xsph.ru" target="_blank" rel="noopener">Хостинг</a>
  </div>
</footer>

<button id="toTop" aria-label="Наверх">↑</button>
<div id="toast">Ссылка скопирована</div>

<script>
(function(){
"use strict";
var LABS=[
 {n:1,title:"Знакомство с PHP",cat:"basics",tag:"Основы",desc:"Переменные и типы, условия, массивы, константы и phpinfo.",scripts:["lab1/phpinfo.php","lab1/vars.php","lab1/if.php","lab1/switch.php","lab1/array.php","lab1/constant.php"]},
 {n:2,title:"Циклы и пользовательские функции",cat:"loops",tag:"Циклы",desc:"for, while, foreach, таблица умножения, меню, map и swap.",scripts:["lab2/for.php","lab2/while.php","lab2/table.php","lab2/menu.php","lab2/functions.php","lab2/gettable.php","lab2/getmenu.php"]},
 {n:3,title:"Встроенные функции",cat:"builtin",tag:"Функции",desc:"Строки, дата и время, константы и модули, макет сайта.",scripts:["lab3/strings.php","lab3/date.php","lab3/constants.php","lab3/functions.php","lab3/site/index.php"]},
 {n:4,title:"Обработка форм",cat:"forms",tag:"Формы",desc:"GET-маршрутизация, POST-таблица и онлайн-калькулятор.",scripts:["lab4/calculator.php","lab4/site/index.php"]},
 {n:5,title:"Работа с файлами",cat:"files",tag:"Файлы",desc:"Гостевая книга в файле, загрузка JPEG, галерея и e-mail.",scripts:["lab5/file.php","lab5/upload.php","lab5/upload/index.php","lab5/site/index.php"]},
 {n:6,title:"HTTP: cookie и сессии",cat:"http",tag:"HTTP",desc:"Счётчик визитов и список посещённых страниц.",scripts:["lab6/cookie.php","lab6/session/page1.php"]},
 {n:7,title:"ООП",cat:"oop",tag:"ООП",desc:"User и SuperUser, конструктор, наследование, autoload.",scripts:["lab7/users.php"]},
 {n:8,title:"MySQL",cat:"mysql",tag:"MySQL",desc:"Гостевая книга на базе данных: добавление, вывод, удаление.",scripts:["lab8/gbook.php"]}
];
var CATS=[["all","Все"],["basics","Основы"],["loops","Циклы и функции"],["builtin","Встроенные"],["forms","Формы"],["files","Файлы"],["http","HTTP и сессии"],["oop","ООП"],["mysql","MySQL"]];
var state={q:"",cat:"all"};
var grid=document.getElementById("grid"),chips=document.getElementById("chips"),
    search=document.getElementById("search"),count=document.getElementById("count"),empty=document.getElementById("empty");

function esc(s){return s.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");}
function pad(n){return (n<10?"0":"")+n;}

function buildCard(l){
  var search=(l.title+" "+l.desc+" "+l.tag+" "+l.scripts.join(" ")).toLowerCase();
  var rows=l.scripts.map(function(s){
    return '<a class="script" href="'+esc(s)+'" target="_blank" rel="noopener">'+
      '<span class="ic">›</span><span class="nm">'+esc(s)+'</span>'+
      '<button class="copy" data-copy="'+esc(s)+'" title="Копировать путь" aria-label="Копировать">'+
      '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg></button>'+
      '<span class="go">открыть ↗</span></a>';
  }).join("");
  var collapsed=l.scripts.length>4;
  var more=collapsed?'<button class="more" data-more>Показать все ('+l.scripts.length+') ▾</button>':"";
  return '<article class="card'+(collapsed?" is-collapsed":"")+'" data-cat="'+l.cat+'" data-search="'+esc(search)+'">'+
    '<div class="card-top"><span class="card-num">'+pad(l.n)+'</span><span class="card-tag">'+esc(l.tag)+'</span></div>'+
    '<h3>'+esc(l.title)+'</h3><p class="desc">'+esc(l.desc)+'</p>'+
    '<div class="scripts">'+rows+'</div>'+more+
    '<div class="card-foot"><span class="n">'+l.scripts.length+' скрипт'+(l.scripts.length>1&&l.scripts.length<5?"а":"ов")+'</span>'+
    '<a class="open" href="'+esc(l.scripts[0])+'" target="_blank" rel="noopener">запустить <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div></article>';
}
grid.innerHTML=LABS.map(buildCard).join("");

chips.innerHTML=CATS.map(function(c,i){return '<button class="chip'+(i===0?" active":"")+'" data-cat="'+c[0]+'">'+c[1]+'</button>';}).join("");

var totalScripts=LABS.reduce(function(a,l){return a+l.scripts.length;},0);
document.getElementById("scriptCount").setAttribute("data-count",totalScripts);

function apply(){
  var cards=grid.querySelectorAll(".card"),shown=0;
  cards.forEach(function(c){
    var okCat=state.cat==="all"||c.getAttribute("data-cat")===state.cat;
    var okQ=!state.q||c.getAttribute("data-search").indexOf(state.q)>-1;
    var vis=okCat&&okQ;
    c.classList.toggle("hidden",!vis);
    if(vis){shown++;c.classList.add("in");}
  });
  count.textContent=shown+" / "+LABS.length;
  empty.classList.toggle("show",shown===0);
}
search.addEventListener("input",function(){state.q=this.value.trim().toLowerCase();apply();});
chips.addEventListener("click",function(e){
  var b=e.target.closest(".chip");if(!b)return;
  chips.querySelectorAll(".chip").forEach(function(x){x.classList.remove("active");});
  b.classList.add("active");state.cat=b.getAttribute("data-cat");apply();
});
grid.addEventListener("click",function(e){
  var more=e.target.closest("[data-more]");
  if(more){var card=more.closest(".card");var col=card.classList.toggle("is-collapsed");
    more.innerHTML=col?("Показать все ("+card.querySelectorAll(".script").length+") ▾"):"Свернуть ▴";return;}
  var cp=e.target.closest("[data-copy]");
  if(cp){e.preventDefault();e.stopPropagation();
    var path=cp.getAttribute("data-copy");
    var url=new URL(path,location.href).href;
    if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(url).then(toast,toast);}
    else{toast();}
  }
});
var toastEl=document.getElementById("toast"),toastT;
function toast(){toastEl.classList.add("show");clearTimeout(toastT);toastT=setTimeout(function(){toastEl.classList.remove("show");},1600);}

document.addEventListener("keydown",function(e){
  if(e.key==="/"&&document.activeElement!==search){e.preventDefault();search.focus();}
  if(e.key==="Escape"&&document.activeElement===search){search.value="";state.q="";apply();search.blur();}
});

/* reveal + cards */
var io=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){en.target.classList.add("in");io.unobserve(en.target);}});},{threshold:.12});
document.querySelectorAll(".reveal").forEach(function(el){io.observe(el);});
var io2=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){en.target.classList.add("in");io2.unobserve(en.target);}});},{threshold:.08});
grid.querySelectorAll(".card").forEach(function(c,i){c.style.transitionDelay=(i%2*0.08)+"s";io2.observe(c);});

/* counters */
var cio=new IntersectionObserver(function(es){es.forEach(function(en){
  if(!en.isIntersecting)return;cio.unobserve(en.target);
  var el=en.target,target=parseInt(el.getAttribute("data-count"),10),t0=null;
  function step(ts){if(!t0)t0=ts;var p=Math.min((ts-t0)/1100,1);el.textContent=Math.round(target*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(step);}
  requestAnimationFrame(step);
});},{threshold:.5});
document.querySelectorAll("[data-count]").forEach(function(el){cio.observe(el);});

/* terminal typing */
var TERM=[
 {p:"$ ",cmd:"php -v",cls:"cmd"},
 {txt:"PHP 8.6.0 (cli) (built: Nov 2026)",cls:"dim"},
 {txt:"Copyright (c) The PHP Group",cls:"dim"},
 {txt:"Zend Engine v4.6.0 with OPcache",cls:"dim"},
 {p:"$ ",cmd:"php -m | grep -E 'mysqli|mbstring|intl'",cls:"cmd"},
 {txt:"intl",cls:"acc"},{txt:"mbstring",cls:"acc"},{txt:"mysqli",cls:"acc"},
 {p:"$ ",cmd:"deploy --target sprinthost",cls:"cmd"},
 {txt:"✔ FTP upload complete → kreactor.xsph.ru",cls:"ok"}
];
var term=document.getElementById("term"),li=0;
function typeLine(){
  if(li>=TERM.length){var c=document.createElement("span");c.className="cursor";term.appendChild(c);return;}
  var item=TERM[li++],div=document.createElement("div");div.className="ln";term.appendChild(div);
  var full=(item.p||"")+(item.cmd||item.txt||"");
  if(item.p){var ps=document.createElement("span");ps.className="p";ps.textContent=item.p;div.appendChild(ps);}
  var span=document.createElement("span");span.className=item.cls||"";div.appendChild(span);
  var body=item.cmd||item.txt||"",ci=0;
  (function ch(){span.textContent=body.slice(0,ci++);if(ci<=body.length){setTimeout(ch,item.cmd?34:10);}else{setTimeout(typeLine,item.cmd?260:90);}})();
}
setTimeout(typeLine,500);

/* scroll: progress, nav spy, toTop */
var header=document.getElementById("header"),progress=document.getElementById("progress"),toTop=document.getElementById("toTop");
var secs=["top","labs","env","repo"].map(function(id){return document.getElementById(id);});
var navA=document.querySelectorAll("nav.links a");
function onScroll(){
  var h=document.documentElement,max=h.scrollHeight-h.clientHeight;
  progress.style.width=(max>0?(h.scrollTop/max*100):0)+"%";
  toTop.classList.toggle("show",h.scrollTop>600);
  var cur="top",y=h.scrollTop+120;
  secs.forEach(function(s){if(s&&s.offsetTop<=y)cur=s.id;});
  navA.forEach(function(a){a.classList.toggle("active",a.getAttribute("data-sec")===cur);});
}
window.addEventListener("scroll",onScroll,{passive:true});onScroll();
toTop.addEventListener("click",function(){window.scrollTo({top:0,behavior:"smooth"});});

/* mobile menu */
var burger=document.getElementById("burger");
burger.addEventListener("click",function(){header.classList.toggle("open");});
document.getElementById("navLinks").addEventListener("click",function(e){if(e.target.tagName==="A")header.classList.remove("open");});

apply();
})();
</script>
</body>
</html>
