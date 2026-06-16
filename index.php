<!-- fix some stuff , the text is sqused make it perfect and normal , Browse by Category make it all 0 i will add mysql for this in future, same as for Recent Listings remove them i will add mysql for this in future make the footer a littil simple and add devolept by Farhan Islam Rafid -->





<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>CollegeMart — College Marketplace</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet"/>
<style>
  :root {
    --navy:    #003135;
    --teal:    #024950;
    --fire:    #964734;
    --cyan:    #0FA4AF;
    --sky:     #AFDDE5;
    --white:   #F0F8FA;
    --glass:   rgba(2,73,80,0.45);
    --glassborder: rgba(15,164,175,0.25);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { scroll-behavior: smooth; }

  body {
    background: var(--navy);
    color: var(--white);
    font-family: 'Space Grotesk', sans-serif;
    overflow-x: hidden;
  }

  /* ── SCROLLBAR ── */
  ::-webkit-scrollbar { width: 5px; }
  ::-webkit-scrollbar-track { background: var(--navy); }
  ::-webkit-scrollbar-thumb { background: var(--cyan); border-radius: 4px; }

  /* ── NAV ── */
  #navbar {
    position: fixed; top: 0; width: 100%; z-index: 999;
    padding: 18px 40px;
    transition: background 0.4s, backdrop-filter 0.4s, padding 0.3s;
  }
  #navbar.scrolled {
    background: rgba(0,49,53,0.88);
    backdrop-filter: blur(16px);
    padding: 10px 40px;
    border-bottom: 1px solid var(--glassborder);
  }
  .nav-inner { display:flex; align-items:center; justify-content:space-between; max-width:1280px; margin:0 auto; }
  .logo { font-family:'Syne',sans-serif; font-weight:800; font-size:1.5rem; color:var(--white); letter-spacing:-0.5px; text-decoration:none; }
  .logo span { color:var(--cyan); }
  .nav-links { display:flex; gap:36px; list-style:none; }
  .nav-links a { color: var(--sky); font-size:0.88rem; text-decoration:none; letter-spacing:0.04em; text-transform:uppercase; transition:color 0.2s; }
  .nav-links a:hover { color:var(--cyan); }
  .nav-cta { background:var(--fire); color:#fff; border:none; padding:10px 24px; border-radius:2px; font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:0.85rem; letter-spacing:0.05em; text-transform:uppercase; cursor:pointer; transition:background 0.25s, transform 0.2s; text-decoration:none; }
  .nav-cta:hover { background:#b35540; transform:translateY(-1px); color:#fff; }

  /* ── HERO ── */
  #hero {
    min-height:100vh; display:flex; flex-direction:column; align-items:flex-start; justify-content:flex-end;
    padding: 0 60px 90px;
    position:relative; overflow:hidden;
  }
  .hero-bg {
    position:absolute; inset:0; z-index:0;
    background: radial-gradient(ellipse 80% 60% at 60% 40%, #024950 0%, #003135 55%, #001a1c 100%);
  }
  /* animated teal rings */
  .ring {
    position:absolute; border-radius:50%; border:1px solid rgba(15,164,175,0.15);
    animation: expandRing 6s ease-out infinite;
    left:55%; top:48%; transform:translate(-50%,-50%);
  }
  .ring:nth-child(1){ width:300px; height:300px; animation-delay:0s;}
  .ring:nth-child(2){ width:540px; height:540px; animation-delay:1.4s;}
  .ring:nth-child(3){ width:780px; height:780px; animation-delay:2.8s;}
  .ring:nth-child(4){ width:1050px; height:1050px; animation-delay:4.2s;}
  @keyframes expandRing {
    0%  { opacity:0.6; transform:translate(-50%,-50%) scale(0.88); }
    80% { opacity:0.1; }
    100%{ opacity:0; transform:translate(-50%,-50%) scale(1.08); }
  }

  /* floating orb */
  .orb {
    position:absolute; right:18%; top:22%;
    width:340px; height:340px; border-radius:50%;
    background: radial-gradient(circle at 38% 38%, #0FA4AF 0%, #024950 55%, transparent 80%);
    filter:blur(60px); opacity:0.55;
    animation: floatOrb 8s ease-in-out infinite;
  }
  @keyframes floatOrb {
    0%,100%{ transform:translateY(0) scale(1); }
    50%    { transform:translateY(-28px) scale(1.06); }
  }

  .hero-eyebrow {
    position:relative; z-index:2;
    font-size:0.72rem; letter-spacing:0.22em; text-transform:uppercase;
    color:var(--cyan); margin-bottom:18px;
    display:flex; align-items:center; gap:10px;
  }
  .hero-eyebrow::before { content:''; display:block; width:28px; height:1px; background:var(--cyan); }

  .hero-headline {
    position:relative; z-index:2;
    font-family:'Syne',sans-serif; font-weight:800;
    font-size:clamp(3rem,7vw,6.2rem); line-height:1.0;
    color:var(--white); max-width:720px;
    letter-spacing:-2px;
  }
  .hero-headline .accent { color:var(--cyan); }
  .hero-headline .arrow { color:var(--fire); font-size:0.7em; display:inline-block; margin-left:8px; animation: arrowPulse 2s ease-in-out infinite; }
  @keyframes arrowPulse { 0%,100%{transform:translateX(0);} 50%{transform:translateX(10px);} }

  .hero-sub {
    position:relative; z-index:2;
    font-size:1.05rem; color:var(--sky); max-width:480px;
    margin-top:24px; line-height:1.65; font-weight:400;
  }

  .hero-actions { position:relative; z-index:2; margin-top:42px; display:flex; gap:16px; flex-wrap:wrap; }
  .btn-primary-cm {
    background:var(--cyan); color:var(--navy); border:none;
    padding:16px 38px; border-radius:2px; font-weight:700; font-size:0.92rem;
    letter-spacing:0.06em; text-transform:uppercase; cursor:pointer;
    transition:background 0.25s, transform 0.2s; text-decoration:none;
    display:inline-block;
  }
  .btn-primary-cm:hover { background:#0cc5d2; transform:translateY(-2px); color:var(--navy); }
  .btn-ghost-cm {
    background:transparent; color:var(--white);
    border:1px solid rgba(175,221,229,0.35);
    padding:16px 38px; border-radius:2px; font-weight:600; font-size:0.92rem;
    letter-spacing:0.06em; text-transform:uppercase; cursor:pointer;
    transition:border-color 0.25s, color 0.25s, transform 0.2s; text-decoration:none;
    display:inline-block;
  }
  .btn-ghost-cm:hover { border-color:var(--cyan); color:var(--cyan); transform:translateY(-2px); }

  .hero-stats {
    position:absolute; right:60px; bottom:90px; z-index:2;
    display:flex; flex-direction:column; gap:28px;
  }
  .stat-item { text-align:right; }
  .stat-num { font-family:'Syne',sans-serif; font-size:2rem; font-weight:800; color:var(--white); line-height:1; }
  .stat-label { font-size:0.72rem; color:var(--sky); letter-spacing:0.12em; text-transform:uppercase; margin-top:3px; }

  .scroll-hint {
    position:absolute; left:60px; bottom:40px; z-index:2;
    font-size:0.7rem; letter-spacing:0.2em; text-transform:uppercase; color:var(--sky);
    display:flex; align-items:center; gap:8px;
  }
  .scroll-hint::after {
    content:''; display:block; width:40px; height:1px; background:var(--sky);
    animation: scrollLine 2s ease-in-out infinite;
  }
  @keyframes scrollLine { 0%,100%{transform:scaleX(1);} 50%{transform:scaleX(1.5);} }

  /* ── SECTIONS GENERAL ── */
  section { padding: 110px 60px; max-width:1280px; margin:0 auto; }

  .section-eyebrow {
    font-size:0.7rem; letter-spacing:0.22em; text-transform:uppercase;
    color:var(--cyan); margin-bottom:14px; display:flex; align-items:center; gap:10px;
  }
  .section-eyebrow::before { content:''; display:block; width:20px; height:1px; background:var(--cyan); }
  .section-title { font-family:'Syne',sans-serif; font-weight:800; font-size:clamp(2rem,4vw,3.2rem); line-height:1.1; letter-spacing:-1px; }

  /* ── MARQUEE ── */
  .marquee-wrap { background:var(--teal); border-top:1px solid var(--glassborder); border-bottom:1px solid var(--glassborder); overflow:hidden; padding:16px 0; }
  .marquee-track { display:flex; gap:60px; animation: marqueeScroll 22s linear infinite; white-space:nowrap; width:max-content; }
  .marquee-track span { font-size:0.78rem; letter-spacing:0.18em; text-transform:uppercase; color:var(--sky); }
  .marquee-track .dot { color:var(--fire); font-size:1rem; line-height:1; }
  @keyframes marqueeScroll { from{transform:translateX(0);} to{transform:translateX(-50%);} }

  /* ── HOW IT WORKS ── */
  #how { background: linear-gradient(180deg, var(--navy) 0%, #001f22 100%); max-width:100%; padding:110px 60px; }
  #how .inner { max-width:1280px; margin:0 auto; }

  .steps-grid { display:grid; grid-template-columns: repeat(4,1fr); gap:2px; margin-top:64px; }
  .step-card {
    background:var(--glass); border:1px solid var(--glassborder);
    padding:40px 32px; position:relative; overflow:hidden;
    transition:background 0.3s, transform 0.3s;
    backdrop-filter:blur(8px);
  }
  .step-card:hover { background:rgba(15,164,175,0.12); transform:translateY(-4px); }
  .step-card::before {
    content:attr(data-n); font-family:'Syne',sans-serif; font-size:5rem; font-weight:800;
    color:rgba(15,164,175,0.08); position:absolute; top:-10px; right:16px; line-height:1;
  }
  .step-icon { width:48px; height:48px; background:rgba(15,164,175,0.15); border:1px solid var(--glassborder); border-radius:2px; display:flex; align-items:center; justify-content:center; margin-bottom:24px; }
  .step-icon i { color:var(--cyan); font-size:1.2rem; }
  .step-title { font-family:'Syne',sans-serif; font-weight:700; font-size:1.1rem; margin-bottom:12px; }
  .step-desc { color:var(--sky); font-size:0.88rem; line-height:1.65; }

  /* ── CATEGORIES ── */
  .categories-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:2px; margin-top:64px; }
  .cat-card {
    background:var(--glass); border:1px solid var(--glassborder);
    padding:36px 32px; display:flex; flex-direction:column; gap:14px;
    position:relative; overflow:hidden; cursor:pointer;
    transition:all 0.3s; backdrop-filter:blur(8px);
  }
  .cat-card:hover { background:rgba(15,164,175,0.14); }
  .cat-card:hover .cat-arrow { transform:translateX(6px); color:var(--cyan); }
  .cat-icon { font-size:2rem; }
  .cat-title { font-family:'Syne',sans-serif; font-weight:700; font-size:1.15rem; }
  .cat-count { color:var(--sky); font-size:0.82rem; letter-spacing:0.06em; }
  .cat-arrow { color:var(--fire); margin-top:auto; transition:transform 0.25s, color 0.25s; font-size:1.2rem; }
  .cat-card.featured { background:rgba(150,71,52,0.22); border-color:rgba(150,71,52,0.4); }
  .cat-card.featured:hover { background:rgba(150,71,52,0.35); }

  /* ── LISTINGS ── */
  .listings-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-top:64px; }
  .listing-card {
    background:var(--glass); border:1px solid var(--glassborder);
    border-radius:2px; overflow:hidden; transition:transform 0.3s, box-shadow 0.3s;
    backdrop-filter:blur(8px);
  }
  .listing-card:hover { transform:translateY(-6px); box-shadow:0 20px 60px rgba(15,164,175,0.15); }
  .listing-thumb {
    height:160px; display:flex; align-items:center; justify-content:center;
    font-size:3.5rem; background:rgba(2,73,80,0.7);
    border-bottom:1px solid var(--glassborder);
  }
  .listing-body { padding:20px; }
  .listing-tag { font-size:0.68rem; letter-spacing:0.14em; text-transform:uppercase; color:var(--cyan); margin-bottom:8px; }
  .listing-name { font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; margin-bottom:6px; }
  .listing-meta { color:var(--sky); font-size:0.8rem; margin-bottom:14px; }
  .listing-footer { display:flex; align-items:center; justify-content:space-between; }
  .listing-price { font-family:'Syne',sans-serif; font-weight:800; font-size:1.2rem; color:var(--white); }
  .listing-price.free { color:var(--cyan); }
  .listing-price.exchange { color:var(--sky); font-size:0.9rem; }
  .listing-btn { background:none; border:1px solid var(--glassborder); color:var(--sky); padding:7px 16px; border-radius:2px; font-size:0.78rem; cursor:pointer; transition:all 0.2s; }
  .listing-btn:hover { border-color:var(--cyan); color:var(--cyan); }
  .badge-free { background:rgba(15,164,175,0.2); color:var(--cyan); font-size:0.65rem; padding:2px 8px; border-radius:2px; letter-spacing:0.1em; text-transform:uppercase; }
  .badge-hot { background:rgba(150,71,52,0.3); color:#e07760; font-size:0.65rem; padding:2px 8px; border-radius:2px; letter-spacing:0.1em; text-transform:uppercase; }

  /* ── TRUST STRIP ── */
  #trust { background:var(--teal); max-width:100%; padding:80px 60px; border-top:1px solid var(--glassborder); border-bottom:1px solid var(--glassborder); }
  #trust .inner { max-width:1280px; margin:0 auto; display:grid; grid-template-columns:repeat(4,1fr); gap:40px; }
  .trust-item { text-align:center; }
  .trust-icon { width:56px; height:56px; background:rgba(15,164,175,0.12); border:1px solid var(--glassborder); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; }
  .trust-icon i { color:var(--cyan); font-size:1.3rem; }
  .trust-title { font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; margin-bottom:6px; }
  .trust-desc { color:var(--sky); font-size:0.83rem; line-height:1.55; }

  /* ── CTA BANNER ── */
  #cta-banner { max-width:100%; padding:0; background:var(--navy); }
  .cta-inner {
    max-width:1280px; margin:0 auto; padding:110px 60px;
    display:grid; grid-template-columns:1fr auto; align-items:center; gap:60px;
    border-top:1px solid var(--glassborder);
  }
  .cta-title { font-family:'Syne',sans-serif; font-weight:800; font-size:clamp(2rem,4vw,3.4rem); line-height:1.1; letter-spacing:-1px; }
  .cta-title .fire { color:var(--fire); }
  .cta-sub { color:var(--sky); margin-top:14px; font-size:0.95rem; line-height:1.6; max-width:500px; }
  .cta-form { display:flex; flex-direction:column; gap:12px; min-width:320px; }
  .cta-input {
    background:var(--glass); border:1px solid var(--glassborder); color:var(--white);
    padding:14px 20px; border-radius:2px; font-family:'Space Grotesk',sans-serif; font-size:0.9rem;
    outline:none; backdrop-filter:blur(8px); transition:border-color 0.2s;
  }
  .cta-input::placeholder { color:rgba(175,221,229,0.45); }
  .cta-input:focus { border-color:var(--cyan); }

  /* ── FOOTER ── */
  footer { background:#001a1c; border-top:1px solid var(--glassborder); padding:60px 60px 40px; }
  .footer-inner { max-width:1280px; margin:0 auto; }
  .footer-top { display:grid; grid-template-columns:1.6fr 1fr 1fr 1fr; gap:60px; margin-bottom:60px; }
  .footer-brand .logo { font-size:1.6rem; display:block; margin-bottom:16px; }
  .footer-brand p { color:var(--sky); font-size:0.85rem; line-height:1.65; max-width:260px; }
  .footer-col h5 { font-family:'Syne',sans-serif; font-weight:700; font-size:0.85rem; letter-spacing:0.1em; text-transform:uppercase; color:var(--white); margin-bottom:20px; }
  .footer-col ul { list-style:none; display:flex; flex-direction:column; gap:10px; }
  .footer-col ul li a { color:var(--sky); font-size:0.85rem; text-decoration:none; transition:color 0.2s; }
  .footer-col ul li a:hover { color:var(--cyan); }
  .footer-bottom { border-top:1px solid var(--glassborder); padding-top:30px; display:flex; align-items:center; justify-content:space-between; }
  .footer-bottom p { color:rgba(175,221,229,0.5); font-size:0.78rem; }
  .social-icons { display:flex; gap:14px; }
  .social-icons a { width:36px; height:36px; border:1px solid var(--glassborder); border-radius:2px; display:flex; align-items:center; justify-content:center; color:var(--sky); text-decoration:none; transition:all 0.2s; }
  .social-icons a:hover { border-color:var(--cyan); color:var(--cyan); }

  /* ── REVEAL ANIMATION ── */
  .reveal { opacity:0; transform:translateY(36px); transition:opacity 0.75s ease, transform 0.75s ease; }
  .reveal.visible { opacity:1; transform:translateY(0); }
  .reveal-delay-1 { transition-delay:0.1s; }
  .reveal-delay-2 { transition-delay:0.22s; }
  .reveal-delay-3 { transition-delay:0.34s; }
  .reveal-delay-4 { transition-delay:0.46s; }

  /* ── RESPONSIVE ── */
  @media(max-width:1024px){
    .steps-grid { grid-template-columns:repeat(2,1fr); }
    .categories-grid { grid-template-columns:repeat(2,1fr); }
    .listings-grid { grid-template-columns:repeat(2,1fr); }
    .footer-top { grid-template-columns:1fr 1fr; }
    .cta-inner { grid-template-columns:1fr; }
    #trust .inner { grid-template-columns:repeat(2,1fr); }
  }
  @media(max-width:640px){
    #hero { padding:0 24px 80px; }
    section { padding:80px 24px; }
    .steps-grid, .categories-grid, .listings-grid { grid-template-columns:1fr; }
    .hero-stats { display:none; }
    #navbar { padding:14px 24px; }
    .nav-links { display:none; }
    .footer-top { grid-template-columns:1fr; }
    footer { padding:60px 24px 40px; }
    #trust .inner { grid-template-columns:1fr; }
    #how, #trust, #cta-banner { padding:80px 24px; }
    .cta-inner { padding:80px 24px; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav id="navbar">
  <div class="nav-inner">
    <a class="logo" href="#">College<span>Mart</span></a>
    <ul class="nav-links">
      <li><a href="#how">How It Works</a></li>
      <li><a href="#categories">Browse</a></li>
      <li><a href="#listings">Listings</a></li>
      <li><a href="#trust">Safety</a></li>
    </ul>
    <a href="#cta-banner" class="nav-cta">Post Item</a>
  </div>
</nav>

<!-- HERO -->
<section id="hero">
  <div class="hero-bg">
    <div class="ring"></div>
    <div class="ring"></div>
    <div class="ring"></div>
    <div class="ring"></div>
    <div class="orb"></div>
  </div>

  <p class="hero-eyebrow">+ Introducing CollegeMart</p>
  <h1 class="hero-headline">
    A New <span class="arrow">→</span><br>
    <span class="accent">Generation</span><br>
    of Campus Trade
  </h1>
  <p class="hero-sub">
    Buy, sell, exchange, or donate within your campus community — safely, instantly, and for free.
  </p>
  <div class="hero-actions">
    <a href="#listings" class="btn-primary-cm">Explore Listings</a>
    <a href="#how" class="btn-ghost-cm">How It Works</a>
  </div>

  <div class="hero-stats">
    <div class="stat-item">
      <div class="stat-num" data-target="4200">0</div>
      <div class="stat-label">Active Students</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" data-target="1800">0</div>
      <div class="stat-label">Items Listed</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" data-target="320">0</div>
      <div class="stat-label">Donations Made</div>
    </div>
  </div>

  <p class="scroll-hint">Scroll</p>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <span>Textbooks</span><span class="dot">✦</span>
    <span>Electronics</span><span class="dot">✦</span>
    <span>Lab Equipment</span><span class="dot">✦</span>
    <span>Hostel Essentials</span><span class="dot">✦</span>
    <span>Clothing</span><span class="dot">✦</span>
    <span>Bicycles</span><span class="dot">✦</span>
    <span>Musical Instruments</span><span class="dot">✦</span>
    <span>Art Supplies</span><span class="dot">✦</span>
    <span>Sports Gear</span><span class="dot">✦</span>
    <span>Furniture</span><span class="dot">✦</span>
    <span>Free Donations</span><span class="dot">✦</span>
    <!-- duplicate for seamless loop -->
    <span>Textbooks</span><span class="dot">✦</span>
    <span>Electronics</span><span class="dot">✦</span>
    <span>Lab Equipment</span><span class="dot">✦</span>
    <span>Hostel Essentials</span><span class="dot">✦</span>
    <span>Clothing</span><span class="dot">✦</span>
    <span>Bicycles</span><span class="dot">✦</span>
    <span>Musical Instruments</span><span class="dot">✦</span>
    <span>Art Supplies</span><span class="dot">✦</span>
    <span>Sports Gear</span><span class="dot">✦</span>
    <span>Furniture</span><span class="dot">✦</span>
    <span>Free Donations</span><span class="dot">✦</span>
  </div>
</div>

<!-- HOW IT WORKS -->
<div id="how">
  <div class="inner">
    <p class="section-eyebrow reveal">Of Peer-to-Peer Campus Commerce</p>
    <h2 class="section-title reveal reveal-delay-1">How CollegeMart<br>Works for You</h2>

    <div class="steps-grid">
      <div class="step-card reveal reveal-delay-1" data-n="01">
        <div class="step-icon"><i class="fas fa-user-graduate"></i></div>
        <div class="step-title">Sign Up with College ID</div>
        <div class="step-desc">Verify your student email to join your campus marketplace. Only verified students can buy or sell.</div>
      </div>
      <div class="step-card reveal reveal-delay-2" data-n="02">
        <div class="step-icon"><i class="fas fa-camera"></i></div>
        <div class="step-title">List Your Item</div>
        <div class="step-desc">Snap a photo, set a price or mark it free. Listings go live instantly across your campus feed.</div>
      </div>
      <div class="step-card reveal reveal-delay-3" data-n="03">
        <div class="step-icon"><i class="fas fa-comments"></i></div>
        <div class="step-title">Chat & Negotiate</div>
        <div class="step-desc">Message within the platform. No phone numbers needed. Keep everything safe and traceable.</div>
      </div>
      <div class="step-card reveal reveal-delay-4" data-n="04">
        <div class="step-icon"><i class="fas fa-handshake"></i></div>
        <div class="step-title">Meet on Campus</div>
        <div class="step-desc">Exchange safely at campus meet points. Rate your peer after the deal for a trusted community.</div>
      </div>
    </div>
  </div>
</div>

<!-- CATEGORIES -->
<section id="categories">
  <p class="section-eyebrow reveal">What Students Need Most</p>
  <h2 class="section-title reveal reveal-delay-1">Browse by Category</h2>

  <div class="categories-grid" style="margin-top:64px;">
    <div class="cat-card featured reveal reveal-delay-1">
      <span class="cat-icon">📚</span>
      <div class="cat-title">Textbooks & Notes</div>
      <div class="cat-count">482 listings</div>
      <div class="cat-arrow">→</div>
    </div>
    <div class="cat-card reveal reveal-delay-2">
      <span class="cat-icon">💻</span>
      <div class="cat-title">Electronics & Gadgets</div>
      <div class="cat-count">314 listings</div>
      <div class="cat-arrow">→</div>
    </div>
    <div class="cat-card reveal reveal-delay-3">
      <span class="cat-icon">🛋️</span>
      <div class="cat-title">Hostel & Furniture</div>
      <div class="cat-count">196 listings</div>
      <div class="cat-arrow">→</div>
    </div>
    <div class="cat-card reveal reveal-delay-1">
      <span class="cat-icon">👕</span>
      <div class="cat-title">Clothing & Accessories</div>
      <div class="cat-count">271 listings</div>
      <div class="cat-arrow">→</div>
    </div>
    <div class="cat-card reveal reveal-delay-2">
      <span class="cat-icon">🚲</span>
      <div class="cat-title">Bicycles & Transport</div>
      <div class="cat-count">88 listings</div>
      <div class="cat-arrow">→</div>
    </div>
    <div class="cat-card reveal reveal-delay-3">
      <span class="cat-icon">🎁</span>
      <div class="cat-title">Free Donations</div>
      <div class="cat-count">320 listings</div>
      <div class="cat-arrow">→</div>
    </div>
  </div>
</section>

<!-- LISTINGS -->
<section id="listings" style="padding-top:0;">
  <p class="section-eyebrow reveal">Campus Picks</p>
  <h2 class="section-title reveal reveal-delay-1">Recent Listings</h2>

  <div class="listings-grid">

    <div class="listing-card reveal reveal-delay-1">
      <div class="listing-thumb">📗</div>
      <div class="listing-body">
        <div class="listing-tag">Textbook <span class="badge-hot">Popular</span></div>
        <div class="listing-name">Engineering Mathematics Vol. III</div>
        <div class="listing-meta">3rd Year · Good Condition · DU Campus</div>
        <div class="listing-footer">
          <div class="listing-price">৳ 320</div>
          <button class="listing-btn">View</button>
        </div>
      </div>
    </div>

    <div class="listing-card reveal reveal-delay-2">
      <div class="listing-thumb">💻</div>
      <div class="listing-body">
        <div class="listing-tag">Electronics</div>
        <div class="listing-name">HP Laptop i5 8th Gen</div>
        <div class="listing-meta">2 yrs old · Minor scratches · BUET</div>
        <div class="listing-footer">
          <div class="listing-price">৳ 22,000</div>
          <button class="listing-btn">View</button>
        </div>
      </div>
    </div>

    <div class="listing-card reveal reveal-delay-3">
      <div class="listing-thumb">🎸</div>
      <div class="listing-body">
        <div class="listing-tag">Instrument <span class="badge-free">Free</span></div>
        <div class="listing-name">Acoustic Guitar (Yamaha F310)</div>
        <div class="listing-meta">Exchange welcome · NSU Campus</div>
        <div class="listing-footer">
          <div class="listing-price exchange">Exchange / Free</div>
          <button class="listing-btn">View</button>
        </div>
      </div>
    </div>

    <div class="listing-card reveal reveal-delay-1">
      <div class="listing-thumb">🛏️</div>
      <div class="listing-body">
        <div class="listing-tag">Hostel Essentials</div>
        <div class="listing-name">Study Table + Chair Set</div>
        <div class="listing-meta">Moving out sale · IUT Campus</div>
        <div class="listing-footer">
          <div class="listing-price">৳ 1,800</div>
          <button class="listing-btn">View</button>
        </div>
      </div>
    </div>

    <div class="listing-card reveal reveal-delay-2">
      <div class="listing-thumb">📷</div>
      <div class="listing-body">
        <div class="listing-tag">Electronics <span class="badge-hot">Hot</span></div>
        <div class="listing-name">Canon EOS M50 Camera</div>
        <div class="listing-meta">Barely used · with lenses · BRAC Univ.</div>
        <div class="listing-footer">
          <div class="listing-price">৳ 35,000</div>
          <button class="listing-btn">View</button>
        </div>
      </div>
    </div>

    <div class="listing-card reveal reveal-delay-3">
      <div class="listing-thumb">🚲</div>
      <div class="listing-body">
        <div class="listing-tag">Transport <span class="badge-free">Donate</span></div>
        <div class="listing-name">Mountain Bicycle</div>
        <div class="listing-meta">Free for a student in need · JU Campus</div>
        <div class="listing-footer">
          <div class="listing-price free">FREE</div>
          <button class="listing-btn">Claim</button>
        </div>
      </div>
    </div>

  </div>

  <div style="text-align:center; margin-top:48px;" class="reveal">
    <a href="#" class="btn-ghost-cm">View All Listings →</a>
  </div>
</section>

<!-- TRUST STRIP -->
<div id="trust">
  <div class="inner">
    <div class="trust-item reveal">
      <div class="trust-icon"><i class="fas fa-shield-alt"></i></div>
      <div class="trust-title">Verified Students Only</div>
      <div class="trust-desc">College email verification keeps every transaction within your trusted campus network.</div>
    </div>
    <div class="trust-item reveal reveal-delay-1">
      <div class="trust-icon"><i class="fas fa-map-marker-alt"></i></div>
      <div class="trust-title">Campus Meet Points</div>
      <div class="trust-desc">Designated safe exchange zones on campus — no need to share your address.</div>
    </div>
    <div class="trust-item reveal reveal-delay-2">
      <div class="trust-icon"><i class="fas fa-star"></i></div>
      <div class="trust-title">Peer Rating System</div>
      <div class="trust-desc">Rate buyers and sellers after every deal. Build trust, spot bad actors early.</div>
    </div>
    <div class="trust-item reveal reveal-delay-3">
      <div class="trust-icon"><i class="fas fa-ban"></i></div>
      <div class="trust-title">Zero Hidden Fees</div>
      <div class="trust-desc">CollegeMart is 100% free for students. No commissions, no subscriptions.</div>
    </div>
  </div>
</div>

<!-- CTA BANNER -->
<div id="cta-banner">
  <div class="cta-inner">
    <div>
      <h2 class="cta-title reveal">Ready to <span class="fire">Declutter</span><br>or Find a Deal?</h2>
      <p class="cta-sub reveal reveal-delay-1">Join 4,200+ students already trading smarter on campus. Post your first item in under 2 minutes.</p>
    </div>
    <div class="cta-form reveal reveal-delay-2">
      <input class="cta-input" type="email" placeholder="your@university.edu"/>
      <a href="#" class="btn-primary-cm" style="text-align:center;">Get Early Access →</a>
      <p style="font-size:0.74rem; color:var(--sky); text-align:center;">Free forever for students. No credit card needed.</p>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <a class="logo" href="#">College<span style="color:var(--cyan)">Mart</span></a>
        <p>A safe campus marketplace where students buy, sell, exchange, and donate within their university community.</p>
        <div class="social-icons" style="margin-top:24px;">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-discord"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <h5>Marketplace</h5>
        <ul>
          <li><a href="#">Browse Listings</a></li>
          <li><a href="#">Post an Item</a></li>
          <li><a href="#">Free Donations</a></li>
          <li><a href="#">Exchange Deals</a></li>
          <li><a href="#">Wanted Board</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Support</h5>
        <ul>
          <li><a href="#">Safety Tips</a></li>
          <li><a href="#">Report a User</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Contact Us</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Company</h5>
        <ul>
          <li><a href="#">About CollegeMart</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Use</a></li>
          <li><a href="#">Partner University</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2025 CollegeMart. Built for students, by students.</p>
      <p style="color:rgba(175,221,229,0.4); font-size:0.75rem;">A New Generation of Campus Commerce</p>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
// ── NAV SCROLL EFFECT
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
});

// ── COUNTER ANIMATION
function animateCounter(el, target) {
  let start = 0;
  const duration = 1800;
  const step = (timestamp) => {
    if (!start) start = timestamp;
    const progress = Math.min((timestamp - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.floor(eased * target).toLocaleString() + '+';
    if (progress < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
}

// ── INTERSECTION OBSERVER for reveal + counters
const revealEls = document.querySelectorAll('.reveal');
const counterEls = document.querySelectorAll('[data-target]');
let countersStarted = false;

const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.12 });

revealEls.forEach(el => observer.observe(el));

// counter observer
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting && !countersStarted) {
      countersStarted = true;
      counterEls.forEach(el => animateCounter(el, parseInt(el.dataset.target)));
    }
  });
}, { threshold: 0.5 });

const heroStats = document.querySelector('.hero-stats');
if (heroStats) counterObserver.observe(heroStats);

// ── SMOOTH PARALLAX on hero rings
window.addEventListener('scroll', () => {
  const scrollY = window.scrollY;
  document.querySelectorAll('.ring').forEach((r, i) => {
    r.style.transform = `translate(-50%, calc(-50% + ${scrollY * (0.06 + i * 0.03)}px))`;
  });
  const orb = document.querySelector('.orb');
  if (orb) orb.style.transform = `translateY(${scrollY * 0.12}px)`;
});
</script>
</body>
</html>
