<?php
$pageTitle = "Africis Smart Compliance — HCM Compliance Solutions for Africa";
$pageDesc  = "Minimize the impact of time-consuming and costly human capital management compliance tasks. Simplify payroll tax, wage garnishments, contractor management and more.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://africis.com/compliance.php">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    /* =========================================
       AFRICIS — Smart Compliance Page Styles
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

    /* ─── Solution Cards ─── */
    .solution-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 32px 28px;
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

    /* ─── Three Pillars ─── */
    .pillar-card {
      text-align: center;
      padding: 32px 24px;
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1px solid var(--gray-200);
      transition: var(--transition);
      height: 100%;
    }
    .pillar-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
    }
    .pillar-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, var(--blue-light), var(--off-white));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      color: var(--blue);
    }

    /* ─── Cost Calculator ─── */
    .calculator-box {
      background: linear-gradient(135deg, var(--blue), var(--dark));
      border-radius: var(--radius-xl);
      padding: 48px;
      color: white;
    }
    .calculator-input {
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.2);
      border-radius: var(--radius-md);
      padding: 16px 20px;
      width: 100%;
      color: white;
      font-size: 1rem;
    }
    .calculator-input:focus {
      outline: none;
      border-color: var(--gold);
    }
    .calculator-input::placeholder {
      color: rgba(255,255,255,.5);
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
    .testimonial-text { font-size: 1.05rem; font-style: italic; margin-bottom: 24px; position: relative; z-index: 1; }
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
      .calculator-box { padding: 32px; }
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
      <span style="color:rgba(255,255,255,.7);">Smart Compliance</span>
    </div>
    <h1>Africis Smart Compliance</h1>
    <p>Minimize the impact of time-consuming and costly human capital management (HCM) compliance tasks, no matter what payroll system you're using.</p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Get a Free Demo</a>
      <a href="#calculator" class="btn btn-ghost btn-lg">Calculate Your Savings →</a>
    </div>
  </div>
</div>

<!-- ═══════════════════ MAIN VALUE PROPOSITION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Turn Compliance into Opportunity</p>
        <h2 style="margin-bottom:20px;">Turn your HCM compliance obligations into opportunities</h2>
        <p>Does your current system or in-house process have what it takes to keep up with changes to compliance requirements, such as payroll tax and remittance laws, new wage garnishment orders and more?</p>
        <div style="margin-top:28px;display:flex;flex-direction:column;gap:16px;">
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Simplify compliance complexity</strong></div></div>
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Save time on compliance activities</strong></div></div>
          <div style="display:flex;gap:14px;align-items:center;"><div style="width:32px;height:32px;background:rgba(204,0,0,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--red);">✓</div><div><strong>Mitigate compliance risks</strong></div></div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:linear-gradient(135deg, var(--blue), var(--dark));border-radius:var(--radius-xl);padding:40px;color:white;text-align:center;">
          <i class="fas fa-shield-alt" style="font-size:3rem;margin-bottom:20px;opacity:0.9;"></i>
          <h3 style="color:white;margin-bottom:16px;">Africis Smart Compliance</h3>
          <p style="color:rgba(255,255,255,.8);">A comprehensive and customizable suite of technology and services</p>
          <div style="margin-top:24px;display:flex;justify-content:center;gap:20px;flex-wrap:wrap;">
            <span style="background:rgba(255,255,255,.1);padding:8px 16px;border-radius:50px;font-size:.8rem;">Technology</span>
            <span style="background:rgba(255,255,255,.1);padding:8px 16px;border-radius:50px;font-size:.8rem;">Services</span>
            <span style="background:rgba(255,255,255,.1);padding:8px 16px;border-radius:50px;font-size:.8rem;">Expertise</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ THREE PILLARS ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Capabilities</p>
      <h2>Africis Smart Compliance features and benefits</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="pillar-card">
          <div class="pillar-icon"><i class="fas fa-cogs"></i></div>
          <h4>Capabilities</h4>
          <p style="font-size:.875rem;">Comprehensive compliance solutions tailored to your business needs across Africa.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="pillar-card">
          <div class="pillar-icon"><i class="fas fa-plug"></i></div>
          <h4>Integration</h4>
          <p style="font-size:.875rem;">Seamlessly connect your existing HCM system to Africis Smart Compliance.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="pillar-card">
          <div class="pillar-icon"><i class="fas fa-headset"></i></div>
          <h4>Expertise & Support</h4>
          <p style="font-size:.875rem;">Dedicated compliance experts to guide you through every regulation change.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ 7 SOLUTIONS GRID ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Solve Your HCM Compliance Challenges</p>
      <h2>Seven customizable solutions</h2>
      <p>Africis Smart Compliance provides a comprehensive suite of customizable solutions</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-chart-line"></i></div>
          <h4>Business Tax Credits</h4>
          <p>Don't miss out on valuable tax credits and business incentives.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-money-bill-wave"></i></div>
          <h4>Wage Payments</h4>
          <p>Provide your employees with flexible, 100% electronic payment options and save time and money.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-calculator"></i></div>
          <h4>Payroll Taxes</h4>
          <p>Easily manage your employment tax filing process and remittance.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-heartbeat"></i></div>
          <h4>Health Compliance</h4>
          <p>Meet the demands of Health in your Country and the evolving health care reform landscape.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-gavel"></i></div>
          <h4>Wage Garnishments</h4>
          <p>Improve efficiency of wage garnishment processing and administration.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-users"></i></div>
          <h4>Contractor Management</h4>
          <p>Onboard, verify, manage and pay your contingent workforce.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-file-alt"></i></div>
          <h4>Unemployment Claims</h4>
          <p>Improve claims management and help reduce unemployment costs.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-id-card"></i></div>
          <h4>Employment Verification</h4>
          <p>Provide secure, 24/7 access to employment and income verifications.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="solution-card">
          <div class="solution-icon"><i class="fas fa-link"></i></div>
          <h4>Connect Your HCM</h4>
          <p>Simplify and unify HCM compliance processes by integrating your system with Africis Smart Compliance.</p>
        </div>
      </div>
    </div>
    <div class="text-center mt-4 reveal">
      <a href="contact.php" class="btn btn-primary">Learn More About All Solutions →</a>
    </div>
  </div>
</section>

<!-- ═══════════════════ COST CALCULATOR SECTION ═══════════════════ -->
<section class="section bg-off-white" id="calculator">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Cost Savings Calculator</p>
        <h2 style="margin-bottom:20px;">Is staying compliant costing you?</h2>
        <p>There are avoidable costs associated with the work to stay compliant. Calculate your potential cost savings with Africis Smart Compliance.</p>
        <div class="calculator-box" style="margin-top:24px;">
          <h3 style="color:white;margin-bottom:16px;">Estimate Your Savings</h3>
          <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-size:.875rem;">Number of employees</label>
            <input type="number" id="employeeCount" class="calculator-input" placeholder="Enter number of employees" value="50">
          </div>
          <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-size:.875rem;">Hours spent on compliance per month</label>
            <input type="number" id="hoursSpent" class="calculator-input" placeholder="Hours per month" value="40">
          </div>
          <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-size:.875rem;">Average hourly rate (XAF)</label>
            <input type="number" id="hourlyRate" class="calculator-input" placeholder="Hourly rate in XAF" value="2500">
          </div>
          <div style="background:rgba(255,255,255,.15);border-radius:var(--radius-md);padding:20px;text-align:center;">
            <div style="font-size:.8rem;opacity:0.8;">Estimated annual savings</div>
            <div style="font-size:2rem;font-weight:800;" id="savingsResult">XAF 1,200,000</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div class="testimonial-card">
          <p class="testimonial-text">We now have a level of precision and accuracy that we could never have achieved with our manual process. I have tremendous faith that everything's being done correctly and accurately — and that level of precision and accuracy is so much greater than when we did this manually.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">JN</div>
            <div><strong>JNA Oben Foundation</strong><br><small>Non-Profit Organization, Cameroon</small></div>
          </div>
        </div>
        <div style="margin-top:32px;background:var(--blue-light);border-radius:var(--radius-lg);padding:28px;text-align:center;">
          <i class="fas fa-chalkboard-teacher" style="font-size:2rem;color:var(--blue);margin-bottom:12px;"></i>
          <h4 style="margin-bottom:8px;">Explore our demo</h4>
          <p style="font-size:.875rem;">See how much simpler HCM compliance can be — no matter what HCM system you're currently using.</p>
          <a href="contact.php" class="btn btn-primary" style="margin-top:16px;">Request Demo →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ INTEGRATION CTA ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-8 reveal-left">
        <h2 style="margin-bottom:16px;">Connect your HCM to Africis Smart Compliance</h2>
        <p style="margin-bottom:24px;">Simplify and unify HCM compliance processes by integrating your system with Africis Smart Compliance. No matter what payroll system you're using, our solutions work seamlessly with your existing infrastructure.</p>
        <a href="contact.php" class="btn btn-primary">Learn More <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="col-lg-4 reveal-right">
        <div style="background:linear-gradient(135deg, var(--red), var(--red-dark));border-radius:var(--radius-lg);padding:28px;text-align:center;color:white;">
          <i class="fas fa-plug" style="font-size:2rem;margin-bottom:12px;"></i>
          <strong>Seamless Integration</strong>
          <p style="font-size:.8rem;margin-top:8px;color:rgba(255,255,255,.8);">Works with any HCM system</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Ready to simplify your HCM compliance?</h2>
      <p>Join hundreds of African businesses that trust Africis Smart Compliance to handle their payroll tax, wage garnishments, contractor management and more.</p>
      <div class="btn-group" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn btn-white btn-lg">Get Started</a>
        <a href="contact.php" class="btn btn-ghost btn-lg">Talk to a Compliance Expert →</a>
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
    
    // Cost Calculator
    function initCalculator() {
      const employeeInput = document.getElementById('employeeCount');
      const hoursInput = document.getElementById('hoursSpent');
      const rateInput = document.getElementById('hourlyRate');
      const savingsResult = document.getElementById('savingsResult');
      
      function calculateSavings() {
        let employees = parseInt(employeeInput.value) || 0;
        let hours = parseInt(hoursInput.value) || 0;
        let rate = parseInt(rateInput.value) || 0;
        
        // Annual savings = (hours per month * hourly rate * 12) + (employees * 5000)
        let laborSavings = hours * rate * 12;
        let penaltySavings = employees * 5000;
        let totalSavings = laborSavings + penaltySavings;
        
        savingsResult.textContent = 'XAF ' + totalSavings.toLocaleString();
      }
      
      if (employeeInput && hoursInput && rateInput && savingsResult) {
        employeeInput.addEventListener('input', calculateSavings);
        hoursInput.addEventListener('input', calculateSavings);
        rateInput.addEventListener('input', calculateSavings);
        calculateSavings();
      }
    }
    
    initScrollReveal();
    initCalculator();
  });
})();
</script>

</body>
</html>