<?php
$pageTitle = "Africis Cloud Accounting Software — Financial Management for African Businesses";
$pageDesc  = "Improve financial controls, close faster and produce accurate reports. Cloud accounting software for African businesses with real-time insights.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://africis.com/financial.php">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Financial/Accounting Page Styles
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
    .text-teal      { color: var(--teal) !important; }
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

    /* ─── Dashboard Preview ─── */
    .dashboard-card {
      background: linear-gradient(135deg, var(--blue), var(--dark));
      border-radius: var(--radius-xl);
      padding: 40px;
      color: white;
    }
    .metric-box {
      background: rgba(255,255,255,.1);
      border-radius: var(--radius-md);
      padding: 20px;
      text-align: center;
    }
    .metric-value {
      font-size: 1.8rem;
      font-weight: 800;
      font-family: var(--font-head);
    }
    .metric-label {
      font-size: 0.75rem;
      opacity: 0.7;
    }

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
      .dashboard-card { padding: 32px; }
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
      <span style="color:rgba(255,255,255,.7);">Financial Management</span>
    </div>
    <h1>Africis Cloud Accounting Software</h1>
    <p>Improve financial controls, close faster and produce accurate reports — all in one powerful platform.</p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Schedule a Demo</a>
      <a href="#pricing" class="btn btn-ghost btn-lg">View Pricing →</a>
    </div>
  </div>
</div>

<!-- ═══════════════════ WHAT IS AFRICIS ACCOUNTING ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">What is Africis Accounting Software?</p>
        <h2 style="margin-bottom:20px;">Simplify financial management for your business</h2>
        <p>Africis accounting software simplifies the process of recording transactions, managing payables and receivables, collecting taxes and closing the books. It enables timely, accurate reporting and greater control of financial assets.</p>
        <p style="margin-top:16px;">With real-time access to financial data, you can quickly drill into details to resolve issues and generate statements and disclosures to comply with multiple regulatory financial compliance requirements.</p>
        <div style="margin-top:28px;">
          <a href="contact.php" class="btn btn-primary">Learn More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div class="dashboard-card">
          <div style="display:flex;justify-content:space-between;margin-bottom:24px;">
            <strong style="font-family:var(--font-head);">Financial Dashboard</strong>
            <span style="background:rgba(255,255,255,.2);padding:4px 12px;border-radius:50px;font-size:.75rem;">Q2 2025</span>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
            <div class="metric-box"><div class="metric-value">XAF 48.2M</div><div class="metric-label">Revenue</div></div>
            <div class="metric-box"><div class="metric-value">XAF 32.1M</div><div class="metric-label">Expenses</div></div>
            <div class="metric-box"><div class="metric-value">XAF 16.1M</div><div class="metric-label">Net Profit</div></div>
            <div class="metric-box"><div class="metric-value">XAF 124M</div><div class="metric-label">Assets</div></div>
          </div>
          <div style="background:rgba(255,255,255,.08);border-radius:12px;padding:16px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span>Cash Flow</span><strong>+XAF 4.2M</strong></div>
            <div style="height:6px;background:rgba(255,255,255,.2);border-radius:4px;"><div style="width:68%;height:6px;background:var(--gold);border-radius:4px;"></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ ACCOUNTING ALL IN ONE PLACE ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg, var(--teal), var(--blue));border-radius:var(--radius-xl);padding:40px;color:white;text-align:center;">
          <i class="fas fa-chart-line" style="font-size:3rem;margin-bottom:16px;"></i>
          <h3 style="color:white;margin-bottom:12px;">Accounting All in One Place</h3>
          <p style="color:rgba(255,255,255,.8);">Gain real-time insights into profitability ratios, inventory margins, liabilities, fixed assets, taxes and cash positions.</p>
        </div>
      </div>
      <div class="col-lg-6 reveal-left">
        <h2 style="margin-bottom:20px;">Accounting All in One Place</h2>
        <p>Gain real-time insights into numerous financial metrics, such as profitability ratios, inventory margins, liabilities, fixed assets, taxes and cash positions. Ensure compliance with accounting standards, government regulations, tax codes and internal policies.</p>
        <div style="margin-top:24px;display:flex;flex-wrap:wrap;gap:16px;">
          <div style="display:flex;gap:10px;"><span style="color:var(--green);">✓</span> Real-time financial metrics</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--green);">✓</span> Regulatory compliance</div>
          <div style="display:flex;gap:10px;"><span style="color:var(--green);">✓</span> Audit-ready reports</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ DO MORE SECTION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <h2 style="margin-bottom:20px;">Do more with automation</h2>
        <p>Automating repetitive tasks, such as creating journal entries or reconciling account statements, and eliminating the need to collect and normalize data from other departments saves finance teams dozens of hours every month.</p>
        <p style="margin-top:16px;">Now, they can focus on reviewing transaction details, investigating anomalies and analyzing trends.</p>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:var(--blue-light);border-radius:var(--radius-lg);padding:32px;">
          <div style="display:flex;gap:20px;margin-bottom:20px;">
            <i class="fas fa-robot" style="font-size:2rem;color:var(--blue);"></i>
            <div><strong>Automated Journal Entries</strong><br><span style="font-size:.875rem;">Save up to 30 hours per month</span></div>
          </div>
          <div style="display:flex;gap:20px;margin-bottom:20px;">
            <i class="fas fa-file-invoice" style="font-size:2rem;color:var(--blue);"></i>
            <div><strong>Auto-Reconciliation</strong><br><span style="font-size:.875rem;">Match transactions automatically</span></div>
          </div>
          <div style="display:flex;gap:20px;">
            <i class="fas fa-chart-bar" style="font-size:2rem;color:var(--blue);"></i>
            <div><strong>Real-time Analytics</strong><br><span style="font-size:.875rem;">Identify trends instantly</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ ACCESS ANYWHERE ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg, var(--dark), var(--blue));border-radius:var(--radius-xl);padding:40px;color:white;text-align:center;">
          <i class="fas fa-cloud-upload-alt" style="font-size:3rem;margin-bottom:16px;"></i>
          <h3 style="color:white;margin-bottom:12px;">Access Anywhere, Anytime</h3>
          <p style="color:rgba(255,255,255,.8);">Because your data is stored in the cloud, not in your office, it is available anywhere there's an internet connection.</p>
        </div>
      </div>
      <div class="col-lg-6 reveal-left">
        <h2 style="margin-bottom:20px;">Access Anywhere</h2>
        <p>Because your data is stored in the cloud, not in your office, it is available anywhere there's an internet connection. Your accounting team, executives, operational teams and employees can work from anywhere, anytime.</p>
        <div style="margin-top:24px;display:flex;gap:20px;">
          <div><i class="fas fa-laptop" style="font-size:1.5rem;color:var(--blue);"></i><br><span style="font-size:.75rem;">Desktop</span></div>
          <div><i class="fas fa-tablet-alt" style="font-size:1.5rem;color:var(--blue);"></i><br><span style="font-size:.75rem;">Tablet</span></div>
          <div><i class="fas fa-mobile-alt" style="font-size:1.5rem;color:var(--blue);"></i><br><span style="font-size:.75rem;">Mobile</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ ACCOUNTING AND BEYOND ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-8 reveal-left">
        <h2 style="margin-bottom:16px;">Accounting and Beyond</h2>
        <p>As your company grows and you face more complex business challenges, Africis has got you covered. As a unified platform, Africis accounting software seamlessly integrates with all the other pieces of the suite, including financial management capabilities, inventory and order management, HR, customer management, ecommerce and more.</p>
        <p style="margin-top:16px;">Now you can stop worrying about your business systems and concentrate on growth.</p>
      </div>
      <div class="col-lg-4 reveal-right">
        <div style="background:linear-gradient(135deg, var(--red), var(--red-dark));border-radius:var(--radius-lg);padding:28px;text-align:center;color:white;">
          <i class="fas fa-cubes" style="font-size:2rem;margin-bottom:12px;"></i>
          <strong>Unified Platform</strong>
          <p style="font-size:.8rem;margin-top:8px;">One system. All your business needs.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FEATURES GRID ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Cloud Accounting Features</p>
      <h2>Everything you need for financial excellence</h2>
      <p>Africis seamlessly couples core finance and accounting functions with strong compliance management.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-book"></i></div><h4>General Ledger</h4><p>Accounting professionals gain flexibility, richer reporting, enhanced audit trails and customizable account types.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-coins"></i></div><h4>Cash Management</h4><p>Track cash flow, manage bank reconciliations and optimize working capital.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-receipt"></i></div><h4>Accounts Receivable</h4><p>Manage invoices, track payments and reduce days sales outstanding.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-credit-card"></i></div><h4>Accounts Payable</h4><p>Streamline vendor payments, manage bills and optimize payment cycles.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-file-invoice-dollar"></i></div><h4>Tax Management</h4><p>Automate tax calculations, filings and compliance with local regulations.</p></div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="feature-card"><div class="feature-icon"><i class="fas fa-building"></i></div><h4>Fixed Assets Management</h4><p>Track depreciation, asset lifecycle and maintenance schedules.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ FASTER TIME TO VALUE ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <h2 style="margin-bottom:20px;">Faster Time to Value</h2>
        <p>Africis has packaged the experience gained from thousands of deployments across Africa into a set of leading practices. These practices pave a clear path to success and are proven to deliver rapid business value.</p>
        <p style="margin-top:16px;">Intelligent, stepped implementations begin with sales and span the entire customer lifecycle, so there's continuity from sales to services to support.</p>
      </div>
      <div class="col-lg-6 reveal-right">
        <div class="testimonial-card">
          <p class="testimonial-text">Africis is a product of Sure Engineering and Technology LTD. We trust it so much that we use it in every business operation in our company. We will be glad to share the benefits we are experiencing with you.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">SE</div>
            <div><strong>SE-TL</strong><br><small>Sure Engineering & Technology Ltd</small></div>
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
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Pricing</p>
      <h2>How Much Does Africis' Cloud Accounting Software Cost?</h2>
      <p>Companies of every size, from pre-revenue startups to fast-growing businesses, have made the move to Africis.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-5 reveal">
        <div class="pricing-card">
          <h4>Professional</h4>
          <div class="pricing-price">XAF 150,000<span style="font-size:1rem;">/year</span></div>
          <div style="margin:20px 0;">
            <div class="pricing-feature">✓ Core Accounting Features</div>
            <div class="pricing-feature">✓ Up to 5 Users</div>
            <div class="pricing-feature">✓ Basic Reporting</div>
            <div class="pricing-feature">✓ Email Support</div>
          </div>
          <a href="contact.php" class="btn btn-outline-blue">Get Started</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-5 reveal">
        <div class="pricing-card" style="border:2px solid var(--red);">
          <div style="background:var(--red);color:white;padding:4px 12px;border-radius:50px;display:inline-block;margin-bottom:16px;font-size:.7rem;">Most Popular</div>
          <h4>Enterprise</h4>
          <div class="pricing-price">XAF 350,000<span style="font-size:1rem;">/year</span></div>
          <div style="margin:20px 0;">
            <div class="pricing-feature">✓ All Professional Features</div>
            <div class="pricing-feature">✓ Unlimited Users</div>
            <div class="pricing-feature">✓ Advanced Analytics</div>
            <div class="pricing-feature">✓ Priority Support</div>
            <div class="pricing-feature">✓ API Access</div>
          </div>
          <a href="contact.php" class="btn btn-primary">Contact Sales</a>
        </div>
      </div>
    </div>
    <div class="text-center mt-4 reveal">
      <p style="font-size:.85rem;">*One-time implementation fee applies. Optional modules available. Pricing in XAF, other currencies available.</p>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to streamline your financial operations?</h2>
      <p>Learn how Africis Cloud Accounting Software can transform your business.</p>
      <div class="btn-group" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn btn-white btn-lg">Schedule a Demo</a>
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