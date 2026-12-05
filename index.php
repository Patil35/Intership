<?php require_once __DIR__.'/config/config.php'; $active='home'; $page_title='Avsarmarg | Internship Challenges 2026-27'; include __DIR__.'/includes/header.php'; ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

:root {
  --bg-main: #f8faff;
  --bg-soft: #eef2ff;
  --bg-dark: #090d1f;
  --bg-card-dark: #111733;
  --primary: #4f46e5;
  --primary-dark: #3730a3;
  --violet: #7c3aed;
  --blue: #2563eb;
  --accent-cyan: #38bdf8;
  --accent-lime: #a3e635;
  --text-dark: #0f172a;
  --text-muted: #475569;
  --text-light: #f8fafc;
  --border-light: #e2e8f0;
  --border-dark: rgba(255, 255, 255, 0.12);
  --shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.04);
  --shadow-md: 0 14px 34px rgba(79, 70, 229, 0.10);
  --radius-md: 16px;
  --radius-lg: 24px;
}

html, body {
  width: 100%;
  max-width: 100%;
  overflow-x: hidden;
  font-family: 'Inter', sans-serif;
  background-color: var(--bg-main);
  color: var(--text-dark);
  line-height: 1.55;
  margin: 0;
  padding: 0;
}

h1, h2, h3, h4, .eyebrow {
  font-family: 'Plus Jakarta Sans', sans-serif;
}

.container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 16px;
  position: relative;
  z-index: 2;
  box-sizing: border-box;
}

/* ================= BUTTONS ================= */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 24px;
  border-radius: 50px;
  font-weight: 600;
  font-size: 0.94rem;
  text-decoration: none;
  transition: all 0.25s ease;
  cursor: pointer;
  box-sizing: border-box;
}

.btn-primary {
  background: linear-gradient(135deg, var(--blue), var(--violet));
  color: #fff;
  box-shadow: 0 8px 22px rgba(124, 58, 237, 0.45);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 28px rgba(124, 58, 237, 0.65);
}

.btn-outline {
  border: 1px solid rgba(255, 255, 255, 0.35);
  color: #fff;
  background: rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(8px);
}

.btn-outline:hover {
  background: rgba(255, 255, 255, 0.18);
  border-color: #fff;
}

.btn-lime {
  background: linear-gradient(135deg, #38bdf8, #818cf8);
  color: #090d1f;
  font-weight: 700;
  box-shadow: 0 8px 24px rgba(56, 189, 248, 0.35);
  flex-shrink: 0;
}

.btn-lime:hover {
  transform: translateY(-2px);
  filter: brightness(1.08);
}

/* ================= HERO (COMPACT GAP + 4 INTERACTIVE CARDS) ================= */
.hero {
  width: 100%;
  background:
    linear-gradient(135deg, rgba(9, 13, 31, 0.92) 0%, rgba(30, 27, 75, 0.87) 55%, rgba(76, 29, 149, 0.84) 100%),
    url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
  color: var(--text-light);
  padding: 46px 0 58px;
  position: relative;
  overflow: hidden;
  box-sizing: border-box;
}

.hero-orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(95px);
  z-index: 1;
  pointer-events: none;
}

.orb-one {
  width: 320px;
  height: 320px;
  background: rgba(124, 58, 237, 0.34);
  top: -80px;
  right: -50px;
}

.orb-two {
  width: 280px;
  height: 280px;
  background: rgba(37, 99, 235, 0.30);
  bottom: -90px;
  left: -50px;
}

.hero-center {
  width: 100%;
  max-width: 1120px;
  margin: 0 auto;
  text-align: center;
}

.hero-copy h1 {
  font-size: clamp(2.05rem, 4.5vw, 3.45rem);
  line-height: 1.12;
  font-weight: 800;
  margin: 0 0 22px;
}

.hero-copy h1 em {
  font-style: normal;
  background: linear-gradient(135deg, #60a5fa, #c084fc);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* 4 Interactive Hero Cards */
.hero-info-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
  margin: 0 auto 24px;
  text-align: left;
}

.hero-info-card {
  background: rgba(255, 255, 255, 0.07);
  backdrop-filter: blur(14px);
  border: 1px solid rgba(165, 180, 252, 0.24);
  border-radius: 16px;
  padding: 18px 16px;
  cursor: pointer;
  transition: all 0.28s ease;
  position: relative;
  overflow: hidden;
}

.hero-info-card:hover,
.hero-info-card.active {
  background: rgba(79, 70, 229, 0.28);
  border-color: #a5b4fc;
  transform: translateY(-4px);
  box-shadow: 0 14px 30px rgba(9, 13, 31, 0.45);
}

.hero-info-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.hero-info-icon {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: linear-gradient(135deg, rgba(56, 189, 248, 0.22), rgba(167, 139, 250, 0.25));
  border: 1px solid rgba(165, 180, 252, 0.35);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.05rem;
}

.hero-info-step {
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 1px;
  color: #a5b4fc;
  background: rgba(255, 255, 255, 0.08);
  padding: 3px 8px;
  border-radius: 999px;
}

.hero-info-card h3 {
  font-size: 1.02rem;
  font-weight: 700;
  color: #ffffff;
  margin: 0 0 6px;
}

.hero-info-card p {
  font-size: 0.85rem;
  color: #cbd5e1;
  margin: 0;
  line-height: 1.45;
}

.hero-info-extra {
  margin-top: 10px;
  padding-top: 8px;
  border-top: 1px dashed rgba(165, 180, 252, 0.3);
  font-size: 0.78rem;
  font-weight: 600;
  color: #38bdf8;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.hero-actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 12px;
  margin-bottom: 20px;
}

.trust-row {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 8px 18px;
  font-size: 0.86rem;
  color: #e2e8f0;
}

/* ================= SECTIONS ================= */
.eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 0.76rem;
  font-weight: 700;
  letter-spacing: 1.4px;
  text-transform: uppercase;
  color: #4f46e5;
  margin-bottom: 10px;
}

.section {
  width: 100%;
  padding: 68px 0;
  background: var(--bg-main);
  box-sizing: border-box;
}

.soft-section {
  background: var(--bg-soft);
}

.dark-section {
  background: radial-gradient(circle at top center, #17153b, var(--bg-dark) 75%);
  color: var(--text-light);
}

.section-heading {
  max-width: 680px;
  margin-bottom: 40px;
}

.section-heading.center {
  margin: 0 auto 40px;
  text-align: center;
}

.section-heading h2 {
  font-size: clamp(1.8rem, 3.2vw, 2.55rem);
  line-height: 1.2;
  font-weight: 800;
  margin-bottom: 12px;
}

.section-heading h2 em {
  font-style: normal;
  background: linear-gradient(135deg, var(--blue), var(--violet));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.dark-section .section-heading h2 em {
  background: linear-gradient(135deg, #60a5fa, #c084fc);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.section-heading p {
  color: var(--text-muted);
  font-size: 1rem;
  margin: 0;
}

.dark-section .section-heading p {
  color: #94a3b8;
}

/* ================= BENEFIT GRID ================= */
.benefit-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
}

.feature-card {
  background: #fff;
  border: 1px solid #e0e7ff;
  border-radius: var(--radius-md);
  padding: 24px 18px;
  position: relative;
  transition: all 0.3s ease;
  box-shadow: var(--shadow-sm);
}

.feature-card:hover {
  transform: translateY(-5px);
  border-color: #818cf8;
  box-shadow: var(--shadow-md);
}

.feature-card small {
  position: absolute;
  top: 20px;
  right: 18px;
  font-weight: 800;
  color: #c7d2fe;
}

.feature-icon {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
  margin-bottom: 14px;
}

.feature-icon.green { background: #eef2ff; color: #4f46e5; }
.feature-icon.blue { background: #eff6ff; color: #2563eb; }
.feature-icon.purple { background: #f5f3ff; color: #7c3aed; }
.feature-icon.orange { background: #f0f9ff; color: #0284c7; }

.feature-card h3 {
  font-size: 1.1rem;
  margin-bottom: 8px;
}

.feature-card p {
  color: var(--text-muted);
  font-size: 0.9rem;
  margin: 0;
}

/* ================= SPLIT SECTION ================= */
.split-section {
  display: grid;
  grid-template-columns: 1fr 1.15fr;
  gap: 36px;
  align-items: center;
}

.split-section h2 {
  font-size: clamp(1.75rem, 3vw, 2.35rem);
  line-height: 1.2;
  margin-bottom: 12px;
}

.split-section h2 em {
  font-style: normal;
  background: linear-gradient(135deg, var(--blue), var(--violet));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.split-section > div:first-child p {
  color: var(--text-muted);
  margin: 0;
}

.steps-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.mini-card {
  background: #fff;
  padding: 20px;
  border-radius: var(--radius-md);
  border: 1px solid #e0e7ff;
  box-shadow: var(--shadow-sm);
  transition: all 0.25s ease;
}

.mini-card:hover {
  transform: translateY(-4px);
  border-color: #a5b4fc;
}

.mini-card b {
  display: inline-block;
  background: linear-gradient(135deg, var(--blue), var(--violet));
  color: #fff;
  font-size: 0.74rem;
  padding: 4px 10px;
  border-radius: 6px;
  margin-bottom: 10px;
}

.mini-card h3 {
  font-size: 1.02rem;
  margin-bottom: 6px;
}

.mini-card p {
  font-size: 0.88rem;
  color: var(--text-muted);
  margin: 0;
}

/* ================= ASSESSMENT GRID ================= */
.assessment-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
  margin-bottom: 24px;
}

.assessment-card {
  background: #fff;
  border: 1px solid #e0e7ff;
  border-top: 4px solid var(--blue);
  border-radius: var(--radius-md);
  padding: 22px 18px;
  position: relative;
  box-shadow: var(--shadow-sm);
  transition: all 0.3s ease;
}

.assessment-card:nth-child(even) {
  border-top-color: var(--violet);
}

.assessment-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-md);
}

.assessment-card .percent {
  position: absolute;
  top: 18px;
  right: 16px;
  background: #eef2ff;
  color: var(--primary);
  font-weight: 800;
  font-size: 0.84rem;
  padding: 4px 10px;
  border-radius: 50px;
}

.assessment-card span {
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 1px;
  color: var(--violet);
  display: block;
  margin-bottom: 6px;
}

.assessment-card h3 {
  font-size: 1.12rem;
  margin-bottom: 8px;
}

.assessment-card p {
  font-size: 0.88rem;
  color: var(--text-muted);
  margin-bottom: 12px;
}

.assessment-card ul {
  list-style: none;
  border-top: 1px solid var(--border-light);
  padding-top: 12px;
  padding-left: 0;
  margin: 0;
}

.assessment-card ul li {
  font-size: 0.86rem;
  padding: 4px 0 4px 18px;
  position: relative;
}

.assessment-card ul li::before {
  content: "✓";
  position: absolute;
  left: 0;
  color: var(--primary);
  font-weight: bold;
}

.notice {
  background: linear-gradient(135deg, #eef2ff, #f5f3ff);
  border: 1px solid #c7d2fe;
  border-radius: var(--radius-md);
  padding: 18px 22px;
}

.notice strong {
  color: var(--primary-dark);
  font-size: 1rem;
  display: block;
  margin-bottom: 4px;
}

.notice p {
  color: var(--text-muted);
  font-size: 0.9rem;
  margin: 0;
}

/* ================= JOURNEY GRID ================= */
.journey-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 14px;
}

.journey-grid > div {
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(129, 140, 248, 0.2);
  border-radius: var(--radius-md);
  padding: 20px 16px;
  transition: all 0.3s ease;
}

.journey-grid > div:hover {
  border-color: #818cf8;
  transform: translateY(-4px);
  background: rgba(79, 70, 229, 0.16);
}

.journey-grid b {
  display: inline-block;
  font-size: 0.72rem;
  letter-spacing: 1px;
  color: #38bdf8;
  background: rgba(56, 189, 248, 0.14);
  padding: 4px 10px;
  border-radius: 50px;
  margin-bottom: 10px;
}

.journey-grid h3 {
  font-size: 1rem;
  margin-bottom: 6px;
  color: #fff;
}

.journey-grid p {
  font-size: 0.86rem;
  color: #94a3b8;
  margin: 0;
}

/* ================= FAQ ================= */
.faq-layout {
  display: grid;
  grid-template-columns: 0.9fr 1.3fr;
  gap: 36px;
  align-items: start;
}

.faq-layout h2 {
  font-size: clamp(1.8rem, 3vw, 2.45rem);
  line-height: 1.2;
  margin-bottom: 10px;
}

.faq-layout h2 em {
  font-style: normal;
  background: linear-gradient(135deg, var(--blue), var(--violet));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.faq-layout > div:first-child p {
  color: var(--text-muted);
  margin: 0;
}

.faq-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.faq-item {
  background: #fff;
  border: 1px solid #e0e7ff;
  border-radius: var(--radius-md);
  overflow: hidden;
}

.faq-item[open] {
  border-color: #818cf8;
  box-shadow: var(--shadow-md);
}

.faq-item summary {
  list-style: none;
  padding: 15px 16px;
  font-weight: 600;
  font-size: 0.94rem;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
}

.faq-item summary::-webkit-details-marker {
  display: none;
}

.faq-item summary span {
  font-size: 0.76rem;
  font-weight: 700;
  color: var(--primary);
  background: #eef2ff;
  padding: 4px 8px;
  border-radius: 6px;
  flex-shrink: 0;
}

.faq-item summary b {
  margin-left: auto;
  font-size: 1.2rem;
  color: var(--violet);
  transition: transform 0.25s ease;
}

.faq-item[open] summary b {
  transform: rotate(45deg);
}

.faq-item p {
  padding: 0 16px 16px 46px;
  color: var(--text-muted);
  font-size: 0.9rem;
  margin: 0;
}

/* ================= CTA BAND ================= */
.cta-band {
  width: 100%;
  padding: 16px 0 64px;
  background: var(--bg-main);
  box-sizing: border-box;
}

.cta-inner {
  background: linear-gradient(135deg, #0f172a 0%, #312e81 50%, #5b21b6 100%);
  border-radius: var(--radius-lg);
  padding: 38px 30px;
  color: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  box-shadow: 0 24px 48px rgba(49, 46, 129, 0.28);
}

.cta-inner .eyebrow {
  color: #a5b4fc;
}

.cta-inner h2 {
  font-size: clamp(1.65rem, 3vw, 2.2rem);
  line-height: 1.2;
  margin-bottom: 8px;
}

.cta-inner h2 em {
  font-style: normal;
  color: #c4b5fd;
}

.cta-inner p {
  color: #cbd5e1;
  max-width: 540px;
  margin: 0;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 1024px) {
  .hero-info-grid,
  .benefit-grid,
  .assessment-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .journey-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 860px) {
  .split-section, .faq-layout {
    grid-template-columns: 1fr;
    gap: 28px;
  }
  .cta-inner {
    flex-direction: column;
    align-items: flex-start;
    padding: 28px 20px;
  }
}

@media (max-width: 600px) {
  .container {
    padding: 0 10px;
  }
  .hero {
    padding: 24px 0 32px;
  }
  .hero-copy h1 {
    font-size: 1.75rem;
    margin-bottom: 14px;
  }
  .hero-info-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-bottom: 16px;
  }
  .hero-info-card {
    padding: 12px 10px;
    border-radius: 12px;
  }
  .hero-info-top {
    margin-bottom: 8px;
    gap: 4px;
  }
  .hero-info-icon {
    width: 30px;
    height: 30px;
    font-size: 0.9rem;
    border-radius: 8px;
  }
  .hero-info-step {
    font-size: 0.62rem;
    padding: 2px 6px;
    letter-spacing: 0.4px;
  }
  .hero-info-card h3 {
    font-size: 0.88rem;
    line-height: 1.25;
    margin-bottom: 4px;
  }
  .hero-info-card p {
    font-size: 0.74rem;
    line-height: 1.35;
  }
  .hero-info-extra {
    margin-top: 8px;
    padding-top: 6px;
    font-size: 0.7rem;
  }
  .section {
    padding: 44px 0;
  }
  .benefit-grid, .assessment-grid, .journey-grid, .steps-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  .hero-actions {
    gap: 10px;
    margin-bottom: 14px;
  }
  .hero-actions .btn, .cta-inner .btn {
    width: 100%;
  }
  .faq-item p {
    padding-left: 16px;
  }
}
</style>

<section class="hero">
 <div class="container">
  <div class="hero-copy hero-center">
   <h1>Internship Challenges <em>2026-27</em></h1>

   <!-- 4 Interactive Cards -->
   <div class="hero-info-grid">
    <div class="hero-info-card active" onclick="selectHeroCard(this, '#challenges')">
     <div class="hero-info-top">
      <span class="hero-info-icon">🚀</span>
      <span class="hero-info-step">01 · ABOUT</span>
     </div>
     <h3>About Internship Challenges</h3>
     <p>Skill-based engineering tests designed to evaluate your real coding, core CS, and practical readiness.</p>
     <div class="hero-info-extra"><span>Explore 4 skill areas</span><span>→</span></div>
    </div>

    <div class="hero-info-card" onclick="selectHeroCard(this, '#roadmap')">
     <div class="hero-info-top">
      <span class="hero-info-icon">📅</span>
      <span class="hero-info-step">02 · TIMELINE</span>
     </div>
     <h3>2026–27 Timeline</h3>
     <p>Register online, attempt your branch challenge on schedule, and get your instant scorecard.</p>
     <div class="hero-info-extra"><span>View 5-step roadmap</span><span>→</span></div>
    </div>

    <div class="hero-info-card" onclick="selectHeroCard(this, '#benefits')">
     <div class="hero-info-top">
      <span class="hero-info-icon">🏆</span>
      <span class="hero-info-step">03 · WINNERS</span>
     </div>
     <h3>Winners &amp; Rewards</h3>
     <p>Top scorers earn verified merit badges, 1-on-1 industry mentorship, and exclusive course scholarships.</p>
     <div class="hero-info-extra"><span>See winner perks</span><span>→</span></div>
    </div>

    <div class="hero-info-card" onclick="selectHeroCard(this, '<?= logged_in()?'dashboard.php':'register.php' ?>')">
     <div class="hero-info-top">
      <span class="hero-info-icon">💼</span>
      <span class="hero-info-step">04 · INTERNSHIP</span>
     </div>
     <h3>Get Internship</h3>
     <p>High-performing students get directly shortlisted and referred to partner companies for paid internships.</p>
     <div class="hero-info-extra"><span>Apply for internship</span><span>↗</span></div>
    </div>
   </div>

   <div class="hero-actions">
    <a class="btn btn-primary" href="<?= logged_in()?'dashboard.php':'register.php' ?>">Apply for Internship Challenge <span>↗</span></a>
    <!-- <a class="btn btn-outline" href="#benefits">Explore Internship Benefits</a> -->
   </div>

   <div class="trust-row">
    <span>✓ Verified Engineering Internships</span>
    <span>✓ Skill-Based Shortlisting</span>
    <span>✓ Industry Mentorship</span>
   </div>
  </div>
 </div>
 <div class="hero-orb orb-one"></div>
 <div class="hero-orb orb-two"></div>
</section>

<script>
function selectHeroCard(el, target) {
  document.querySelectorAll('.hero-info-card').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  if (target.startsWith('#')) {
    const sec = document.querySelector(target);
    if (sec) sec.scrollIntoView({ behavior: 'smooth' });
  } else {
    window.location.href = target;
  }
}
</script>

<section class="section" id="benefits">
 <div class="container">
  <div class="section-heading center">
   <span class="eyebrow">INTERNSHIP ADVANTAGES</span>
   <h2>Your performance.<br><em>Your internship pathway.</em></h2>
   <p>Go beyond resume filtering—earn direct internship referrals, industry feedback, and skill upgrades based on your challenge score.</p>
  </div>
  <div class="benefit-grid">
   <article class="feature-card"><span class="feature-icon green">▣</span><small>01</small><h3>Direct Internship Referrals</h3><p>Top performers in the 2026-27 challenge get shortlisted for available engineering internships matching their domain.</p></article>
   <article class="feature-card"><span class="feature-icon blue">◎</span><small>02</small><h3>1-on-1 Career Guidance</h3><p>Get actionable guidance on internship interviews, portfolio building, and industry expectations.</p></article>
   <article class="feature-card"><span class="feature-icon purple">♧</span><small>03</small><h3>Skill Readiness Report</h3><p>Receive a detailed breakdown of your strengths and technical gaps before facing company interviews.</p></article>
   <article class="feature-card"><span class="feature-icon orange">♙</span><small>04</small><h3>Internship Prep Discounts</h3><p>Unlock special scholarships on selected Avsarmarg practical tracks to become internship-ready faster.</p></article>
  </div>
 </div>
</section>

<section class="section soft-section">
 <div class="container split-section">
  <div>
   <span class="eyebrow">WHY INTERNSHIP CHALLENGES 2026-27?</span>
   <h2>A resume shows your degree. <em>A challenge proves you're internship ready.</em></h2>
   <p>Companies look for hands-on skills when hiring interns. Avsarmarg bridges the gap between college academics and real internship roles through structured skill evaluations and performance-backed referrals.</p>
  </div>
  <div class="steps-grid">
   <div class="mini-card"><b>01</b><h3>Benchmark your skills</h3><p>See where you stand against real 2026-27 internship hiring standards.</p></div>
   <div class="mini-card"><b>02</b><h3>Fix technical gaps</h3><p>Identify weak areas in coding, core CS, or domain tools early.</p></div>
   <div class="mini-card"><b>03</b><h3>Target the right role</h3><p>Match your strengths with Full Stack, AI/ML, Data, or Cloud internships.</p></div>
   <div class="mini-card"><b>04</b><h3>Get shortlisted faster</h3><p>Stand out to hiring teams with verified challenge performance.</p></div>
  </div>
 </div>
</section>

<section class="section" id="challenges">
 <div class="container">
  <div class="section-heading">
   <span class="eyebrow">INTERNSHIP EVALUATION FRAMEWORK</span>
   <h2>Four dimensions.<br><em>One complete intern profile.</em></h2>
   <p>Our 2026-27 internship assessment evaluates the exact core skills companies test during technical internship hiring.</p>
  </div>
  <div class="assessment-grid">
   <article class="assessment-card"><div class="percent">25%</div><span>AREA 01</span><h3>Aptitude &amp; Reasoning</h3><p>Measure how effectively you think, analyse problems, and solve logical scenarios.</p><ul><li>Quantitative aptitude</li><li>Logical reasoning</li><li>Data interpretation</li><li>Verbal ability</li></ul></article>
   <article class="assessment-card"><div class="percent">30%</div><span>AREA 02</span><h3>Technical Skills</h3><p>Evaluate your core computer science fundamentals and coding logic.</p><ul><li>Programming fundamentals</li><li>Data structures</li><li>DBMS and SQL</li><li>Operating systems</li></ul></article>
   <article class="assessment-card"><div class="percent">30%</div><span>AREA 03</span><h3>Domain Expertise</h3><p>Demonstrate practical readiness in your chosen internship track.</p><ul><li>Full Stack Development</li><li>AI and Machine Learning</li><li>Data Analytics</li><li>Cloud and DevOps</li></ul></article>
   <article class="assessment-card"><div class="percent">15%</div><span>AREA 04</span><h3>Workplace Readiness</h3><p>Assess your team communication, collaboration, and professional mindset.</p><ul><li>Communication</li><li>Teamwork</li><li>Decision making</li><li>Adaptability</li></ul></article>
  </div>
  <div class="notice"><strong>Built like a real internship hiring round.</strong><p>Depending on the partner company and internship role, shortlisted candidates may also complete mini-projects, coding tasks, or technical interviews.</p></div>
 </div>
</section>

<section class="section dark-section" id="roadmap">
 <div class="container">
  <div class="section-heading center">
   <span class="eyebrow">YOUR INTERNSHIP ROADMAP</span>
   <h2>From student to <em>internship ready.</em></h2>
   <p>Register for the 2026-27 challenge, showcase your skills, review your report, and step into real internship opportunities.</p>
  </div>
  <div class="journey-grid">
   <div><b>STEP 01</b><h3>Create intern profile</h3><p>Register with your college, branch, and preferred internship domain.</p></div>
   <div><b>STEP 02</b><h3>Take the challenge</h3><p>Attempt the scheduled 2026-27 skill assessment online.</p></div>
   <div><b>STEP 03</b><h3>Review scorecard</h3><p>Analyze your domain score and technical improvement areas.</p></div>
   <div><b>STEP 04</b><h3>Get career mentoring</h3><p>Receive guidance on resume polish and technical interviews.</p></div>
   <div><b>STEP 05</b><h3>Connect with companies</h3><p>High-scoring eligible candidates get referred for open internships.</p></div>
  </div>
 </div>
</section>

<section class="section" id="faq">
 <div class="container faq-layout">
  <div>
   <span class="eyebrow">INTERNSHIP FAQS</span>
   <h2>Questions?<br><em>We've got answers.</em></h2>
   <p>Everything you need to know about the Internship Challenges 2026-27, eligibility, shortlisting, and career support.</p>
  </div>
  <div class="faq-list">
   <?php $faqs=[
    ['When are the Internship Challenges 2026-27 scheduled?','The 2026-27 internship challenge rounds run across the academic cycle. Check your dashboard and official Avsarmarg announcements for active challenge slots.'],
    ['Who can apply for the Internship Challenge?','All engineering students (2nd, 3rd, and final year) looking for hands-on technical internships can participate.'],
    ['What skills are tested in the internship challenge?','The assessment covers Aptitude & Reasoning, Core Technical Skills, Domain Expertise (Web, AI/ML, Data, Cloud), and Workplace Readiness.'],
    ['Is an internship guaranteed after taking the challenge?','Internships are merit-based and not guaranteed. High-scoring eligible students are shortlisted and connected with partner companies based on open roles.'],
    ['Will I get feedback if I am not shortlisted right away?','Yes, every participant receives a skill performance report highlighting areas to improve before the next internship drive.'],
    ['Do participants get discounts on skill-building courses?','Yes, registered challenge participants get exclusive discounts on selected Avsarmarg internship-prep courses.'],
    ['Can I re-attempt in a future 2026-27 round to improve my score?','Yes, you can upskill using your feedback report and participate in upcoming scheduled rounds to boost your internship profile.']
   ]; foreach($faqs as $i=>$f): ?>
   <details class="faq-item"><summary><span><?= sprintf('%02d',$i+1) ?></span><?= e($f[0]) ?><b>+</b></summary><p><?= e($f[1]) ?></p></details>
   <?php endforeach; ?>
  </div>
 </div>
</section>

<section class="cta-band">
 <div class="container">
  <div class="cta-inner">
   <div>
    <span class="eyebrow">INTERNSHIP CHALLENGES 2026-27</span>
    <h2>Don't just apply for internships.<br><em>Prove you're ready for them.</em></h2>
    <p>Join the 2026-27 skill challenge, get your verified scorecard, and unlock real engineering internship opportunities.</p>
   </div>
   <a class="btn btn-lime" href="<?= logged_in()?'dashboard.php':'register.php' ?>">Start your internship journey ↗</a>
  </div>
 </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>