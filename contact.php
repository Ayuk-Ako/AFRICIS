<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Africis — Contact Us</title>
  <meta name="description" content="Contact the Africis team for demos, support, partnerships or any questions about our HR and accounting software.">
  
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

    /* ─── Page Header (Contact) ─── */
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
      font-size: clamp(2rem, 4vw, 3.2rem);
    }
    .page-header p {
      color: rgba(255,255,255,.7);
      font-size: 1.1rem;
      max-width: 560px;
    }

    /* ─── Contact Info Items ─── */
    .contact-info-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 16px 0;
      border-bottom: 1px solid var(--gray-200);
    }
    .contact-icon {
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
    .contact-info-item strong {
      display: block;
      font-family: var(--font-head);
      font-size: 0.9rem;
      margin-bottom: 4px;
    }
    .contact-info-item span {
      font-size: 0.875rem;
      color: var(--gray-600);
      line-height: 1.5;
    }

    /* ─── Form Styles ─── */
    .form-group {
      margin-bottom: 20px;
    }
    .form-label {
      font-family: var(--font-head);
      font-weight: 600;
      font-size: 0.85rem;
      margin-bottom: 8px;
      display: block;
      color: var(--gray-800);
    }
    .form-control, .form-select {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid var(--gray-200);
      border-radius: var(--radius-sm);
      font-family: var(--font-body);
      font-size: 0.9rem;
      transition: var(--transition);
      background: var(--white);
    }
    .form-control:focus, .form-select:focus {
      outline: none;
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(0,51,102,.1);
    }
    textarea.form-control {
      resize: vertical;
    }

    /* ─── Reveal Animations ─── */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.revealed { opacity: 1; transform: translateY(0); }
    .reveal-left  { opacity: 0; transform: translateX(-32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-right { opacity: 0; transform: translateX( 32px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .reveal-left.revealed, .reveal-right.revealed { opacity: 1; transform: translateX(0); }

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
      .contact-info-item { padding: 12px 0; }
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
      <span style="color:rgba(255,255,255,.7);">Contact</span>
    </div>
    <h1>Get In Touch</h1>
    <p>Have questions? Want a demo? Looking to partner with us? We'd love to hear from you.</p>
  </div>
</div>

<!-- ═══════════════════ CONTACT SECTION ═══════════════════ -->
<section class="section">
  <div class="container">
    <div class="row g-5">
      <!-- Contact Info Column -->
      <div class="col-lg-4 reveal-left">
        <h3 style="margin-bottom:8px;">Contact Information</h3>
        <p style="margin-bottom:32px;">Reach us through any of the channels below and we'll get back to you within one business day.</p>

        <div class="contact-info-item">
          <div class="contact-icon">📧</div>
          <div>
            <strong>Email</strong>
            <span>info@africis.com</span>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon">📞</div>
          <div>
            <strong>Phone</strong>
            <span>+237 000 000 000</span>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon">📍</div>
          <div>
            <strong>Office</strong>
            <span>Yaoundé, Cameroon<br>Central Africa</span>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon">🕐</div>
          <div>
            <strong>Business Hours</strong>
            <span>Mon–Fri, 8AM – 6PM WAT</span>
          </div>
        </div>

        <div style="margin-top:32px;padding:24px;background:var(--blue-light);border-radius:var(--radius-md);">
          <h5 style="font-family:var(--font-head);margin-bottom:8px;color:var(--blue);">Book a Free Demo</h5>
          <p style="font-size:.875rem;margin-bottom:16px;">See Africis in action — a personalized 30-minute walkthrough with our team.</p>
          <a href="mailto:demo@africis.com" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">Schedule Demo</a>
        </div>
      </div>

      <!-- Contact Form Column -->
      <div class="col-lg-8 reveal-right">
        <div style="background:var(--white);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:48px;">
          <h3 style="margin-bottom:8px;">Send Us a Message</h3>
          <p style="margin-bottom:32px;">Fill in the form below and we'll get back to you promptly.</p>

          <!-- PHP form handling (simulated) -->
          <?php
          $formSent = false;
          $formError = '';
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
            $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
            $company = htmlspecialchars(trim($_POST['company'] ?? ''));
            $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
            $message = htmlspecialchars(trim($_POST['message'] ?? ''));

            if ($name && $email && $message) {
              $formSent = true;
            } else {
              $formError = 'Please fill in all required fields.';
            }
          }
          ?>

          <?php if ($formSent): ?>
          <div style="background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.3);border-radius:var(--radius-sm);padding:20px;margin-bottom:28px;color:#047857;font-family:var(--font-head);font-weight:600;">
            ✓ Your message has been sent! We'll be in touch within one business day.
          </div>
          <?php endif; ?>
          <?php if ($formError): ?>
          <div style="background:rgba(204,0,0,.08);border:1px solid rgba(204,0,0,.2);border-radius:var(--radius-sm);padding:20px;margin-bottom:28px;color:var(--red);font-weight:600;">
            ⚠ <?= $formError ?>
          </div>
          <?php endif; ?>

          <form method="POST" action="">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Full Name <span style="color:var(--red);">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="John Mensah" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Work Email <span style="color:var(--red);">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Company Name</label>
                  <input type="text" name="company" class="form-control" placeholder="Acme Corp">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Number of Employees</label>
                  <select name="employees" class="form-select">
                    <option value="">Select range</option>
                    <option>1–10</option>
                    <option>11–50</option>
                    <option>51–200</option>
                    <option>201–500</option>
                    <option>500+</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label class="form-label">Subject</label>
                  <select name="subject" class="form-select">
                    <option value="">I'm interested in…</option>
                    <option>Payroll Software</option>
                    <option>HR Management</option>
                    <option>ERP Solutions</option>
                    <option>Compliance Services</option>
                    <option>Partnership / Reseller</option>
                    <option>Technical Support</option>
                    <option>General Enquiry</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label class="form-label">Message <span style="color:var(--red);">*</span></label>
                  <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your business and what you're looking for…" required></textarea>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">Send Message →</button>
              </div>
            </div>
          </form>
        </div>
      </div>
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

    // Navbar scroll shadow (if navbar exists and we want to add class)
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