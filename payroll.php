<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Payroll Software for Africa — Africis</title>
  <meta name="description" content="Fast, easy, accurate payroll and tax for African businesses. Auto-compliant with 25+ country regulations.">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://africis.com/payroll.php">
  <meta property="og:title" content="Payroll Software for Africa — Africis">
  <meta property="og:description" content="Fast, easy, accurate payroll and tax for African businesses. Auto-compliant with 25+ country regulations.">
  <meta property="og:type" content="website">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Payroll Page Stylesheet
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

    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    /* ─── Performance: GPU acceleration ─── */
    .reveal, .reveal-left, .reveal-right, .service-card, .btn {
      will-change: transform, opacity;
    }

    /* ─── Typography ─── */
    h1, h2, h3, h4, h5 {
      font-family: var(--font-head);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.02em;
    }
    h1 { font-size: clamp(2rem, 4.5vw, 3.5rem); }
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
    .bg-off-white   { background: var(--off-white); }
    .fw-600         { font-weight: 600; }

    /* ─── Buttons (accessibility improved) ─── */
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
    .btn:focus-visible {
      outline: 3px solid var(--gold);
      outline-offset: 2px;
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
    .btn-lg { padding: 18px 48px; font-size: 1.05rem; }

    /* ─── Page Header ─── */
    .page-header {
      background: linear-gradient(135deg, var(--dark) 0%, var(--blue) 60%, #001a4d 100%);
      padding: 80px 0 60px;
      position: relative;
      overflow: hidden;
    }
    .page-header::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none;
    }
    .breadcrumb {
      margin-bottom: 32px;
      font-size: 0.85rem;
      font-family: var(--font-head);
    }
    .breadcrumb a {
      color: rgba(255,255,255,.7);
      transition: var(--transition);
      text-decoration: none;
    }
    .breadcrumb a:hover { color: var(--gold); }
    .breadcrumb .sep { margin: 0 8px; color: rgba(255,255,255,.4); }
    .page-header h1 {
      color: var(--white);
      margin-bottom: 16px;
    }
    .page-header p {
      color: rgba(255,255,255,.7);
      font-size: 1.1rem;
      max-width: 560px;
    }

    /* ─── Service Cards ─── */
    .service-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 36px 28px;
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
    .service-card h4 { font-size: 1.15rem; margin-bottom: 10px; }
    .service-card p { font-size: 0.9rem; margin-bottom: 0; }

    /* ─── CTA Banner ─── */
    .cta-banner {
      background: linear-gradient(135deg, var(--blue) 0%, var(--dark) 100%);
      border-radius: var(--radius-xl);
      padding: 64px 48px;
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
    .cta-banner p { color: rgba(255,255,255,.7); margin-bottom: 32px; max-width: 560px; margin-left: auto; margin-right: auto; }
    .btn-group { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

    /* ─── Reveal Animations ─── */
    .reveal { opacity: 0; transform: translateY(32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal.revealed { opacity: 1; transform: translateY(0); }
    .reveal-left { opacity: 0; transform: translateX(-32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-right { opacity: 0; transform: translateX(32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-left.revealed, .reveal-right.revealed { opacity: 1; transform: translateX(0); }

    /* ─── Footer (inline for completeness) ─── */
    .footer {
      background: var(--dark);
      color: rgba(255,255,255,.65);
      padding: 80px 0 0;
      margin-top: 0;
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

    /* ─── Responsive ─── */
    @media (max-width: 991px) {
      .section { padding: 64px 0; }
      .page-header { padding: 60px 0 40px; }
    }
    @media (max-width: 767px) {
      .cta-banner { padding: 48px 24px; }
      .footer-bottom { justify-content: center; text-align: center; }
    }
  </style>
</head>
<body>

<!-- ═══════════════════ NAVBAR (PHP INCLUDE) ═══════════════════ -->
<?php include 'includes/navbar.php'; ?>

<!-- ═══════════════════ PAGE HEADER ═══════════════════ -->
<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Home</a>
      <span class="sep">/</span>
      <a href="#">What We Offer</a>
      <span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);">Payroll</span>
    </div>
    <h1>Payroll Built for Africa</h1>
    <p>Fast, easy, accurate payroll and tax — so you can save time and money while staying 100% compliant.</p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Get a Free Demo</a>
      <a href="contact.php" class="btn btn-ghost btn-lg">Talk to Sales</a>
    </div>
  </div>
</div>

<!-- ═══════════════════ HERO FEATURE OVERVIEW ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">The Africis Payroll Engine</p>
        <h2 style="margin-bottom:20px;">Run payroll in minutes,<br>not days</h2>
        <p>Our payroll engine handles every calculation — from basic salaries to complex allowances, deductions, statutory contributions and tax filings — automatically and accurately.</p>
        <p style="margin-top:16px;">Pre-loaded with tax tables, pension rules, social insurance requirements, and regulatory deadlines for 25+ African countries.</p>
        <div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;gap:12px;align-items:center;font-size:.9rem;font-weight:500;">
            <span style="width:28px;height:28px;border-radius:50%;background:rgba(16,185,129,.12);color:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.8rem;">✓</span>
            Auto-calculate PAYE, CNPS, NHIF and all local levies
          </div>
          <div style="display:flex;gap:12px;align-items:center;font-size:.9rem;font-weight:500;">
            <span style="width:28px;height:28px;border-radius:50%;background:rgba(16,185,129,.12);color:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.8rem;">✓</span>
            Generate payslips in PDF — branded and ready to send
          </div>
          <div style="display:flex;gap:12px;align-items:center;font-size:.9rem;font-weight:500;">
            <span style="width:28px;height:28px;border-radius:50%;background:rgba(16,185,129,.12);color:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.8rem;">✓</span>
            Direct bank transfers and mobile money integration
          </div>
          <div style="display:flex;gap:12px;align-items:center;font-size:.9rem;font-weight:500;">
            <span style="width:28px;height:28px;border-radius:50%;background:rgba(16,185,129,.12);color:#059669;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.8rem;">✓</span>
            Instant audit trail and compliance reports
          </div>
        </div>
      </div>
      <div class="col-lg-7 reveal-right">
        <div style="background:linear-gradient(135deg,var(--blue),var(--dark));border-radius:var(--radius-xl);padding:48px;color:#fff;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <strong style="font-family:var(--font-head);font-size:1.1rem;">Payroll Run — April 2025</strong>
            <span style="background:rgba(16,185,129,.2);color:#6ee7b7;padding:4px 14px;border-radius:50px;font-size:.8rem;font-weight:600;">✓ Complete</span>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
            <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:20px;">
              <div style="font-size:1.5rem;margin-bottom:8px;">👤</div>
              <div style="font-family:var(--font-head);font-size:1.2rem;font-weight:700;">248</div>
              <div style="font-size:.78rem;color:rgba(255,255,255,.5);margin-top:4px;">Employees</div>
            </div>
            <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:20px;">
              <div style="font-size:1.5rem;margin-bottom:8px;">💰</div>
              <div style="font-family:var(--font-head);font-size:1.2rem;font-weight:700;">XAF 72.4M</div>
              <div style="font-size:.78rem;color:rgba(255,255,255,.5);margin-top:4px;">Gross Pay</div>
            </div>
            <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:20px;">
              <div style="font-size:1.5rem;margin-bottom:8px;">📋</div>
              <div style="font-family:var(--font-head);font-size:1.2rem;font-weight:700;">XAF 18.1M</div>
              <div style="font-size:.78rem;color:rgba(255,255,255,.5);margin-top:4px;">Tax Deducted</div>
            </div>
            <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:20px;">
              <div style="font-size:1.5rem;margin-bottom:8px;">✅</div>
              <div style="font-family:var(--font-head);font-size:1.2rem;font-weight:700;">XAF 48.2M</div>
              <div style="font-size:.78rem;color:rgba(255,255,255,.5);margin-top:4px;">Net Disbursed</div>
            </div>
          </div>
          <div style="background:rgba(255,255,255,.06);border-radius:12px;padding:20px;">
            <div style="font-size:.8rem;color:rgba(255,255,255,.5);margin-bottom:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Processing Timeline</div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:.875rem;">
              <span>Data verification</span>
              <span style="color:#6ee7b7;font-weight:700;">✓</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:.875rem;">
              <span>Tax calculations</span>
              <span style="color:#6ee7b7;font-weight:700;">✓</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:.875rem;">
              <span>Manager approval</span>
              <span style="color:#6ee7b7;font-weight:700;">✓</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:.875rem;">
              <span>Bank transfers</span>
              <span style="color:#93c5fd;font-weight:700;">→</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FEATURES GRID ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <h2>Everything you need for compliant payroll</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">⚡</div><h4>Lightning Fast Processing</h4><p>Run payroll for hundreds of employees in under 5 minutes with our optimized calculation engine.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">🌍</div><h4>Multi-Country Support</h4><p>25+ African countries pre-configured with local tax rules, contribution rates and filing deadlines.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">📱</div><h4>Mobile Approval</h4><p>Review and approve payroll runs from your smartphone, anywhere in Africa.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">🏦</div><h4>Multiple Payment Methods</h4><p>Bank transfers, mobile money (M-Pesa, MTN MoMo, Orange Money) and cash payroll lists.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">📄</div><h4>Automated Payslips</h4><p>Branded PDF payslips auto-emailed or accessible via employee self-service portal.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">🔄</div><h4>Off-Cycle Payroll</h4><p>Run bonuses, commissions and ad-hoc payments anytime, independent of your main payroll run.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">📊</div><h4>Detailed Reporting</h4><p>Over 50 standard reports plus custom report builder for finance and HR analytics.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">🔗</div><h4>System Integration</h4><p>Connect to your accounting software, ERP, time tracking and banking systems via API.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card"><div class="service-icon">🛡️</div><h4>Audit & Compliance</h4><p>Full audit trail, e-filing for tax authorities, and compliance alerts before deadlines.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to simplify your payroll?</h2>
      <p>Join thousands of African businesses running accurate, compliant payroll with Africis.</p>
      <div class="btn-group">
        <a href="contact.php" class="btn btn-white btn-lg">Start Free Trial</a>
        <a href="contact.php" class="btn btn-ghost btn-lg">Book a Demo</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FOOTER (PHP INCLUDE) ═══════════════════ -->
<?php include __DIR__ . 'includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  (function() {
    // Scroll reveal animation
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

    // Navbar scroll shadow (navbar must have id="navbar")
    function initNavbarScroll() {
      const navbar = document.getElementById('navbar');
      if (navbar) {
        window.addEventListener('scroll', () => {
          if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
          } else {
            navbar.classList.remove('scrolled');
          }
        });
      }
    }

    initScrollReveal();
    initNavbarScroll();
  })();
</script>

</body>
</html>