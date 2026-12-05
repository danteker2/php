<!DOCTYPE html>
<!--
  Индекс лабораторных работ · простой список каталогов (в стиле Apache autoindex).
  Сохраните как index.php в корне public_html (или index.html — PHP-кода внутри нет).
  Ссылки ведут на каталоги lab1/ … lab8/.
-->
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Индекс · Лабораторные работы по PHP</title>
<style>
:root{
  --page:#ffffff; --surface:#ffffff; --hover:#f4f6f9; --head:#fafbfc;
  --border:#e4e7ec; --border2:#d4d9e0;
  --text:#1f2430; --muted:#69707d; --faint:#9aa1ad;
  --link:#1d4ed8; --link-hover:#1e40af;
  --folder:#f0b429; --folder-edge:#d99a1c;
  --accent:#2563eb;
  --mono:ui-monospace,SFMono-Regular,Menlo,Consolas,"Liberation Mono",monospace;
  --sans:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:var(--sans);background:var(--page);color:var(--text);line-height:1.55;font-size:15px;-webkit-font-smoothing:antialiased}
::selection{background:#dbe6ff;color:#12235c}
::-webkit-scrollbar{width:12px;height:12px}
::-webkit-scrollbar-track{background:#f1f3f6}
::-webkit-scrollbar-thumb{background:#c7ccd4;border-radius:8px;border:3px solid #f1f3f6}
::-webkit-scrollbar-thumb:hover{background:#a9b0bb}
*{scrollbar-width:thin;scrollbar-color:#c7ccd4 #f1f3f6}
a{color:var(--link);text-decoration:none}
a:hover{color:var(--link-hover);text-decoration:underline}
button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit}

.wrap{max-width:920px;margin:0 auto;padding:34px clamp(16px,4vw,32px) 56px}

/* шапка */
.top{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:20px}
.top .path{font-family:var(--mono);font-size:13px;color:var(--faint);letter-spacing:.3px}
.top h1{font-size:20px;font-weight:700;letter-spacing:-.2px;margin-top:2px}
.top h1 span{color:var(--muted);font-weight:500}
.search{display:flex;align-items:center;gap:8px;border:1px solid var(--border2);border-radius:9px;padding:8px 12px;background:var(--surface);min-width:230px;transition:border-color .15s,box-shadow .15s}
.search:focus-within{border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.search svg{flex:none;color:var(--faint)}
.search input{border:none;outline:none;background:none;font-size:14px;color:var(--text);width:100%;font-family:var(--sans)}
.search input::placeholder{color:var(--faint)}

/* таблица-листинг */
.listing{width:100%;border-collapse:collapse;border-top:1px solid var(--border2)}
.listing thead th{
  text-align:left;font-size:12.5px;font-weight:700;color:var(--muted);
  text-transform:uppercase;letter-spacing:.5px;padding:11px 12px;
  border-bottom:2px solid var(--border2);background:var(--head);white-space:nowrap;user-select:none}
.listing thead th.sortable{cursor:pointer;transition:color .15s}
.listing thead th.sortable:hover{color:var(--accent)}
.listing thead th .arrow{display:inline-block;width:12px;color:var(--accent);font-size:11px}
.listing thead th.col-size{text-align:right}
.listing tbody td{padding:11px 12px;border-bottom:1px solid var(--border);vertical-align:middle}
.listing tbody tr{transition:background .12s;animation:rowin .3s ease both}
.listing tbody tr:hover{background:var(--hover)}
@keyframes rowin{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
.name{display:flex;align-items:center;gap:11px;font-weight:600}
.name .fic{flex:none;width:22px;height:22px}
.name a{font-size:15px}
.date{font-family:var(--mono);font-size:13px;color:var(--muted);white-space:nowrap}
.size{font-family:var(--mono);font-size:13px;color:var(--faint);text-align:right}
.desc{color:var(--muted);font-size:14px}
.empty-row td{padding:34px 12px;text-align:center;color:var(--muted)}

/* подвал */.foot{margin-top:18px;border-top:1px solid var(--border2);padding-top:14px;
  display:flex;flex-wrap:wrap;gap:10px;justify-content:space-between;align-items:center;
  font-style:italic;color:var(--faint);font-size:13px}
.foot .cnt{font-style:normal;font-family:var(--mono);font-size:12.5px;color:var(--muted)}

@media (max-width:720px){
  .listing .col-desc,.listing td.desc{display:none}
  .top{align-items:stretch}
  .search{min-width:0;width:100%}
}
@media (max-width:460px){
  .listing .col-size,.listing td.size{display:none}
  .date{font-size:12px}
}
@media (prefers-reduced-motion:reduce){
  *{animation:none!important;transition:none!important;scroll-behavior:auto!important}
}
</style>
</head>
<body>
<div class="wrap">

  <div class="top">
    <div>
      <div class="path">/ public_html</div>
      <h1>Лабораторные работы <span>· PHP</span></h1>
    </div>
    <label class="search">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
      <input id="q" type="text" placeholder="Поиск каталога…" autocomplete="off" aria-label="Поиск каталога">
    </label>
  </div>

  <table class="listing">
    <thead>
      <tr>
        <th class="sortable" data-key="name">Имя <span class="arrow" data-arrow="name">▲</span></th>
        <th class="sortable" data-key="date">Дата изменения <span class="arrow" data-arrow="date"></span></th>
        <th class="col-size">Размер</th>
        <th class="sortable col-desc" data-key="desc">Описание <span class="arrow" data-arrow="desc"></span></th>
      </tr>
    </thead>
    <tbody id="rows"></tbody>
  </table>

  <div class="foot">
    <span>Apache/2.4.6 · PHP 8.6 · хостинг СПРИНТХОСТ</span>
    <span class="cnt" id="cnt">8 каталогов</span>
  </div>

</div>

<script>
(function(){
"use strict";
var FOLDER='<svg class="fic" viewBox="0 0 24 24" fill="none"><path d="M3 6.5A1.5 1.5 0 0 1 4.5 5h4.2c.5 0 .97.24 1.25.65L11.3 7.5h8.2A1.5 1.5 0 0 1 21 9v8.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11Z" fill="#f0b429" stroke="#d99a1c" stroke-width="1"/><path d="M3 9h18" stroke="#d99a1c" stroke-width="1" opacity=".55"/></svg>';
var DATA=[
 {name:"lab1/",date:"2026-11-25 21:19",desc:"Знакомство с PHP"},
 {name:"lab2/",date:"2026-11-25 21:19",desc:"Циклы и пользовательские функции"},
 {name:"lab3/",date:"2026-11-25 21:19",desc:"Встроенные функции"},
 {name:"lab4/",date:"2026-11-11 14:39",desc:"Обработка форм"},
 {name:"lab5/",date:"2026-11-25 21:19",desc:"Работа с файлами. Загрузка файлов на сервер"},
 {name:"lab6/",date:"2026-11-25 21:19",desc:"Работа с протоколом HTTP: cookie, сессии"},
 {name:"lab7/",date:"2026-11-26 11:37",desc:"Объектно-ориентированное программирование"},
 {name:"lab8/",date:"2026-11-26 12:05",desc:"Использование сервера баз данных MySQL"}
];
var rows=document.getElementById("rows"),cnt=document.getElementById("cnt"),q=document.getElementById("q");
var sortKey="name",sortAsc=true,query="";

function esc(s){return s.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");}
function stamp(d){return d.replace(/[-: ]/g,"");}

function render(){
  var list=DATA.filter(function(d){
    return !query||(d.name+" "+d.desc).toLowerCase().indexOf(query)>-1;
  });
  list.sort(function(a,b){
    var av,bv;
    if(sortKey==="date"){av=stamp(a.date);bv=stamp(b.date);}
    else{av=a[sortKey].toLowerCase();bv=b[sortKey].toLowerCase();}
    if(av<bv)return sortAsc?-1:1;
    if(av>bv)return sortAsc?1:-1;
    return 0;
  });
  if(!list.length){
    rows.innerHTML='<tr class="empty-row"><td colspan="4">Ничего не найдено</td></tr>';
  }else{
    rows.innerHTML=list.map(function(d,i){
      return '<tr style="animation-delay:'+(i*0.03)+'s">'+
        '<td><span class="name">'+FOLDER+'<a href="'+esc(d.name)+'">'+esc(d.name)+'</a></span></td>'+
        '<td class="date">'+esc(d.date)+'</td>'+
        '<td class="size">-</td>'+
        '<td class="desc">'+esc(d.desc)+'</td></tr>';
    }).join("");
  }
  cnt.textContent=list.length+" "+plural(list.length);
  document.querySelectorAll("[data-arrow]").forEach(function(a){
    a.textContent=a.getAttribute("data-arrow")===sortKey?(sortAsc?"▲":"▼"):"";
  });
}
function plural(n){
  var m10=n%10,m100=n%100;
  if(m10===1&&m100!==11)return "каталог";
  if(m10>=2&&m10<=4&&(m100<12||m100>14))return "каталога";
  return "каталогов";
}
document.querySelectorAll("th.sortable").forEach(function(th){
  th.addEventListener("click",function(){
    var k=th.getAttribute("data-key");
    if(sortKey===k){sortAsc=!sortAsc;}else{sortKey=k;sortAsc=true;}
    render();
  });
});
q.addEventListener("input",function(){query=this.value.trim().toLowerCase();render();});
render();
})();
</script>
</body>
</html>
