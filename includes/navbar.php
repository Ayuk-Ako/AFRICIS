<?php
// php/navbar.php – Redesigned Navigation Component (Desktop + Mobile Working)
$current = basename($_SERVER['PHP_SELF'], '.php');
?>
<style>
/* =========================================
   NAVBAR COMPONENT STYLES
   Fully responsive with working dropdowns
   ========================================= */

/* Notification Bar */
.notif-bar {
  background: linear-gradient(135deg, var(--blue) 0%, var(--blue-mid) 100%);
  color: var(--white);
  text-align: center;
  padding: 10px 24px;
  font-size: 0.875rem;
  font-family: var(--font-head);
  position: relative;
  z-index: 1010;
}
.notif-bar a { color: var(--gold); font-weight: 600; text-decoration: none; }
.notif-bar a:hover { text-decoration: underline; }

/* ── Navbar Wrapper ── */
.navbar-custom {
  position: sticky;
  top: 0;
  z-index: 1000;
  background: var(--white);
  border-bottom: 1px solid var(--gray-200);
  transition: var(--transition);
}
.navbar-custom.scrolled {
  box-shadow: var(--shadow-md);
}

/* Give the container relative positioning so absolute dropdowns
   can be anchored to it instead of the viewport */
.navbar-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;   /* key fix for dropdown anchoring */
}

.navbar-inner {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  height: 74px;
  gap: 24px;
}

/* ── Logo ── */
.navbar-logo {
  flex-shrink: 0;
  text-decoration: none;
}
.navbar-logo .logo-text {
  font-family: var(--font-head);
  font-size: 1.6rem;
  font-weight: 800;
  color: var(--blue);
  letter-spacing: -0.04em;
}
.navbar-logo .logo-text span { color: var(--red); }

/* ── Desktop Navigation ── */
.navbar-nav {
  display: flex;
  flex-direction: row;      /* ensures horizontal layout */
  flex-wrap: nowrap;        /* never wraps to a second line */
  align-items: center;
  gap: 4px;
  margin: 0;
  padding: 0;
  list-style: none;
  flex: 1;
  justify-content: center;
}

.nav-item {
  position: relative;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 8px 14px;
  border-radius: var(--radius-sm);
  font-family: var(--font-head);
  font-size: 0.9rem;
  font-weight: 500;
  color: var(--gray-800);
  transition: var(--transition);
  white-space: nowrap;
  text-decoration: none;
  cursor: pointer;
  background: none;
  border: none;
}

.nav-link i {
  font-size: 0.75rem;
  color: var(--gray-400);
  transition: transform 0.2s ease;
}

.nav-link:hover,
.nav-link.active {
  color: var(--red);
  background: rgba(204, 0, 0, 0.06);
}

.nav-link:hover i,
.nav-link.active i {
  color: var(--red);
}

/* Rotate chevron on hover */
.nav-item:hover .nav-link i.fa-chevron-down {
  transform: rotate(180deg);
  color: var(--red);
}

/* ── Shared dropdown base state (hidden) ── */
.dropdown-mega,
.dropdown-simple {
  position: absolute;
  top: calc(100% + 12px);
  background: var(--white);
  border: 1px solid var(--gray-200);
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-xl);
  z-index: 1002;

  /* Hidden by default */
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
  transition: opacity 0.2s ease, visibility 0.2s ease, transform 0.2s ease;
}

/* ── Mega Dropdown ── */
.dropdown-mega {
  left: 50%;
  transform: translateX(-50%) translateY(-8px);
  padding: 24px;
  width: 860px;
  max-width: calc(100vw - 48px);
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
}

/* ── Simple Dropdown ── */
.dropdown-simple {
  left: 0;
  transform: translateY(-8px);
  min-width: 220px;
  padding: 8px 0;
}

/* Keep dropdown open when clicked */
.nav-item.active > .dropdown-mega,
.nav-item.active > .dropdown-simple {
  opacity: 1;
  visibility: visible;
  pointer-events: auto;
  transform: translateX(-50%) translateY(0);
}

/* Fix for simple dropdown */
.nav-item.active > .dropdown-simple {
  transform: translateY(0);
}

/* ── Dropdown Items (mega) ── */
.dropdown-item {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 14px 16px;
  border-radius: var(--radius-md);
  transition: var(--transition);
  text-decoration: none;
  color: inherit;
}

.dropdown-item:hover {
  background: var(--off-white);
}

.dropdown-item .icon {
  width: 44px;
  height: 44px;
  border-radius: var(--radius-md);
  background: var(--blue-light);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  color: var(--blue);
}

.dropdown-item .icon i {
  font-size: 1.2rem;
  color: inherit;
}

.dropdown-item .icon.red-icon {
  background: rgba(204, 0, 0, 0.08);
  color: var(--red);
}

.dropdown-item .dropdown-content strong {
  display: block;
  font-size: 0.875rem;
  font-family: var(--font-head);
  color: var(--gray-800);
  margin-bottom: 3px;
}

.dropdown-item .dropdown-content span {
  display: block;
  font-size: 0.75rem;
  color: var(--gray-400);
  line-height: 1.4;
}

/* ── Simple Dropdown Links ── */
.dropdown-simple a {
  display: block;
  padding: 11px 20px;
  font-size: 0.875rem;
  font-family: var(--font-head);
  color: var(--gray-700);
  transition: var(--transition);
  text-decoration: none;
}

.dropdown-simple a:hover {
  background: var(--off-white);
  color: var(--red);
  padding-left: 28px;
}

/* ── Navbar Actions ── */
.navbar-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-shrink: 0;
}

/* ── Hamburger (mobile only) ── */
.hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  cursor: pointer;
  padding: 10px;
  background: none;
  border: none;
  border-radius: var(--radius-sm);
  transition: background 0.2s ease;
}

.hamburger:hover { background: var(--gray-100); }

.hamburger span {
  width: 24px;
  height: 2px;
  background: var(--gray-800);
  border-radius: 2px;
  transition: all 0.3s ease;
  display: block;
}

.hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(6px, 6px); }
.hamburger.open span:nth-child(2) { opacity: 0; }
.hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(6px, -6px); }

/* ── Mobile Menu Overlay ── */
.mobile-menu-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1998;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease, visibility 0.3s ease;
}

.mobile-menu-overlay.active {
  opacity: 1;
  visibility: visible;
}

/* ── Mobile Menu Panel ── */
.mobile-menu {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: 85%;
  max-width: 380px;
  background: var(--white);
  z-index: 1999;
  padding: 80px 24px 40px;
  overflow-y: auto;
  transform: translateX(100%);
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: var(--shadow-xl);
}

.mobile-menu.open { transform: translateX(0); }

.mobile-menu-header {
  position: absolute;
  top: 16px;
  right: 16px;
  left: 16px;
  display: flex;
  justify-content: flex-end;
}

.mobile-menu-close {
  width: 44px;
  height: 44px;
  font-size: 1.8rem;
  cursor: pointer;
  color: var(--gray-600);
  background: none;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: var(--transition);
}

.mobile-menu-close:hover {
  background: var(--gray-100);
  color: var(--red);
}

/* ── Mobile Nav Items ── */
.mobile-nav-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.mobile-nav-item {
  border-bottom: 1px solid var(--gray-200);
}

.mobile-nav-link {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 0;
  font-family: var(--font-head);
  font-size: 1rem;
  font-weight: 500;
  color: var(--gray-800);
  text-decoration: none;
  cursor: pointer;
  transition: var(--transition);
  background: none;
  border: none;
  width: 100%;
}

.mobile-nav-link span:first-child i {
  width: 28px;
  color: var(--blue);
  font-size: 1.1rem;
  margin-right: 12px;
}

.mobile-nav-link .chevron {
  font-size: 0.8rem;
  color: var(--gray-400);
  transition: transform 0.2s ease;
}

.mobile-nav-link.active-dropdown .chevron {
  transform: rotate(180deg);
}

/* ── Mobile Submenu ── */
.mobile-submenu {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease;
  padding-left: 36px;
}

.mobile-submenu.open { max-height: 500px; }

.mobile-submenu-item {
  display: block;
  padding: 12px 0;
  font-size: 0.875rem;
  color: var(--gray-600);
  text-decoration: none;
  transition: var(--transition);
  border-bottom: 1px solid var(--gray-100);
}

.mobile-submenu-item:last-child { border-bottom: none; }

.mobile-submenu-item:hover {
  color: var(--red);
  padding-left: 8px;
}

.mobile-submenu .dropdown-content {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.mobile-submenu .dropdown-content small {
  font-size: 0.7rem;
  color: var(--gray-400);
}

.mobile-actions {
  margin-top: 32px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  padding-top: 16px;
  border-top: 1px solid var(--gray-200);
}

/* ══════════════════════════════
   RESPONSIVE BREAKPOINTS
══════════════════════════════ */

@media (max-width: 1024px) {
  .dropdown-mega {
    width: 700px;
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 991px) {
  .navbar-nav       { display: none !important; }
  .hamburger        { display: flex; }
  .navbar-actions .btn:not(.btn-sm) { display: none; }
}

@media (min-width: 992px) {
  .navbar-nav             { display: flex !important; }
  .hamburger              { display: none !important; }
  .mobile-menu,
  .mobile-menu-overlay    { display: none !important; }
  .navbar-inner           { justify-content: space-between; }
  .navbar-nav             { justify-content: center; flex: 1; }
}

@media (max-width: 576px) {
  .notif-bar              { font-size: 0.75rem; padding: 8px 16px; }
  .navbar-logo .logo-text { font-size: 1.4rem; }
  .navbar-actions .btn-sm { padding: 8px 14px; font-size: 0.75rem; }
  .mobile-menu            { width: 100%; max-width: 100%; }
}
</style>

<!-- Notification Bar -->
<div class="notif-bar">
  🎉 New: Africis now supports payroll in 25+ African countries. <a href="contact.php">Learn more →</a>
</div>

<!-- Navbar -->
<nav class="navbar-custom" id="navbar">
  <div class="navbar-container">
    <div class="navbar-inner">
      <!-- Logo -->
      <a href="index.php" class="navbar-logo">
        <span class="logo-text">Afric<span>is</span></span>
      </a>
      
      <!-- Desktop Navigation -->
      <ul class="navbar-nav">
        <!-- What We Offer - Mega Dropdown -->
        <li class="nav-item">
          <button class="nav-link" type="button">
            What We Offer
            <i class="fas fa-chevron-down"></i>
          </button>
          <div class="dropdown-mega">
            <a href="payroll.php" class="dropdown-item">
              <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
              <div class="dropdown-content">
                <strong>Payroll</strong>
                <span>Fast, compliant payroll processing</span>
              </div>
            </a>
            <a href="hr-services.php" class="dropdown-item">
              <div class="icon red-icon"><i class="fas fa-users"></i></div>
              <div class="dropdown-content">
                <strong>HR Management</strong>
                <span>Complete HR suite for Africa</span>
              </div>
            </a>
            <a href="talent.php" class="dropdown-item">
              <div class="icon"><i class="fas fa-user-graduate"></i></div>
              <div class="dropdown-content">
                <strong>Talent Management</strong>
                <span>From recruitment to retirement</span>
              </div>
            </a>
            <a href="time-attendance.php" class="dropdown-item">
              <div class="icon"><i class="fas fa-clock"></i></div>
              <div class="dropdown-content">
                <strong>Time & Attendance</strong>
                <span>Track hours and attendance easily</span>
              </div>
            </a>
            <a href="compliance.php" class="dropdown-item">
              <div class="icon red-icon"><i class="fas fa-file-signature"></i></div>
              <div class="dropdown-content">
                <strong>Compliance Services</strong>
                <span>Stay compliant across Africa</span>
              </div>
            </a>
            <a href="financial.php" class="dropdown-item">
              <div class="icon"><i class="fas fa-chart-pie"></i></div>
              <div class="dropdown-content">
                <strong>Financial Management</strong>
                <span>Accounting & reporting</span>
              </div>
            </a>
            <a href="erp.php" class="dropdown-item">
              <div class="icon red-icon"><i class="fas fa-building"></i></div>
              <div class="dropdown-content">
                <strong>ERP Solutions</strong>
                <span>Complete business management</span>
              </div>
            </a>
            <a href="crm.php" class="dropdown-item">
              <div class="icon"><i class="fas fa-handshake"></i></div>
              <div class="dropdown-content">
                <strong>CRM</strong>
                <span>Manage customer relationships</span>
              </div>
            </a>
            <a href="inventory.php" class="dropdown-item">
              <div class="icon red-icon"><i class="fas fa-boxes"></i></div>
              <div class="dropdown-content">
                <strong>Inventory Management</strong>
                <span>Real-time stock tracking</span>
              </div>
            </a>
          </div>
        </li>
        
        <!-- Solutions - Simple Dropdown -->
        <li class="nav-item">
          <button class="nav-link" type="button">
            Solutions
            <i class="fas fa-chevron-down"></i>
          </button>
          <div class="dropdown-simple">
            <a href="small-business.php">🏢 Small Business</a>
            <a href="nonprofit.php">💚 Non-Profit / NGO</a>
            <a href="enterprise.php">🏛️ Enterprise</a>
            <a href="startups.php">🚀 Startups</a>
          </div>
        </li>
        
        <!-- Resources - Simple Dropdown -->
        <li class="nav-item">
          <button class="nav-link" type="button">
            Resources
            <i class="fas fa-chevron-down"></i>
          </button>
          <div class="dropdown-simple">
            <a href="blog.php">📝 Blog</a>
            <a href="case-studies.php">📊 Case Studies</a>
            <a href="guides.php">📚 Guides</a>
            <a href="help-center.php">❓ Help Center</a>
          </div>
        </li>
        
        <!-- Regular Links -->
        <li class="nav-item">
          <a class="nav-link <?= $current === 'jobs' ? 'active' : '' ?>" href="jobs.php">
            <i class="fas fa-briefcase"></i> Jobs
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current === 'blog' ? 'active' : '' ?>" href="blog.php">
            <i class="fas fa-newspaper"></i> News
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current === 'contact' ? 'active' : '' ?>" href="contact.php">
            <i class="fas fa-envelope"></i> Contact
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current === 'about' ? 'active' : '' ?>" href="about.php">
            <i class="fas fa-info-circle"></i> About
          </a>
        </li>
      </ul>
      
      <!-- Right Actions -->
      <div class="navbar-actions">
        <a href="login.php" class="btn btn-secondary btn-sm">
          <i class="fas fa-sign-in-alt"></i> Sign In
        </a>
        <a href="contact.php" class="btn btn-primary btn-sm">
          Get Started <i class="fas fa-arrow-right"></i>
        </a>
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
  <div class="mobile-menu-header">
    <button class="mobile-menu-close" id="mobileCloseBtn" aria-label="Close menu">✕</button>
  </div>
  
  <ul class="mobile-nav-list">
    <!-- What We Offer - Mobile Dropdown -->
    <li class="mobile-nav-item">
      <button class="mobile-nav-link" data-dropdown="offerDropdown" type="button">
        <span><i class="fas fa-cube"></i> What We Offer</span>
        <i class="fas fa-chevron-down chevron"></i>
      </button>
      <div class="mobile-submenu" id="offerDropdown">
        <a href="payroll.php" class="mobile-submenu-item">
          <div class="dropdown-content">
            <strong>Payroll</strong>
            <small>Fast, compliant payroll</small>
          </div>
        </a>
        <a href="hr-services.php" class="mobile-submenu-item">
          <div class="dropdown-content">
            <strong>HR Management</strong>
            <small>Full HR suite</small>
          </div>
        </a>
        <a href="talent.php" class="mobile-submenu-item">
          <div class="dropdown-content">
            <strong>Talent Management</strong>
            <small>Recruit to retire</small>
          </div>
        </a>
        <a href="time-attendance.php" class="mobile-submenu-item">
          <div class="dropdown-content">
            <strong>Time & Attendance</strong>
            <small>Track hours easily</small>
          </div>
        </a>
        <a href="compliance.php" class="mobile-submenu-item">
          <div class="dropdown-content">
            <strong>Compliance</strong>
            <small>Stay compliant</small>
          </div>
        </a>
        <a href="financial.php" class="mobile-submenu-item">
          <div class="dropdown-content">
            <strong>Accounting</strong>
            <small>Financial management</small>
          </div>
        </a>
      </div>
    </li>
    
    <!-- Solutions - Mobile Dropdown -->
    <li class="mobile-nav-item">
      <button class="mobile-nav-link" data-dropdown="solutionsDropdown" type="button">
        <span><i class="fas fa-chart-line"></i> Solutions</span>
        <i class="fas fa-chevron-down chevron"></i>
      </button>
      <div class="mobile-submenu" id="solutionsDropdown">
        <a href="small-business.php" class="mobile-submenu-item">Small Business</a>
        <a href="nonprofit.php" class="mobile-submenu-item">Non-Profit / NGO</a>
        <a href="enterprise.php" class="mobile-submenu-item">Enterprise</a>
        <a href="startups.php" class="mobile-submenu-item">Startups</a>
      </div>
    </li>
    
    <!-- Resources - Mobile Dropdown -->
    <li class="mobile-nav-item">
      <button class="mobile-nav-link" data-dropdown="resourcesDropdown" type="button">
        <span><i class="fas fa-book"></i> Resources</span>
        <i class="fas fa-chevron-down chevron"></i>
      </button>
      <div class="mobile-submenu" id="resourcesDropdown">
        <a href="blog.php" class="mobile-submenu-item">Blog</a>
        <a href="case-studies.php" class="mobile-submenu-item">Case Studies</a>
        <a href="guides.php" class="mobile-submenu-item">Guides</a>
        <a href="help-center.php" class="mobile-submenu-item">Help Center</a>
      </div>
    </li>
    
    <!-- Regular Links -->
    <li class="mobile-nav-item">
      <a class="mobile-nav-link" href="jobs.php">
        <span><i class="fas fa-briefcase"></i> Jobs</span>
      </a>
    </li>
    <li class="mobile-nav-item">
      <a class="mobile-nav-link" href="blog.php">
        <span><i class="fas fa-newspaper"></i> News</span>
      </a>
    </li>
    <li class="mobile-nav-item">
      <a class="mobile-nav-link" href="contact.php">
        <span><i class="fas fa-envelope"></i> Contact</span>
      </a>
    </li>
    <li class="mobile-nav-item">
      <a class="mobile-nav-link" href="about.php">
        <span><i class="fas fa-info-circle"></i> About Africis</span>
      </a>
    </li>
  </ul>
  
  <div class="mobile-actions">
    <a href="login.php" class="btn btn-secondary" style="justify-content:center; width:100%;">
      <i class="fas fa-sign-in-alt"></i> Sign In
    </a>
    <a href="contact.php" class="btn btn-primary" style="justify-content:center; width:100%;">
      Get Started <i class="fas fa-arrow-right"></i>
    </a>
  </div>
</div>

<script>
(function() {
  'use strict';
  
  // Wait for DOM to be fully loaded
  document.addEventListener('DOMContentLoaded', function() {
    
    // DOM Elements
    const hamburger = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileOverlay = document.getElementById('mobileMenuOverlay');
    const closeBtn = document.getElementById('mobileCloseBtn');
    const navbar = document.getElementById('navbar');
    const body = document.body;
    
    // Mobile dropdown toggles
    const mobileDropdownTriggers = document.querySelectorAll('.mobile-nav-link[data-dropdown]');
    
    // Open Mobile Menu
    function openMobileMenu() {
      if (hamburger) hamburger.classList.add('open');
      if (mobileMenu) mobileMenu.classList.add('open');
      if (mobileOverlay) mobileOverlay.classList.add('active');
      body.style.overflow = 'hidden';
    }
    
    // Close Mobile Menu
    function closeMobileMenu() {
      if (hamburger) hamburger.classList.remove('open');
      if (mobileMenu) mobileMenu.classList.remove('open');
      if (mobileOverlay) mobileOverlay.classList.remove('active');
      body.style.overflow = '';
      
      // Close all mobile submenus when closing menu
      document.querySelectorAll('.mobile-submenu').forEach(sub => {
        sub.classList.remove('open');
      });
      document.querySelectorAll('.mobile-nav-link').forEach(link => {
        link.classList.remove('active-dropdown');
      });
    }
    
    // Toggle mobile submenu
    function toggleMobileSubmenu(trigger) {
      const dropdownId = trigger.getAttribute('data-dropdown');
      const submenu = document.getElementById(dropdownId);
      
      if (submenu) {
        // Close other open submenus
        document.querySelectorAll('.mobile-submenu').forEach(sub => {
          if (sub.id !== dropdownId && sub.classList.contains('open')) {
            sub.classList.remove('open');
          }
        });
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
          if (link.getAttribute('data-dropdown') !== dropdownId && link.classList.contains('active-dropdown')) {
            link.classList.remove('active-dropdown');
          }
        });
        
        // Toggle current
        submenu.classList.toggle('open');
        trigger.classList.toggle('active-dropdown');
      }
    }
    
    // Event Listeners - Hamburger button (only exists on mobile)
    if (hamburger) {
      hamburger.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openMobileMenu();
      });
    }
    
    // Close button
    if (closeBtn) {
      closeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        closeMobileMenu();
      });
    }
    
    // Overlay click
    if (mobileOverlay) {
      mobileOverlay.addEventListener('click', function(e) {
        closeMobileMenu();
      });
    }
    
    // Mobile dropdown triggers
    mobileDropdownTriggers.forEach(trigger => {
      trigger.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        toggleMobileSubmenu(this);
      });
    });
    
    // Close mobile menu when clicking on any link inside mobile menu (except dropdown triggers)
    document.querySelectorAll('.mobile-menu a, .mobile-submenu-item').forEach(link => {
      link.addEventListener('click', function(e) {
        // Don't close immediately, let the link navigate
        setTimeout(function() {
          if (window.innerWidth <= 991) {
            closeMobileMenu();
          }
        }, 150);
      });
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      if (navbar) {
        if (window.scrollY > 20) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      }
    });
    
    // Close mobile menu on window resize (if switching to desktop)
    window.addEventListener('resize', function() {
      if (window.innerWidth > 991) {
        if (mobileMenu && mobileMenu.classList.contains('open')) {
          closeMobileMenu();
        }
      }
    });
    
    // ESC key to close
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('open')) {
        closeMobileMenu();
      }
    });
    
  }); // End DOMContentLoaded
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const navItems = document.querySelectorAll('.nav-item');

  navItems.forEach(item => {
    const link = item.querySelector('.nav-link');
    const dropdown = item.querySelector('.dropdown-mega, .dropdown-simple');

    if (!dropdown || !link) return;

    // CLICK → toggle active
    link.addEventListener('click', function (e) {
      e.preventDefault();

      // Close others
      navItems.forEach(i => {
        if (i !== item) i.classList.remove('active');
      });

      // Toggle this one
      item.classList.toggle('active');
    });
  });

  // CLICK OUTSIDE → close all
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.navbar-custom')) {
      navItems.forEach(item => item.classList.remove('active'));
    }
  });
});
</script>