<?php
// Determine which page to show based on filename
$page = basename($_SERVER['PHP_SELF'], '.php');

$pages = [
  'hr-services' => [
    'title' => 'HR Management Software for Africa',
    'desc'  => 'End-to-end HR management — from onboarding to offboarding — built for African businesses.',
    'hero_title' => 'Complete HR Management<br>for Your People',
    'hero_desc' => 'Africis provides ongoing support for HR, payroll and more — allowing you to focus on other aspects of your business.',
    'icon' => '👥',
    'features' => [
      ['📋','Employee Records','Centralized, secure employee profiles with full employment history, documents and contracts.'],
      ['🚀','Onboarding Workflows','Automated onboarding checklists, document collection and orientation scheduling.'],
      ['📅','Leave Management','Configure leave types, approval workflows and track balances in real time.'],
      ['📈','Performance Reviews','Set goals, conduct reviews, track progress and identify top performers.'],
      ['📣','Internal Communications','Company announcements, policy distribution and acknowledgement tracking.'],
      ['🔗','HR Analytics','Real-time dashboards for headcount, turnover, absenteeism and workforce trends.'],
    ],
  ],
  'talent' => [
    'title' => 'Talent Management — Africis',
    'desc'  => 'From recruitment to retirement — getting the very best out of your people with Africis Talent.',
    'hero_title' => 'Talent Management from<br>Hire to Retire',
    'hero_desc' => 'Attract, develop and retain the best talent across Africa with powerful, integrated recruitment and talent tools.',
    'icon' => '🎯',
    'features' => [
      ['🔍','Job Posting & Sourcing','Post to multiple job boards simultaneously and manage applications in one place.'],
      ['📝','Applicant Tracking','Full ATS with pipeline management, interview scheduling and candidate scoring.'],
      ['✅','Onboarding Automation','From offer letter to day-one — fully automated onboarding sequences.'],
      ['📈','Performance Management','Goals, OKRs, continuous feedback and annual reviews in one platform.'],
      ['🎓','Learning & Development','Training assignment, progress tracking and compliance certifications.'],
      ['🏆','Succession Planning','Identify high-potential employees and map succession paths proactively.'],
    ],
  ],
  'time-attendance' => [
    'title' => 'Time & Attendance Software — Africis',
    'desc'  => 'Manage labor costs and compliance with powerful time tracking, scheduling and attendance tools.',
    'hero_title' => 'Smart Time &<br>Attendance Tracking',
    'hero_desc' => 'Manage labor costs and compliance with easy time & attendance tools. Includes scheduling, forecasting and leave case management.',
    'icon' => '⏱',
    'features' => [
      ['📱','Mobile Clock-In','GPS-verified mobile clock-in/out — no hardware required.'],
      ['🖥️','Biometric Integration','Connect biometric devices and facial recognition systems seamlessly.'],
      ['📅','Shift Scheduling','Drag-and-drop schedule builder with conflict detection and auto-fill.'],
      ['⚠️','Overtime Alerts','Real-time alerts when employees approach overtime thresholds.'],
      ['📊','Labor Cost Reports','Break down labor costs by department, project or cost center.'],
      ['🔗','Payroll Sync','Automatic timesheet data push to payroll — no manual re-entry.'],
    ],
  ],
  'compliance' => [
    'title' => 'Compliance Services — Africis',
    'desc'  => 'Ensure all social insurance and tax reports are always up to date with Africis Compliance.',
    'hero_title' => 'Stay Compliant Across<br>All African Countries',
    'hero_desc' => 'Auto-generate, validate and file all statutory compliance reports — tax returns, pension contributions, social insurance declarations.',
    'icon' => '📋',
    'features' => [
      ['🌍','Multi-Jurisdiction','Pre-built compliance rules for 25+ African countries, updated quarterly.'],
      ['📄','Auto e-Filing','Electronic submission directly to tax authorities where supported.'],
      ['⏰','Deadline Alerts','Automatic reminders for every statutory filing deadline.'],
      ['🛡️','Penalty Prevention','Built-in validation catches errors before submission — protecting you from fines.'],
      ['📊','Compliance Reports','PAYE, pension, social insurance and annual payroll reports generated in one click.'],
      ['🔄','Regulatory Updates','Our compliance team monitors law changes and updates the platform automatically.'],
    ],
  ],
  'erp' => [
    'title' => 'Enterprise Resource Planning (ERP) — Africis',
    'desc'  => 'Integrated ERP built for African enterprises — connecting finance, HR, supply chain and operations.',
    'hero_title' => 'Enterprise ERP<br>Built for Africa',
    'hero_desc' => 'Unify your entire organization on one platform — finance, HR, procurement, inventory, sales and more — with African-specific configuration.',
    'icon' => '🏢',
    'features' => [
      ['📊','Financial Management','Full GL, AP, AR, budgeting and multi-currency financial reporting.'],
      ['👥','HR & Payroll','Complete HR and payroll module fully integrated with finance.'],
      ['📦','Supply Chain','Procurement, supplier management, goods receipts and invoice matching.'],
      ['🏭','Manufacturing','Production planning, BOM management and work-in-progress tracking.'],
      ['🤝','CRM','Customer management, sales pipeline and after-sales service.'],
      ['📱','Mobile ERP','Full ERP access from any device — iOS, Android or browser.'],
    ],
  ],
  'financial' => [
    'title' => 'Financial Management Software — Africis',
    'desc'  => 'Complete accounting, reporting and financial management software built for African businesses.',
    'hero_title' => 'Accounting &<br>Financial Management',
    'hero_desc' => 'Run your books with confidence — multi-currency, multi-entity, fully compliant with local accounting standards across Africa.',
    'icon' => '📊',
    'features' => [
      ['📒','General Ledger','Full double-entry accounting with customizable chart of accounts.'],
      ['💳','Accounts Payable/Receivable','Invoice management, supplier payments and customer collections.'],
      ['💱','Multi-Currency','Transact in any African or international currency with real-time FX rates.'],
      ['📈','Financial Reporting','P&L, Balance Sheet, Cash Flow — generated instantly for any period.'],
      ['🎯','Budgeting','Department and project budgets with actual-vs-budget tracking.'],
      ['🔗','Bank Reconciliation','Automatic bank feed import and intelligent transaction matching.'],
    ],
  ],
  'crm' => [
    'title' => 'CRM Software — Africis',
    'desc'  => 'Manage customer relationships, sales pipelines and marketing campaigns with Africis CRM.',
    'hero_title' => 'CRM That Drives<br>African Business Growth',
    'hero_desc' => 'Track every customer interaction, manage your pipeline and close more deals — with a CRM built for African sales teams.',
    'icon' => '🤝',
    'features' => [
      ['👤','Contact Management','Complete customer and prospect database with activity history and notes.'],
      ['🎯','Sales Pipeline','Visual Kanban pipeline with deal tracking, forecasting and win/loss analysis.'],
      ['📧','Email Integration','Two-way email sync and email templates for sales outreach.'],
      ['📊','Sales Reports','Pipeline, conversion, revenue and team performance dashboards.'],
      ['🔔','Activity Reminders','Task management and follow-up reminders to keep deals moving forward.'],
      ['📱','Mobile CRM','Update deals and log calls from the field on any mobile device.'],
    ],
  ],
  'inventory' => [
    'title' => 'Inventory Management Software — Africis',
    'desc'  => 'Real-time stock tracking, procurement and supply chain management for African businesses.',
    'hero_title' => 'Inventory & Supply Chain<br>Management',
    'hero_desc' => 'Know exactly what you have, where it is and when to reorder — with real-time inventory management built for African supply chains.',
    'icon' => '📦',
    'features' => [
      ['📊','Real-Time Stock Levels','Live inventory tracking across multiple warehouses and locations.'],
      ['🔄','Automated Reordering','Set reorder points and auto-generate purchase orders when stock is low.'],
      ['📋','Purchase Orders','Full PO lifecycle from creation to goods receipt and invoice matching.'],
      ['🏭','Multi-Warehouse','Manage stock across multiple locations, plants or distribution centers.'],
      ['📦','Barcode & QR Support','Scan-based goods receiving, picking and stock counting.'],
      ['📈','Stock Valuation','FIFO, LIFO and weighted average cost methods for accurate stock valuation.'],
    ],
  ],
  'hr-outsourcing' => [
    'title' => 'HR Outsourcing — Africis',
    'desc'  => 'Let Africis manage your HR, payroll and compliance so you can focus on growing your business.',
    'hero_title' => 'HR Outsourcing<br>Across Africa',
    'hero_desc' => 'Let our team of experienced HR professionals handle your people operations end-to-end — payroll, compliance, benefits, recruitment and more.',
    'icon' => '🏛️',
    'features' => [
      ['👥','Dedicated HR Team','A named HR manager who knows your business and handles your day-to-day HR.'],
      ['💳','Managed Payroll','We run, verify, approve and disburse your payroll each cycle — zero errors guaranteed.'],
      ['📋','Compliance Handling','All statutory filings, returns and declarations handled on your behalf.'],
      ['🎯','Recruitment Support','We source, screen and present candidates for your open roles.'],
      ['📊','HR Reporting','Monthly HR analytics reports on headcount, costs, turnover and more.'],
      ['🛡️','Risk Management','Stay protected — our team monitors regulatory changes and keeps you compliant.'],
    ],
  ],
  'employee-experience' => [
    'title' => 'Employee Experience — Africis',
    'desc'  => 'Empower your employees with self-service, real-time payslips, leave requests and more.',
    'hero_title' => 'Exceptional Employee<br>Experience',
    'hero_desc' => 'Give your employees the tools they need to manage their own HR — from mobile payslips to leave requests and benefits enrollment.',
    'icon' => '❤️',
    'features' => [
      ['📱','Employee Self-Service','Employees view payslips, request leave, update info and access documents anytime.'],
      ['💰','Early Wage Access','Give employees access to earned wages before payday — improving financial wellbeing.'],
      ['📋','Benefits Portal','Employees enroll in benefits, view coverage and submit claims online.'],
      ['🎓','Learning Hub','Company training materials, compliance courses and career development resources.'],
      ['📊','Engagement Surveys','Regular pulse surveys to measure and improve employee engagement.'],
      ['🔔','Push Notifications','Real-time mobile notifications for payslips, leave approvals and company news.'],
    ],
  ],
  'workforce-management' => [
    'title' => 'Workforce Management — Africis',
    'desc'  => 'Optimize scheduling, labor forecasting and workforce planning across your organization.',
    'hero_title' => 'Intelligent Workforce<br>Management',
    'hero_desc' => 'Optimize labor costs with AI-powered scheduling, demand forecasting and real-time workforce visibility across all your locations.',
    'icon' => '📅',
    'features' => [
      ['🤖','AI Scheduling','Machine learning-powered schedule optimization based on demand, skills and availability.'],
      ['📈','Labor Forecasting','Predict staffing needs weeks in advance using historical demand data.'],
      ['🔀','Shift Swapping','Employee-managed shift swaps with manager approval workflows.'],
      ['💰','Labor Cost Control','Real-time labor cost tracking against budget by department and location.'],
      ['📊','Productivity Analytics','Output-per-hour, schedule adherence and productivity trend reports.'],
      ['⚖️','Compliance Automation','Auto-enforce rest periods, maximum hours and labor law requirements.'],
    ],
  ],
];

if (!isset($pages[$page])) {
  header('Location: ../index.php'); exit;
}

$p = $pages[$page];
$pageTitle = $p['title'];
$pageDesc  = $p['desc'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDesc ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/main.css">
</head>
<body>

<?php include '../php/navbar.php'; ?>

<div class="page-header">
  <div class="container" style="position:relative;z-index:2;">
    <div class="breadcrumb">
      <a href="../index.php">Home</a><span class="sep">/</span>
      <a href="#">What We Offer</a><span class="sep">/</span>
      <span style="color:rgba(255,255,255,.7);"><?= $p['icon'] ?> <?= strip_tags($p['hero_title']) ?></span>
    </div>
    <h1><?= $p['hero_title'] ?></h1>
    <p><?= $p['hero_desc'] ?></p>
    <div style="margin-top:32px;display:flex;gap:16px;flex-wrap:wrap;">
      <a href="contact.php" class="btn btn-primary btn-lg">Get a Free Demo</a>
      <a href="contact.php" class="btn btn-ghost btn-lg">Talk to Sales</a>
    </div>
  </div>
</div>

<!-- Features Grid -->
<section class="section">
  <div class="container">
    <div class="section-title reveal">
      <h2>Everything you need</h2>
      <p>A comprehensive feature set designed specifically for African business requirements.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($p['features'] as [$icon,$title,$desc]): ?>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="service-card">
          <div class="service-icon"><?= $icon ?></div>
          <h4><?= $title ?></h4>
          <p><?= $desc ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why Africis -->
<section class="section bg-off-white">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal-left">
        <p class="text-red fw-600" style="letter-spacing:.1em;font-size:.85rem;text-transform:uppercase;margin-bottom:12px;">Why Africis</p>
        <h2 style="margin-bottom:20px;">Built for Africa,<br>loved globally</h2>
        <p>While other platforms are adapted from Western products, Africis was built from the ground up with Africa's unique regulatory environment, languages, currencies and business practices in mind.</p>
        <div style="margin-top:32px;display:flex;flex-direction:column;gap:16px;">
          <?php foreach ([
            ['🌍','25+ countries with full local compliance'],
            ['⚡','Go live in days, not months'],
            ['📞','Dedicated Africa-based support team'],
            ['💰','Transparent, affordable pricing for African businesses'],
          ] as [$icon,$text]): ?>
          <div style="display:flex;gap:14px;align-items:center;">
            <span style="font-size:1.4rem;"><?= $icon ?></span>
            <span style="font-weight:500;"><?= $text ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-6 reveal-right">
        <div style="background:var(--blue);border-radius:var(--radius-xl);padding:48px;color:#fff;text-align:center;">
          <div style="font-size:4rem;margin-bottom:24px;"><?= $p['icon'] ?></div>
          <h3 style="color:#fff;margin-bottom:16px;">Ready to get started?</h3>
          <p style="color:rgba(255,255,255,.7);margin-bottom:32px;">Schedule a free 30-minute demo with our team and see how Africis can transform your operations.</p>
          <a href="contact.php" class="btn btn-white btn-lg" style="width:100%;justify-content:center;">Book a Free Demo</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonial -->
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 reveal">
        <div class="testimonial-card" style="text-align:center;padding:56px;">
          <div class="stars" style="font-size:1.1rem;">★★★★★</div>
          <p class="testimonial-text" style="font-size:1.1rem;max-width:580px;margin:16px auto 28px;">"Africis has completely changed how we operate. The <?= strip_tags($p['hero_title']) ?> module alone has saved us dozens of hours every month and eliminated errors we used to catch only after the fact."</p>
          <div class="testimonial-author" style="justify-content:center;">
            <div class="testimonial-avatar">G</div>
            <div style="text-align:left;">
              <strong>Grace Achebe</strong>
              <small>Head of Finance, Pan-African Logistics Group</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-sm bg-off-white">
  <div class="container">
    <div class="cta-banner reveal">
      <h2>Transform your <?= strip_tags($p['hero_title']) ?> today</h2>
      <p>Join thousands of African businesses who trust Africis with their most important operations.</p>
      <div class="btn-group">
        <a href="contact.php" class="btn btn-white btn-lg">Start Free Trial</a>
        <a href="contact.php" class="btn btn-ghost btn-lg">Contact Sales →</a>
      </div>
    </div>
  </div>
</section>

<?php include '../php/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js"></script>
</body>
</html>