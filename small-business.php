<?php
$pageTitle = "Africis for Small Business — HR, Payroll & Accounting Solutions";
$pageDesc  = "Everything a small or growing business needs to run compliant, efficient HR, payroll and accounting without the overhead. Built for African businesses.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://africis.com/small-business.php">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Small Business Solutions Page Styles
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
      --teal:       #0d9488;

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
    .reveal, .reveal-left, .reveal-right, .solution-card, .btn {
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
    .btn-outline-blue {
      background: transparent;
      color: var(--blue);
      border-color: var(--blue);
    }
    .btn-outline-blue:hover {
      background: var(--blue);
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
    }
    .breadcrumb a:hover { color: var(--gold); }
    .breadcrumb .sep { margin: 0 8px; color: rgba(255,255,255,.4); }
    .page-header h1 { color: var(--white); margin-bottom: 16px; }
    .page-header p { color: rgba(255,255,255,.7); font-size: 1.1rem; max-width: 560px; }

    /* ─── Solution Cards ─── */
    .solution-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 36px 28px;
      transition: var(--transition);
      height: 100%;
      position: relative;
      overflow: hidden;
    }
    .solution-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--red), var(--blue));
      transform: scaleX(0);
      transform-origin: left;
      transition: var(--transition);
    }
    .solution-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); border-color: transparent; }
    .solution-card:hover::before { transform: scaleX(1); }
    .solution-icon {
      width: 56px; height: 56px;
      border-radius: var(--radius-md);
      background: var(--blue-light);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 20px;
      color: var(--blue);
      transition: var(--transition);
    }
    .solution-card:hover .solution-icon { background: var(--blue); color: var(--white); }
    .solution-card h4 { font-size: 1.15rem; margin-bottom: 10px; }
    .solution-card p { font-size: 0.9rem; margin-bottom: 0; }

    /* ─── Benefit Items ─── */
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

    /* ─── Pricing Card ─── */
    .pricing-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 40px;
      text-align: center;
      transition: var(--transition);
      height: 100%;
    }
    .pricing-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-lg);
      border-color: transparent;
    }
    .pricing-price {
      font-size: 2.5rem;
      font-weight: 800;
      font-family: var(--font-head);
      color: var(--blue);
    }
    .pricing-feature {
      padding: 12px 0;
      border-bottom: 1px solid var(--gray-200);
      font-size: 0.875rem;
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
      <a href="#">Solutions</a>
      <span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);">Small Business</span>
    </div>
    <h1>Built for Growing Businesses</h1>
    <p>Everything a small or growing business needs to run compliant, efficient HR and payroll without the overhead.</p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Start Free Trial</a>
      <a href="#pricing" class="btn btn-ghost btn-lg">View Pricing →</a>
    </div>
  </div>
</div>

<!-- ═══════════════════ WHAT AFRICIS OFFERS SMALL BUSINESSES ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Complete Solution for Small Business</p>
        <h2 style="margin-bottom:20px;">Everything you need to grow your business</h2>
        <p>Africis brings enterprise-grade HR, payroll, and accounting solutions to small businesses across Africa. No complex setup, no hidden fees — just the tools you need to succeed.</p>
        <div style="margin-top:28px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div style="display:flex;gap:12px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Affordable pricing</strong><br><span style="font-size:.85rem;">Pay only for what you need</span></div></div>
          <div style="display:flex;gap:12px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Easy to use</strong><br><span style="font-size:.85rem;">No training required</span></div></div>
          <div style="display:flex;gap:12px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Scalable</strong><br><span style="font-size:.85rem;">Grows with your business</span></div></div>
          <div style="display:flex;gap:12px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>24/7 Support</strong><br><span style="font-size:.85rem;">Help when you need it</span></div></div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg, var(--blue), var(--dark));border-radius:var(--radius-xl);padding:40px;color:white;text-align:center;">
          <i class="fas fa-chart-line" style="font-size:3rem;margin-bottom:16px;"></i>
          <h3 style="color:white;margin-bottom:12px;">Trusted by 5,000+ African SMEs</h3>
          <p style="color:rgba(255,255,255,.8);">Join the growing community of small business owners using Africis</p>
          <div style="margin-top:24px;display:flex;justify-content:center;gap:30px;">
            <div><div style="font-size:1.5rem;font-weight:800;">98%</div><div style="font-size:.7rem;">Customer Satisfaction</div></div>
            <div><div style="font-size:1.5rem;font-weight:800;">50+</div><div style="font-size:.7rem;">Hours saved/month</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ SOLUTIONS FOR SMALL BUSINESS ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Solutions</p>
      <h2>Complete business management suite</h2>
      <p>All the tools you need to run your small business efficiently — in one place.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card"><div class="solution-icon"><i class="fas fa-money-bill-wave"></i></div><h4>Payroll Processing</h4><p>Run payroll in minutes, auto-calculate taxes, generate payslips, and stay compliant with local regulations.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card"><div class="solution-icon"><i class="fas fa-users"></i></div><h4>HR Management</h4><p>Manage employee records, leave requests, performance reviews, and onboarding — all in one place.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card"><div class="solution-icon"><i class="fas fa-chart-pie"></i></div><h4>Accounting & Bookkeeping</h4><p>Track income and expenses, send invoices, reconcile accounts, and prepare for tax season.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card"><div class="solution-icon"><i class="fas fa-clock"></i></div><h4>Time & Attendance</h4><p>Track employee hours, manage schedules, and approve time-off requests digitally.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card"><div class="solution-icon"><i class="fas fa-file-signature"></i></div><h4>Compliance Services</h4><p>Stay compliant with tax laws, labor regulations, and filing deadlines across Africa.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card"><div class="solution-icon"><i class="fas fa-boxes"></i></div><h4>Inventory Management</h4><p>Track stock levels, manage purchase orders, and optimize your supply chain.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ KEY BENEFITS ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Why Choose Africis</p>
      <h2>Benefits designed for small business success</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-clock"></i></div>
          <div class="benefit-content"><h4>Save Time</h4><p>Automate repetitive tasks like payroll calculations, tax filings, and report generation.</p></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-shield-alt"></i></div>
          <div class="benefit-content"><h4>Stay Compliant</h4><p>Automatic updates for tax rates, labor laws, and filing requirements across Africa.</p></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
          <div class="benefit-content"><h4>Grow Smarter</h4><p>Real-time insights into your business performance, cash flow, and employee costs.</p></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-cloud-upload-alt"></i></div>
          <div class="benefit-content"><h4>Access Anywhere</h4><p>Cloud-based platform accessible from any device, anywhere in the world.</p></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-headset"></i></div>
          <div class="benefit-content"><h4>Dedicated Support</h4><p>Local support team ready to help you with any question or issue.</p></div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="benefit-item">
          <div class="benefit-icon"><i class="fas fa-lock"></i></div>
          <div class="benefit-content"><h4>Bank-grade Security</h4><p>Your data is protected with enterprise-level encryption and security protocols.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ WHAT'S INCLUDED ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <h2 style="margin-bottom:20px;">What's included in your Africis package</h2>
        <div style="display:flex;flex-direction:column;gap:16px;">
          <div style="display:flex;gap:14px;"><span style="color:var(--green);font-size:1.2rem;">✓</span> <div><strong>Accounting & Bookkeeping</strong><br><span style="font-size:.875rem;">Track finances, send invoices, manage expenses</span></div></div>
          <div style="display:flex;gap:14px;"><span style="color:var(--green);font-size:1.2rem;">✓</span> <div><strong>Recruitment & Onboarding</strong><br><span style="font-size:.875rem;">Post jobs, track candidates, onboard new hires</span></div></div>
          <div style="display:flex;gap:14px;"><span style="color:var(--green);font-size:1.2rem;">✓</span> <div><strong>HR Management</strong><br><span style="font-size:.875rem;">Employee database, leave tracking, performance reviews</span></div></div>
          <div style="display:flex;gap:14px;"><span style="color:var(--green);font-size:1.2rem;">✓</span> <div><strong>Payroll Processing</strong><br><span style="font-size:.875rem;">Auto-calculations, payslips, tax filings</span></div></div>
          <div style="display:flex;gap:14px;"><span style="color:var(--green);font-size:1.2rem;">✓</span> <div><strong>Compliance Reporting</strong><br><span style="font-size:.875rem;">Regulatory filings and compliance alerts</span></div></div>
          <div style="display:flex;gap:14px;"><span style="color:var(--green);font-size:1.2rem;">✓</span> <div><strong>Regulatory Declarations</strong><br><span style="font-size:.875rem;">Auto-submit to tax authorities</span></div></div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg, var(--teal), var(--blue));border-radius:var(--radius-xl);padding:40px;color:white;">
          <i class="fas fa-gem" style="font-size:2rem;margin-bottom:16px;"></i>
          <h3 style="color:white;margin-bottom:12px;">Plus premium features</h3>
          <ul style="list-style:none;padding:0;">
            <li style="margin-bottom:12px;">✓ Mobile app access</li>
            <li style="margin-bottom:12px;">✓ Real-time reporting</li>
            <li style="margin-bottom:12px;">✓ Multi-currency support</li>
            <li style="margin-bottom:12px;">✓ Integration with banks</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ TESTIMONIAL ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 reveal">
        <div class="testimonial-card">
          <p class="testimonial-text">Africis has transformed how we run our small business. What used to take hours of manual work now takes minutes. The payroll automation alone saves us at least 20 hours every month. I can't imagine going back to spreadsheets!</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">AA</div>
            <div><strong>Amara Aboubakar</strong><br><small>Owner, Douala Retail Store</small></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ PRICING SECTION ═══════════════════ -->
<section class="section bg-off-white" id="pricing">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Simple Pricing</p>
      <h2>Affordable plans for growing businesses</h2>
      <p>No hidden fees. Cancel anytime. Start with a free trial.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="pricing-card">
          <h4>Starter</h4>
          <div class="pricing-price">XAF 75,000<span style="font-size:1rem;">/year</span></div>
          <div style="margin:20px 0;">
            <div class="pricing-feature">✓ Up to 10 employees</div>
            <div class="pricing-feature">✓ Basic payroll</div>
            <div class="pricing-feature">✓ Employee database</div>
            <div class="pricing-feature">✓ Email support</div>
          </div>
          <a href="contact.php" class="btn btn-outline-blue">Start Free Trial</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="pricing-card" style="border:2px solid var(--red);">
          <div style="background:var(--red);color:white;padding:4px 12px;border-radius:50px;display:inline-block;margin-bottom:16px;font-size:.7rem;">Most Popular</div>
          <h4>Business</h4>
          <div class="pricing-price">XAF 150,000<span style="font-size:1rem;">/year</span></div>
          <div style="margin:20px 0;">
            <div class="pricing-feature">✓ Up to 50 employees</div>
            <div class="pricing-feature">✓ Full payroll + compliance</div>
            <div class="pricing-feature">✓ HR management suite</div>
            <div class="pricing-feature">✓ Accounting tools</div>
            <div class="pricing-feature">✓ Priority support</div>
          </div>
          <a href="contact.php" class="btn btn-primary">Get Started</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="pricing-card">
          <h4>Growing</h4>
          <div class="pricing-price">XAF 300,000<span style="font-size:1rem;">/year</span></div>
          <div style="margin:20px 0;">
            <div class="pricing-feature">✓ Unlimited employees</div>
            <div class="pricing-feature">✓ Everything in Business</div>
            <div class="pricing-feature">✓ Inventory management</div>
            <div class="pricing-feature">✓ CRM included</div>
            <div class="pricing-feature">✓ Dedicated account manager</div>
          </div>
          <a href="contact.php" class="btn btn-outline-blue">Contact Sales</a>
        </div>
      </div>
    </div>
    <div class="text-center mt-4 reveal">
      <p style="font-size:.85rem;">*All plans include a 14-day free trial. No credit card required.</p>
    </div>
  </div>
</section>

<!-- ═══════════════════ FAQ SECTION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <h2>Frequently Asked Questions</h2>
      <p>Everything you need to know about Africis for small business</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 reveal">
        <div style="padding:20px;background:var(--white);border-radius:var(--radius-md);border:1px solid var(--gray-200);height:100%;">
          <h4 style="margin-bottom:12px;">How long does it take to set up?</h4>
          <p style="font-size:.875rem;">Most small businesses are up and running within 2-5 business days. Our onboarding team provides dedicated support to ensure a smooth transition.</p>
        </div>
      </div>
      <div class="col-md-6 reveal">
        <div style="padding:20px;background:var(--white);border-radius:var(--radius-md);border:1px solid var(--gray-200);height:100%;">
          <h4 style="margin-bottom:12px;">Can I migrate my existing data?</h4>
          <p style="font-size:.875rem;">Yes! We provide data migration tools and support to help you import employee data, financial records, and historical payroll information.</p>
        </div>
      </div>
      <div class="col-md-6 reveal">
        <div style="padding:20px;background:var(--white);border-radius:var(--radius-md);border:1px solid var(--gray-200);height:100%;">
          <h4 style="margin-bottom:12px;">Do I need technical expertise?</h4>
          <p style="font-size:.875rem;">Not at all. Africis is designed to be intuitive and user-friendly. Most business owners can start using it without any training.</p>
        </div>
      </div>
      <div class="col-md-6 reveal">
        <div style="padding:20px;background:var(--white);border-radius:var(--radius-md);border:1px solid var(--gray-200);height:100%;">
          <h4 style="margin-bottom:12px;">Is my data secure?</h4>
          <p style="font-size:.875rem;">Absolutely. We use bank-grade 256-bit encryption, regular security audits, and role-based access control to keep your data safe.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to grow your small business with Africis?</h2>
      <p>Join 5,000+ African small businesses that trust Africis to manage their people and finances.</p>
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