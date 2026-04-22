<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Africis News & Blog — HR & Payroll Insights for Africa</title>
  <meta name="description" content="Read the latest news, tips and insights on HR, payroll and business compliance across Africa from the Africis team.">
  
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
    .btn-sm { padding: 10px 22px; font-size: 0.875rem; }
    .btn-lg { padding: 18px 48px; font-size: 1.05rem; }

    /* ─── Page Header (Blog) ─── */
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

    /* ─── Filter Tabs ─── */
    .segment-tab {
      padding: 8px 20px;
      border-radius: 50px;
      border: 2px solid var(--gray-200);
      font-family: var(--font-head);
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      transition: var(--transition);
      background: transparent;
      color: var(--gray-600);
    }
    .segment-tab.active, .segment-tab:hover {
      background: var(--blue);
      border-color: var(--blue);
      color: var(--white);
    }

    /* ─── Blog Cards ─── */
    .blog-card {
      background: var(--white);
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: var(--transition);
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .blog-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-lg);
      border-color: transparent;
    }
    .blog-thumb {
      height: 160px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: var(--white);
    }
    .blog-body {
      padding: 28px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .blog-cat {
      display: inline-block;
      padding: 4px 12px;
      background: rgba(204,0,0,.08);
      color: var(--red);
      font-size: 0.7rem;
      font-weight: 700;
      font-family: var(--font-head);
      border-radius: 50px;
      margin-bottom: 16px;
      width: fit-content;
    }
    .blog-card h4 {
      font-size: 1.15rem;
      margin-bottom: 12px;
      line-height: 1.4;
    }
    .blog-meta {
      display: flex;
      gap: 16px;
      font-size: 0.7rem;
      color: var(--gray-400);
      margin-top: 16px;
      padding-top: 12px;
      border-top: 1px solid var(--gray-200);
    }
    .card-link {
      font-family: var(--font-head);
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--red);
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: var(--transition);
      margin-top: auto;
      text-decoration: none;
    }
    .card-link:hover { gap: 10px; color: var(--red-dark); }

    /* ─── Newsletter Section ─── */
    .form-control {
      width: 100%;
      padding: 12px 20px;
      border: 1px solid var(--gray-200);
      border-radius: 50px;
      font-family: var(--font-body);
      font-size: 0.9rem;
      transition: var(--transition);
    }
    .form-control:focus {
      outline: none;
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(0,51,102,.1);
    }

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
    }
    @media (max-width: 767px) {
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
      <a href="index.php">Home</a>
      <span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);">News & Blog</span>
    </div>
    <h1>News & Insights</h1>
    <p>HR, payroll and business insights for African organizations — written by practitioners, for practitioners.</p>
  </div>
</div>

<!-- ═══════════════════ FILTER TABS ═══════════════════ -->
<div style="border-bottom:1px solid var(--gray-200);padding:20px 0;">
  <div class="container">
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
      <span style="font-size:.85rem;font-weight:600;color:var(--gray-400);margin-right:8px;">Filter:</span>
      <button onclick="filterPosts(this, 'All')" class="segment-tab active" style="padding:6px 18px;font-size:.8rem;">All</button>
      <button onclick="filterPosts(this, 'Payroll')" class="segment-tab" style="padding:6px 18px;font-size:.8rem;">Payroll</button>
      <button onclick="filterPosts(this, 'HR')" class="segment-tab" style="padding:6px 18px;font-size:.8rem;">HR</button>
      <button onclick="filterPosts(this, 'Compliance')" class="segment-tab" style="padding:6px 18px;font-size:.8rem;">Compliance</button>
      <button onclick="filterPosts(this, 'Finance')" class="segment-tab" style="padding:6px 18px;font-size:.8rem;">Finance</button>
      <button onclick="filterPosts(this, 'Expansion')" class="segment-tab" style="padding:6px 18px;font-size:.8rem;">Expansion</button>
      <button onclick="filterPosts(this, 'Time & Attendance')" class="segment-tab" style="padding:6px 18px;font-size:.8rem;">Time & Attendance</button>
    </div>
  </div>
</div>

<!-- ═══════════════════ BLOG POSTS GRID ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row g-4" id="postsGrid">
      <!-- Post 1: Payroll -->
      <div class="col-lg-4 col-md-6 reveal" data-cat="Payroll">
        <div class="blog-card">
          <div class="blog-thumb" style="background:linear-gradient(135deg,var(--blue),var(--dark));">
            <span>💳</span>
          </div>
          <div class="blog-body">
            <div class="blog-cat">Payroll</div>
            <h4>5 Payroll Mistakes African SMEs Make (And How to Fix Them)</h4>
            <p style="font-size:.875rem;">Common payroll errors can cost your business time, money and employee trust. Here's what to watch for.</p>
            <div class="blog-meta">
              <span>📅 March 15, 2025</span>
              <span>⏱ 8 min read</span>
            </div>
            <a href="contact.php" class="card-link" style="margin-top:16px;">Read Article <span>→</span></a>
          </div>
        </div>
      </div>
      <!-- Post 2: Compliance -->
      <div class="col-lg-4 col-md-6 reveal" data-cat="Compliance">
        <div class="blog-card">
          <div class="blog-thumb" style="background:linear-gradient(135deg,var(--red),var(--dark));">
            <span>📋</span>
          </div>
          <div class="blog-body">
            <div class="blog-cat">Compliance</div>
            <h4>2025 Tax Changes: What African Businesses Need to Know</h4>
            <p style="font-size:.875rem;">A country-by-country breakdown of the most important regulatory changes affecting payroll in 2025.</p>
            <div class="blog-meta">
              <span>📅 March 8, 2025</span>
              <span>⏱ 12 min read</span>
            </div>
            <a href="contact.php" class="card-link" style="margin-top:16px;">Read Article <span>→</span></a>
          </div>
        </div>
      </div>
      <!-- Post 3: HR -->
      <div class="col-lg-4 col-md-6 reveal" data-cat="HR">
        <div class="blog-card">
          <div class="blog-thumb" style="background:linear-gradient(135deg,var(--blue),var(--dark));">
            <span>👥</span>
          </div>
          <div class="blog-body">
            <div class="blog-cat">HR</div>
            <h4>Building a Retention Strategy That Works in Africa</h4>
            <p style="font-size:.875rem;">Employee retention looks different on the continent. Here's a framework built from real African business data.</p>
            <div class="blog-meta">
              <span>📅 Feb 28, 2025</span>
              <span>⏱ 10 min read</span>
            </div>
            <a href="contact.php" class="card-link" style="margin-top:16px;">Read Article <span>→</span></a>
          </div>
        </div>
      </div>
      <!-- Post 4: Expansion -->
      <div class="col-lg-4 col-md-6 reveal" data-cat="Expansion">
        <div class="blog-card">
          <div class="blog-thumb" style="background:linear-gradient(135deg,var(--red),var(--dark));">
            <span>🌍</span>
          </div>
          <div class="blog-body">
            <div class="blog-cat">Expansion</div>
            <h4>How to Hire Across African Borders Without Setting Up Entities</h4>
            <p style="font-size:.875rem;">Employer of Record, PEO and payroll outsourcing explained — and which model works for your stage.</p>
            <div class="blog-meta">
              <span>📅 Feb 20, 2025</span>
              <span>⏱ 9 min read</span>
            </div>
            <a href="contact.php" class="card-link" style="margin-top:16px;">Read Article <span>→</span></a>
          </div>
        </div>
      </div>
      <!-- Post 5: Time & Attendance -->
      <div class="col-lg-4 col-md-6 reveal" data-cat="Time & Attendance">
        <div class="blog-card">
          <div class="blog-thumb" style="background:linear-gradient(135deg,var(--blue),var(--dark));">
            <span>⏱</span>
          </div>
          <div class="blog-body">
            <div class="blog-cat">Time & Attendance</div>
            <h4>Time Theft and Buddy Punching: Prevention Strategies That Work</h4>
            <p style="font-size:.875rem;">Modern time and attendance tools can eliminate one of HR's most persistent (and costly) problems.</p>
            <div class="blog-meta">
              <span>📅 Feb 12, 2025</span>
              <span>⏱ 6 min read</span>
            </div>
            <a href="contact.php" class="card-link" style="margin-top:16px;">Read Article <span>→</span></a>
          </div>
        </div>
      </div>
      <!-- Post 6: Finance -->
      <div class="col-lg-4 col-md-6 reveal" data-cat="Finance">
        <div class="blog-card">
          <div class="blog-thumb" style="background:linear-gradient(135deg,var(--red),var(--dark));">
            <span>📊</span>
          </div>
          <div class="blog-body">
            <div class="blog-cat">Finance</div>
            <h4>ERP vs Accounting Software: Which Does Your Business Actually Need?</h4>
            <p style="font-size:.875rem;">An honest guide to help growing African businesses make the right software investment decision.</p>
            <div class="blog-meta">
              <span>📅 Feb 5, 2025</span>
              <span>⏱ 11 min read</span>
            </div>
            <a href="contact.php" class="card-link" style="margin-top:16px;">Read Article <span>→</span></a>
          </div>
        </div>
      </div>
    </div>

    <div style="text-align:center;margin-top:48px;">
      <button class="btn btn-secondary btn-lg">Load More Articles</button>
    </div>
  </div>
</section>

<!-- ═══════════════════ NEWSLETTER SECTION ═══════════════════ -->
<section class="section-sm bg-off-white">
  <div class="container">
    <div style="max-width:600px;margin:0 auto;text-align:center;" class="reveal">
      <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Newsletter</p>
      <h2 style="margin-bottom:16px;">Get Updates in Your Inbox</h2>
      <p style="margin-bottom:32px;">Join 12,000+ HR and finance professionals across Africa who read our monthly digest.</p>
      <form style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;" onsubmit="alert('Thanks for subscribing! (Demo)'); return false;">
        <input type="email" placeholder="Your work email" class="form-control" style="max-width:320px;" required>
        <button type="submit" class="btn btn-primary">Subscribe Free</button>
      </form>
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

    // Navbar scroll shadow (if navbar exists)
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

  // Filter posts function
  function filterPosts(btn, cat) {
    // Update active tab styling
    document.querySelectorAll('.segment-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    
    // Filter the posts
    const allPosts = document.querySelectorAll('#postsGrid [data-cat]');
    allPosts.forEach(card => {
      if (cat === 'All' || card.getAttribute('data-cat') === cat) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }
</script>

</body>
</html>