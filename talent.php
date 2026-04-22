<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Africis — Talent Management | Hire, Develop & Retain Your People</title>
  <meta name="description" content="Drive performance throughout every phase of the talent journey with Africis Talent. From recruiting to retirement — unified technology and best-practice guidance for African businesses.">
  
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
    .breadcrumb a { color: rgba(255,255,255,.7); transition: var(--transition); }
    .breadcrumb a:hover { color: var(--gold); }
    .breadcrumb .sep { margin: 0 8px; color: rgba(255,255,255,.4); }
    .page-header h1 { color: var(--white); margin-bottom: 16px; }
    .page-header p { color: rgba(255,255,255,.7); font-size: 1.1rem; max-width: 560px; }

    /* ─── Section Cards ─── */
    .service-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      padding: 36px 28px;
      transition: var(--transition);
      height: 100%;
    }
    .service-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); border-color: transparent; }
    .service-icon {
      width: 56px; height: 56px;
      border-radius: var(--radius-md);
      background: var(--blue-light);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 20px;
      color: var(--blue);
    }
    .service-card h4 { font-size: 1.15rem; margin-bottom: 12px; }
    .service-card p { font-size: 0.9rem; margin-bottom: 0; }

    /* ─── Feature Grid (2-col layout) ─── */
    .feature-grid-item {
      display: flex;
      gap: 16px;
      padding: 20px 0;
      border-bottom: 1px solid var(--gray-200);
    }
    .feature-grid-item:last-child { border-bottom: none; }
    .feature-icon-sm {
      width: 44px;
      height: 44px;
      background: var(--blue-light);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      color: var(--blue);
      flex-shrink: 0;
    }
    .feature-grid-item strong { display: block; font-family: var(--font-head); margin-bottom: 4px; }
    .feature-grid-item span { font-size: 0.85rem; color: var(--gray-500); }

    /* ─── Testimonial Card ─── */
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
      <span style="color:rgba(255,255,255,.7);">Talent Management</span>
    </div>
    <h1>Africis Talent</h1>
    <p>Drive performance throughout every phase of the talent journey with a comprehensive solution that unites state-of-the-art technology and best-practice guidance.</p>
  </div>
</div>

<!-- ═══════════════════ INTRO: Connected Talent Journey ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7 reveal">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">From Hire to Retire</p>
        <h2 style="margin-bottom:20px;">Bring your people a connected talent journey</h2>
        <p style="margin-bottom:24px;">No matter your business's size or industry, we can help you excel at recruitment and onboarding, learning and development, performance management, and more — all in one unified platform.</p>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
          <a href="contact.php" class="btn btn-primary">Schedule a Demo</a>
          <a href="#recruiting" class="btn btn-secondary">Explore Solutions →</a>
        </div>
      </div>
      <div class="col-lg-5 reveal">
        <div style="background:linear-gradient(135deg,var(--blue-light),var(--white));border-radius:var(--radius-xl);padding:32px;border:1px solid var(--gray-200);text-align:center;">
          <div style="font-size:3rem;margin-bottom:16px;">🎯</div>
          <h4 style="margin-bottom:12px;">Work is personal</h4>
          <p style="font-size:.85rem;">Your talent strategy should be, too. The path to a people-centered workplace starts here.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ RECRUITING & HIRING SECTION ═══════════════════ -->
<section class="section bg-off-white" id="recruiting">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <div style="background:linear-gradient(135deg,var(--blue),var(--dark));border-radius:var(--radius-xl);padding:40px;color:white;">
          <div style="font-size:2.5rem;margin-bottom:16px;">🎯</div>
          <h3 style="color:white;margin-bottom:16px;">Recruiting and hiring</h3>
          <p style="color:rgba(255,255,255,.8);margin-bottom:24px;">Recruit the best people for your organization. Turn to Africis' wide range of talent solutions for help sourcing in-demand candidates.</p>
          <div style="display:flex;flex-wrap:wrap;gap:12px;">
            <span style="background:rgba(255,255,255,.1);padding:6px 14px;border-radius:50px;font-size:.8rem;">Full-time</span>
            <span style="background:rgba(255,255,255,.1);padding:6px 14px;border-radius:50px;font-size:.8rem;">Contractors</span>
            <span style="background:rgba(255,255,255,.1);padding:6px 14px;border-radius:50px;font-size:.8rem;">Remote</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <h3 style="margin-bottom:24px;">Comprehensive hiring solutions</h3>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">📢</div>
          <div><strong>Recruiting</strong><span>Deploy technology or rely on outsourced support to grab the attention of top talent.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">⚡</div>
          <div><strong>Hiring</strong><span>Harness the power of software, data and services to simplify the hiring process.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">🔍</div>
          <div><strong>Screening services</strong><span>Vet candidates quickly while complying with various regulations.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">💰</div>
          <div><strong>Compensation</strong><span>Create competitive and equitable compensation strategies.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">🎉</div>
          <div><strong>Onboarding</strong><span>Equip new employees or those changing positions with a digital, consumer-like onboarding experience.</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ TALENT MANAGEMENT & ACTIVATION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5 flex-row-reverse">
      <div class="col-lg-6 reveal">
        <div style="background:linear-gradient(135deg,var(--red),var(--dark));border-radius:var(--radius-xl);padding:40px;color:white;">
          <div style="font-size:2.5rem;margin-bottom:16px;">🚀</div>
          <h3 style="color:white;margin-bottom:16px;">Talent management and activation</h3>
          <p style="color:rgba(255,255,255,.8);margin-bottom:24px;">Develop your workforce and further their careers. Run your organization efficiently with easy-to-use, integrated solutions that enhance employee experiences at work.</p>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <h3 style="margin-bottom:24px;">Integrated talent software</h3>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">⭐</div>
          <div><strong>Performance</strong><span>Align individual, team and business goals.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">📚</div>
          <div><strong>Development</strong><span>Increase employee effectiveness with learning and coaching tailored to organizational needs.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">💬</div>
          <div><strong>Employee engagement</strong><span>Measure and improve engagement with real-time, reliable data.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">🎯</div>
          <div><strong>Compensation</strong><span>Identify and address pay gaps and reward top performers fairly.</span></div>
        </div>
        <div class="feature-grid-item">
          <div class="feature-icon-sm">🌳</div>
          <div><strong>Succession</strong><span>Plan for succession with a focus on individualized career development.</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CONNECT PEOPLE WITH WORK ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Better Employee Experience</p>
      <h2>Connect people with work for a better employee experience</h2>
      <p>When your people connect with their work, they are proven to be more engaged and productive.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="service-card" style="text-align:center;">
          <div class="service-icon" style="margin:0 auto 20px;">🎨</div>
          <h4>Create engaging candidate experience</h4>
          <p>Conveys your unique employment brand and culture from the very start.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card" style="text-align:center;">
          <div class="service-icon" style="margin:0 auto 20px;">🤝</div>
          <h4>Simple connection for new employees</h4>
          <p>Connect to their teams and have a defined path to speed their time to contribute.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card" style="text-align:center;">
          <div class="service-icon" style="margin:0 auto 20px;">💪</div>
          <h4>Identify unique strengths</h4>
          <p>Develop every employee's unique competencies, helping them work with purpose.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ DIVERSITY & BELONGING ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7 reveal">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Diversity & Inclusion</p>
        <h2 style="margin-bottom:20px;">Attract and retain top talent by reshaping your diversity strategy</h2>
        <p style="margin-bottom:24px;">Employees care about belonging and working at companies with strong social responsibility. Africis helps you build an inclusive workplace where everyone can thrive.</p>
        <a href="contact.php" class="btn btn-primary">Get Started →</a>
      </div>
      <div class="col-lg-5 reveal">
        <div style="background:var(--blue-light);border-radius:var(--radius-lg);padding:32px;text-align:center;">
          <div style="font-size:3rem;margin-bottom:16px;">🌍</div>
          <p style="font-size:.9rem;"><strong>25+ African countries</strong><br>Supporting diverse workforces across the continent</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ STREAMLINE PROCESSES ═══════════════════ -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <h2 style="margin-bottom:20px;">Streamline your HR and talent processes</h2>
        <p style="margin-bottom:24px;">Save time and reduce administrative burden. Shift from manual processes to an automated, mobile experience that your employees will want to use.</p>
        <ul style="list-style:none;padding:0;">
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);">✓</span> Simplifying job creation and posting</li>
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);">✓</span> Improving candidate review to speed time to hire</li>
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);">✓</span> Onboarding new employees efficiently</li>
          <li style="margin-bottom:12px;display:flex;align-items:center;gap:10px;"><span style="color:var(--red);">✓</span> Continuous feedback within the flow of work</li>
        </ul>
      </div>
      <div class="col-lg-6 reveal">
        <div class="testimonial-card">
          <p class="testimonial-text">Previously, we didn't have a universal way to measure performance, such as a midyear touch point or a year-end evaluation. And with our company growth, we had 11 disparate systems for workforce and performance management, which meant it was done 11 different ways. Africis' talent management tool allowed us to instill a universal process, which has been a game changer. It has helped drive accountability and gain visibility into performance, which was a huge win for us.</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar">FB</div>
            <div><strong>Folixx Bukka</strong><br><small>HR Director, PanAfrica Group</small></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ SERVICES GRID ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;">Our Talent Solutions</p>
      <h2>Comprehensive talent suite for every stage</h2>
      <p>From acquisition to activation — Africis Talent has you covered.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="service-card">
          <div class="service-icon">🎯</div>
          <h4>Recruiting & Hiring</h4>
          <p>Source, screen, and hire the best talent with AI-powered tools and expert support.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card">
          <div class="service-icon">📋</div>
          <h4>Onboarding</h4>
          <p>Digital, consumer-like onboarding that gets new hires productive faster.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card">
          <div class="service-icon">⭐</div>
          <h4>Performance Management</h4>
          <p>Continuous feedback, goal alignment, and performance reviews that drive growth.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card">
          <div class="service-icon">📚</div>
          <h4>Learning & Development</h4>
          <p>Personalized learning paths and coaching to develop your workforce.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card">
          <div class="service-icon">💬</div>
          <h4>Employee Engagement</h4>
          <p>Real-time surveys and analytics to measure and improve engagement.</p>
        </div>
      </div>
      <div class="col-md-4 reveal">
        <div class="service-card">
          <div class="service-icon">🌳</div>
          <h4>Succession Planning</h4>
          <p>Identify and develop future leaders with career pathing tools.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA BANNER ═══════════════════ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Request a customized demo</h2>
      <p>See how Africis Talent can transform your HR processes — from recruitment to retirement.</p>
      <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn btn-white btn-lg">Schedule a Demo</a>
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

    // Navbar scroll shadow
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