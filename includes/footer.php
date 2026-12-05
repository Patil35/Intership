</main>
<style>
  .footer {
    background: linear-gradient(180deg, #090d1f 0%, #111633 100%);
    color: #cbd5e1;
    padding: 56px 0 28px;
    border-top: 1px solid rgba(129, 140, 248, 0.22);
    font-family: 'Inter', sans-serif;
  }
  .footer-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
    gap: 32px;
    padding-bottom: 36px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  .brand-light {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    margin-bottom: 14px;
  }
  .brand-logo-img {
    height: 44px;
    width: auto;
    object-fit: contain;
    display: block;
    border-radius: 8px;
  }
  .brand-light > span:last-child {
    display: flex;
    flex-direction: column;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.15rem;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.2;
    text-transform: lowercase;
  }
  .brand-light > span:last-child small {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 1px;
    color: #a5b4fc;
    text-transform: uppercase;
    margin-top: 2px;
  }
  .footer-grid p {
    color: #94a3b8;
    font-size: 0.92rem;
    line-height: 1.6;
    margin: 0;
  }
  .footer-grid h4 {
    color: #ffffff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1rem;
    margin: 0 0 14px;
  }
  .footer-grid > div:not(:first-child) a {
    display: block;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.92rem;
    margin-bottom: 10px;
    transition: color 0.2s ease;
  }
  .footer-grid > div:not(:first-child) a:hover {
    color: #818cf8;
  }
  .footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 22px;
    font-size: 0.85rem;
    color: #94a3b8;
  }
  @media (max-width: 860px) {
    .footer-grid {
      grid-template-columns: 1fr 1fr;
    }
  }
  @media (max-width: 560px) {
    .footer-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
<footer class="footer">
  <div class="container footer-grid">
    <div>
      <a class="brand brand-light" href="index.php">
        <img src="avasarmarg.webp" alt="Avsarmarg Logo" class="brand-logo-img">
        <span>avsarmarg<small>YOUR SKILLS. YOUR OPPORTUNITIES.</small></span>
      </a>
      <p>Helping students understand their strengths and take confident next steps toward industry readiness.</p>
    </div>
    <div><h4>Explore</h4><a href="index.php#challenges">Challenges</a><a href="index.php#benefits">Student benefits</a><a href="index.php#faq">FAQs</a></div>
    <div><h4>Student</h4><a href="login.php">Login</a><a href="register.php">Create account</a><a href="dashboard.php">Dashboard</a></div>
    <div><h4>Contact</h4><p>For challenge announcements and participation support, follow official Avsarmarg updates.</p></div>
  </div>
  <div class="container footer-bottom">© <?= date('Y') ?> Avsarmarg. All rights reserved. <span>Internship opportunities are subject to eligibility and availability.</span></div>
</footer>
<script src="assets/js/app.js"></script>
</body></html>