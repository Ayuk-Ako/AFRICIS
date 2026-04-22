<?php
$pageTitle = "Africis CRM — Customer Relationship Management for African Businesses";
$pageDesc  = "Manage customer relationships, sales pipelines, and marketing activities with Africis CRM. Built for African businesses to grow and scale.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://africis.com/crm.php">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — CRM Page Styles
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
      --green:      #059669;
      --orange:     #f59e0b;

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
    .text-green     { color: var(--green) !important; }
    .text-orange    { color: var(--orange) !important; }
    .bg-off-white   { background: var(--off-white); }
    .bg-blue        { background: var(--blue); }
    .bg-dark        { background: var(--dark); }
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
    .btn-outline-red {
      background: transparent;
      color: var(--red);
      border-color: var(--red);
    }
    .btn-outline-red:hover {
      background: var(--red);
      color: var(--white);
      transform: translateY(-2px);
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

    /* ─── Stats Section ─── */
    .stat-card {
      text-align: center;
      padding: 40px 24px;
      background: rgba(255,255,255,.05);
      border-radius: var(--radius-lg);
    }
    .stat-number {
      font-size: 2.5rem;
      font-weight: 800;
      font-family: var(--font-head);
      color: var(--gold);
      line-height: 1;
    }
    .stat-label {
      font-size: 0.85rem;
      color: rgba(255,255,255,.7);
      margin-top: 8px;
    }

    /* ─── Pipeline Preview ─── */
    .pipeline-stage {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-md);
      padding: 16px;
      height: 100%;
    }
    .stage-title {
      font-weight: 700;
      font-family: var(--font-head);
      padding-bottom: 12px;
      border-bottom: 2px solid var(--gray-200);
      margin-bottom: 12px;
    }
    .deal-item {
      background: var(--off-white);
      padding: 12px;
      border-radius: var(--radius-sm);
      margin-bottom: 8px;
      font-size: 0.8rem;
    }
    .deal-amount {
      color: var(--green);
      font-weight: 600;
      font-size: 0.75rem;
    }

    /* ─── Testimonial ─── */
    .testimonial-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 40px;
      box-shadow: var(--shadow-md);
      position: relative;
    }
    .testimonial-card::before {
      content: '"';
      position: absolute;
      top: 20px; left: 30px;
      font-size: 5rem;
      color: var(--gray-200);
      font-family: Georgia, serif;
    }
    .testimonial-text { font-size: 1rem; font-style: italic; margin-bottom: 24px; position: relative; z-index: 1; }
    .testimonial-author { display: flex; align-items: center; gap: 14px; }
    .testimonial-avatar {
      width: 50px; height: 50px;
      background: linear-gradient(135deg, var(--blue), var(--red));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 1.2rem;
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
    }
    @media (max-width: 767px) {
      .cta-banner { padding: 48px 24px; }
      .testimonial-card { padding: 28px; }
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
      <span style="color:rgba(255,255,255,.7);">CRM</span>
    </div>
    <h1>Customer Relationship Management</h1>
    <p>Manage customer relationships, sales pipelines and marketing activities with ease — built for African businesses to grow and scale.</p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Start Free Trial</a>
      <a href="contact.php" class="btn btn-ghost btn-lg">Request a Demo</a>
    </div>
  </div>
</div>

<!-- ═══════════════════ MAIN OVERVIEW ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Grow Your Business</p>
        <h2 style="margin-bottom:20px;">Everything you need to manage customer relationships</h2>
        <p>Africis CRM helps you track leads, manage sales pipelines, automate marketing campaigns, and provide exceptional customer service — all from one platform.</p>
        <div style="margin-top:28px;display:flex;flex-direction:column;gap:16px;">
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Lead & Contact Management</strong><br><span style="font-size:.85rem;">Track every interaction with prospects and customers</span></div></div>
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Sales Pipeline</strong><br><span style="font-size:.85rem;">Visualize and manage your deals from lead to close</span></div></div>
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Marketing Automation</strong><br><span style="font-size:.85rem;">Email campaigns, segmentation, and analytics</span></div></div>
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Reporting & Analytics</strong><br><span style="font-size:.85rem;">Real-time insights into sales performance</span></div></div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg, var(--blue), var(--dark));border-radius:var(--radius-xl);padding:40px;color:white;">
          <div style="display:flex;justify-content:space-between;margin-bottom:24px;">
            <strong style="font-family:var(--font-head);">Sales Pipeline</strong>
            <span style="background:rgba(255,255,255,.2);padding:4px 12px;border-radius:50px;font-size:.75rem;">This Quarter</span>
          </div>
          <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
            <div><div style="font-size:1.2rem;font-weight:800;">24</div><div style="font-size:.7rem;opacity:0.7;">Leads</div></div>
            <div><div style="font-size:1.2rem;font-weight:800;">16</div><div style="font-size:.7rem;opacity:0.7;">Qualified</div></div>
            <div><div style="font-size:1.2rem;font-weight:800;">8</div><div style="font-size:.7rem;opacity:0.7;">Proposals</div></div>
            <div><div style="font-size:1.2rem;font-weight:800;">5</div><div style="font-size:.7rem;opacity:0.7;">Closed</div></div>
          </div>
          <div style="margin-top:24px;background:rgba(255,255,255,.08);border-radius:12px;padding:16px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span>Deal Value</span><strong>XAF 48.2M</strong></div>
            <div style="height:6px;background:rgba(255,255,255,.2);border-radius:4px;"><div style="width:68%;height:6px;background:var(--gold);border-radius:4px;"></div></div>
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:.7rem;"><span>Target: XAF 70M</span><span>68%</span></div>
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
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Powerful Features</p>
      <h2>Everything you need to grow your business</h2>
      <p>Africis CRM combines sales, marketing, and customer service tools in one unified platform.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-address-book"></i></div>
          <h4>Contact Management</h4>
          <p>Store all customer information, interaction history, and communication logs in one place.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
          <h4>Sales Pipeline</h4>
          <p>Visual drag-and-drop pipeline to track deals through every stage of your sales process.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-envelope"></i></div>
          <h4>Email Marketing</h4>
          <p>Create, send, and track email campaigns. Automate follow-ups based on customer behavior.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-tasks"></i></div>
          <h4>Task Management</h4>
          <p>Assign tasks, set reminders, and track activities to keep your team organized.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
          <h4>Analytics & Reports</h4>
          <p>Real-time dashboards and customizable reports to measure sales performance.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
          <h4>Mobile Access</h4>
          <p>Access your CRM from anywhere with our mobile-optimized interface and apps.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-plug"></i></div>
          <h4>Integrations</h4>
          <p>Connect with email, calendar, accounting, and other business tools seamlessly.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-headset"></i></div>
          <h4>Customer Support</h4>
          <p>Track support tickets, manage customer inquiries, and improve satisfaction.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
          <h4>Data Security</h4>
          <p>Enterprise-grade security with role-based access and data encryption.</p>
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
          <div class="stat-label">Businesses Using Africis</div>
        </div>
      </div>
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">35%</div>
          <div class="stat-label">Average Sales Growth</div>
        </div>
      </div>
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">50+</div>
          <div class="stat-label">Native Integrations</div>
        </div>
      </div>
      <div class="col-md-3 col-6 reveal">
        <div class="stat-card">
          <div class="stat-number">24/7</div>
          <div class="stat-label">Support Available</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ PIPELINE STAGES ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Sales Pipeline</p>
      <h2>Visualize your sales process</h2>
      <p>Track every deal from lead to closed-won with our intuitive pipeline management.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-3 reveal">
        <div class="pipeline-stage">
          <div class="stage-title">🟡 Leads</div>
          <div class="deal-item">TechCorp Solutions<br><span class="deal-amount">XAF 2.5M</span></div>
          <div class="deal-item">Green Energy Ltd<br><span class="deal-amount">XAF 1.8M</span></div>
          <div class="deal-item">AfriCloud Systems<br><span class="deal-amount">XAF 3.2M</span></div>
        </div>
      </div>
      <div class="col-md-3 reveal">
        <div class="pipeline-stage">
          <div class="stage-title">🔵 Qualified</div>
          <div class="deal-item">DataHub Analytics<br><span class="deal-amount">XAF 4.1M</span></div>
          <div class="deal-item">MobilePay Africa<br><span class="deal-amount">XAF 2.9M</span></div>
        </div>
      </div>
      <div class="col-md-3 reveal">
        <div class="pipeline-stage">
          <div class="stage-title">🟠 Proposal</div>
          <div class="deal-item">FinTech Solutions<br><span class="deal-amount">XAF 5.2M</span></div>
          <div class="deal-item">HealthPlus Group<br><span class="deal-amount">XAF 3.8M</span></div>
        </div>
      </div>
      <div class="col-md-3 reveal">
        <div class="pipeline-stage">
          <div class="stage-title">🟢 Closed Won</div>
          <div class="deal-item">EduTech Africa<br><span class="deal-amount">XAF 2.2M</span></div>
          <div class="deal-item">RetailHub Ltd<br><span class="deal-amount">XAF 1.5M</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ TESTIMONIAL ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7 reveal-left">
        <div class="testimonial-card">
          <p class="testimonial-text">Africis CRM transformed how we manage our sales pipeline. We've increased our close rate by 40% and saved countless hours on manual data entry. The integration with our accounting system is seamless.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">MK</div>
            <div><strong>Michael Kofi</strong><br><small>Sales Director, TechHub Ghana</small></div>
          </div>
        </div>
      </div>
      <div class="col-lg-5 reveal-right">
        <div style="background:linear-gradient(135deg, var(--blue), var(--dark));border-radius:var(--radius-xl);padding:40px;color:white;text-align:center;">
          <i class="fas fa-chart-line" style="font-size:3rem;margin-bottom:16px;"></i>
          <h3 style="color:white;margin-bottom:12px;">40% increase in sales</h3>
          <p style="color:rgba(255,255,255,.8);font-size:.875rem;">See how Africis CRM can help your business grow</p>
          <a href="contact.php" class="btn btn-white" style="margin-top:20px;">Get Started →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ INTEGRATION SECTION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="text-center reveal" style="margin-bottom:48px;">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Seamless Integration</p>
      <h2>Connects with the tools you already use</h2>
      <p>Africis CRM integrates with your favorite business applications.</p>
    </div>
    <div class="row g-4 text-center">
      <div class="col-md-2 col-4 reveal"><i class="fab fa-google" style="font-size:2rem;color:var(--gray-400);"></i><p style="font-size:.75rem;margin-top:8px;">Gmail</p></div>
      <div class="col-md-2 col-4 reveal"><i class="fab fa-microsoft" style="font-size:2rem;color:var(--gray-400);"></i><p style="font-size:.75rem;margin-top:8px;">Outlook</p></div>
      <div class="col-md-2 col-4 reveal"><i class="fab fa-whatsapp" style="font-size:2rem;color:var(--gray-400);"></i><p style="font-size:.75rem;margin-top:8px;">WhatsApp</p></div>
      <div class="col-md-2 col-4 reveal"><i class="fas fa-chart-line" style="font-size:2rem;color:var(--gray-400);"></i><p style="font-size:.75rem;margin-top:8px;">Africis ERP</p></div>
      <div class="col-md-2 col-4 reveal"><i class="fas fa-calculator" style="font-size:2rem;color:var(--gray-400);"></i><p style="font-size:.75rem;margin-top:8px;">Accounting</p></div>
      <div class="col-md-2 col-4 reveal"><i class="fas fa-mobile-alt" style="font-size:2rem;color:var(--gray-400);"></i><p style="font-size:.75rem;margin-top:8px;">Mobile App</p></div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to grow your business with Africis CRM?</h2>
      <p>Join thousands of African businesses using Africis to manage customer relationships and drive sales.</p>
      <div class="btn-group" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn btn-white btn-lg">Start Free Trial</a>
        <a href="contact.php" class="btn btn-ghost btn-lg">Talk to Sales →</a>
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