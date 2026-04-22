<?php
$pageTitle = "Time & Attendance Software for Africa — Africis";
$pageDesc  = "Automated employee time tracking, scheduling, and attendance management. Seamlessly integrated with payroll for accurate compliance and cost control.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://africis.com/time-attendance.php">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Time & Attendance Page Styles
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
      --gray-700:   #374151;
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

    /* ─── Performance ─── */
    .reveal, .reveal-left, .reveal-right, .feature-card, .btn {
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
    .bg-blue        { background: var(--blue); }
    .fw-600         { font-weight: 600; }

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
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(204,0,0,.35);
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
    }
    .breadcrumb a:hover { color: var(--gold); }
    .breadcrumb .sep { margin: 0 8px; color: rgba(255,255,255,.4); }
    .page-header h1 { color: var(--white); margin-bottom: 16px; }
    .page-header p { color: rgba(255,255,255,.7); font-size: 1.1rem; max-width: 560px; }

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

    /* ─── Benefit Grid ─── */
    .benefit-item {
      display: flex;
      gap: 16px;
      padding: 20px;
      background: var(--white);
      border-radius: var(--radius-md);
      border: 1px solid var(--gray-200);
      transition: var(--transition);
      height: 100%;
    }
    .benefit-item:hover {
      border-color: var(--blue-light);
      box-shadow: var(--shadow-sm);
    }
    .benefit-icon {
      width: 48px;
      height: 48px;
      background: var(--blue-light);
      border-radius: var(--radius-md);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      color: var(--blue);
      flex-shrink: 0;
    }
    .benefit-content h4 { font-size: 1rem; margin-bottom: 8px; }
    .benefit-content p { font-size: 0.85rem; margin-bottom: 0; }

    /* ─── Dashboard Preview ─── */
    .dashboard-preview {
      background: linear-gradient(135deg, var(--blue), var(--dark));
      border-radius: var(--radius-xl);
      padding: 48px;
      color: white;
    }
    .dashboard-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 24px;
      margin-top: 32px;
    }
    .stat-box {
      background: rgba(255,255,255,.1);
      border-radius: var(--radius-md);
      padding: 20px;
      text-align: center;
    }
    .stat-number {
      font-size: 2rem;
      font-weight: 800;
      font-family: var(--font-head);
    }
    .stat-label {
      font-size: 0.75rem;
      opacity: 0.7;
      margin-top: 4px;
    }

    /* ─── Clocking Options ─── */
    .clocking-option {
      text-align: center;
      padding: 32px 24px;
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1px solid var(--gray-200);
      transition: var(--transition);
      height: 100%;
    }
    .clocking-option:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
    }
    .clocking-icon {
      font-size: 2.5rem;
      margin-bottom: 16px;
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
    .cta-banner p { color: rgba(255,255,255,.7); margin-bottom: 32px; max-width: 560px; margin-left: auto; margin-right: auto; }

    /* ─── Reveal Animations ─── */
    .reveal { opacity: 0; transform: translateY(32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal.revealed { opacity: 1; transform: translateY(0); }
    .reveal-left { opacity: 0; transform: translateX(-32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-right { opacity: 0; transform: translateX(32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-left.revealed, .reveal-right.revealed { opacity: 1; transform: translateX(0); }

    /* ─── Responsive ─── */
    @media (max-width: 991px) {
      .section { padding: 64px 0; }
      .page-header { padding: 60px 0 40px; }
      .dashboard-preview { padding: 32px; }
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
      <a href="#">What We Offer</a>
      <span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);">Time & Attendance</span>
    </div>
    <h1>Time & Attendance</h1>
    <p>Managing schedules, hours worked and time off is critical for payroll accuracy and compliance. Time & attendance solutions from Africis make it easier.</p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Get a Free Demo</a>
      <a href="contact.php" class="btn btn-ghost btn-lg">Talk to Sales</a>
    </div>
  </div>
</div>

<!-- ═══════════════════ MAIN CONTENT ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Automated Time Tracking</p>
        <h2 style="margin-bottom:20px;">Automated employee time tracking allows you to get more done</h2>
        <p>Keeping track of time manually? Automated time and attendance software can reduce manual & error-prone data entry and improve payroll accuracy.</p>
        <div style="margin-top:24px;display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;gap:12px;align-items:center;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Increase productivity by ensuring the right people are where you need them</div>
          <div style="display:flex;gap:12px;align-items:center;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Track time simply — computer or phone</div>
          <div style="display:flex;gap:12px;align-items:center;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Create, publish and manage schedules online</div>
          <div style="display:flex;gap:12px;align-items:center;"><span style="color:var(--red);font-size:1.2rem;">✓</span> Handle time-off requests, approvals and vacations</div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div class="dashboard-preview">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <strong style="font-family:var(--font-head);">Team Dashboard</strong>
            <span style="background:rgba(255,255,255,.2);padding:4px 12px;border-radius:50px;font-size:.75rem;">Today</span>
          </div>
          <div class="dashboard-stats">
            <div class="stat-box"><div class="stat-number">18</div><div class="stat-label">On Time</div></div>
            <div class="stat-box"><div class="stat-number">3</div><div class="stat-label">Late</div></div>
            <div class="stat-box"><div class="stat-number">2</div><div class="stat-label">Absent</div></div>
            <div class="stat-box"><div class="stat-number">85%</div><div class="stat-label">Attendance Rate</div></div>
          </div>
          <div style="margin-top:24px;background:rgba(255,255,255,.08);border-radius:12px;padding:16px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:12px;"><span>Hours Tracked This Week</span><strong>342.5</strong></div>
            <div style="height:6px;background:rgba(255,255,255,.2);border-radius:4px;"><div style="width:68%;height:6px;background:var(--gold);border-radius:4px;"></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ INTEGRATION BENEFITS ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-right">
        <h2 style="margin-bottom:20px;">Seamless integration with your Africis payroll</h2>
        <p>The best part? It integrates with your Africis payroll software and other Africis solutions, which means:</p>
        <div style="margin-top:24px;display:flex;flex-direction:column;gap:16px;">
          <div style="display:flex;gap:14px;align-items:flex-start;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Data flows automatically</strong><br><span style="font-size:.875rem;">Between HR, payroll and time systems</span></div></div>
          <div style="display:flex;gap:14px;align-items:flex-start;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Single sign-on</strong><br><span style="font-size:.875rem;">One username and password to remember</span></div></div>
          <div style="display:flex;gap:14px;align-items:flex-start;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Unified access</strong><br><span style="font-size:.875rem;">Time, pay, benefits from web or mobile app</span></div></div>
        </div>
      </div>
      <div class="col-lg-6 reveal-left">
        <div style="background:var(--white);border-radius:var(--radius-lg);padding:32px;border:1px solid var(--gray-200);">
          <div style="text-align:center;margin-bottom:20px;"><i class="fas fa-sync-alt" style="font-size:2rem;color:var(--blue);"></i></div>
          <h4 style="text-align:center;margin-bottom:16px;">One connected ecosystem</h4>
          <p style="font-size:.875rem;text-align:center;">Time data → Payroll → HR → Accounting — all automatically synced</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CLOCKING OPTIONS ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Clocking Options</p>
      <h2>Capture time confidently — however you work</h2>
      <p>With Africis, your timekeeping system is seamlessly connected to your payroll solution.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="clocking-option">
          <div class="clocking-icon">💻</div>
          <h4>Web & Mobile</h4>
          <p style="font-size:.85rem;">Clock in/out, record meal breaks, transfer between departments — from anywhere</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="clocking-option">
          <div class="clocking-icon">👤</div>
          <h4>Biometric Login</h4>
          <p style="font-size:.85rem;">Facial recognition and finger scanning provide an extra layer of security</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="clocking-option">
          <div class="clocking-icon">⚡</div>
          <h4>Smart Buttons</h4>
          <p style="font-size:.85rem;">Predict next options — allowing employees to perform clocking actions more quickly</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FEATURES & BENEFITS GRID ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <h2>Online time and attendance software features</h2>
      <p>Everything you need to manage your workforce efficiently</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
          <div class="benefit-content">
            <h4>Manager Insights</h4>
            <p>See who's on the job, late or absent. Access schedules, monitor overtime, track timecard status.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-gavel"></i></div>
          <div class="benefit-content">
            <h4>Compliance</h4>
            <p>Stay compliant with local labor laws — automated alerts and document retention policies.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-chart-pie"></i></div>
          <div class="benefit-content">
            <h4>Cost Control</h4>
            <p>Monitor hours worked and overtime to help control labor costs effectively.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-calendar-alt"></i></div>
          <div class="benefit-content">
            <h4>Schedules that Work</h4>
            <p>Create, publish and manage schedules online. Handle time-off requests and approvals.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-rocket"></i></div>
          <div class="benefit-content">
            <h4>Productivity & Flexibility</h4>
            <p>Ensure the right people are where you need them every day — from anywhere.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-dollar-sign"></i></div>
          <div class="benefit-content">
            <h4>Accurate Payroll</h4>
            <p>Automated data flow eliminates manual entry errors and improves payroll accuracy.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ MANAGER DASHBOARD SECTION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7 reveal-left">
        <h2 style="margin-bottom:20px;">Improve supervisor productivity with a manager dashboard</h2>
        <p>Africis team dashboard streamlines employee time tracking for you and your managers. From one convenient place, you can quickly:</p>
        <div style="margin-top:24px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div style="display:flex;gap:10px;"><span style="color:var(--red);">✓</span> See who's on the job</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--red);">✓</span> Access schedules</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--red);">✓</span> Monitor overtime</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--red);">✓</span> Track timecard status</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--red);">✓</span> Run reports</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--red);">✓</span> Navigate to other tools</div>
        </div>
      </div>
      <div class="col-lg-5 reveal-right">
        <div style="background:linear-gradient(135deg,var(--blue),var(--dark));border-radius:var(--radius-xl);padding:32px;color:white;text-align:center;">
          <i class="fas fa-chalkboard-teacher" style="font-size:3rem;margin-bottom:16px;opacity:0.9;"></i>
          <h4 style="color:white;margin-bottom:8px;">All-in-one dashboard</h4>
          <p style="font-size:.85rem;color:rgba(255,255,255,.7);">Everything you need to manage attendance — in one place</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ WORKFORCE MANAGEMENT CTA ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-8 reveal-left">
        <h2 style="margin-bottom:16px;">More complex time management needs? Africis can help.</h2>
        <p style="margin-bottom:24px;">Need more than just time and attendance tracking with scheduling? Workforce management from Africis can also help you forecast labor needs, automate attendance policies, track leave cases, and more.</p>
        <a href="contact.php" class="btn btn-primary">Learn more <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="col-lg-4 reveal-right">
        <div style="background:linear-gradient(135deg,var(--red),var(--red-dark));border-radius:var(--radius-lg);padding:28px;text-align:center;color:white;">
          <i class="fas fa-chart-line" style="font-size:2rem;margin-bottom:12px;"></i>
          <strong>Workforce Management</strong>
          <p style="font-size:.8rem;margin-top:8px;color:rgba(255,255,255,.8);">Forecast • Automate • Track</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Let's find the perfect solution for your business</h2>
      <p>You know your business, industry and employees better than anyone. Tell us the details and we'll get you a custom recommendation with pricing.</p>
      <div class="btn-group" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn btn-white btn-lg">Get Custom Recommendation</a>
        <a href="contact.php" class="btn btn-ghost btn-lg">Talk to an Expert →</a>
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
  'use strict';
  
  document.addEventListener('DOMContentLoaded', function() {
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
    
    initScrollReveal();
  });
})();
</script>

</body>
</html>