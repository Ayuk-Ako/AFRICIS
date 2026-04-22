<?php
// php/footer.php – shared footer component
?>
<style>
/* Footer Styles */
.footer {
  background: var(--dark);
  color: rgba(255,255,255,.65);
  padding: 80px 0 0;
}
.footer-brand .logo-text { 
  font-family: var(--font-head); 
  font-size: 1.8rem; 
  font-weight: 800; 
  color: var(--white); 
  letter-spacing: -0.04em; 
}
.footer-brand .logo-text span { color: var(--red); }
.footer-brand p { 
  margin-top: 16px; 
  font-size: 0.875rem; 
  max-width: 280px; 
  line-height: 1.7; 
  color: rgba(255,255,255,.5); 
}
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
.footer-col ul { list-style: none; padding: 0; margin: 0; }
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

@media (max-width: 767px) {
  .footer-bottom { justify-content: center; text-align: center; }
}
</style>

<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="footer-brand">
          <div class="logo-text">Afric<span>is</span></div>
          <p>Easily hire, manage and pay global talents. All-in-one payroll, HR, accounting and ERP software built for Africa.</p>
          <div class="footer-social">
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Product</h5>
          <ul>
            <li><a href="payroll.php">Payroll</a></li>
            <li><a href="hr-services.php">HR Management</a></li>
            <li><a href="financial.php">Accounting</a></li>
            <li><a href="time-attendance.php">Time & Attendance</a></li>
            <li><a href="compliance.php">Compliance</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Company</h5>
          <ul>
            <li><a href="about.php">About Africis</a></li>
            <li><a href="jobs.php">Careers</a></li>
            <li><a href="blog.php">News</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="partner.php">Partner Program</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Resources</h5>
          <ul>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="help-center.php">Help Center</a></li>
            <li><a href="guides.php">Guides</a></li>
            <li><a href="api-docs.php">API Docs</a></li>
            <li><a href="status.php">Status</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="footer-col">
          <h5>Legal</h5>
          <ul>
            <li><a href="privacy.php">Privacy Policy</a></li>
            <li><a href="terms.php">Terms of Service</a></li>
            <li><a href="cookies.php">Cookie Policy</a></li>
            <li><a href="security.php">Security</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Sure Engineering & Technologies Ltd. All rights reserved.</span>
      <span><i class="fas fa-cube"></i> coWry ERP</span>
    </div>
  </div>
</footer>