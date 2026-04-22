<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Africis — HR Management Services for African Businesses</title>
  <meta name="description" content="Streamline your human resources with Africis HR Management. From recruitment to retirement, manage your workforce efficiently across Africa.">
  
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
    .btn-sm { padding: 10px 22px; font-size: 0.875rem; }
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

    /* ─── Feature Cards ─── */
    .feature-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 36px 28px;
      transition: var(--transition);
      height: 100%;
      position: relative;
      overflow: hidden;
    }
    .feature-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--red), var(--blue));
      transform: scaleX(0);
      transform-origin: left;
      transition: var(--transition);
    }
    .feature-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); border-color: transparent; }
    .feature-card:hover::before { transform: scaleX(1); }
    .feature-icon {
      width: 56px; height: 56px;
      border-radius: var(--radius-md);
      background: var(--blue-light);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 20px;
      color: var(--blue);
      transition: var(--transition);
    }
    .feature-card:hover .feature-icon { background: var(--blue); color: var(--white); }
    .feature-card h4 { font-size: 1.15rem; margin-bottom: 10px; }
    .feature-card p { font-size: 0.9rem; margin-bottom: 0; }

    /* ─── Stats Section ─── */
    .stat-card {
      text-align: center;
      padding: 32px 24px;
      background: rgba(255,255,255,.05);
      border-radius: var(--radius-lg);
      backdrop-filter: blur(4px);
    }
    .stat-number {
      font-family: var(--font-head);
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--gold);
      line-height: 1;
    }
    .stat-label {
      font-size: 0.85rem;
      color: rgba(255,255,255,.7);
      margin-top: 8px;
    }

    /* ─── Process Steps ─── */
    .process-step {
      text-align: center;
      padding: 24px;
    }
    .step-circle {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, var(--blue), var(--red));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      font-weight: 800;
      color: var(--white);
      font-family: var(--font-head);
    }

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
    .cta-banner p  { color: rgba(255,255,255,.7); margin-bottom: 32px; font-size: 1rem; max-width: 560px; margin-left: auto; margin-right: auto; }

    /* ─── Reveal Animations ─── */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.revealed { opacity: 1; transform: translateY(0); }

    /* ─── Responsive ─── */
    @media (max-width: 991px) {
      .section { padding: 64px 0; }
      .page-header { padding: 60px 0 40px; }
    }
    @media (max-width: 767px) {
      .cta-banner { padding: 48px 24px; }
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
      <a href="index.php">Home</a>
      <span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);">HR Services</span>
    </div>
    <h1>HR Management</h1>
    <p>Streamline your entire employee lifecycle — from recruitment to retirement. Built for African businesses, designed for scale.</p>
  </div>
</div>

<!-- ═══════════════════ OVERVIEW SECTION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Complete HR Solution</p>
        <h2 style="margin-bottom:20px;">Everything you need to manage your people</h2>
        <p style="margin-bottom:24px;">Africis HR Management brings together employee records, time tracking, performance management, recruitment, and more — all in one intuitive platform.</p>
        <ul style="list-style:none;padding:0;">
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Centralized employee database</li>
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Automated leave and attendance tracking</li>
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Performance review cycles</li>
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Recruitment and onboarding workflows</li>
        </ul>
        <div style="margin-top:32px;">
          <a href="contact.php" class="btn btn-primary">Get Started →</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div style="background:linear-gradient(135deg,var(--blue-light),var(--white));border-radius:var(--radius-xl);padding:40px;border:1px solid var(--gray-200);">
          <div style="background:var(--white);border-radius:var(--radius-md);padding:24px;box-shadow:var(--shadow-sm);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
              <strong style="font-family:var(--font-head);">Employee Snapshot</strong>
              <span style="font-size:.75rem;color:var(--gray-400);">Active: 248</span>
            </div>
            <div style="margin-bottom:16px;">
              <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:4px;"><span>Present Today</span><span>212</span></div>
              <div style="background:var(--gray-200);height:6px;border-radius:4px;"><div style="width:85%;background:var(--blue);height:6px;border-radius:4px;"></div></div>
            </div>
            <div style="margin-bottom:16px;">
              <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:4px;"><span>On Leave</span><span>18</span></div>
              <div style="background:var(--gray-200);height:6px;border-radius:4px;"><div style="width:7%;background:var(--gold);height:6px;border-radius:4px;"></div></div>
            </div>
            <div style="margin-bottom:16px;">
              <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:4px;"><span>Remote</span><span>42</span></div>
              <div style="background:var(--gray-200);height:6px;border-radius:4px;"><div style="width:17%;background:var(--red);height:6px;border-radius:4px;"></div></div>
            </div>
            <hr style="margin:20px 0;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;text-align:center;">
              <div><strong style="font-size:1.2rem;">12</strong><div style="font-size:.7rem;color:var(--gray-400);">Open Positions</div></div>
              <div><strong style="font-size:1.2rem;">87%</strong><div style="font-size:.7rem;color:var(--gray-400);">Retention Rate</div></div>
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
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Key Features</p>
      <h2>Powerful HR tools designed for Africa</h2>
      <p>Everything you need to manage your workforce efficiently and compliantly.</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">👥</div>
          <h4>Employee Database</h4>
          <p>Centralized digital employee records with custom fields, document storage, and secure access controls.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">📅</div>
          <h4>Leave Management</h4>
          <p>Automated leave requests, approvals, and balances — fully configurable to your company policies.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">⏱️</div>
          <h4>Time & Attendance</h4>
          <p>Track work hours, overtime, and attendance with biometric integrations and mobile check-in.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">🎯</div>
          <h4>Performance Management</h4>
          <p>Set goals, run performance reviews, and track OKRs — all aligned with your business objectives.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">📢</div>
          <h4>Recruitment</h4>
          <p>Post jobs, track candidates, and manage the entire hiring pipeline from one dashboard.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">📚</div>
          <h4>Onboarding</h4>
          <p>Digital onboarding workflows, document collection, and welcome kits for new hires.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">📊</div>
          <h4>HR Analytics</h4>
          <p>Real-time dashboards and reports on headcount, turnover, diversity, and more.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">⚖️</div>
          <h4>Compliance Tools</h4>
          <p>Stay compliant with local labor laws — automated alerts and document retention policies.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon">💬</div>
          <h4>Employee Self-Service</h4>
          <p>Empower employees to update their info, request time off, and access payslips anytime.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ STATS SECTION ═══════════════════ -->
<section class="section bg-blue">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">5000+</div>
          <div class="stat-label">Employees Managed</div>
        </div>
      </div>
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">25+</div>
          <div class="stat-label">African Countries</div>
        </div>
      </div>
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">87%</div>
          <div class="stat-label">Faster HR Processing</div>
        </div>
      </div>
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">99.9%</div>
          <div class="stat-label">Data Accuracy</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ HOW IT WORKS ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Simple Setup</p>
      <h2>Get your HR running in days</h2>
      <p>No complex implementation — we'll help you every step of the way.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="process-step">
          <div class="step-circle">1</div>
          <h4>Import Your Team</h4>
          <p>Upload employee data from a spreadsheet or add manually. Set up departments and roles.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="process-step">
          <div class="step-circle">2</div>
          <h4>Configure Policies</h4>
          <p>Set leave policies, approval workflows, and performance cycles to match your company.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="process-step">
          <div class="step-circle">3</div>
          <h4>Go Live</h4>
          <p>Invite employees to self-service portal and start managing your workforce seamlessly.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to transform your HR operations?</h2>
      <p>Join 5,000+ African businesses that trust Africis to manage their people and payroll.</p>
      <div class="btn-group" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn btn-white btn-lg">Request a Demo</a>
        <a href="contact.php" class="btn btn-ghost btn-lg" style="background:transparent;border-color:rgba(255,255,255,0.5);color:white;">Talk to Sales →</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FOOTER (PHP INCLUDE) ═══════════════════ -->
<?php include 'includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  (function() {
    // Scroll reveal animation
    function initScrollReveal() {
      const revealElements = document.querySelectorAll('.reveal');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
          }
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
      
      revealElements.forEach(el => observer.observe(el));
    }

    // Navbar scroll shadow (if navbar exists and has ID 'navbar')
    function initNavbarScroll() {
      const navbar = document.getElementById('navbar');
      if (!navbar) return;
      window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      });
    }

    initScrollReveal();
    initNavbarScroll();
  })();
</script>

</body>
</html>