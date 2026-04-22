<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Africis — Web-based HR & Accounting Software for Africa</title>
  <meta name="description" content="Easily hire, manage and pay global talents. All-in-one payroll, HR, accounting and ERP software built for Africa.">
  <meta property="og:title" content="Africis — Web-based HR & Accounting Software for Africa">
  <meta property="og:description" content="Easily hire, manage and pay global talents. All-in-one payroll, HR, accounting and ERP software built for Africa.">
  <meta property="og:type" content="website">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Main Stylesheet
       Design inspired by ADP.com & MyWorkpay.com
       ========================================= */

    /* ─── CSS Variables ─── */
    :root {
      --red:        #cc0000;
      --red-dark:   #a50000;
      --red-light:  #e8001a;
      --blue:       #003366;
      --blue-mid:   #004d99;
      --blue-light: #e8f0fb;
      --accent:     #ff6600;
      --gold:       #f5a623;
      --white:      #ffffff;
      --off-white:  #f9f9fb;
      --gray-100:   #f3f4f6;
      --gray-200:   #e5e7eb;
      --gray-400:   #9ca3af;
      --gray-600:   #4b5563;
      --gray-800:   #1f2937;
      --dark:       #0a0f1e;

      --font-head:  'Sora', sans-serif;
      --font-body:  'Inter', sans-serif;

      --shadow-sm:  0 1px 3px rgba(0,0,0,.08);
      --shadow-md:  0 4px 16px rgba(0,0,0,.12);
      --shadow-lg:  0 12px 40px rgba(0,0,0,.16);
      --shadow-xl:  0 24px 64px rgba(0,0,0,.20);

      --radius-sm:  6px;
      --radius-md:  12px;
      --radius-lg:  20px;
      --radius-xl:  32px;

      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-slow: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ─── Reset & Base ─── */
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
    a  { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    /* ─── Typography ─── */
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
    p  { font-size: 1rem; line-height: 1.75; color: var(--gray-600); }

    /* ─── Utility ─── */
    .container      { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .section        { padding: 96px 0; }
    .section-sm     { padding: 64px 0; }
    .section-title  { text-align: center; margin-bottom: 64px; }
    .section-title p{ max-width: 600px; margin: 16px auto 0; font-size: 1.1rem; }
    .text-red       { color: var(--red) !important; }
    .text-blue      { color: var(--blue) !important; }
    .text-white     { color: var(--white) !important; }
    .bg-dark        { background: var(--dark); }
    .bg-blue        { background: var(--blue); }
    .bg-red         { background: var(--red); }
    .bg-off-white   { background: var(--off-white); }
    .fw-600         { font-weight: 600; }
    .fw-700         { font-weight: 700; }

    /* ─── Buttons ─── */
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
    .btn-ghost {
      background: transparent;
      color: var(--white);
      border-color: rgba(255,255,255,0.5);
    }
    .btn-ghost:hover {
      border-color: var(--white);
      background: rgba(255,255,255,0.1);
      color: var(--white);
    }
    .btn-sm { padding: 10px 22px; font-size: 0.875rem; }
    .btn-lg { padding: 18px 48px; font-size: 1.05rem; }

    

    /* ─── Hero ─── */
    .hero {
      position: relative;
      min-height: 88vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: linear-gradient(135deg, var(--dark) 0%, var(--blue) 60%, #001a4d 100%);
    }
    .hero-bg-grid {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none;
    }
    .hero-bg-blob {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      pointer-events: none;
    }
    .hero-bg-blob.blob1 {
      width: 600px; height: 600px;
      background: rgba(204,0,0,.2);
      top: -100px; right: -100px;
      animation: blobFloat 8s ease-in-out infinite;
    }
    .hero-bg-blob.blob2 {
      width: 400px; height: 400px;
      background: rgba(0,51,102,.4);
      bottom: -80px; left: -60px;
      animation: blobFloat 10s ease-in-out infinite reverse;
    }
    @keyframes blobFloat {
      0%, 100% { transform: translate(0, 0) scale(1); }
      33%       { transform: translate(20px, -30px) scale(1.05); }
      66%       { transform: translate(-15px, 20px) scale(0.95); }
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.2);
      border-radius: 50px;
      padding: 6px 16px;
      font-size: 0.8rem;
      font-family: var(--font-head);
      font-weight: 600;
      color: var(--gold);
      letter-spacing: 0.04em;
      text-transform: uppercase;
      margin-bottom: 24px;
      backdrop-filter: blur(8px);
    }
    .hero h1 { color: var(--white); margin-bottom: 24px; }
    .hero h1 span { color: var(--red-light); }
    .hero p {
      color: rgba(255,255,255,.75);
      font-size: 1.15rem;
      max-width: 540px;
      margin-bottom: 40px;
    }
    .hero-cta { display: flex; gap: 16px; flex-wrap: wrap; }
    .hero-stats {
      display: flex;
      gap: 48px;
      margin-top: 64px;
      padding-top: 48px;
      border-top: 1px solid rgba(255,255,255,.12);
    }
    .hero-stat .num {
      font-family: var(--font-head);
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--white);
      line-height: 1;
    }
    .hero-stat .num span { color: var(--red-light); }
    .hero-stat .label { font-size: 0.85rem; color: rgba(255,255,255,.55); margin-top: 4px; }

    .hero-visual {
      position: relative;
      z-index: 2;
    }
    .hero-card {
      background: rgba(255,255,255,.08);
      backdrop-filter: blur(16px);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: var(--radius-lg);
      padding: 28px;
      color: var(--white);
      animation: cardFloat 6s ease-in-out infinite;
    }
    @keyframes cardFloat {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-12px); }
    }
    .hero-card-inner {
      background: rgba(255,255,255,.06);
      border-radius: var(--radius-md);
      padding: 20px;
      margin-bottom: 16px;
    }
    .hero-card-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,.08);
      font-size: 0.85rem;
    }
    .hero-card-row:last-child { border: none; }
    .hero-card-row .badge-green {
      background: rgba(16,185,129,.2);
      color: #6ee7b7;
      padding: 2px 10px;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    .hero-card-row .badge-blue {
      background: rgba(59,130,246,.2);
      color: #93c5fd;
      padding: 2px 10px;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    .mini-card {
      position: absolute;
      background: var(--white);
      border-radius: var(--radius-md);
      padding: 16px 20px;
      box-shadow: var(--shadow-xl);
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .mini-card-1 { bottom: -24px; left: -40px; animation: miniFloat1 5s ease-in-out infinite; }
    .mini-card-2 { top: -20px; right: -30px; animation: miniFloat2 7s ease-in-out infinite; }
    @keyframes miniFloat1 {
      0%, 100% { transform: translateY(0) rotate(-2deg); }
      50%       { transform: translateY(-8px) rotate(-2deg); }
    }
    @keyframes miniFloat2 {
      0%, 100% { transform: translateY(0) rotate(2deg); }
      50%       { transform: translateY(8px) rotate(2deg); }
    }
    .mini-card .icon {
      width: 40px; height: 40px;
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem;
    }
    .mini-card .icon.red { background: rgba(204,0,0,.1); }
    .mini-card .icon.green { background: rgba(16,185,129,.1); }
    .mini-card strong { display: block; font-family: var(--font-head); font-size: 0.95rem; color: var(--gray-800); }
    .mini-card small { font-size: 0.75rem; color: var(--gray-400); }

    /* ─── Logo Strip ─── */
    .logo-strip { padding: 48px 0; border-bottom: 1px solid var(--gray-200); }
    .logo-strip-label {
      text-align: center;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--gray-400);
      margin-bottom: 32px;
    }
    .logo-strip-track {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 48px;
      flex-wrap: wrap;
    }
    .logo-strip-track span {
      font-family: var(--font-head);
      font-weight: 700;
      font-size: 1.1rem;
      color: var(--gray-400);
      letter-spacing: -0.03em;
      transition: var(--transition);
    }
    .logo-strip-track span:hover { color: var(--blue); }

    /* ─── Features / Services Cards ─── */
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
    .service-icon.red { background: rgba(204,0,0,.08); color: var(--red); }
    .service-card:hover .service-icon.red { background: var(--red); color: var(--white); }
    .service-card h4 { font-size: 1.15rem; margin-bottom: 10px; }
    .service-card p { font-size: 0.9rem; margin-bottom: 20px; }
    .card-link {
      font-family: var(--font-head);
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--red);
      display: flex; align-items: center; gap: 6px;
      transition: var(--transition);
      text-decoration: none;
    }
    .card-link:hover { gap: 10px; }

    /* ─── Segment Cards (Small/Enterprise/NPO) ─── */
    .segment-tabs { display: flex; gap: 8px; justify-content: center; margin-bottom: 40px; flex-wrap: wrap; }
    .segment-tab {
      padding: 10px 28px;
      border-radius: 50px;
      border: 2px solid var(--gray-200);
      font-family: var(--font-head);
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      transition: var(--transition);
      background: transparent;
    }
    .segment-tab.active, .segment-tab:hover {
      background: var(--blue);
      border-color: var(--blue);
      color: var(--white);
    }
    .segment-panel { display: none; }
    .segment-panel.active { display: block; animation: fadeIn 0.4s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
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

    /* ─── Stats / Metrics ─── */
    .metric-card {
      text-align: center;
      padding: 40px 24px;
    }
    .metric-card .num {
      font-family: var(--font-head);
      font-size: 3rem;
      font-weight: 800;
      color: var(--white);
      line-height: 1;
      margin-bottom: 8px;
    }
    .metric-card .num span { color: var(--gold); }
    .metric-card p { color: rgba(255,255,255,.7); font-size: 0.9rem; }

    /* ─── Testimonials ─── */
    .testimonial-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 36px;
      transition: var(--transition);
      position: relative;
    }
    .testimonial-card::before {
      content: '\201C';
      position: absolute;
      top: 24px; right: 28px;
      font-size: 5rem;
      color: var(--gray-200);
      font-family: Georgia, serif;
      line-height: 1;
    }
    .testimonial-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .testimonial-text { font-size: 1rem; color: var(--gray-600); margin-bottom: 24px; font-style: italic; }
    .testimonial-author { display: flex; align-items: center; gap: 12px; }
    .testimonial-avatar {
      width: 48px; height: 48px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue), var(--red));
      display: flex; align-items: center; justify-content: center;
      color: var(--white);
      font-weight: 700; font-family: var(--font-head);
      font-size: 1.1rem;
      flex-shrink: 0;
    }
    .testimonial-author strong { display: block; font-size: 0.9rem; }
    .testimonial-author small { color: var(--gray-400); font-size: 0.8rem; }
    .stars { color: var(--gold); font-size: 0.9rem; margin-bottom: 16px; letter-spacing: 2px; }

    /* ─── CTA Banner ─── */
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
    .cta-banner p  { color: rgba(255,255,255,.7); margin-bottom: 40px; font-size: 1.1rem; max-width: 560px; margin-left: auto; margin-right: auto; }
    .cta-banner .btn-group { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

    /* ─── How It Works ─── */
    .steps-timeline {
      display: flex;
      flex-direction: column;
      gap: 0;
      position: relative;
    }
    .steps-timeline::before {
      content: '';
      position: absolute;
      left: 28px; top: 28px; bottom: 28px;
      width: 2px;
      background: linear-gradient(to bottom, var(--blue), var(--red));
    }
    .step-item {
      display: flex;
      gap: 28px;
      padding: 32px 0;
      position: relative;
    }
    .step-num {
      width: 56px; height: 56px;
      border-radius: 50%;
      background: var(--blue);
      color: var(--white);
      display: flex; align-items: center; justify-content: center;
      font-family: var(--font-head); font-weight: 800; font-size: 1.1rem;
      flex-shrink: 0;
      z-index: 1;
      box-shadow: 0 0 0 6px var(--white), 0 0 0 8px var(--blue);
    }
    .step-item:last-child .step-num { background: var(--red); box-shadow: 0 0 0 6px var(--white), 0 0 0 8px var(--red); }
    .step-content { padding-top: 12px; }
    .step-content h4 { margin-bottom: 8px; }

    /* ─── Accordion ─── */
    .accordion-item { border-bottom: 1px solid var(--gray-200); }
    .accordion-btn {
      width: 100%;
      display: flex; justify-content: space-between; align-items: center;
      padding: 20px 0;
      font-family: var(--font-head);
      font-weight: 600;
      font-size: 1rem;
      color: var(--gray-800);
      cursor: pointer;
      background: none; border: none;
      text-align: left;
      transition: var(--transition);
    }
    .accordion-btn:hover { color: var(--blue); }
    .accordion-btn .acc-icon { transition: var(--transition); font-size: 1.2rem; color: var(--gray-400); }
    .accordion-btn.open .acc-icon { transform: rotate(45deg); color: var(--red); }
    .accordion-body { max-height: 0; overflow: hidden; transition: max-height 0.4s ease; }
    .accordion-body.open { max-height: 300px; }
    .accordion-body p { padding-bottom: 20px; font-size: 0.9rem; }

    /* ─── Footer ─── */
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
    .footer-bottom a { color: rgba(255,255,255,.4); text-decoration: none; }
    .footer-bottom a:hover { color: var(--white); }

    /* ─── Scroll Animations ─── */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.revealed { opacity: 1; transform: translateY(0); }
    .reveal-left  { opacity: 0; transform: translateX(-32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-right { opacity: 0; transform: translateX( 32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-left.revealed, .reveal-right.revealed { opacity: 1; transform: translateX(0); }

    /* ─── Responsive ─── */
    @media (max-width: 991px) {
      .navbar-nav, .navbar-actions .btn:not(.btn-sm) { display: none; }
      .hamburger { display: flex; }
      .mobile-menu { display: block; }
      .hero { min-height: auto; padding: 80px 0; }
      .hero-visual { display: none; }
      .cta-banner { padding: 48px 32px; }
      .steps-timeline::before { left: 27px; }
    }
    @media (max-width: 767px) {
      .section { padding: 64px 0; }
      .hero-stats { gap: 24px; flex-wrap: wrap; }
      .footer-bottom { justify-content: center; text-align: center; }
    }

    /* Typewriter cursor effect */
    #typewriter {
      border-right: 3px solid var(--red-light);
      padding-right: 8px;
      animation: blink 0.7s infinite;
    }
    @keyframes blink {
      0%, 100% { border-color: var(--red-light); }
      50% { border-color: transparent; }
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'?>
<!-- ═══════════════════ HERO ═══════════════════ -->
<section class="hero">
  <div class="hero-bg-grid"></div>
  <div class="hero-bg-blob blob1"></div>
  <div class="hero-bg-blob blob2"></div>

  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-badge">🌍 Built for Africa</div>
        <h1>
          Experience better<br>
          <span id="typewriter">Payroll</span><br>
          for Africa
        </h1>
        <p>Easily hire, manage and pay global talents across 25+ African countries — all in one compliant, powerful platform.</p>
        <div class="hero-cta">
          <a href="#" class="btn btn-primary btn-lg">Get Started Free</a>
          <a href="#how-it-works" class="btn btn-ghost btn-lg">See How It Works</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="num"><span class="counter" data-target="25" data-suffix="+">0+</span></div>
            <div class="label">African Countries</div>
          </div>
          <div class="hero-stat">
            <div class="num"><span class="counter" data-target="5000" data-suffix="+">0+</span></div>
            <div class="label">Businesses Served</div>
          </div>
          <div class="hero-stat">
            <div class="num"><span class="counter" data-target="99.9" data-suffix="%" data-decimals="1">0%</span></div>
            <div class="label">Uptime SLA</div>
          </div>
        </div>
      </div>

      <div class="col-lg-6 d-none d-lg-block">
        <div class="hero-visual" style="position:relative;padding:40px 40px 40px 0;">
          <div class="hero-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
              <strong style="font-family:var(--font-head);font-size:1rem;">Monthly Payroll Summary</strong>
              <span style="font-size:.75rem;color:rgba(255,255,255,.5);">April 2025</span>
            </div>
            <div class="hero-card-inner">
              <div class="hero-card-row">
                <span>Total Employees</span>
                <span style="font-weight:700;">248</span>
              </div>
              <div class="hero-card-row">
                <span>Payroll Processed</span>
                <span class="badge-green">✓ Complete</span>
              </div>
              <div class="hero-card-row">
                <span>Tax Compliance</span>
                <span class="badge-green">✓ Filed</span>
              </div>
              <div class="hero-card-row">
                <span>Net Pay Disbursed</span>
                <span style="font-weight:700;color:#6ee7b7;">XAF 48.2M</span>
              </div>
              <div class="hero-card-row">
                <span>Pending Approvals</span>
                <span class="badge-blue">3 items</span>
              </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;text-align:center;">
              <div style="background:rgba(255,255,255,.06);border-radius:10px;padding:14px;">
                <div style="font-size:1.3rem;font-weight:800;font-family:var(--font-head);">98%</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.5);margin-top:4px;">On-time</div>
              </div>
              <div style="background:rgba(255,255,255,.06);border-radius:10px;padding:14px;">
                <div style="font-size:1.3rem;font-weight:800;font-family:var(--font-head);">0</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.5);margin-top:4px;">Errors</div>
              </div>
              <div style="background:rgba(255,255,255,.06);border-radius:10px;padding:14px;">
                <div style="font-size:1.3rem;font-weight:800;font-family:var(--font-head);">72h</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.5);margin-top:4px;">Saved</div>
              </div>
            </div>
          </div>
          <div class="mini-card mini-card-1">
            <div class="icon green">✅</div>
            <div><strong>Tax Filed</strong><small>Auto-submitted</small></div>
          </div>
          <div class="mini-card mini-card-2">
            <div class="icon red">🌍</div>
            <div><strong>25+ Countries</strong><small>Full compliance</small></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ LOGO STRIP ═══════════════════ -->
<section class="logo-strip">
  <div class="container">
    <p class="logo-strip-label">Trusted by leading organizations across Africa</p>
    <div class="logo-strip-track">
      <span>FlutterWave</span>
      <span>KomAza</span>
      <span>MyDawa</span>
      <span>Adventist</span>
      <span>CIS Kenya</span>
      <span>Yoco</span>
      <span>Plan Int'l</span>
      <span>GreenWheels</span>
    </div>
  </div>
</section>

<!-- ═══════════════════ WHAT WE OFFER ═══════════════════ -->
<section class="section bg-off-white" id="services">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">What We Offer</p>
      <h2>Pick and choose what meets<br>your business needs</h2>
      <p>Comprehensive solutions designed for the African market — compliant, scalable, and easy to use.</p>
    </div>

    <div class="row g-4" id="servicesGrid"></div>
  </div>
</section>

<!-- ═══════════════════ WHO WE SERVE ═══════════════════ -->
<section class="section" id="who-we-serve">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Who We Serve</p>
      <h2>Manage your business and<br>pay your people easily</h2>
      <p>Operate your business and let Africis handle the rest — whatever your size or sector.</p>
    </div>

    <div class="segment-tabs reveal">
      <button class="segment-tab active" data-target="seg-small">Small Business</button>
      <button class="segment-tab" data-target="seg-npo">Non-Profit / NGO</button>
      <button class="segment-tab" data-target="seg-enterprise">Enterprise</button>
    </div>

    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <div class="segment-panel active" id="seg-small">
          <h3 style="margin-bottom:8px;">Built for Growing Businesses</h3>
          <p style="margin-bottom:28px;">Everything a small or growing business needs to run compliant, efficient HR and payroll without the overhead.</p>
          <div class="segment-feature"><div class="check">✓</div> Accounting & Bookkeeping</div>
          <div class="segment-feature"><div class="check">✓</div> Recruitment & Onboarding</div>
          <div class="segment-feature"><div class="check">✓</div> HR Management</div>
          <div class="segment-feature"><div class="check">✓</div> Payroll Processing</div>
          <div class="segment-feature"><div class="check">✓</div> Compliance Reporting</div>
          <div class="segment-feature"><div class="check">✓</div> Regulatory Declarations</div>
          <div style="margin-top:28px;">
            <a href="#" class="btn btn-primary">Get Started</a>
          </div>
        </div>
        <div class="segment-panel" id="seg-npo">
          <h3 style="margin-bottom:8px;">Purpose-Built for Non-Profits</h3>
          <p style="margin-bottom:28px;">Help your NGO focus on impact — Africis handles the admin, compliance and people operations.</p>
          <div class="segment-feature"><div class="check">✓</div> Donor-Friendly Accounting</div>
          <div class="segment-feature"><div class="check">✓</div> Volunteer & Staff Management</div>
          <div class="segment-feature"><div class="check">✓</div> HR Management</div>
          <div class="segment-feature"><div class="check">✓</div> Payroll Processing</div>
          <div class="segment-feature"><div class="check">✓</div> Compliance Reporting</div>
          <div class="segment-feature"><div class="check">✓</div> Regulatory Declarations</div>
          <div style="margin-top:28px;">
            <a href="#" class="btn btn-primary">Talk to Us</a>
          </div>
        </div>
        <div class="segment-panel" id="seg-enterprise">
          <h3 style="margin-bottom:8px;">Scalable Enterprise Solutions</h3>
          <p style="margin-bottom:28px;">Full-suite ERP, CRM and HCM for complex, multi-country operations.</p>
          <div class="segment-feature"><div class="check">✓</div> Accounting & Financials</div>
          <div class="segment-feature"><div class="check">✓</div> Recruitment & Talent Mgmt</div>
          <div class="segment-feature"><div class="check">✓</div> Project Management</div>
          <div class="segment-feature"><div class="check">✓</div> Supply Chain Management</div>
          <div class="segment-feature"><div class="check">✓</div> CRM & Sales</div>
          <div class="segment-feature"><div class="check">✓</div> HR, Payroll & Compliance</div>
          <div style="margin-top:28px;">
            <a href="#" class="btn btn-primary">Request a Demo</a>
          </div>
        </div>
      </div>

      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg,var(--blue),var(--dark));border-radius:var(--radius-xl);padding:48px;color:#fff;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;border-radius:50%;background:rgba(204,0,0,.2);pointer-events:none;"></div>
          <h3 style="color:#fff;margin-bottom:24px;">Why African businesses<br>choose Africis</h3>
          <div id="reasonsList"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ HOW IT WORKS ═══════════════════ -->
<section class="section bg-off-white" id="how-it-works">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">How It Works</p>
        <h2 style="margin-bottom:20px;">Get started in<br>three simple steps</h2>
        <p>Africis is designed so you can be up and running fast — no technical expertise required.</p>
      </div>
      <div class="col-lg-7 reveal-right">
        <div class="steps-timeline" id="stepsTimeline"></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ METRICS ═══════════════════ -->
<section class="section bg-blue">
  <div class="container">
    <div class="row g-0" id="metricsRow"></div>
  </div>
</section>

<!-- ═══════════════════ TESTIMONIALS ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Testimonials</p>
      <h2>Teams across Africa are<br>thriving with Africis</h2>
    </div>
    <div class="row g-4" id="testimonialsRow"></div>
  </div>
</section>

<!-- ═══════════════════ FAQ ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-4 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">FAQ</p>
        <h2 style="margin-bottom:16px;">Common questions</h2>
        <p>Have more questions? <a href="#" style="color:var(--red);font-weight:600;">Contact our team →</a></p>
      </div>
      <div class="col-lg-8 reveal-right">
        <div id="faqList"></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="cta-banner reveal">
      <p style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;color:var(--gold) !important;margin-bottom:16px;font-weight:600;">Ready to get started?</p>
      <h2>Experience better HR &amp; payroll<br>for your African business</h2>
      <p>Join 5,000+ businesses across Africa who trust Africis to manage their people and finances.</p>
      <div class="btn-group">
        <a href="#" class="btn btn-white btn-lg">Get a Free Demo</a>
        <a href="#" class="btn btn-ghost btn-lg">Talk to Sales →</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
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
            <li><a href="#">Payroll</a></li>
            <li><a href="#">HR Management</a></li>
            <li><a href="#">Accounting</a></li>
            <li><a href="#">Time & Attendance</a></li>
            <li><a href="#">Compliance</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Company</h5>
          <ul>
            <li><a href="#">About Africis</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="#">News</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Partner Program</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Resources</h5>
          <ul>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Help Center</a></li>
            <li><a href="#">Guides</a></li>
            <li><a href="#">API Docs</a></li>
            <li><a href="#">Status</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Legal</h5>
          <ul>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms of Service</a></li>
            <li><a href="#">Cookie Policy</a></li>
            <li><a href="#">Security</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 Sure Engineering & Technologies Ltd. All rights reserved.</span>
      <span><i class="fas fa-cube"></i> coWry ERP</span>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  (function() {
    // ---------- DATA ----------
    const services = [
      ['💳','Payroll','Fast, easy, accurate payroll and tax so you can save time and money. Auto-compliant with local regulations.','payroll.php','blue'],
      ['👥','HR Management','Africis provides ongoing support for HR, payroll and more — allowing you to focus on other aspects of your business.','hr-services.php','blue'],
      ['🎯','Talent Management','From recruitment to retirement, getting the very best out of your people. Full lifecycle talent tools.','talent.php','red'],
      ['⏱','Time & Attendance','Manage labor costs and compliance with easy time & attendance tools, scheduling, and leave management.','time-attendance.php','blue'],
      ['📋','Compliance Services','Ensure all social insurance and tax reports are up to date. Stay fully compliant across all countries.','compliance.php','red'],
      ['📊','Financial Management','Complete accounting, financial reporting, budgeting and forecasting built for African businesses.','financial.php','blue'],
      ['🏢','ERP Solutions','Enterprise Resource Planning that integrates all your business processes in one unified platform.','erp.php','red'],
      ['🤝','CRM','Manage customer relationships, sales pipelines and marketing activities with ease.','crm.php','blue'],
      ['📦','Inventory Management','Real-time stock tracking, procurement management and supply chain visibility.','inventory.php','red']
    ];

    const reasons = [
      ['🌍','Local compliance','Built with African tax laws and social insurance requirements'],
      ['⚡','Fast implementation','Up and running in days, not months'],
      ['🔒','Bank-grade security','Your data is safe with enterprise-level protection'],
      ['📱','Mobile-first','Manage everything from your smartphone']
    ];

    const steps = [
      ['1','Sign Up & Configure','Create your account, add your company details and configure your payroll structure, pay periods and leave policies in minutes.'],
      ['2','Add Your Team','Import employees from a spreadsheet or add them individually. Set up departments, roles, salary structures and benefits.'],
      ['3','Run Payroll & Stay Compliant','Click run, review and approve. Africis auto-calculates taxes, generates payslips and files your regulatory reports automatically.']
    ];

    const metrics = [
      ['25', '+', '', 'African Countries Covered'],
      ['5000', '+', '', 'Businesses on Platform'],
      ['99.9', '', '%', 'Uptime Guaranteed'],
      ['12', '', 'h', 'Avg Time Saved / Month']
    ];

    const testimonials = [
      ['Africis completely transformed how we run payroll. What used to take 3 days now takes 3 hours. The compliance automation is a game-changer.', 'Amara Diallo', 'HR Director, TechCorp Dakar', 'A'],
      ['The multi-country support is incredible. We run payroll in 4 countries from a single dashboard. No other platform offered this for Africa.', 'Chioma Okafor', 'CFO, PanAfrica Group', 'C'],
      ['Our NGO needed something affordable and compliant. Africis delivered both. The support team is also always responsive.', 'David Mensah', 'Operations Manager, Hope Foundation', 'D']
    ];

    const faqs = [
      ['Which countries does Africis support?', 'Africis supports 25+ African countries including Nigeria, Kenya, Ghana, Cameroon, Côte d\'Ivoire, Senegal, Ethiopia, Tanzania, Uganda, Rwanda, and more. Each country comes with pre-built compliance rules.'],
      ['How long does it take to set up?', 'Most businesses are fully operational within 2–5 business days. Our onboarding team provides dedicated support to ensure a smooth transition.'],
      ['Is my data secure?', 'Yes. We use bank-grade 256-bit encryption, SOC 2 compliant infrastructure, regular security audits, and role-based access control to keep your data safe.'],
      ['Can I integrate Africis with other tools?', 'Africis offers APIs and native integrations with popular accounting software, banks, and third-party HR tools. Our team can assist with custom integrations.'],
      ['What support do you offer?', 'We provide email, phone and live chat support. Enterprise customers get a dedicated account manager and priority SLA response times.']
    ];

    // ---------- RENDER FUNCTIONS ----------
    function renderServices() {
      const grid = document.getElementById('servicesGrid');
      if (!grid) return;
      grid.innerHTML = services.map(([icon, name, desc, link, color]) => `
        <div class="col-lg-4 col-md-6 reveal">
          <div class="service-card">
            <div class="service-icon ${color === 'red' ? 'red' : ''}">${icon}</div>
            <h4>${name}</h4>
            <p>${desc}</p>
            <a href="${link}" class="card-link">Learn more <span>→</span></a>
          </div>
        </div>
      `).join('');
    }

    function renderReasons() {
      const container = document.getElementById('reasonsList');
      if (!container) return;
      container.innerHTML = reasons.map(([icon, title, desc]) => `
        <div style="display:flex;gap:16px;margin-bottom:24px;">
          <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">${icon}</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">${title}</strong>
            <span style="font-size:.875rem;color:rgba(255,255,255,.6);">${desc}</span>
          </div>
        </div>
      `).join('');
    }

    function renderSteps() {
      const container = document.getElementById('stepsTimeline');
      if (!container) return;
      container.innerHTML = steps.map(([num, title, desc]) => `
        <div class="step-item">
          <div class="step-num">${num}</div>
          <div class="step-content">
            <h4>${title}</h4>
            <p>${desc}</p>
          </div>
        </div>
      `).join('');
    }

    function renderMetrics() {
      const row = document.getElementById('metricsRow');
      if (!row) return;
      row.innerHTML = metrics.map(([num, pre, suf, label]) => `
        <div class="col-lg-3 col-6 metric-card reveal">
          <div class="num">
            <span class="counter" data-target="${num}" data-suffix="${pre}" ${num.includes('.') ? 'data-decimals="1"' : ''}>0${pre}</span>${suf}
          </div>
          <p>${label}</p>
        </div>
      `).join('');
    }

    function renderTestimonials() {
      const row = document.getElementById('testimonialsRow');
      if (!row) return;
      row.innerHTML = testimonials.map(([text, name, role, init]) => `
        <div class="col-lg-4 col-md-6 reveal">
          <div class="testimonial-card">
            <div class="stars">★★★★★</div>
            <p class="testimonial-text">"${text}"</p>
            <div class="testimonial-author">
              <div class="testimonial-avatar">${init}</div>
              <div><strong>${name}</strong><small>${role}</small></div>
            </div>
          </div>
        </div>
      `).join('');
    }

    function renderFaq() {
      const container = document.getElementById('faqList');
      if (!container) return;
      container.innerHTML = faqs.map(([q, a]) => `
        <div class="accordion-item">
          <button class="accordion-btn">
            ${q}
            <span class="acc-icon">+</span>
          </button>
          <div class="accordion-body">
            <p>${a}</p>
          </div>
        </div>
      `).join('');
    }

    // ---------- INTERACTIVITY ----------
    function initSegmentTabs() {
      const tabs = document.querySelectorAll('.segment-tab');
      tabs.forEach(tab => {
        tab.addEventListener('click', function() {
          const targetId = this.getAttribute('data-target');
          
          tabs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
          
          document.querySelectorAll('.segment-panel').forEach(p => p.classList.remove('active'));
          document.getElementById(targetId).classList.add('active');
        });
      });
    }

    function initAccordion() {
      document.querySelectorAll('.accordion-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          this.classList.toggle('open');
          const body = this.nextElementSibling;
          if (body) body.classList.toggle('open');
        });
      });
    }

    function initCounters() {
      const counters = document.querySelectorAll('.counter');
      const animateCounter = (el) => {
        const target = parseFloat(el.getAttribute('data-target'));
        const suffix = el.getAttribute('data-suffix') || '';
        const decimals = el.getAttribute('data-decimals') ? parseInt(el.getAttribute('data-decimals')) : 0;
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            el.textContent = target.toFixed(decimals) + suffix;
            clearInterval(timer);
          } else {
            el.textContent = current.toFixed(decimals) + suffix;
          }
        }, 20);
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.5 });

      counters.forEach(c => observer.observe(c));
    }

    function initTypewriter() {
      const el = document.getElementById('typewriter');
      if (!el) return;
      const words = ['Payroll', 'HR Management', 'Accounting', 'Compliance'];
      let wordIndex = 0;
      let charIndex = 0;
      let isDeleting = false;
      
      function type() {
        const currentWord = words[wordIndex];
        if (isDeleting) {
          el.textContent = currentWord.substring(0, charIndex - 1);
          charIndex--;
        } else {
          el.textContent = currentWord.substring(0, charIndex + 1);
          charIndex++;
        }
        
        if (!isDeleting && charIndex === currentWord.length) {
          isDeleting = true;
          setTimeout(type, 2000);
        } else if (isDeleting && charIndex === 0) {
          isDeleting = false;
          wordIndex = (wordIndex + 1) % words.length;
          setTimeout(type, 200);
        } else {
          setTimeout(type, isDeleting ? 50 : 100);
        }
      }
      type();
    }

    function initScrollReveal() {
      const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
          }
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
      
      revealElements.forEach(el => observer.observe(el));
    }

    function initMobileMenu() {
      const hamburger = document.getElementById('hamburgerBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      const closeBtn = document.getElementById('mobileCloseBtn');
      
      if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
          hamburger.classList.toggle('open');
          mobileMenu.classList.toggle('open');
        });
        if (closeBtn) {
          closeBtn.addEventListener('click', () => {
            hamburger.classList.remove('open');
            mobileMenu.classList.remove('open');
          });
        }
      }
    }

    function initNavbarScroll() {
      const navbar = document.getElementById('navbar');
      window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      });
    }

    // ---------- INIT ALL ----------
    renderServices();
    renderReasons();
    renderSteps();
    renderMetrics();
    renderTestimonials();
    renderFaq();
    
    initSegmentTabs();
    initAccordion();
    initTypewriter();
    initMobileMenu();
    initNavbarScroll();
    
    // Small delay for counters and reveal after DOM is fully ready
    setTimeout(() => {
      initCounters();
      initScrollReveal();
    }, 100);
  })();
</script>

</body>
</html>