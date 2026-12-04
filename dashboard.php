<?php
session_start();
// لو المستخدم مش مسجل دخول، يروح لصفحة اللوجين فوراً
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>0xLEARN — Cybersecurity Operations Hub</title>
<meta name="description" content="0xLEARN: cybersecurity fundamentals, AI security track, secure software engineering track, interactive security lab and phishing training.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#0a0e14;
    --bg-panel:#10161f;
    --bg-panel-alt:#141b26;
    --border:#1e2733;
    --border-bright:#2a3644;
    --text:#c7d1db;
    --text-dim:#6b7787;
    --text-bright:#eef2f6;
    --accent:#ff8c42;
    --accent-dim:#8a5228;
    --accent-2:#3ddc97;
    --accent-3:#5aa9ff;
    --danger:#ff5470;
    --glow: rgba(255,140,66,.35);
    --mono: 'JetBrains Mono', monospace;
    --sans: 'Inter', sans-serif;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  html{scroll-behavior:smooth;}
  body{background:var(--bg);color:var(--text);font-family:var(--sans);line-height:1.6;overflow-x:hidden;}
  body::before{
    content:"";position:fixed;inset:0;
    background-image:linear-gradient(rgba(255,140,66,0.02) 1px, transparent 1px),linear-gradient(90deg, rgba(255,140,66,0.02) 1px, transparent 1px);
    background-size:40px 40px;pointer-events:none;z-index:0;
  }
  a{color:inherit;text-decoration:none;}
  ::selection{background:var(--accent);color:#0a0e14;}
  a:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible, select:focus-visible{outline:2px solid var(--accent);outline-offset:2px;}
  .wrap{max-width:1180px;margin:0 auto;padding:0 28px;position:relative;z-index:1;}

  /* progress bar on top */
  #scrollBar{position:fixed;top:0;left:0;height:2px;width:0;background:linear-gradient(90deg,var(--accent),var(--accent-2));z-index:100;}

  /* NAV */
  nav{position:sticky;top:0;z-index:50;background:rgba(10,14,20,0.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--border);}
  .navbar{max-width:1180px;margin:0 auto;padding:16px 28px;display:flex;align-items:center;justify-content:space-between;}
  .logo{font-family:var(--mono);font-weight:800;font-size:18px;color:var(--text-bright);letter-spacing:.5px;display:flex;align-items:center;gap:8px;}
  .logo .dot{width:8px;height:8px;background:var(--accent-2);border-radius:50%;box-shadow:0 0 8px var(--accent-2);animation:pulse 2s infinite;}
  @keyframes pulse{0%,100%{opacity:1;}50%{opacity:.35;}}
  .navlinks{display:flex;gap:26px;font-family:var(--mono);font-size:13px;}
  .navlinks a{color:var(--text-dim);transition:color .2s;}
  .navlinks a:hover,.navlinks a.active{color:var(--accent);}
  .navlinks span.idx{color:var(--accent-dim);margin-right:4px;}

  /* HERO */
  header.hero{padding:90px 0 50px;position:relative;}
  .terminal-boot{font-family:var(--mono);font-size:13px;color:var(--accent-2);max-width:640px;margin-bottom:36px;min-height:90px;}
  .terminal-boot .line{opacity:0;animation:reveal .4s forwards;}
  .terminal-boot .line:nth-child(1){animation-delay:.1s;}
  .terminal-boot .line:nth-child(2){animation-delay:.6s;}
  .terminal-boot .line:nth-child(3){animation-delay:1.1s;}
  .terminal-boot .ok{color:var(--text-dim);}
  @keyframes reveal{to{opacity:1;}}
  .cursor-blink{display:inline-block;width:8px;height:14px;background:var(--accent-2);animation:blink 1s step-end infinite;vertical-align:middle;margin-left:2px;}
  @keyframes blink{50%{opacity:0;}}
  .hero h1{font-family:var(--mono);font-weight:800;font-size:clamp(32px,5.5vw,58px);color:var(--text-bright);line-height:1.08;letter-spacing:-1px;max-width:900px;opacity:0;animation:fadeUp .6s ease forwards;animation-delay:1.4s;}
  .hero h1 .hl{color:var(--accent);}
  .hero p.sub{margin-top:22px;font-size:17px;color:var(--text-dim);max-width:620px;opacity:0;animation:fadeUp .6s ease forwards;animation-delay:1.6s;}
  @keyframes fadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
  .hero-ctas{display:flex;gap:14px;margin-top:34px;flex-wrap:wrap;opacity:0;animation:fadeUp .6s ease forwards;animation-delay:1.8s;}
  .btn{font-family:var(--mono);font-size:13px;font-weight:700;padding:13px 22px;border-radius:3px;border:1px solid var(--border-bright);cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:8px;background:transparent;color:var(--text);}
  .btn-primary{background:var(--accent);color:#1a0f04;border-color:var(--accent);}
  .btn-primary:hover{box-shadow:0 0 24px var(--glow);transform:translateY(-1px);}
  .btn-ghost:hover{border-color:var(--accent);color:var(--accent);}

  .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1px;background:var(--border);border:1px solid var(--border);margin-top:54px;opacity:0;animation:fadeUp .6s ease forwards;animation-delay:2s;}
  .stat{background:var(--bg-panel);padding:18px 20px;}
  .stat b{display:block;font-family:var(--mono);font-size:26px;color:var(--accent);}
  .stat span{font-family:var(--mono);font-size:11px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;}

  .ticker-wrap{margin-top:44px;border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:12px 0;overflow:hidden;position:relative;background:var(--bg-panel);}
  .ticker-label{position:absolute;left:0;top:0;bottom:0;z-index:2;background:var(--bg-panel);padding:12px 16px 12px 28px;font-family:var(--mono);font-size:11px;color:var(--danger);font-weight:700;display:flex;align-items:center;gap:8px;letter-spacing:1px;box-shadow:16px 0 16px -6px var(--bg-panel);}
  .ticker-label .rec{width:6px;height:6px;border-radius:50%;background:var(--danger);animation:pulse 1.5s infinite;}
  .ticker-track{display:flex;gap:60px;white-space:nowrap;padding-left:260px;animation:scroll 46s linear infinite;font-family:var(--mono);font-size:12.5px;color:var(--text-dim);}
  .ticker-track span b{color:var(--text);}
  @keyframes scroll{from{transform:translateX(0);}to{transform:translateX(-50%);}}

  section{padding:80px 0;}
  .eyebrow{font-family:var(--mono);font-size:12px;color:var(--accent);letter-spacing:2px;text-transform:uppercase;margin-bottom:10px;display:flex;align-items:center;gap:10px;}
  .eyebrow::before{content:"//";color:var(--text-dim);}
  h2.section-title{font-family:var(--mono);font-size:clamp(24px,3.4vw,34px);color:var(--text-bright);font-weight:800;letter-spacing:-.5px;margin-bottom:14px;}
  .section-desc{color:var(--text-dim);max-width:640px;font-size:15px;margin-bottom:40px;}

  /* LEARN GRID */
  .learn-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1px;background:var(--border);border:1px solid var(--border);}
  .card{background:var(--bg-panel);padding:26px;transition:background .25s;position:relative;}
  .card:hover{background:var(--bg-panel-alt);}
  .card-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;}
  .card svg{width:26px;height:26px;stroke:var(--accent);}
  .tag{font-family:var(--mono);font-size:10px;padding:3px 8px;border-radius:2px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;}
  .tag-beginner{background:rgba(61,220,151,.12);color:var(--accent-2);}
  .tag-intermediate{background:rgba(255,140,66,.12);color:var(--accent);}
  .tag-advanced{background:rgba(255,84,112,.12);color:var(--danger);}
  .card h3{font-family:var(--mono);font-size:16px;color:var(--text-bright);margin-bottom:8px;}
  .card p{font-size:13.5px;color:var(--text-dim);margin-bottom:16px;}
  .card .res{font-family:var(--mono);font-size:11.5px;color:var(--text-dim);border-top:1px dashed var(--border-bright);padding-top:12px;display:flex;justify-content:space-between;align-items:center;gap:8px;}
  .card .res a{color:var(--accent-2);font-weight:700;}
  .card .res a:hover{text-decoration:underline;}

  /* TRACKS */
  .track-tabs{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:26px;}
  .tab{font-family:var(--mono);font-size:13px;font-weight:700;padding:12px 20px;border:1px solid var(--border-bright);border-radius:4px;background:var(--bg-panel);color:var(--text-dim);cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:8px;}
  .tab:hover{color:var(--text-bright);border-color:var(--accent-dim);}
  .tab.on{background:var(--accent);color:#1a0f04;border-color:var(--accent);}
  .track-head{display:grid;grid-template-columns:1.4fr 1fr;gap:24px;margin-bottom:26px;align-items:stretch;}
  .track-intro{background:var(--bg-panel);border:1px solid var(--border);border-radius:6px;padding:24px;}
  .track-intro h3{font-family:var(--mono);font-size:20px;color:var(--text-bright);margin-bottom:8px;}
  .track-intro p{color:var(--text-dim);font-size:14.5px;}
  .track-intro .pills{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;}
  .pill{font-family:var(--mono);font-size:11px;padding:4px 10px;border:1px solid var(--border-bright);border-radius:20px;color:var(--text-dim);}
  .prog-box{background:var(--bg-panel);border:1px solid var(--border);border-radius:6px;padding:24px;display:flex;flex-direction:column;justify-content:center;gap:12px;}
  .prog-box .big{font-family:var(--mono);font-size:38px;font-weight:800;color:var(--accent-2);line-height:1;}
  .prog-box .lbl{font-family:var(--mono);font-size:11px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;}
  .bar{height:8px;background:var(--bg);border:1px solid var(--border-bright);border-radius:4px;overflow:hidden;}
  .bar i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--accent),var(--accent-2));transition:width .4s;}
  .prog-box button{align-self:flex-start;font-family:var(--mono);font-size:11px;background:none;border:none;color:var(--text-dim);cursor:pointer;text-decoration:underline;}
  .prog-box button:hover{color:var(--danger);}

  .steps{display:flex;flex-direction:column;gap:12px;position:relative;}
  .step{background:var(--bg-panel);border:1px solid var(--border);border-radius:6px;padding:20px 22px;display:grid;grid-template-columns:auto 1fr;gap:16px;transition:border-color .2s;}
  .step:hover{border-color:var(--accent-dim);}
  .step.done{border-color:rgba(61,220,151,.4);}
  .step.done h4{text-decoration:line-through;text-decoration-color:var(--accent-2);color:var(--text-dim);}
  .check{width:22px;height:22px;margin-top:2px;accent-color:var(--accent-2);cursor:pointer;}
  .step .num{font-family:var(--mono);font-size:11px;color:var(--accent);letter-spacing:1px;}
  .step h4{font-family:var(--mono);font-size:16px;color:var(--text-bright);margin:2px 0 6px;}
  .step p{font-size:13.5px;color:var(--text-dim);margin-bottom:12px;}
  .links{display:flex;flex-wrap:wrap;gap:8px;}
  .links a{font-family:var(--mono);font-size:11.5px;color:var(--accent-2);border:1px solid var(--border-bright);border-radius:3px;padding:5px 10px;transition:all .2s;}
  .links a:hover{border-color:var(--accent-2);background:rgba(61,220,151,.08);}
  .links a.free::after{content:" · free";color:var(--text-dim);}

  /* AI x SEC BRIDGE */
  .bridge{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin-top:36px;}
  .bridge .b{background:var(--bg-panel);border:1px solid var(--border);border-left:3px solid var(--accent-3);border-radius:4px;padding:18px 20px;}
  .bridge .b h5{font-family:var(--mono);font-size:13.5px;color:var(--text-bright);margin-bottom:6px;}
  .bridge .b p{font-size:13px;color:var(--text-dim);}
  .bridge .b:nth-child(2){border-left-color:var(--accent);}
  .bridge .b:nth-child(3){border-left-color:var(--accent-2);}

  /* LAB */
  .lab-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px;}
  .tool{background:var(--bg-panel);border:1px solid var(--border);border-radius:8px;overflow:hidden;}
  .tool-head{padding:12px 18px;background:var(--bg-panel-alt);border-bottom:1px solid var(--border);font-family:var(--mono);font-size:12.5px;color:var(--text-dim);display:flex;justify-content:space-between;}
  .tool-head b{color:var(--accent);}
  .tool-body{padding:18px;display:flex;flex-direction:column;gap:12px;}
  .tool label{font-family:var(--mono);font-size:11px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;}
  .tool input[type=text],.tool input[type=password],.tool textarea,.tool select{width:100%;background:var(--bg);border:1px solid var(--border-bright);color:var(--text-bright);font-family:var(--mono);font-size:13.5px;padding:11px 12px;border-radius:4px;}
  .tool textarea{resize:vertical;min-height:70px;}
  .tool input[type=range]{width:100%;accent-color:var(--accent);}
  .out{font-family:var(--mono);font-size:12.5px;background:var(--bg);border:1px dashed var(--border-bright);border-radius:4px;padding:11px 12px;word-break:break-all;color:var(--accent-2);min-height:42px;}
  .meter{display:grid;grid-template-columns:repeat(4,1fr);gap:5px;}
  .meter i{height:6px;border-radius:3px;background:var(--border-bright);transition:background .25s;}
  .checks{font-family:var(--mono);font-size:12px;color:var(--text-dim);display:grid;gap:3px;}
  .checks .ok{color:var(--accent-2);} .checks .no{color:var(--text-dim);}
  .note{font-size:12px;color:var(--text-dim);}

  /* QUIZ */
  .quiz{background:var(--bg-panel);border:1px solid var(--border-bright);border-radius:8px;overflow:hidden;}
  .mail{margin:20px;border:1px solid var(--border-bright);border-radius:6px;background:var(--bg);font-size:14px;}
  .mail-h{padding:12px 16px;border-bottom:1px solid var(--border);font-family:var(--mono);font-size:12px;color:var(--text-dim);line-height:1.8;}
  .mail-h b{color:var(--text);}
  .mail-b{padding:16px;white-space:pre-line;}
  .mail-b .fake-link{color:var(--accent-3);text-decoration:underline;cursor:help;}
  .quiz-actions{display:flex;gap:12px;padding:0 20px 20px;flex-wrap:wrap;}
  .quiz-actions .btn{flex:1;justify-content:center;min-width:140px;}
  .btn-safe:hover{border-color:var(--accent-2);color:var(--accent-2);}
  .btn-phish:hover{border-color:var(--danger);color:var(--danger);}
  .quiz-fb{margin:0 20px 20px;padding:14px 16px;border-radius:4px;font-size:13.5px;display:none;}
  .quiz-fb.good{display:block;background:rgba(61,220,151,.08);border:1px solid rgba(61,220,151,.4);}
  .quiz-fb.bad{display:block;background:rgba(255,84,112,.08);border:1px solid rgba(255,84,112,.4);}
  .quiz-top{display:flex;justify-content:space-between;padding:12px 18px;background:var(--bg-panel-alt);border-bottom:1px solid var(--border);font-family:var(--mono);font-size:12px;color:var(--text-dim);}

  /* CHANNELS */
  .channel-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;}
  .channel{background:var(--bg-panel);border:1px solid var(--border);border-radius:6px;padding:22px;display:flex;gap:16px;align-items:flex-start;transition:border-color .2s, transform .2s;}
  .channel:hover{border-color:var(--accent-dim);transform:translateY(-2px);}
  .channel .avatar{width:44px;height:44px;border-radius:6px;flex-shrink:0;background:linear-gradient(135deg,var(--accent),var(--accent-dim));display:flex;align-items:center;justify-content:center;font-family:var(--mono);font-weight:800;color:#1a0f04;font-size:15px;}
  .channel h4{font-family:var(--mono);font-size:14.5px;color:var(--text-bright);margin-bottom:4px;}
  .channel p{font-size:13px;color:var(--text-dim);margin-bottom:10px;}
  .channel .go{font-family:var(--mono);font-size:11.5px;color:var(--accent-2);font-weight:700;}
  .channel .go:hover{text-decoration:underline;}
  .channel-focus{font-family:var(--mono);font-size:10px;color:var(--text-dim);text-transform:uppercase;}
  .channel-filter{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px;}

  /* AI TOOL */
  .ai-panel{background:var(--bg-panel);border:1px solid var(--border-bright);border-radius:8px;overflow:hidden;box-shadow:0 0 60px -20px rgba(255,140,66,.15);}
  .ai-titlebar{background:var(--bg-panel-alt);padding:12px 18px;display:flex;align-items:center;gap:8px;border-bottom:1px solid var(--border);}
  .ai-titlebar .dots{display:flex;gap:6px;}
  .ai-titlebar .dots span{width:10px;height:10px;border-radius:50%;}
  .ai-titlebar .dots span:nth-child(1){background:#ff5f56;} .ai-titlebar .dots span:nth-child(2){background:#ffbd2e;} .ai-titlebar .dots span:nth-child(3){background:#27c93f;}
  .ai-titlebar span.name{font-family:var(--mono);font-size:12px;color:var(--text-dim);margin-left:10px;}
  .ai-body{padding:20px;height:420px;overflow-y:auto;display:flex;flex-direction:column;gap:14px;}
  .ai-body::-webkit-scrollbar{width:8px;} .ai-body::-webkit-scrollbar-thumb{background:var(--border-bright);border-radius:4px;}
  .msg{font-family:var(--mono);font-size:13.5px;max-width:85%;padding:12px 14px;border-radius:4px;line-height:1.6;white-space:pre-wrap;}
  .msg-user{align-self:flex-end;background:var(--accent-dim);color:#fff5ea;border:1px solid var(--accent);}
  .msg-ai{align-self:flex-start;background:var(--bg-panel-alt);border:1px solid var(--border);color:var(--text);}
  .msg-ai .prompt-tag{color:var(--accent-2);font-weight:700;margin-right:6px;}
  .msg-user .prompt-tag{color:#fff;font-weight:700;margin-right:6px;}
  .ai-input-row{display:flex;gap:10px;padding:16px;border-top:1px solid var(--border);background:var(--bg-panel-alt);}
  .ai-input-row input{flex:1;background:var(--bg);border:1px solid var(--border-bright);color:var(--text-bright);font-family:var(--mono);font-size:13.5px;padding:12px 14px;border-radius:4px;}
  .ai-input-row input::placeholder{color:var(--text-dim);}
  .ai-input-row button{background:var(--accent);color:#1a0f04;border:none;font-family:var(--mono);font-weight:700;font-size:13px;padding:0 20px;border-radius:4px;cursor:pointer;}
  .ai-input-row button:disabled{opacity:.5;cursor:not-allowed;}
  .ai-suggest{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px;}
  .chip{font-family:var(--mono);font-size:11.5px;color:var(--text-dim);border:1px solid var(--border-bright);padding:7px 12px;border-radius:20px;cursor:pointer;transition:all .2s;background:none;}
  .chip:hover,.chip.on{border-color:var(--accent);color:var(--accent);}
  .typing{display:flex;gap:4px;align-self:flex-start;padding:12px 14px;}
  .typing span{width:6px;height:6px;background:var(--accent-2);border-radius:50%;animation:bounce 1.2s infinite;}
  .typing span:nth-child(2){animation-delay:.15s;} .typing span:nth-child(3){animation-delay:.3s;}
  @keyframes bounce{0%,60%,100%{transform:translateY(0);opacity:.4;}30%{transform:translateY(-5px);opacity:1;}}

  footer{border-top:1px solid var(--border);padding:40px 0;margin-top:40px;}
  .footer-row{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;}
  footer .fmono{font-family:var(--mono);font-size:12px;color:var(--text-dim);}
  .ethics{margin-top:22px;font-family:var(--mono);font-size:11.5px;color:var(--text-dim);border:1px dashed var(--border-bright);padding:12px 16px;border-radius:4px;}
  .ethics b{color:var(--accent);}

  @media (max-width:860px){.track-head{grid-template-columns:1fr;}}
  @media (max-width:720px){.navlinks{display:none;}.ai-body{height:360px;}.step{grid-template-columns:1fr;}}
  @media (prefers-reduced-motion: reduce){*{animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;}html{scroll-behavior:auto;}}
</style>
</head>
<body>
<div id="scrollBar"></div>

<nav>
  <div class="navbar">
    <div class="logo"><span class="dot"></span>0xLEARN</div>
    <div class="navlinks" id="navlinks">
      <a href="#learn"><span class="idx">01</span>learn</a>
      <a href="#tracks"><span class="idx">02</span>tracks</a>
      <a href="#lab"><span class="idx">03</span>lab</a>
      <a href="#phish"><span class="idx">04</span>phish_test</a>
      <a href="#channels"><span class="idx">05</span>channels</a>
      <a href="#analyst"><span class="idx">06</span>ask_analyst</a>
      <a href="tracks.php"><span class="idx">07</span>tracks</a>
      <a href="marketplace.php"><span class="idx">08</span>market</a>
      <a href="logout.php" style="color:#ff5470;">logout</a>
    </div>
  </div>
</nav>

<header class="hero">
  <div class="wrap">
    <div class="terminal-boot">
      <div class="line">$ ./init_secure_session.sh</div>
      <div class="line ok">[ ok ] mounting /learn /tracks /lab /analyst ...</div>
      <div class="line ok">[ ok ] access granted — welcome, operator<span class="cursor-blink"></span></div>
    </div>
    <h1>Think like an attacker.<br>Build like a <span class="hl">defender.</span></h1>
    <p class="sub">A hands-on hub for cybersecurity — core fundamentals, an <b style="color:var(--text)">AI &amp; Security</b> track, a <b style="color:var(--text)">Secure Software Engineering</b> track, an in-browser security lab, and an AI analyst on standby.</p>
    <div class="hero-ctas">
      <a href="#tracks" class="btn btn-primary">Choose your track →</a>
      <a href="#lab" class="btn btn-ghost">Open the lab</a>
      <a href="#analyst" class="btn btn-ghost">Ask the analyst</a>
    </div>
    <div class="stats">
      <div class="stat"><b id="sTopics">0</b><span>core domains</span></div>
      <div class="stat"><b id="sTracks">0</b><span>learning tracks</span></div>
      <div class="stat"><b id="sRes">0</b><span>free resources</span></div>
      <div class="stat"><b id="sTools">3</b><span>lab tools</span></div>
    </div>
  </div>

  <div class="ticker-wrap">
    <div class="ticker-label"><span class="rec"></span>SAMPLE FEED · ILLUSTRATIVE</div>
    <div class="ticker-track" id="tickerTrack"></div>
  </div>
</header>

<!-- ============ LEARN ============ -->
<section id="learn">
  <div class="wrap">
    <div class="eyebrow">curriculum</div>
    <h2 class="section-title">Pick a domain, go deep</h2>
    <p class="section-desc">Core disciplines that make up practical cybersecurity work — each with a real free resource to start on today.</p>
    <div class="learn-grid" id="learnGrid"></div>
  </div>
</section>

<!-- ============ TRACKS ============ -->
<section id="tracks">
  <div class="wrap">
    <div class="eyebrow">specialisations</div>
    <h2 class="section-title">Learning tracks</h2>
    <p class="section-desc">Two guided roadmaps where security meets the two biggest fields in tech. Tick steps as you finish them — your progress is saved in your browser.</p>

    <div class="track-tabs" role="tablist" id="trackTabs"></div>
    <div class="track-head">
      <div class="track-intro" id="trackIntro"></div>
      <div class="prog-box">
        <span class="lbl">your progress</span>
        <span class="big" id="progPct">0%</span>
        <div class="bar"><i id="progBar"></i></div>
        <span class="lbl" id="progTxt">0 of 0 steps</span>
        <button id="resetProg">reset this track</button>
      </div>
    </div>
    <div class="steps" id="steps"></div>

    <div class="bridge">
      <div class="b"><h5>AI → defends security</h5><p>ML models spot anomalies, malware families and phishing at a scale humans can't review by hand.</p></div>
      <div class="b"><h5>Security → protects AI</h5><p>Prompt injection, data poisoning and model theft are new attack surfaces every AI engineer must understand.</p></div>
      <div class="b"><h5>Engineering → builds it right</h5><p>Most breaches start as a code bug. Secure coding and a secure SDLC stop them before release.</p></div>
    </div>
  </div>
</section>

<!-- ============ LAB ============ -->
<section id="lab">
  <div class="wrap">
    <div class="eyebrow">hands-on</div>
    <h2 class="section-title">Security lab — runs in your browser</h2>
    <p class="section-desc">Three small tools that make core concepts tangible. Everything runs locally on your device — nothing you type is sent anywhere.</p>

    <div class="lab-grid">
      <!-- password -->
      <div class="tool">
        <div class="tool-head"><b>01 · password_strength</b><span>entropy</span></div>
        <div class="tool-body">
          <label for="pw">Try a password (don't use a real one)</label>
          <input type="password" id="pw" autocomplete="off" placeholder="type here...">
          <div class="meter" id="pwMeter"><i></i><i></i><i></i><i></i></div>
          <div class="out" id="pwOut">—</div>
          <div class="checks" id="pwChecks"></div>
          <p class="note">Why it matters: length and unpredictability beat clever symbols. A long passphrase wins.</p>
        </div>
      </div>
      <!-- hash -->
      <div class="tool">
        <div class="tool-head"><b>02 · hash_generator</b><span>integrity</span></div>
        <div class="tool-body">
          <label for="hashIn">Text to hash</label>
          <textarea id="hashIn" placeholder="hello world"></textarea>
          <label for="hashAlg">Algorithm</label>
          <select id="hashAlg"><option>SHA-256</option><option>SHA-512</option><option>SHA-1</option></select>
          <div class="out" id="hashOut">—</div>
          <p class="note">Change one character and the whole hash changes (avalanche effect). SHA-1 is broken for security use — shown for comparison only.</p>
        </div>
      </div>
      <!-- caesar -->
      <div class="tool">
        <div class="tool-head"><b>03 · caesar_cipher</b><span>classic crypto</span></div>
        <div class="tool-body">
          <label for="cIn">Message</label>
          <textarea id="cIn" placeholder="Attack at dawn"></textarea>
          <label for="cShift">Shift: <span id="cShiftVal">3</span></label>
          <input type="range" id="cShift" min="1" max="25" value="3">
          <div class="out" id="cOut">—</div>
          <p class="note">Only 25 possible keys — trivially brute-forced. That weakness is why modern crypto uses huge key spaces.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PHISH QUIZ ============ -->
<section id="phish">
  <div class="wrap">
    <div class="eyebrow">training</div>
    <h2 class="section-title">Spot the phish</h2>
    <p class="section-desc">Phishing is still the top way in. Read each sample message (all fictional) and decide: legit or phishing?</p>
    <div class="quiz">
      <div class="quiz-top"><span id="qCount">Message 1 / 6</span><span id="qScore">Score: 0</span></div>
      <div class="mail">
        <div class="mail-h" id="mailHead"></div>
        <div class="mail-b" id="mailBody"></div>
      </div>
      <div class="quiz-actions" id="qActions">
        <button class="btn btn-safe" data-a="legit">✓ Looks legit</button>
        <button class="btn btn-phish" data-a="phish">⚠ It's phishing</button>
      </div>
      <div class="quiz-fb" id="qFb"></div>
      <div class="quiz-actions"><button class="btn btn-primary" id="qNext" style="display:none">Next →</button></div>
    </div>
  </div>
</section>

<!-- ============ CHANNELS ============ -->
<section id="channels">
  <div class="wrap">
    <div class="eyebrow">creators</div>
    <h2 class="section-title">Channels worth your watch time</h2>
    <p class="section-desc">Educators who consistently publish practical, accurate content — filter by track.</p>
    <div class="channel-filter" id="chFilter"></div>
    <div class="channel-grid" id="channelGrid"></div>
  </div>
</section>

<!-- ============ ANALYST ============ -->
<section id="analyst">
  <div class="wrap">
    <div class="eyebrow">interactive</div>
    <h2 class="section-title">Ask the analyst</h2>
    <p class="section-desc">An AI assistant for cybersecurity, AI-security and secure-coding questions — concepts, tools, careers, how attacks and defenses work. It won't write exploit code or help attack real systems.</p>

    <div class="ai-panel">
      <div class="ai-titlebar">
        <div class="dots"><span></span><span></span><span></span></div>
        <span class="name">analyst@0xlearn — secure channel</span>
      </div>
      <div class="ai-body" id="chatBody">
        <div class="msg msg-ai"><span class="prompt-tag">ANALYST&gt;</span>Session established. Ask me about network security, AI security, secure coding, cryptography, career paths or tools. What's on your mind?</div>
      </div>
      <div class="ai-input-row">
        <input type="text" id="chatInput" placeholder="e.g. What is prompt injection?" aria-label="Ask the analyst" />
        <button id="sendBtn">Send</button>
      </div>
    </div>
    <div class="ai-suggest">
      <button class="chip" data-q="Explain the CIA triad in simple terms">CIA triad?</button>
      <button class="chip" data-q="What's a good beginner roadmap to get into cybersecurity?">Beginner roadmap</button>
      <button class="chip" data-q="What is prompt injection and how do developers defend against it?">Prompt injection?</button>
      <button class="chip" data-q="How is machine learning used to detect malware and phishing?">AI for defense</button>
      <button class="chip" data-q="What is a secure SDLC and why does it matter for software engineers?">Secure SDLC</button>
      <button class="chip" data-q="What certifications are worth getting for a SOC analyst role?">SOC certs worth it?</button>
    </div>
    <div class="ethics"><b>// ethics:</b> Everything on this site is for education and defense. Only practice on systems you own or have written permission to test — use legal labs such as TryHackMe, Hack The Box and PortSwigger Academy.</div>
  </div>
</section>

<footer>
  <div class="wrap footer-row">
    <span class="fmono">0xLEARN — educational resource hub</span>
    <span class="fmono">built by Engineer Sally Osama</span>
  </div>
</footer>

<script>
// ================= DATA =================
const tickerItems = [
  "CVE database updated with 340 new entries this week",
  "Phishing remains the #1 initial access vector in breach reports",
  "Prompt injection tops the OWASP list of LLM application risks",
  "Zero-trust adoption climbing among mid-size enterprises",
  "MFA fatigue attacks on the rise — review your push notification flow",
  "Ransomware dwell time continues to shrink year over year",
  "Cloud misconfigurations still top cause of data exposure incidents",
  "Supply-chain attacks push vendors toward SBOM requirements",
  "Shift-left: more teams scan code for secrets and vulnerabilities in CI"
];

const icons = {
  network: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><circle cx="12" cy="5" r="2.2"/><circle cx="5" cy="19" r="2.2"/><circle cx="19" cy="19" r="2.2"/><path d="M12 7v5M12 12L6.5 17M12 12L17.5 17"/></svg>`,
  web: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M3 9h18"/></svg>`,
  crypto: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="5" y="11" width="14" height="9" rx="1.5"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>`,
  malware: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8"/><circle cx="12" cy="12" r="4"/></svg>`,
  osint: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>`,
  pentest: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2l8 4v6c0 5-3.4 8.6-8 10-4.6-1.4-8-5-8-10V6l8-4z"/></svg>`,
  social: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><circle cx="9" cy="8" r="3.2"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="18" cy="9" r="2.4"/><path d="M15.5 15.5a5 5 0 0 1 6.8 4.7"/></svg>`,
  cloud: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M7 18a4.5 4.5 0 0 1-.5-8.98A5.5 5.5 0 0 1 17 8.5a4 4 0 0 1-1 7.5H7z"/></svg>`,
  ai: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></svg>`,
  code: `<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></svg>`
};

const topics = [
  {icon:'network', tag:'beginner', title:'Network Security', desc:'Firewalls, segmentation, packet analysis — how traffic is protected and inspected.', res:'TryHackMe', link:'https://tryhackme.com'},
  {icon:'web', tag:'intermediate', title:'Web App Security', desc:'Injection, auth flaws, XSS, and the OWASP Top 10 in practice.', res:'PortSwigger Academy', link:'https://portswigger.net/web-security'},
  {icon:'crypto', tag:'intermediate', title:'Cryptography', desc:'Symmetric vs asymmetric crypto, hashing, and how it all breaks.', res:'CryptoHack', link:'https://cryptohack.org'},
  {icon:'malware', tag:'advanced', title:'Malware Analysis', desc:'Static and dynamic analysis of malicious binaries in a sandboxed lab.', res:'Malware Traffic Analysis', link:'https://malware-traffic-analysis.net'},
  {icon:'osint', tag:'beginner', title:'OSINT & Recon', desc:'Gathering public information ethically as the first step of any assessment.', res:'OSINT Framework', link:'https://osintframework.com'},
  {icon:'pentest', tag:'advanced', title:'Pentesting & CTFs', desc:'Legal, hands-on offensive practice in built-for-purpose environments.', res:'Hack The Box', link:'https://hackthebox.com'},
  {icon:'social', tag:'beginner', title:'Social Engineering', desc:'Why humans are the most targeted layer — and how to train for it.', res:'SANS Security Awareness', link:'https://sans.org/security-awareness-training'},
  {icon:'cloud', tag:'intermediate', title:'Cloud Security', desc:'IAM, misconfigurations, and shared-responsibility across AWS/Azure/GCP.', res:'Cybrary', link:'https://cybrary.it'},
  {icon:'ai', tag:'intermediate', title:'AI & ML Security', desc:'Adversarial attacks, prompt injection and securing machine-learning systems.', res:'OWASP GenAI Security', link:'https://genai.owasp.org'},
  {icon:'code', tag:'intermediate', title:'Secure Coding', desc:'Writing software that resists attack: validation, secrets, dependencies, reviews.', res:'OWASP Cheat Sheets', link:'https://cheatsheetseries.owasp.org'}
];

const tracks = {
  ai: {
    label:'AI & Security', icon:'ai',
    title:'AI × Cybersecurity Track',
    blurb:'Learn the machine-learning foundations, then use AI to defend systems — and learn how AI systems themselves get attacked and protected.',
    pills:['Python','Machine Learning','LLM Security','Threat Detection'],
    steps:[
      {t:'Python for data & automation', d:'Python is the common language of both security scripting and machine learning. Get comfortable with data types, functions, files and libraries.',
        l:[['Python.org tutorial','https://docs.python.org/3/tutorial/'],['Kaggle: Python','https://www.kaggle.com/learn/python'],['freeCodeCamp Python','https://www.freecodecamp.org/learn/scientific-computing-with-python/']]},
      {t:'Data analysis basics', d:'Security data is logs and tables. Learn pandas, NumPy and simple visualisation to explore it.',
        l:[['Kaggle: Pandas','https://www.kaggle.com/learn/pandas'],['Kaggle: Data Visualization','https://www.kaggle.com/learn/data-visualization']]},
      {t:'Machine learning fundamentals', d:'Supervised vs unsupervised learning, features, training/testing, overfitting and evaluation metrics (precision, recall).',
        l:[['Google ML Crash Course','https://developers.google.com/machine-learning/crash-course'],['Kaggle: Intro to ML','https://www.kaggle.com/learn/intro-to-machine-learning'],['Coursera: ML Specialization','https://www.coursera.org/specializations/machine-learning-introduction']]},
      {t:'Deep learning & transformers', d:'Neural networks, and how modern language models work under the hood — essential to understand what you are defending.',
        l:[['fast.ai Practical Deep Learning','https://course.fast.ai'],['Hugging Face Learn','https://huggingface.co/learn'],['3Blue1Brown: Neural Networks','https://www.youtube.com/@3blue1brown']]},
      {t:'AI for defense: detection & SOC', d:'Apply ML to anomaly detection, phishing and malware classification, log analysis and alert triage.',
        l:[['MITRE ATT&CK','https://attack.mitre.org'],['Elastic Security Labs','https://www.elastic.co/security-labs'],['Kaggle datasets','https://www.kaggle.com/datasets']]},
      {t:'Securing AI systems', d:'Prompt injection, jailbreaks, data poisoning, model extraction and insecure output handling — and how to mitigate each.',
        l:[['OWASP Top 10 for LLM Apps','https://genai.owasp.org'],['MITRE ATLAS','https://atlas.mitre.org'],['NIST AI Risk Management','https://www.nist.gov/itl/ai-risk-management-framework']]},
      {t:'Practice: attack & defend LLMs (legally)', d:'Try built-for-purpose challenges that teach prompt-injection defense in a safe sandbox.',
        l:[['Gandalf by Lakera','https://gandalf.lakera.ai'],['Kaggle competitions','https://www.kaggle.com/competitions']]},
      {t:'Capstone project', d:'Build something real: e.g. a phishing-URL classifier, a log-anomaly detector, or a guard layer for an LLM app. Publish it on GitHub.',
        l:[['GitHub','https://github.com'],['Hugging Face Spaces','https://huggingface.co/spaces']]}
    ]
  },
  swe: {
    label:'Software Engineer', icon:'code',
    title:'Secure Software Engineering Track',
    blurb:'Become a developer who ships secure code: strong programming and CS foundations, then web/back-end skills, then security built into every stage of development.',
    pills:['Programming','Git','Web & APIs','Secure SDLC'],
    steps:[
      {t:'Computer science foundations', d:'How computers, memory, algorithms and data structures actually work. The base for everything else.',
        l:[['Harvard CS50','https://cs50.harvard.edu/x/'],['MIT Missing Semester','https://missing.csail.mit.edu'],['Teach Yourself CS','https://teachyourselfcs.com']]},
      {t:'Learn a language properly', d:'Pick one (Python, JavaScript, Java or C#) and go deep: OOP, error handling, testing and debugging.',
        l:[['freeCodeCamp','https://www.freecodecamp.org'],['The Odin Project','https://www.theodinproject.com'],['Exercism','https://exercism.org']]},
      {t:'Git, Linux & the command line', d:'Version control, branching and pull requests, plus a comfortable terminal — daily tools for every engineer.',
        l:[['Pro Git book','https://git-scm.com/book/en/v2'],['Linux Journey','https://linuxjourney.com'],['GitHub Skills','https://skills.github.com']]},
      {t:'Web, APIs & databases', d:'HTTP, REST, authentication, SQL and a back-end framework. Understand how data flows through an application.',
        l:[['MDN Web Docs','https://developer.mozilla.org'],['SQLBolt','https://sqlbolt.com'],['roadmap.sh Backend','https://roadmap.sh/backend']]},
      {t:'Secure coding principles', d:'Input validation, output encoding, safe authentication, secrets management, least privilege and dependency hygiene.',
        l:[['OWASP Cheat Sheet Series','https://cheatsheetseries.owasp.org'],['OWASP Top 10','https://owasp.org/www-project-top-ten/'],['PortSwigger Web Security Academy','https://portswigger.net/web-security']]},
      {t:'Testing, code review & CI/CD', d:'Unit and integration tests, peer review, and pipelines that automatically run linters, tests and security scanners.',
        l:[['GitHub Actions docs','https://docs.github.com/actions'],['OWASP DevSecOps Guideline','https://owasp.org/www-project-devsecops-guideline/']]},
      {t:'System design & architecture', d:'Scalability, caching, queues, and designing systems with trust boundaries and threat models in mind.',
        l:[['System Design Primer','https://github.com/donnemartin/system-design-primer'],['OWASP Threat Modeling','https://owasp.org/www-community/Threat_Modeling']]},
      {t:'Capstone project', d:'Ship a full-stack app with login, a database and a README that documents its threat model and the security controls you added.',
        l:[['roadmap.sh Projects','https://roadmap.sh/projects'],['GitHub','https://github.com']]}
    ]
  }
};

const channels = [
  {name:'NetworkChuck', letter:'N', focus:'Networking · Beginner-friendly', cat:'sec', desc:'High-energy walkthroughs on networking, Linux, and security tools.'},
  {name:'John Hammond', letter:'J', focus:'CTFs · Malware analysis', cat:'sec', desc:'CTF write-ups and real malware sample breakdowns, explained clearly.'},
  {name:'LiveOverflow', letter:'L', focus:'Binary exploitation', cat:'sec', desc:'Deep technical dives into how vulnerabilities actually work.'},
  {name:'The Cyber Mentor', letter:'T', focus:'Pentesting careers', cat:'sec', desc:'Practical penetration testing tutorials and career guidance.'},
  {name:'IppSec', letter:'I', focus:'Hack The Box walkthroughs', cat:'sec', desc:'Methodical, unscripted box walkthroughs — great for learning process.'},
  {name:'David Bombal', letter:'D', focus:'Networking · Interviews', cat:'sec', desc:'Networking fundamentals plus interviews with security practitioners.'},
  {name:'Professor Messer', letter:'P', focus:'Security+ / cert prep', cat:'sec', desc:'Free, thorough certification-aligned training videos.'},
  {name:'Computerphile', letter:'C', focus:'CS & security concepts', cat:'sec swe', desc:'Academic-flavored explainers on the theory behind the practice.'},
  {name:'3Blue1Brown', letter:'3', focus:'Math · Neural networks', cat:'ai', desc:'Beautiful visual explanations of neural networks and the math behind AI.'},
  {name:'Andrej Karpathy', letter:'A', focus:'Deep learning · LLMs', cat:'ai', desc:'Build language models from scratch, explained step by step.'},
  {name:'Two Minute Papers', letter:'2', focus:'AI research digests', cat:'ai', desc:'Short, enthusiastic summaries of new AI research papers.'},
  {name:'StatQuest', letter:'S', focus:'ML & statistics', cat:'ai', desc:'Clear, friendly explanations of machine-learning and statistics concepts.'},
  {name:'freeCodeCamp.org', letter:'F', focus:'Full-length coding courses', cat:'swe', desc:'Free long-form courses on nearly every language and framework.'},
  {name:'Fireship', letter:'F', focus:'Dev news · Quick tutorials', cat:'swe', desc:'Fast, fun overviews of tools and technologies for developers.'},
  {name:'Traversy Media', letter:'T', focus:'Web development', cat:'swe', desc:'Practical web-development crash courses and project builds.'},
  {name:'CS50', letter:'C', focus:'Computer science', cat:'swe', desc:'Harvard’s legendary intro to computer science — lectures are free.'}
];

const quizItems = [
  {from:'Microsoft Security <security@micros0ft-support.com>', subj:'Urgent: your account will be closed in 24 hours', body:'Dear user,\n\nWe detected unusual activity. Verify your password immediately or your account will be permanently closed.\n\n<span class="fake-link">http://account-verify-login.example/secure</span>',
    phish:true, why:'Classic red flags: look-alike domain ("micros0ft" with a zero), urgency and threats, generic greeting, and a link that does not go to the real company domain.'},
  {from:'GitHub <noreply@github.com>', subj:'[GitHub] A new SSH key was added to your account', body:'Hey there,\n\nA new public key was added to your account. If you did this, no action is needed.\n\nIf you did not, review your keys in Settings → SSH and GPG keys (go there directly in your browser, not through this email).',
    phish:false, why:'Informational notice, real sender domain, no pressure, and it tells you to navigate to settings yourself rather than clicking a link. Still, if unsure, always go to the site directly.'},
  {from:'HR Department <hr-payroll@company-benefits.example>', subj:'Updated salary details — open attachment', body:'Hello,\n\nPlease review your updated salary and bonus details in the attached file. Enable macros to view the content.\n\nAttachment: Salary_2026.xlsm',
    phish:true, why:'Unexpected attachment, a macro-enabled file that asks you to "enable macros" (a common malware delivery trick), and a sender domain unrelated to your real company.'},
  {from:'Your Bank <alerts@yourbank.example>', subj:'You have a new secure message', body:'Hi,\n\nYou have a new message in your online banking inbox. Please sign in through the official app or website to read it.\n\nWe will never ask for your PIN or full password by email.',
    phish:false, why:'No link to click, no urgency, and it directs you to use the official app. Legit alerts usually look like this — but you should still verify via the app, not the email.'},
  {from:'CEO <ceo.office.mail@gmail.example>', subj:'Quick favor — are you at your desk?', body:'Hi,\n\nI am in a meeting and cannot talk. I need you to buy 5 gift cards for a client today and send me the codes. I will reimburse you. Keep this confidential.\n\nSent from my iPhone',
    phish:true, why:'Business-email-compromise pattern: authority figure, free webmail address, secrecy, urgency and an unusual payment request (gift cards).'},
  {from:'IT Helpdesk <helpdesk@yourcompany.example>', subj:'Scheduled maintenance: Saturday 02:00–04:00', body:'Hello team,\n\nThe VPN will be unavailable on Saturday between 02:00 and 04:00 for routine upgrades. No action is required from you.\n\nIT Helpdesk',
    phish:false, why:'Expected, specific, no action requested, no links or attachments. Low-risk content from a known internal sender.'}
];

// ================= HERO STATS / TICKER =================
document.getElementById('tickerTrack').innerHTML = [...tickerItems,...tickerItems].map(t=>`<span>▸ <b>${t}</b></span>`).join('');
function countUp(id, target){
  const el = document.getElementById(id); let n = 0; const step = Math.max(1, Math.ceil(target/30));
  const iv = setInterval(()=>{ n = Math.min(target, n+step); el.textContent = n; if(n>=target) clearInterval(iv); }, 35);
}
const resCount = topics.length + Object.values(tracks).reduce((a,t)=>a+t.steps.reduce((b,s)=>b+s.l.length,0),0);
countUp('sTopics', topics.length); countUp('sTracks', Object.keys(tracks).length); countUp('sRes', resCount);

// ================= LEARN CARDS =================
document.getElementById('learnGrid').innerHTML = topics.map(t => `
  <div class="card">
    <div class="card-top">${icons[t.icon]}<span class="tag tag-${t.tag}">${t.tag}</span></div>
    <h3>${t.title}</h3><p>${t.desc}</p>
    <div class="res"><span>start here</span><a href="${t.link}" target="_blank" rel="noopener">${t.res} ↗</a></div>
  </div>`).join('');

// ================= TRACKS =================
let curTrack = 'ai';
function loadProg(k){ try{ return JSON.parse(localStorage.getItem('0xlearn_'+k)) || []; }catch(e){ return []; } }
function saveProg(k, arr){ try{ localStorage.setItem('0xlearn_'+k, JSON.stringify(arr)); }catch(e){} }

function renderTabs(){
  document.getElementById('trackTabs').innerHTML = Object.entries(tracks).map(([k,t]) =>
    `<button class="tab ${k===curTrack?'on':''}" role="tab" aria-selected="${k===curTrack}" data-k="${k}">${t.label}</button>`).join('');
  document.querySelectorAll('.tab').forEach(b => b.addEventListener('click', () => { curTrack = b.dataset.k; renderTrack(); }));
}
function renderTrack(){
  renderTabs();
  const t = tracks[curTrack]; const done = loadProg(curTrack);
  document.getElementById('trackIntro').innerHTML =
    `<h3>${t.title}</h3><p>${t.blurb}</p><div class="pills">${t.pills.map(p=>`<span class="pill">${p}</span>`).join('')}</div>`;
  document.getElementById('steps').innerHTML = t.steps.map((s,i) => `
    <div class="step ${done.includes(i)?'done':''}" data-i="${i}">
      <input type="checkbox" class="check" id="chk${i}" ${done.includes(i)?'checked':''} aria-label="Mark step ${i+1} complete">
      <div>
        <div class="num">STEP ${String(i+1).padStart(2,'0')}</div>
        <h4>${s.t}</h4><p>${s.d}</p>
        <div class="links">${s.l.map(l=>`<a href="${l[1]}" target="_blank" rel="noopener">${l[0]} ↗</a>`).join('')}</div>
      </div>
    </div>`).join('');
  document.querySelectorAll('.check').forEach(c => c.addEventListener('change', () => {
    const i = +c.closest('.step').dataset.i; let d = loadProg(curTrack);
    d = c.checked ? [...new Set([...d,i])] : d.filter(x=>x!==i);
    saveProg(curTrack, d); renderTrack();
  }));
  updateProg();
}
function updateProg(){
  const total = tracks[curTrack].steps.length, n = loadProg(curTrack).length, pct = Math.round(n/total*100);
  document.getElementById('progPct').textContent = pct + '%';
  document.getElementById('progBar').style.width = pct + '%';
  document.getElementById('progTxt').textContent = n + ' of ' + total + ' steps' + (n===total ? ' — track complete 🎉' : '');
}
document.getElementById('resetProg').addEventListener('click', () => { saveProg(curTrack, []); renderTrack(); });
renderTrack();

// ================= LAB: PASSWORD =================
const common = ['password','123456','12345678','qwerty','letmein','admin','welcome','iloveyou','abc123','111111','password1','123456789','monkey','dragon'];
const pw = document.getElementById('pw');
pw.addEventListener('input', () => {
  const v = pw.value; const out = document.getElementById('pwOut'); const checks = document.getElementById('pwChecks');
  const bars = document.querySelectorAll('#pwMeter i');
  if(!v){ out.textContent='—'; checks.innerHTML=''; bars.forEach(b=>b.style.background=''); return; }
  let pool = 0;
  const hasL=/[a-z]/.test(v), hasU=/[A-Z]/.test(v), hasD=/\d/.test(v), hasS=/[^A-Za-z0-9]/.test(v);
  if(hasL) pool+=26; if(hasU) pool+=26; if(hasD) pool+=10; if(hasS) pool+=33;
  let bits = v.length * Math.log2(pool||1);
  const isCommon = common.some(c => v.toLowerCase().includes(c));
  if(isCommon) bits = Math.min(bits, 18);
  if(/(.)\1{2,}/.test(v)) bits -= 6;
  bits = Math.max(0, bits);
  const guessesPerSec = 1e10; // assumption: offline fast-hash attack
  const secs = Math.pow(2, bits) / guessesPerSec / 2;
  function human(s){
    if(s < 1) return 'instantly'; if(s < 60) return Math.round(s)+' seconds';
    if(s < 3600) return Math.round(s/60)+' minutes'; if(s < 86400) return Math.round(s/3600)+' hours';
    if(s < 31536000) return Math.round(s/86400)+' days'; if(s < 3.15e9) return Math.round(s/31536000)+' years';
    return 'centuries+';
  }
  const lvl = bits < 36 ? 1 : bits < 60 ? 2 : bits < 80 ? 3 : 4;
  const cols = ['','var(--danger)','var(--accent)','var(--accent-3)','var(--accent-2)'];
  bars.forEach((b,i)=> b.style.background = i < lvl ? cols[lvl] : '');
  out.textContent = `~${Math.round(bits)} bits entropy · est. offline crack time: ${human(secs)}`;
  checks.innerHTML = [
    [v.length>=12, '12+ characters'], [hasL&&hasU, 'upper & lower case'], [hasD, 'contains digits'], [hasS, 'contains symbols'], [!isCommon, 'not a common password']
  ].map(c=>`<span class="${c[0]?'ok':'no'}">${c[0]?'✓':'○'} ${c[1]}</span>`).join('');
});

// ================= LAB: HASH =================
const hashIn = document.getElementById('hashIn'), hashAlg = document.getElementById('hashAlg'), hashOut = document.getElementById('hashOut');
async function doHash(){
  const txt = hashIn.value;
  if(!txt){ hashOut.textContent='—'; return; }
  if(!(window.crypto && crypto.subtle)){ hashOut.textContent='Hashing needs a secure context (HTTPS or localhost).'; return; }
  const buf = await crypto.subtle.digest(hashAlg.value, new TextEncoder().encode(txt));
  hashOut.textContent = [...new Uint8Array(buf)].map(b=>b.toString(16).padStart(2,'0')).join('');
}
hashIn.addEventListener('input', doHash); hashAlg.addEventListener('change', doHash);

// ================= LAB: CAESAR =================
const cIn = document.getElementById('cIn'), cShift = document.getElementById('cShift'), cOut = document.getElementById('cOut');
function caesar(){
  const s = +cShift.value; document.getElementById('cShiftVal').textContent = s;
  cOut.textContent = cIn.value ? cIn.value.replace(/[a-z]/gi, ch => {
    const base = ch <= 'Z' ? 65 : 97; return String.fromCharCode((ch.charCodeAt(0)-base+s)%26+base);
  }) : '—';
}
cIn.addEventListener('input', caesar); cShift.addEventListener('input', caesar);

// ================= PHISH QUIZ =================
let qi = 0, qs = 0, answered = false;
const mailHead = document.getElementById('mailHead'), mailBody = document.getElementById('mailBody'),
      qFb = document.getElementById('qFb'), qNext = document.getElementById('qNext'), qActions = document.getElementById('qActions');
function showQ(){
  const q = quizItems[qi]; answered = false;
  document.getElementById('qCount').textContent = `Message ${qi+1} / ${quizItems.length}`;
  document.getElementById('qScore').textContent = `Score: ${qs}`;
  mailHead.innerHTML = `<b>From:</b> ${q.from.replace(/</g,'&lt;').replace(/>/g,'&gt;')}<br><b>Subject:</b> ${q.subj}`;
  mailBody.innerHTML = q.body;
  qFb.className = 'quiz-fb'; qFb.textContent = ''; qNext.style.display = 'none'; qActions.style.display = 'flex';
}
function finishQ(){
  const pct = Math.round(qs/quizItems.length*100);
  mailHead.innerHTML = '<b>Result</b>';
  mailBody.textContent = `You scored ${qs} / ${quizItems.length} (${pct}%).\n` + (pct>=80 ? 'Sharp eyes — you would catch most phishing attempts.' : 'Good start. Re-read the explanations: check the sender domain, urgency, links and unexpected attachments.');
  qActions.style.display='none'; qFb.className='quiz-fb'; qNext.textContent='Play again ↺'; qNext.style.display='inline-flex';
}
qActions.addEventListener('click', e => {
  const b = e.target.closest('button'); if(!b || answered) return; answered = true;
  const q = quizItems[qi]; const right = (b.dataset.a === 'phish') === q.phish;
  if(right) qs++;
  qFb.className = 'quiz-fb ' + (right ? 'good' : 'bad');
  qFb.textContent = (right ? '✓ Correct. ' : '✗ Not quite. ') + (q.phish ? 'This is phishing. ' : 'This one is legitimate. ') + q.why;
  document.getElementById('qScore').textContent = `Score: ${qs}`;
  qNext.textContent = qi === quizItems.length-1 ? 'See result →' : 'Next →'; qNext.style.display = 'inline-flex';
});
qNext.addEventListener('click', () => {
  if(qNext.textContent.startsWith('Play again')){ qi=0; qs=0; showQ(); return; }
  qi++; if(qi >= quizItems.length) finishQ(); else showQ();
});
showQ();

// ================= CHANNELS =================
const filters = [['all','All'],['sec','Security'],['ai','AI'],['swe','Software']];
let chCat = 'all';
function renderChannels(){
  document.getElementById('chFilter').innerHTML = filters.map(f=>`<button class="chip ${f[0]===chCat?'on':''}" data-c="${f[0]}">${f[1]}</button>`).join('');
  document.querySelectorAll('#chFilter .chip').forEach(c=>c.addEventListener('click',()=>{chCat=c.dataset.c; renderChannels();}));
  document.getElementById('channelGrid').innerHTML = channels.filter(c => chCat==='all' || c.cat.split(' ').includes(chCat)).map(c => `
    <div class="channel">
      <div class="avatar">${c.letter}</div>
      <div>
        <h4>${c.name}</h4><div class="channel-focus">${c.focus}</div>
        <p style="margin-top:6px">${c.desc}</p>
        <a class="go" href="https://www.youtube.com/results?search_query=${encodeURIComponent(c.name)}" target="_blank" rel="noopener">find on youtube ↗</a>
      </div>
    </div>`).join('');
}
renderChannels();

// ================= NAV / SCROLL =================
const bar = document.getElementById('scrollBar');
window.addEventListener('scroll', () => {
  const h = document.documentElement; bar.style.width = (h.scrollTop / (h.scrollHeight - h.clientHeight) * 100) + '%';
});
const navAs = document.querySelectorAll('#navlinks a');
const io = new IntersectionObserver(es => es.forEach(e => {
  if(e.isIntersecting) navAs.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#'+e.target.id));
}), {rootMargin:'-45% 0px -50% 0px'});
document.querySelectorAll('section[id]').forEach(s => io.observe(s));

// ================= AI ANALYST =================
const chatBody = document.getElementById('chatBody'), chatInput = document.getElementById('chatInput'), sendBtn = document.getElementById('sendBtn');
let history = [], busy = false;
function addMsg(role, text){
  const div = document.createElement('div');
  div.className = 'msg ' + (role === 'user' ? 'msg-user' : 'msg-ai');
  const tag = role === 'user' ? 'YOU&gt;' : 'ANALYST&gt;';
  div.innerHTML = `<span class="prompt-tag">${tag}</span>${text.replace(/&/g,'&amp;').replace(/</g,'&lt;')}`;
  chatBody.appendChild(div); chatBody.scrollTop = chatBody.scrollHeight; return div;
}
function addTyping(){ const d=document.createElement('div'); d.className='typing'; d.id='typingIndicator'; d.innerHTML='<span></span><span></span><span></span>'; chatBody.appendChild(d); chatBody.scrollTop=chatBody.scrollHeight; }
function removeTyping(){ const el=document.getElementById('typingIndicator'); if(el) el.remove(); }

async function sendMessage(text){
  if(!text.trim() || busy) return;
  busy = true; sendBtn.disabled = true;
  addMsg('user', text); history.push({role:'user', content:text}); chatInput.value=''; addTyping();
  try{
    const response = await fetch("https://api.anthropic.com/v1/messages", {
      method:"POST", headers:{ "Content-Type":"application/json" },
      body: JSON.stringify({
        model:"claude-sonnet-4-6", max_tokens:1000,
        system:"You are ANALYST, a friendly cybersecurity education assistant embedded in a learning website called 0xLEARN. The site has core security topics plus two learning tracks: AI & Security, and Secure Software Engineering. Answer questions about cybersecurity concepts, AI/LLM security, secure coding, tools, career paths, certifications, and how attacks/defenses work at a conceptual level. Keep answers concise, practical, and beginner-friendly unless the question is advanced. Use plain text, occasional short bullet lists, no markdown headers. Do not provide working exploit code, malware, or step-by-step instructions to attack real systems you don't own — instead explain the concept and point toward legal practice platforms like TryHackMe, HackTheBox, or PortSwigger Academy.",
        messages:[...history]
      })
    });
    const data = await response.json();
    removeTyping();
    let reply = "Sorry, I couldn't process that — try again.";
    if(data && data.content){ reply = data.content.map(b => b.text || "").join("\n").trim() || reply; }
    addMsg('ai', reply); history.push({role:'assistant', content:reply});
  }catch(err){
    removeTyping(); addMsg('ai', "Connection error — couldn't reach the analyst. Please try again."); console.error(err);
  }finally{ busy=false; sendBtn.disabled=false; }
}
sendBtn.addEventListener('click', () => sendMessage(chatInput.value));
chatInput.addEventListener('keydown', e => { if(e.key === 'Enter') sendMessage(chatInput.value); });
document.querySelectorAll('.ai-suggest .chip').forEach(chip => chip.addEventListener('click', () => sendMessage(chip.dataset.q)));
</script>
</body>
</html>