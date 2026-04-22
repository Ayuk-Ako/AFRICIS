<?php
$pageTitle = "About Africis — Our Story & Mission";
$pageDesc  = "Learn about Africis — the team, mission and technology behind Africa's leading HR & Accounting software.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Main Stylesheet
       ========================================= */

    :root {
      --red: #cc0000;
      --red-dark: #a50000;
      --red-light: #e8001a;
      --blue: #003366;
      --blue-mid: #004d99;
      --blue-light: #e8f0fb;
      --accent: #ff6600;
      --gold: #f5a623;
      --white: #ffffff;
      --off-white: #f9f9fb;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-400: #9ca3af;
      --gray-600: #4b5563;
      --gray-800: #1f2937;
      --dark: #0a0f1e;

      --font-head: 'Sora', sans-serif;
      --font-body: 'Inter', sans-serif;

      --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
      --shadow-md: 0 4px 16px rgba(0,0,0,.12);
      --shadow-lg: 0 12px 40px rgba(0,0,0,.16);
      --shadow-xl: 0 24px 64px rgba(0,0,0,.20);

      --radius-sm: 6px;
      --radius-md: 12px;
      --radius-lg: 20px;
      --radius-xl: 32px;

      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-slow: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }
    body {
      font-family: var(--font-body);
      color: var(--gray-800);
      background: var(--white);
      line-height: 1.6;
      overflow-x: hidden;
    }
    img { max-width: 100%; height: auto; display: block; }
    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    h1, h2, h3, h4, h5 {
      font-family: var(--font-head);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.02em;
    }
    h1 { font-size: clamp(2.2rem, 5vw, 3.8rem); }
    h2 { font-size: clamp(1.8rem, 3.5vw, 2.8rem); }
    h3 { font-size: clamp(1.3rem, 2.5vw, 1.8rem); }
    h4 { font-size: 1.2rem; }
    p { font-size: 1rem; line-height: 1.75; color: var(--gray-600); }

    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .section { padding: 96px 0; }
    .section-sm { padding: 64px 0; }
    .section-title { text-align: center; margin-bottom: 64px; }
    .section-title p { max-width: 600px; margin: 16px auto 0; font-size: 1.1rem; }
    .text-red { color: var(--red) !important; }
    .text-blue { color: var(--blue) !important; }
    .bg-off-white { background: var(--off-white); }
    .fw-600 { font-weight: 600; }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 14px 32px;
      border-radius: 50px;
      font-family: var(--font-head);
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      border: 2px solid transparent;
      transition: var(--transition);
      white-space: nowrap;
      text-decoration: none;
    }
    .btn-primary {
      background: var(--red);
      color: var(--white);
      border-color: var(--red);
    }
    .btn-primary:hover {
      background: var(--red-dark);
      border-color: var(--red-dark);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(204,0,0,.35);
      color: var(--white);
    }
    .btn-secondary {
      background: transparent;
      color: var(--blue);
      border-color: var(--blue);
    }
    .btn-secondary:hover {
      background: var(--blue);
      color: var(--white);
      transform: translateY(-2px);
    }
    .btn-white {
      background: var(--white);
      color: var(--blue);
      border-color: var(--white);
    }
    .btn-white:hover {
      background: transparent;
      color: var(--white);
      transform: translateY(-2px);
    }
    .btn-sm { padding: 10px 22px; font-size: 0.875rem; }
    .btn-lg { padding: 18px 48px; font-size: 1.05rem; }

    /* =========================================
       NAVBAR COMPONENT STYLES
       ========================================= */

    /* Notification Bar */
    .notif-bar {
      background: var(--blue);
      color: var(--white);
      text-align: center;
      padding: 10px 24px;
      font-size: 0.875rem;
      font-family: var(--font-head);
      position: relative;
      z-index: 1010;
    }
    .notif-bar a { color: var(--gold); font-weight: 600; text-decoration: none; }
    .notif-bar a:hover { text-decoration: underline; }

    /* Navbar */
    .navbar-custom {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: var(--white);
      border-bottom: 1px solid var(--gray-200);
      transition: var(--transition);
    }
    .navbar-custom.scrolled { box-shadow: var(--shadow-md); }
    .navbar-custom .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .navbar-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 72px;
      gap: 24px;
    }
    .navbar-logo { text-decoration: none; flex-shrink: 0; }
    .navbar-logo .logo-text {
      font-family: var(--font-head);
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--blue);
      letter-spacing: -0.04em;
    }
    .navbar-logo .logo-text span { color: var(--red); }

    .navbar-nav {
      display: flex;
      align-items: center;
      gap: 4px;
      flex: 1;
      margin: 0;
      padding: 0;
      list-style: none;
      justify-content: flex-start;
    }
    .nav-item { position: relative; display: inline-block; }
    .nav-link {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 12px;
      border-radius: var(--radius-sm);
      font-family: var(--font-head);
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--gray-800);
      transition: var(--transition);
      white-space: nowrap;
      text-decoration: none;
      cursor: pointer;
    }
    .nav-link i { font-size: 0.75rem; color: var(--gray-400); transition: var(--transition); }
    .nav-link:hover, .nav-link.active { color: var(--red); background: rgba(204,0,0,.06); }
    .nav-link:hover i, .nav-link.active i { color: var(--red); }
    .nav-item:hover > .nav-link i { transform: rotate(180deg); }

    /* Mega dropdown */
    .dropdown-mega {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      transform: translateY(-8px);
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-xl);
      padding: 24px 20px;
      min-width: 680px;
      width: max-content;
      max-width: 90vw;
      display: grid !important;
      grid-template-columns: repeat(3, 1fr) !important;
      grid-auto-flow: row !important;
      gap: 6px;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
    }
    .dropdown-simple {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      transform: translateY(-8px);
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-xl);
      padding: 8px;
      min-width: 200px;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
    }
    .nav-item:hover .dropdown-mega,
    .nav-item:hover .dropdown-simple {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
      transform: translateY(0);
    }

    .dropdown-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 10px 12px;
      border-radius: var(--radius-sm);
      transition: var(--transition);
      cursor: pointer;
      text-decoration: none;
      color: inherit;
      width: 100%;
    }
    .dropdown-item:hover { background: var(--off-white); }
    .dropdown-item .icon {
      width: 40px;
      height: 40px;
      border-radius: var(--radius-sm);
      background: var(--blue-light);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: var(--blue);
      font-size: 1.1rem;
    }
    .dropdown-item .icon i { font-size: 1.1rem; }
    .dropdown-item .icon.red-icon { background: rgba(204,0,0,.08); color: var(--red); }
    .dropdown-item div { flex: 1; }
    .dropdown-item strong { display: block; font-size: 0.85rem; font-family: var(--font-head); color: var(--gray-800); margin-bottom: 2px; }
    .dropdown-item span { display: block; font-size: 0.72rem; color: var(--gray-400); line-height: 1.3; }
    .dropdown-simple a {
      display: block;
      padding: 10px 14px;
      border-radius: var(--radius-sm);
      font-size: 0.875rem;
      font-family: var(--font-head);
      color: var(--gray-800);
      transition: var(--transition);
      text-decoration: none;
      white-space: nowrap;
    }
    .dropdown-simple a:hover { background: var(--off-white); color: var(--red); }

    .navbar-actions {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 0;
    }

    /* Hamburger */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      padding: 8px;
      background: none;
      border: none;
    }
    .hamburger span {
      width: 24px;
      height: 2px;
      background: var(--gray-800);
      border-radius: 2px;
      transition: var(--transition);
      display: block;
    }
    .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

    /* Mobile Menu */
    .mobile-menu {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: var(--white);
      z-index: 999;
      padding: 80px 24px 40px;
      overflow-y: auto;
      transform: translateX(100%);
      transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .mobile-menu.open { transform: translateX(0); }
    .mobile-menu ul { list-style: none; padding: 0; margin: 0; }
    .mobile-menu .nav-link { font-size: 1.1rem; padding: 14px 0; border-bottom: 1px solid var(--gray-200); justify-content: flex-start; white-space: normal; width: 100%; }
    .mobile-menu .nav-link i { width: 28px; font-size: 1.1rem; color: var(--blue); }
    .mobile-menu-close {
      position: absolute;
      top: 20px; right: 20px;
      font-size: 1.8rem;
      cursor: pointer;
      color: var(--gray-800);
      background: none;
      border: none;
      width: 44px;
      height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: var(--transition);
    }
    .mobile-menu-close:hover { background: var(--gray-100); color: var(--red); }

    /* Page Header */
    .page-header {
      background: linear-gradient(135deg, var(--dark) 0%, var(--blue) 100%);
      padding: 80px 0 80px;
      position: relative;
      overflow: hidden;
    }
    .page-header::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 80px;
      background: var(--white);
      clip-path: ellipse(55% 100% at 50% 100%);
    }
    .page-header h1 { color: var(--white); margin-bottom: 16px; }
    .page-header p { color: rgba(255,255,255,.7); max-width: 560px; font-size: 1.1rem; }
    .page-header .breadcrumb {
      display: flex; gap: 8px; align-items: center;
      margin-bottom: 20px; font-size: 0.85rem;
    }
    .page-header .breadcrumb a { color: rgba(255,255,255,.5); transition: var(--transition); text-decoration: none; }
    .page-header .breadcrumb a:hover { color: var(--white); }
    .page-header .breadcrumb .sep { color: rgba(255,255,255,.3); }

    /* Service Cards */
    .service-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 36px 32px;
      transition: var(--transition);
      height: 100%;
      position: relative;
      overflow: hidden;
    }
    .service-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--red), var(--blue));
      transform: scaleX(0);
      transform-origin: left;
      transition: var(--transition);
    }
    .service-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); border-color: transparent; }
    .service-card:hover::before { transform: scaleX(1); }
    .service-icon {
      width: 56px; height: 56px;
      border-radius: var(--radius-md);
      background: var(--blue-light);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 20px;
      color: var(--blue);
      transition: var(--transition);
    }
    .service-card:hover .service-icon { background: var(--blue); color: var(--white); }

    /* Segment Feature */
    .segment-feature {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 0;
      border-bottom: 1px solid var(--gray-200);
      font-size: 0.9rem; font-weight: 500;
    }
    .segment-feature:last-child { border: none; }
    .segment-feature .check {
      width: 24px; height: 24px;
      border-radius: 50%;
      background: rgba(16,185,129,.12);
      color: #059669;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.75rem;
      flex-shrink: 0;
    }

    /* CTA Banner */
    .cta-banner {
      background: linear-gradient(135deg, var(--blue) 0%, var(--dark) 100%);
      border-radius: var(--radius-xl);
      padding: 80px 64px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .cta-banner::before {
      content: '';
      position: absolute;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: rgba(204,0,0,.15);
      top: -200px; right: -100px;
      pointer-events: none;
    }
    .cta-banner h2 { color: var(--white); margin-bottom: 16px; }
    .cta-banner p { color: rgba(255,255,255,.7); margin-bottom: 40px; font-size: 1.1rem; max-width: 560px; margin-left: auto; margin-right: auto; }
    .cta-banner .btn-group { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

    /* Footer */
    .footer {
      background: var(--dark);
      color: rgba(255,255,255,.65);
      padding: 80px 0 0;
    }
    .footer-brand .logo-text { font-family: var(--font-head); font-size: 1.8rem; font-weight: 800; color: var(--white); letter-spacing: -0.04em; }
    .footer-brand .logo-text span { color: var(--red); }
    .footer-brand p { margin-top: 16px; font-size: 0.875rem; max-width: 280px; line-height: 1.7; color: rgba(255,255,255,.5); }
    .footer-social { display: flex; gap: 12px; margin-top: 24px; }
    .footer-social a {
      width: 36px; height: 36px;
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.85rem;
      color: rgba(255,255,255,.5);
      transition: var(--transition);
      text-decoration: none;
    }
    .footer-social a:hover { background: var(--red); border-color: var(--red); color: var(--white); }
    .footer-col h5 {
      font-family: var(--font-head);
      font-size: 0.8rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--white);
      margin-bottom: 20px;
    }
    .footer-col ul li { margin-bottom: 10px; }
    .footer-col ul li a {
      font-size: 0.875rem;
      color: rgba(255,255,255,.5);
      transition: var(--transition);
      text-decoration: none;
    }
    .footer-col ul li a:hover { color: var(--white); padding-left: 4px; }
    .footer-bottom {
      margin-top: 64px;
      padding: 24px 0;
      border-top: 1px solid rgba(255,255,255,.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      font-size: 0.8rem;
    }

    /* Scroll Reveal */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.revealed { opacity: 1; transform: translateY(0); }
    .reveal-left { opacity: 0; transform: translateX(-32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-right { opacity: 0; transform: translateX(32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-left.revealed, .reveal-right.revealed { opacity: 1; transform: translateX(0); }

    /* Responsive */
    @media (min-width: 992px) {
      .navbar-nav { display: flex !important; }
      .navbar-actions .btn { display: inline-flex !important; }
      .hamburger { display: none !important; }
      .mobile-menu { display: none !important; }
    }
    @media (max-width: 991px) {
      .navbar-nav { display: none !important; }
      .navbar-actions .btn:not(.btn-sm) { display: none !important; }
      .navbar-actions .btn-sm { display: inline-flex !important; }
      .hamburger { display: flex !important; }
      .mobile-menu { display: block !important; }
      .navbar-inner { height: 70px; }
      .cta-banner { padding: 48px 32px; }
    }
    @media (max-width: 767px) {
      .section { padding: 64px 0; }
      .footer-bottom { justify-content: center; text-align: center; }
    }
    @media (max-width: 576px) {
      .notif-bar { font-size: 0.8rem; padding: 10px 16px; }
      .navbar-logo .logo-text { font-size: 1.5rem; }
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'?>

<!-- Page Header -->
<div class="page-header">
  <div class="container" style="position:relative;z-index:2;">
    <div class="breadcrumb">
      <a href="../index.php">Home</a><span class="sep">/</span><span style="color:rgba(255,255,255,.7);">About Us</span>
    </div>
    <h1>About Africis</h1>
    <p>Our global business moves quickly, but we never forget that our clients, employees, and community make us who we are.</p>
  </div>
</div>

<!-- Mission -->
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Our Mission</p>
        <h2 style="margin-bottom:20px;">Powering Africa's workforce, one payslip at a time</h2>
        <p>Africis was born from a simple but powerful insight: African businesses deserved world-class HR and accounting software built specifically for their regulatory environment, their currencies, and their people.</p>
        <p style="margin-top:16px;">We built Africis to remove friction — so that business owners, HR teams and finance departments can focus on growing their organizations rather than navigating paperwork and compliance complexity.</p>
        <div style="margin-top:32px;display:flex;gap:24px;flex-wrap:wrap;">
          <div style="text-align:center;">
            <div style="font-family:var(--font-head);font-size:2rem;font-weight:800;color:var(--blue);">2016</div>
            <div style="font-size:.85rem;color:var(--gray-400);">Founded</div>
          </div>
          <div style="text-align:center;">
            <div style="font-family:var(--font-head);font-size:2rem;font-weight:800;color:var(--red);">25+</div>
            <div style="font-size:.85rem;color:var(--gray-400);">Countries</div>
          </div>
          <div style="text-align:center;">
            <div style="font-family:var(--font-head);font-size:2rem;font-weight:800;color:var(--blue);">5,000+</div>
            <div style="font-size:.85rem;color:var(--gray-400);">Clients</div>
          </div>
          <div style="text-align:center;">
            <div style="font-family:var(--font-head);font-size:2rem;font-weight:800;color:var(--red);">50+</div>
            <div style="font-size:.85rem;color:var(--gray-400);">Team Members</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:var(--off-white);border-radius:var(--radius-xl);padding:48px;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;border-radius:50%;background:rgba(0,51,102,.06);"></div>
          <blockquote style="font-family:var(--font-head);font-size:1.4rem;font-weight:600;color:var(--blue);line-height:1.4;margin-bottom:24px;">
            "We believe every African business deserves the same tools that global enterprises use — localized for Africa."
          </blockquote>
          <div style="display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--red));display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--font-head);font-weight:700;">F</div>
            <div>
              <strong style="display:block;font-family:var(--font-head);">Founder & CEO</strong>
              <span style="font-size:.875rem;color:var(--gray-400);">Sure Engineering & Technologies</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Our Values</p>
      <h2>What drives us every day</h2>
    </div>
    <div class="row g-4">
      <?php $values = [
        ['🌍','Africa First','Everything we build is designed with Africa\'s unique regulatory, economic and cultural context at the centre.'],
        ['⚡','Simplicity','We believe powerful software should be simple. If it\'s hard to use, it\'s not done yet.'],
        ['🔒','Trust & Security','We handle sensitive financial and personal data. We treat that responsibility with utmost seriousness.'],
        ['🤝','Partnership','We succeed when our clients succeed. Their growth is our growth.'],
        ['🚀','Innovation','We continuously evolve our platform to meet the changing needs of African businesses.'],
        ['❤️','People','Our clients\' employees are real people. We build tools that treat them with respect and dignity.'],
      ]; foreach ($values as [$icon,$title,$desc]): ?>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card">
          <div class="service-icon"><?= $icon ?></div>
          <h4><?= $title ?></h4>
          <p><?= $desc ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Who We Serve -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Who We Serve</p>
      <h2>Solutions for every kind<br>of African organization</h2>
    </div>
    <div class="row g-4">
      <?php $segments = [
        ['🏪','Small Business','From sole traders to growing SMEs, Africis scales with your ambitions.',['Payroll','Accounting','HR Management','Compliance']],
        ['🌱','Non-Profit / NGO','Help more people by spending less time on admin.',['Donor Accounting','Staff & Volunteer HR','Payroll','Regulatory Filing']],
        ['🏢','Enterprise','Multi-country, multi-entity operations handled with ease.',['Full ERP','Multi-country Payroll','CRM & Supply Chain','Advanced Analytics']],
      ]; foreach ($segments as [$icon,$name,$desc,$features]): ?>
      <div class="col-lg-4 reveal">
        <div class="service-card" style="text-align:center;">
          <div class="service-icon" style="margin:0 auto 20px;"><?= $icon ?></div>
          <h3 style="font-size:1.3rem;margin-bottom:10px;"><?= $name ?></h3>
          <p style="margin-bottom:20px;"><?= $desc ?></p>
          <?php foreach ($features as $f): ?>
          <div class="segment-feature" style="text-align:left;">
            <div class="check">✓</div><?= $f ?>
          </div>
          <?php endforeach; ?>
          <div style="margin-top:24px;">
            <a href="../contact.php" class="btn btn-secondary" style="width:100%;justify-content:center;">Learn More</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to transform your HR &amp; accounting?</h2>
      <p>Contact our team today and see why 5,000+ African businesses trust Africis.</p>
      <div class="btn-group">
        <a href="../contact.php" class="btn btn-white btn-lg">Contact Us Today</a>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="footer-brand">
          <div class="logo-text">Afric<span>is</span></div>
          <p>Easily hire, manage and pay global talents. All-in-one payroll, HR, accounting and ERP software built for Africa.</p>
          <div class="footer-social">
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-x-twitter"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Product</h5>
          <ul>
            <li><a href="../payroll.php">Payroll</a></li>
            <li><a href="../hr-services.php">HR Management</a></li>
            <li><a href="../financial.php">Accounting</a></li>
            <li><a href="../time-attendance.php">Time & Attendance</a></li>
            <li><a href="../compliance.php">Compliance</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Company</h5>
          <ul>
            <li><a href="about.php">About Africis</a></li>
            <li><a href="../jobs.php">Careers</a></li>
            <li><a href="../blog.php">News</a></li>
            <li><a href="../contact.php">Contact</a></li>
            <li><a href="../partner.php">Partner Program</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Resources</h5>
          <ul>
            <li><a href="../blog.php">Blog</a></li>
            <li><a href="../help-center.php">Help Center</a></li>
            <li><a href="../guides.php">Guides</a></li>
            <li><a href="../api-docs.php">API Docs</a></li>
            <li><a href="../status.php">Status</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Legal</h5>
          <ul>
            <li><a href="../privacy.php">Privacy Policy</a></li>
            <li><a href="../terms.php">Terms of Service</a></li>
            <li><a href="../cookies.php">Cookie Policy</a></li>
            <li><a href="../security.php">Security</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Sure Engineering & Technologies Ltd. All rights reserved.</span>
      <span><i class="fas fa-cube"></i> coWry ERP</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Mobile menu toggle
  const hamburger = document.getElementById('hamburgerBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  const closeBtn = document.getElementById('mobileCloseBtn');
  const navbar = document.getElementById('navbar');
  const body = document.body;

  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', function() {
      this.classList.toggle('open');
      mobileMenu.classList.toggle('open');
      body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : '';
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function() {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
        body.style.overflow = '';
      });
    }
  }

  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    if (navbar) {
      if (window.scrollY > 20) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }
  });

  // Close mobile menu on window resize
  window.addEventListener('resize', function() {
    if (window.innerWidth > 991) {
      if (mobileMenu && mobileMenu.classList.contains('open')) {
        if (hamburger) hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
        body.style.overflow = '';
      }
    }
  });

  // Close menu when link clicked
  document.querySelectorAll('.mobile-menu .nav-link').forEach(link => {
    link.addEventListener('click', function() {
      if (hamburger) hamburger.classList.remove('open');
      if (mobileMenu) mobileMenu.classList.remove('open');
      body.style.overflow = '';
    });
  });

  // Scroll reveal
  const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
      }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
  
  revealElements.forEach(el => observer.observe(el));
});
</script>
</body>
</html>