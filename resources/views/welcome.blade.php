<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ernest James R. De Leon — Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#0B1220;
    --bg-panel:#0F1A2E;
    --line: rgba(94,234,212,0.22);
    --line-strong: rgba(94,234,212,0.5);
    --cyan:#5EEAD4;
    --cyan-dim:#38BDF8;
    --amber:#F5A623;
    --text:#E6EEF5;
    --text-dim:#8CA0B3;
    --mono: 'IBM Plex Mono', monospace;
    --sans: 'IBM Plex Sans', sans-serif;
  }
  *{box-sizing:border-box; margin:0; padding:0;}
  html{scroll-behavior:smooth;}
  body{
    background:
      linear-gradient(var(--line) 1px, transparent 1px) 0 0/48px 48px,
      linear-gradient(90deg, var(--line) 1px, transparent 1px) 0 0/48px 48px,
      var(--bg);
    color:var(--text);
    font-family:var(--sans);
    line-height:1.6;
  }
  .wrap{max-width:960px; margin:0 auto; padding:0 24px;}

  /* corner-bracket panel, the signature element */
  .panel{
    position:relative;
    border:1px solid var(--line-strong);
    background:rgba(15,26,46,0.7);
    backdrop-filter: blur(2px);
    padding:32px;
  }
  .panel::before, .panel::after,
  .panel .br::before, .panel .br::after{
    content:"";
    position:absolute;
    width:14px; height:14px;
    border:2px solid var(--cyan);
  }
  .panel::before{ top:-1px; left:-1px; border-right:none; border-bottom:none; }
  .panel::after{ top:-1px; right:-1px; border-left:none; border-bottom:none; }
  .panel .br::before{ bottom:-1px; left:-1px; border-right:none; border-top:none; }
  .panel .br::after{ bottom:-1px; right:-1px; border-left:none; border-top:none; }

  .tag{
    font-family:var(--mono);
    font-size:11px;
    letter-spacing:0.14em;
    text-transform:uppercase;
    color:var(--cyan);
  }

  /* ===== HERO ===== */
  header.hero{
    padding:96px 0 72px;
  }
  .hero-grid{
    display:grid;
    grid-template-columns:180px 1fr;
    gap:40px;
    align-items:center;
  }
  .avatar-wrap{
    position:relative;
    width:180px; height:180px;
  }
  .avatar{
    width:100%; height:100%;
    border:1.5px dashed var(--line-strong);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:var(--mono);
    font-size:13px;
    color:var(--text-dim);
    text-align:center;
    position:relative;
    background:radial-gradient(circle at 50% 30%, rgba(94,234,212,0.08), transparent 70%);
  }
  .avatar .initials{
    font-family:var(--mono);
    font-size:44px;
    font-weight:600;
    color:var(--cyan);
    letter-spacing:0.04em;
  }
  .avatar .ph-label{
    position:absolute;
    bottom:-26px;
    left:50%;
    transform:translateX(-50%);
    font-family:var(--mono);
    font-size:10px;
    letter-spacing:0.12em;
    text-transform:uppercase;
    color:var(--text-dim);
    white-space:nowrap;
  }
  .tick{
    position:absolute;
    background:var(--cyan-dim);
    opacity:0.6;
  }
  .tick.top{ top:-10px; left:50%; width:1px; height:10px; }
  .tick.bottom{ bottom:-10px; left:50%; width:1px; height:10px; }
  .tick.left{ left:-10px; top:50%; width:10px; height:1px; }
  .tick.right{ right:-10px; top:50%; width:10px; height:1px; }

  h1.name{
    font-family:var(--sans);
    font-weight:700;
    font-size:40px;
    line-height:1.15;
    color:var(--text);
  }
  .role{
    margin-top:8px;
    font-family:var(--mono);
    font-size:15px;
    color:var(--cyan);
  }
  .hero-desc{
    margin-top:16px;
    max-width:46ch;
    color:var(--text-dim);
    font-size:15px;
  }

  /* ===== SECTION LABELS ===== */
  .section{ padding:56px 0; }
  .section-head{
    display:flex;
    align-items:baseline;
    gap:14px;
    margin-bottom:28px;
    border-bottom:1px solid var(--line);
    padding-bottom:14px;
  }
  .section-num{
    font-family:var(--mono);
    font-size:12px;
    color:var(--cyan-dim);
  }
  .section-title{
    font-family:var(--sans);
    font-weight:600;
    font-size:22px;
  }

  /* ===== SPEC / INFO TABLE ===== */
  .spec-row{
    display:flex;
    justify-content:space-between;
    padding:11px 0;
    border-bottom:1px dashed var(--line);
    font-size:14px;
  }
  .spec-row:last-child{ border-bottom:none; }
  .spec-label{
    font-family:var(--mono);
    font-size:11px;
    letter-spacing:0.1em;
    text-transform:uppercase;
    color:var(--text-dim);
  }
  .spec-value{ color:var(--text); font-weight:500; }

  /* ===== SKILLS ===== */
  .skill-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(160px,1fr));
    gap:14px;
  }
  .skill-chip{
    border:1px solid var(--line);
    padding:12px 14px;
    font-family:var(--mono);
    font-size:12.5px;
    color:var(--text);
    display:flex;
    align-items:center;
    gap:8px;
  }
  .skill-chip::before{
    content:"◆";
    color:var(--amber);
    font-size:10px;
  }

  /* ===== PROJECTS ===== */
  .project-list{ display:flex; flex-direction:column; gap:20px; }
  .project{
    padding:22px 24px;
  }
  .project-top{
    display:flex;
    justify-content:space-between;
    align-items:baseline;
    flex-wrap:wrap;
    gap:8px;
  }
  .project-name{ font-weight:600; font-size:16px; }
  .project-tag{
    font-family:var(--mono);
    font-size:10.5px;
    letter-spacing:0.08em;
    text-transform:uppercase;
    color:var(--amber);
    border:1px solid rgba(245,166,35,0.4);
    padding:3px 8px;
  }
  .project-desc{
    margin-top:10px;
    color:var(--text-dim);
    font-size:14px;
    max-width:60ch;
  }
  .project-stack{
    margin-top:12px;
    font-family:var(--mono);
    font-size:11px;
    color:var(--cyan-dim);
  }

  /* ===== CONTACT ===== */
  .contact-row{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
  }
  .contact-item{
    font-family:var(--mono);
    font-size:13px;
    color:var(--text);
    border:1px solid var(--line);
    padding:10px 16px;
  }
  .contact-item a{ color:var(--cyan); text-decoration:none; }
  .contact-item a:hover{ text-decoration:underline; }

  footer{
    text-align:center;
    padding:40px 0 60px;
    font-family:var(--mono);
    font-size:11px;
    color:var(--text-dim);
    letter-spacing:0.06em;
  }

  @media (max-width:640px){
    .hero-grid{ grid-template-columns:1fr; text-align:center; }
    .avatar-wrap{ margin:0 auto; }
    h1.name{ font-size:32px; }
  }

  @media (prefers-reduced-motion: reduce){
    html{ scroll-behavior:auto; }
  }

  a:focus-visible, .avatar:focus-visible{
    outline:2px solid var(--cyan);
    outline-offset:3px;
  }
</style>
</head>
<body>

<div class="wrap">

  <header class="hero">
    <div class="hero-grid">
      <div class="avatar-wrap">
        <div class="avatar">
          <img src="images/1x1 ID.jpg" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
        </div>
      </div>
      <div>
        <div class="tag">// student_developer.spec</div>
        <h1 class="name">Ernest James R. De Leon</h1>
        <div class="role">BSIT Student — Web &amp; Desktop Application Development</div>
        <p class="hero-desc">
          Building small, practical tools with Python, PHP, and the web — from
          Tkinter records systems to Laravel apps. Currently sharpening full-stack
          fundamentals one project at a time.
        </p>
      </div>
    </div>
  </header>

  <section class="section">
    <div class="section-head">
      <span class="section-num">01</span>
      <span class="section-title">Student Information</span>
    </div>
    <div class="panel">
      <div class="br"></div>
      <div class="spec-row">
        <span class="spec-label">Name</span>
        <span class="spec-value">Ernest James R. De Leon</span>
      </div>
      <div class="spec-row">
        <span class="spec-label">Student No.</span>
        <span class="spec-value">0124-0541</span>
      </div>
      <div class="spec-row">
        <span class="spec-label">Course</span>
        <span class="spec-value">BSIT</span>
      </div>
      <div class="spec-row">
        <span class="spec-label">Section</span>
        <span class="spec-value">BSIT 3C</span>
      </div>
      <div class="spec-row">
        <span class="spec-label">Subject</span>
        <span class="spec-value">ITST 302 — Client-Server Technologies</span>
      </div>
      <div class="spec-row">
        <span class="spec-label">Date</span>
        <span class="spec-value">{{ date('F j, Y') }}</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <span class="section-num">02</span>
      <span class="section-title">Skills</span>
    </div>
    <div class="skill-grid">
      <div class="skill-chip">Python / Tkinter</div>
      <div class="skill-chip">PHP / Laravel</div>
      <div class="skill-chip">HTML / CSS / JS</div>
      <div class="skill-chip">MySQL</div>
      <div class="skill-chip">Java (basic)</div>
      <div class="skill-chip">C# (basic)</div>
      <div class="skill-chip">Git / GitHub</div>
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <span class="section-num">03</span>
      <span class="section-title">Projects</span>
    </div>
    <div class="project-list">

      <div class="panel project">
        <div class="br"></div>
        <div class="project-top">
          <span class="project-name">MediMoms</span>
          <span class="project-tag">Desktop App</span>
        </div>
        <p class="project-desc">
          A midwife patient records system built to help streamline record-keeping
          for maternal care — designed with a fullscreen, split-panel login layout.
        </p>
        <div class="project-stack">python · tkinter · customtkinter · mysql</div>
      </div>

      <div class="panel project">
        <div class="br"></div>
        <div class="project-top">
          <span class="project-name">hello-laravel</span>
          <span class="project-tag">Web App</span>
        </div>
        <p class="project-desc">
          First Laravel application — environment setup, homepage customization,
          and an introduction to the framework's request lifecycle.
        </p>
        <div class="project-stack">php · laravel · blade · mysql</div>
      </div>

    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <span class="section-num">04</span>
      <span class="section-title">Contact</span>
    </div>
    <div class="contact-row">
      <div class="contact-item">GitHub: <a href="https://github.com/ejrdeleon" target="_blank" rel="noopener">ejrdeleon</a></div>
      <div class="contact-item">LinkedIn: <a href="https://www.linkedin.com/in/ernest-james-de-leon-8587b1321" target="_blank" rel="noopener">ernestjamesrdeleon</a></div>
    </div>
  </section>

</div>

</body>
</html>