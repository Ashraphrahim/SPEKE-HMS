<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SPEKE Hotel Management</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
 --navy:#10243e;--navy-deep:#0b1b30;--blue:#1769aa;--blue-soft:#eaf3fc;
 --bg:#f4f7fb;--ink:#1c2b3a;--muted:#718096;--line:#e5ebf2;--white:#fff;
 --shadow:0 8px 24px rgba(16,36,62,.06);
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);font:14px 'DM Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;color:var(--ink);line-height:1.5}
.top{min-height:76px;background:linear-gradient(110deg,var(--navy-deep),var(--navy));color:#fff;padding:14px 30px;display:flex;justify-content:space-between;align-items:center;gap:18px;box-shadow:0 3px 14px rgba(9,25,44,.16)}
.brand-wrap{display:flex;align-items:center;gap:13px;min-width:0}
.brand-mark{width:42px;height:42px;flex:0 0 42px;border-radius:12px;background:linear-gradient(145deg,#fff,#dce9f7);color:var(--navy);display:grid;place-items:center;font:800 22px 'Manrope',sans-serif;box-shadow:inset 0 1px 0 #fff8}
.brand-copy{display:flex;flex-direction:column;min-width:0}
.brand{font:800 18px 'Manrope',sans-serif;letter-spacing:1.7px;line-height:1.2}
.brand-sub{font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#c4d4e6;margin-top:4px}
.header-right{display:flex;align-items:center;gap:14px}
.header-user{display:flex;align-items:center;gap:9px;color:#e8eff7;font-size:12px;font-weight:600;letter-spacing:.2px}
.user-avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:#ffffff20;border:1px solid #ffffff35;font-weight:700}
.top button{background:#ffffff14;border:1px solid #ffffff40;color:#fff;border-radius:8px;padding:9px 14px;font:600 12px 'DM Sans',sans-serif;transition:.2s}
.top button:hover{background:#ffffff26}
.wrap{display:flex;min-height:calc(100vh - 76px);max-width:1680px;margin:0 auto}
aside{width:238px;flex:0 0 238px;background:var(--white);padding:25px 14px;border-right:1px solid var(--line)}
.nav-label{padding:0 12px 10px;color:#98a5b5;font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase}
aside a{display:flex;align-items:center;gap:11px;padding:11px 13px;color:#526277;text-decoration:none;border-radius:9px;margin:3px 0;font-size:13px;font-weight:600;transition:background .18s,color .18s}
aside a:before{content:'';width:6px;height:6px;border-radius:50%;background:#a9b7c8;flex:0 0 6px}
aside a:hover,aside a.active{background:var(--blue-soft);color:#07599c}
aside a:hover:before,aside a.active:before{background:var(--blue)}
main{padding:30px;width:100%;max-width:1440px;margin:0 auto;min-width:0}
h1,h2,h3{font-family:'Manrope','DM Sans',sans-serif;color:var(--navy);letter-spacing:-.35px}
h1{font-size:27px;font-weight:800;line-height:1.25;margin:0 0 7px}
h2{font-size:17px;font-weight:700;margin:0 0 16px}
p{margin-top:0}
.muted{color:var(--muted)}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:16px;margin-top:22px}
.card{background:var(--white);border:1px solid #edf1f6;border-radius:14px;padding:20px;box-shadow:var(--shadow);margin-bottom:18px}
.num{font:800 30px 'Manrope',sans-serif;color:var(--blue);margin-top:9px;letter-spacing:-.8px}
input,select{width:100%;padding:11px 12px;border:1px solid #d8e0e9;border-radius:8px;margin:6px 0 14px;background:#fff;color:var(--ink);font:14px 'DM Sans',sans-serif}
input:focus,select:focus{outline:3px solid #1769aa1a;border-color:var(--blue)}
label{font-size:12px;font-weight:600;color:#526277}
button,.btn{background:var(--blue);color:white;border:0;border-radius:8px;padding:10px 16px;cursor:pointer;text-decoration:none;font:600 13px 'DM Sans',sans-serif}
button:hover,.btn:hover{filter:brightness(.94)}
table{width:100%;border-collapse:collapse;background:white}
th,td{text-align:left;padding:13px 14px;border-bottom:1px solid #edf1f5;font-size:13px}
th{background:#f7f9fc;color:#526277;font-size:11px;text-transform:uppercase;letter-spacing:.7px;font-weight:700}
tbody tr:hover{background:#fbfdff}
.formgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.alert{padding:13px 15px;background:#e7f7ed;border:1px solid #c9ecd5;color:#21643a;border-radius:9px;margin-bottom:16px}
.error{background:#fdecec;border-color:#f6cccc;color:#9b2929}
@media(max-width:760px){
 .top{min-height:68px;padding:12px 16px}
 .brand-mark{width:38px;height:38px;flex-basis:38px}
 .brand{font-size:16px}.brand-sub{font-size:9px;letter-spacing:1.5px}
 .header-user{display:none}
 .wrap{display:block;min-height:calc(100vh - 68px)}
 aside{width:100%;display:flex;gap:5px;overflow-x:auto;padding:10px 12px;border-right:0;border-bottom:1px solid var(--line);white-space:nowrap}
 .nav-label{display:none}
 aside a{flex:0 0 auto;padding:9px 12px;margin:0;font-size:12px}
 main{padding:20px 15px}
 h1{font-size:23px}
 .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}
 .card{padding:16px;border-radius:12px}
 .num{font-size:26px}
 table{min-width:620px}
}
</style>
</head>
<body>
<header class="top">
 <div class="brand-wrap">
  <div class="brand-mark">S</div>
  <div class="brand-copy"><div class="brand">SPEKE</div><div class="brand-sub">Hotel Management</div></div>
 </div>
 @if(session('user_id'))
 <div class="header-right">
  <div class="header-user"><span class="user-avatar">A</span><span>Administrator</span></div>
  <form method="post" action="/logout">@csrf <button>Sign out</button></form>
 </div>
 @endif
</header>
@if(session('user_id'))
<div class="wrap">
 <aside>
  <div class="nav-label">Workspace</div>
  <a href="/">Dashboard</a><a href="/rooms">Rooms</a><a href="/guests">Guests</a><a href="/reservations">Reservations</a><a href="/payments">Payments</a><a href="/staff">Staff</a><a href="/restaurant">Restaurant</a><a href="/inventory">Inventory</a><a href="/settings/password">Admin Settings</a>
 </aside>
 <main>@yield('content')</main>
</div>
@else
<main>@yield('content')</main>
@endif
</body>
</html>
