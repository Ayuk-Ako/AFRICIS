<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Careers at Africis — Open Positions</title>
  <meta name="description" content="Join the Africis team. Browse our open positions and help build the future of HR & accounting software for Africa.">
  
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

    /* ─── Page Header (Careers) ─── */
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

    /* ─── Job Cards ─── */
    .job-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-md);
      padding: 24px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      transition: var(--transition);
    }
    .job-card:hover {
      border-color: transparent;
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }
    .job-dept {
      display: inline-block;
      padding: 4px 12px;
      background: rgba(204,0,0,.08);
      color: var(--red);
      font-size: 0.7rem;
      font-weight: 700;
      font-family: var(--font-head);
      border-radius: 50px;
      margin-bottom: 12px;
    }
    .job-tag {
      font-size: 0.75rem;
      color: var(--gray-400);
      background: var(--off-white);
      padding: 4px 10px;
      border-radius: 50px;
    }
    .job-tag.remote {
      background: rgba(16,185,129,.1);
      color: #059669;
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
    .btn-group { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

    /* ─── Reveal Animations ─── */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.revealed { opacity: 1; transform: translateY(0); }

    /* ─── Footer ─── */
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
      .job-card { flex-direction: column; align-items: flex-start; }
    }
    @media (max-width: 767px) {
      .footer-bottom { justify-content: center; text-align: center; }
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
      <a href="../index.php">Home</a>
      <span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);">Careers</span>
    </div>
    <h1>Need a Job?</h1>
    <p>Join a growing team building Africa's leading HR & accounting platform. Check our open positions below.</p>
  </div>
</div>

<!-- ═══════════════════ CULTURE / PERKS SECTION ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 reveal">
        <div style="display:flex;gap:16px;align-items:flex-start;">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">🌍</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">Work across Africa</strong>
            <span style="font-size:.875rem;color:var(--gray-400);">Collaborate with colleagues across 25+ countries</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div style="display:flex;gap:16px;align-items:flex-start;">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">📱</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">Flexible working</strong>
            <span style="font-size:.875rem;color:var(--gray-400);">Remote and hybrid options for most roles</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div style="display:flex;gap:16px;align-items:flex-start;">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">📚</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">Learning budget</strong>
            <span style="font-size:.875rem;color:var(--gray-400);">Annual L&D allowance for courses and conferences</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div style="display:flex;gap:16px;align-items:flex-start;">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">🏥</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">Health coverage</strong>
            <span style="font-size:.875rem;color:var(--gray-400);">Comprehensive health insurance for you and family</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div style="display:flex;gap:16px;align-items:flex-start;">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">🚀</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">Growth track</strong>
            <span style="font-size:.875rem;color:var(--gray-400);">Clear career progression paths and mentorship</span>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div style="display:flex;gap:16px;align-items:flex-start;">
          <div style="width:48px;height:48px;border-radius:12px;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">💰</div>
          <div>
            <strong style="display:block;font-family:var(--font-head);margin-bottom:4px;">Competitive pay</strong>
            <span style="font-size:.875rem;color:var(--gray-400);">Market-leading salaries benchmarked to local rates</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ JOB LISTINGS ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Open Positions</p>
      <h2>Current Opportunities</h2>
      <p>Don't see a role that fits? <a href="contact.php" style="color:var(--red);font-weight:600;">Send us your CV anyway →</a></p>
    </div>

    <div style="display:flex;flex-direction:column;gap:12px;">
      <!-- Senior Backend Developer -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Engineering</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Senior Backend Developer</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Yaoundé, Cameroon</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🌐 Remote possible</span>
          </div>
        </div>
        <a href="contact.php?role=Senior%20Backend%20Developer" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- Payroll Compliance Specialist -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Compliance</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Payroll Compliance Specialist</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Nairobi, Kenya</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🏢 On-site</span>
          </div>
        </div>
        <a href="contact.php?role=Payroll%20Compliance%20Specialist" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- Product Manager — HR Suite -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Product</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Product Manager — HR Suite</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Lagos, Nigeria</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🔀 Hybrid</span>
          </div>
        </div>
        <a href="contact.php?role=Product%20Manager%20%E2%80%94%20HR%20Suite" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- Customer Success Manager -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Customer Success</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Customer Success Manager</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Accra, Ghana</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🌐 Remote possible</span>
          </div>
        </div>
        <a href="contact.php?role=Customer%20Success%20Manager" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- Frontend Developer (React) -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Engineering</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Frontend Developer (React)</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Yaoundé, Cameroon</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag remote">🌐 Remote</span>
          </div>
        </div>
        <a href="contact.php?role=Frontend%20Developer%20(React)" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- Sales Executive — West Africa -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Sales</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Sales Executive — West Africa</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Abidjan, Côte d'Ivoire</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🏢 On-site</span>
          </div>
        </div>
        <a href="contact.php?role=Sales%20Executive%20%E2%80%94%20West%20Africa" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- HR Business Partner -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">People</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">HR Business Partner</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Yaoundé, Cameroon</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🏢 On-site</span>
          </div>
        </div>
        <a href="contact.php?role=HR%20Business%20Partner" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- DevOps / Cloud Engineer -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Engineering</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">DevOps / Cloud Engineer</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Remote</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag remote">🌐 Remote</span>
          </div>
        </div>
        <a href="contact.php?role=DevOps%20%2F%20Cloud%20Engineer" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
      <!-- Financial Accountant -->
      <div class="job-card reveal">
        <div style="flex:1;">
          <div class="job-dept">Finance</div>
          <h4 style="font-size:1.1rem;margin:4px 0 8px;">Financial Accountant</h4>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="job-tag">📍 Yaoundé, Cameroon</span>
            <span class="job-tag">🕐 Full-time</span>
            <span class="job-tag">🏢 On-site</span>
          </div>
        </div>
        <a href="contact.php?role=Financial%20Accountant" class="btn btn-primary btn-sm" style="white-space:nowrap;">Apply Now</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA SECTION ═══════════════════ -->
<section class="section-sm bg-off-white">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Don't see the right role?</h2>
      <p>We're always looking for talented people who are passionate about building for Africa. Send us your CV and tell us how you'd contribute.</p>
      <div class="btn-group">
        <a href="contact.php" class="btn btn-white btn-lg">Send Spontaneous Application</a>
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