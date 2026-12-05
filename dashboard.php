<?php
require_once __DIR__.'/config/config.php';
require_login();
$student = current_student();
$active  = 'dashboard';
$page_title = 'My dashboard | Avsarmarg';

$branches = [
  'Computer Engineering',
  'Information Technology',
  'Electronics & Telecommunication',
  'Electrical Engineering',
  'Mechanical Engineering',
  'Artificial Intelligence & Data Science'
];

$selected_branch = trim($_GET['branch'] ?? ($student['branch'] ?: 'Computer Engineering'));
if (!in_array($selected_branch, $branches, true) && $selected_branch !== '') {
  $branches[] = $selected_branch;
}

// Fetch stats safely
$reportsStmt = db()->prepare('SELECT COUNT(*) FROM reports WHERE student_id=?');
$reportsStmt->execute([$student['id']]);
$report_count = (int)$reportsStmt->fetchColumn();

$completed_count = $report_count;
$best_score = '0%';
try {
  $bestStmt = db()->prepare('SELECT MAX(CASE WHEN total_score > 0 THEN ROUND((score/total_score)*100) ELSE 0 END) FROM reports WHERE student_id=?');
  $bestStmt->execute([$student['id']]);
  $maxPct = $bestStmt->fetchColumn();
  if ($maxPct !== null && $maxPct !== false) {
    $best_score = (int)$maxPct . '%';
  }
} catch (Throwable $e) {
  $best_score = '0%';
}

// Catalog of branch challenges (used if challenges table is not present or empty)
$catalog = [
  'Computer Engineering' => [
    ['slug'=>'web-dev-fundamentals','title'=>'Web Development Fundamentals','desc'=>'Test your understanding of HTML, CSS, JavaScript, web browsers, and core web development concepts.','mins'=>25,'questions'=>30,'points'=>30,'level'=>'Beginner','recommended'=>true],
    ['slug'=>'frontend-backend-dev','title'=>'Frontend & Backend Development','desc'=>'Evaluate practical knowledge of JavaScript, React, Node.js, Express.js, APIs, and databases.','mins'=>35,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'fullstack-api-integration','title'=>'Full Stack Development & API Integration','desc'=>'Assess application architecture, authentication, REST APIs, database design, security, and deployment.','mins'=>40,'questions'=>30,'points'=>30,'level'=>'Advanced','recommended'=>false],
    ['slug'=>'python-programming-basics','title'=>'Python Programming Fundamentals','desc'=>'Test your knowledge of Python syntax, data structures, loops, functions, and problem-solving logic.','mins'=>25,'questions'=>30,'points'=>30,'level'=>'Beginner','recommended'=>false],
  ],
  'Information Technology' => [
    ['slug'=>'it-dbms-sql-challenge','title'=>'DBMS, SQL & Data Modeling','desc'=>'Evaluate relational schemas, normalization, joins, indexing, transactions, and query optimization.','mins'=>30,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>true],
    ['slug'=>'cloud-networking-basics','title'=>'Computer Networks & Cloud Essentials','desc'=>'Test TCP/IP, HTTP/HTTPS, DNS, subnetting, and cloud deployment fundamentals.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Beginner','recommended'=>false],
    ['slug'=>'web-security-apis','title'=>'Web Technologies & API Engineering','desc'=>'Assess backend services, JSON/REST APIs, session handling, and web application workflows.','mins'=>35,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'software-testing-devops','title'=>'Software Engineering & Version Control','desc'=>'Test Git workflows, debugging, SDLC practices, and clean code fundamentals.','mins'=>25,'questions'=>25,'points'=>30,'level'=>'Beginner','recommended'=>false],
  ],
  'Electronics & Telecommunication' => [
    ['slug'=>'embedded-c-arduino','title'=>'Embedded C & Microcontroller Basics','desc'=>'Test GPIO, interrupts, timers, ADC, serial communication, and embedded C programming.','mins'=>30,'questions'=>30,'points'=>30,'level'=>'Beginner','recommended'=>true],
    ['slug'=>'digital-electronics-vlsi','title'=>'Digital Logic & VLSI Fundamentals','desc'=>'Evaluate logic gates, flip-flops, state machines, combinational circuits, and HDL basics.','mins'=>35,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'signals-communication','title'=>'Signals, Systems & Communication','desc'=>'Assess modulation, sampling, filtering, and communication system concepts.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'iot-sensors-protocols','title'=>'IoT Systems & Sensor Interfacing','desc'=>'Test I2C, SPI, UART, sensor calibration, and connected hardware workflows.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Beginner','recommended'=>false],
  ],
  'Electrical Engineering' => [
    ['slug'=>'circuit-theory-ac-dc','title'=>'Circuit Theory & AC/DC Analysis','desc'=>'Test Ohm/Kirchhoff laws, network theorems, phasors, resonance, and power factor basics.','mins'=>30,'questions'=>30,'points'=>30,'level'=>'Beginner','recommended'=>true],
    ['slug'=>'electrical-machines','title'=>'Transformers & Electrical Machines','desc'=>'Evaluate DC machines, induction motors, synchronous machines, and efficiency concepts.','mins'=>35,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'power-systems-switchgear','title'=>'Power Systems & Protection Basics','desc'=>'Assess transmission lines, load flow concepts, switchgear, and fault analysis.','mins'=>35,'questions'=>25,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'control-systems-plc','title'=>'Control Systems & Industrial Automation','desc'=>'Test feedback loops, stability, PID basics, and industrial control fundamentals.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Beginner','recommended'=>false],
  ],
  'Mechanical Engineering' => [
    ['slug'=>'thermodynamics-heat-transfer','title'=>'Thermodynamics & Heat Transfer','desc'=>'Test laws of thermodynamics, cycles, conduction, convection, and thermal systems.','mins'=>30,'questions'=>30,'points'=>30,'level'=>'Beginner','recommended'=>true],
    ['slug'=>'strength-of-materials','title'=>'Engineering Mechanics & Strength of Materials','desc'=>'Evaluate stress, strain, bending moment, torsion, and structural mechanics.','mins'=>35,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'cad-manufacturing-prod','title'=>'Manufacturing Processes & CAD Basics','desc'=>'Assess machining, casting, welding, tolerances, and engineering design principles.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Beginner','recommended'=>false],
    ['slug'=>'fluid-mechanics-machinery','title'=>'Fluid Mechanics & Hydraulic Machines','desc'=>'Test fluid properties, Bernoulli equation, pumps, and turbines fundamentals.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Intermediate','recommended'=>false],
  ],
  'Artificial Intelligence & Data Science' => [
    ['slug'=>'python-data-science-basics','title'=>'Python for Data Science & NumPy/Pandas','desc'=>'Test data manipulation, cleaning, arrays, dataframes, and exploratory analysis.','mins'=>30,'questions'=>30,'points'=>30,'level'=>'Beginner','recommended'=>true],
    ['slug'=>'ml-foundations-stats','title'=>'Machine Learning & Statistics Core','desc'=>'Evaluate probability, distributions, regression, classification, and model evaluation.','mins'=>35,'questions'=>30,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'sql-data-pipelines','title'=>'SQL Analytics & Data Preprocessing','desc'=>'Assess aggregations, window functions, feature engineering, and dataset readiness.','mins'=>30,'questions'=>25,'points'=>30,'level'=>'Intermediate','recommended'=>false],
    ['slug'=>'neural-nets-nlp-basics','title'=>'Deep Learning & AI Concepts','desc'=>'Test neural networks, loss functions, overfitting, and modern AI workflows.','mins'=>35,'questions'=>25,'points'=>30,'level'=>'Advanced','recommended'=>false],
  ]
];

$branch_challenges = $catalog[$selected_branch] ?? $catalog['Computer Engineering'];

// Attempt to load additional/custom challenges from DB if `challenges` table exists
try {
  $chStmt = db()->prepare('SELECT * FROM challenges WHERE branch=? ORDER BY id ASC');
  $chStmt->execute([$selected_branch]);
  $dbChallenges = $chStmt->fetchAll();
  if ($dbChallenges) {
    $mapped = [];
    foreach ($dbChallenges as $idx => $row) {
      $mapped[] = [
        'slug'        => $row['slug'] ?? ('challenge-' . ($row['id'] ?? $idx)),
        'title'       => $row['title'] ?? 'Engineering Challenge',
        'desc'        => $row['description'] ?? 'Test your core engineering and practical skills.',
        'mins'        => (int)($row['duration_minutes'] ?? 30),
        'questions'   => (int)($row['total_questions'] ?? 30),
        'points'      => (int)($row['points'] ?? 30),
        'level'       => $row['level'] ?? 'Intermediate',
        'recommended' => $idx === 0,
      ];
    }
    $branch_challenges = $mapped;
  }
} catch (Throwable $e) {
  // Fallback cleanly to $branch_challenges catalog
}

$recommended = $branch_challenges[0];
$more_challenges = array_slice($branch_challenges, 1);

include __DIR__.'/includes/header.php';
?>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

  :root {
    --bg-main: #f8faff;
    --primary: #4f46e5;
    --violet: #7c3aed;
    --blue: #2563eb;
    --accent-lime: #a3e635;
    --text-dark: #0f172a;
    --text-muted: #475569;
    --border-light: #e0e7ff;
    --shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.04);
    --shadow-md: 0 14px 34px rgba(79, 70, 229, 0.10);
  }

  .dashboard-hero, .dashboard-section {
    font-family: 'Inter', sans-serif;
    color: var(--text-dark);
    line-height: 1.6;
  }

  .dashboard-hero h1, .dashboard-section h2, .dashboard-section h3, .eyebrow {
    font-family: 'Plus Jakarta Sans', sans-serif;
  }

  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Hero */
  .dashboard-hero {
    background:
      radial-gradient(circle at 85% 20%, rgba(124, 58, 237, 0.30), transparent 45%),
      radial-gradient(circle at 15% 80%, rgba(37, 99, 235, 0.25), transparent 45%),
      linear-gradient(135deg, #090d1f 0%, #141937 55%, #1e1b4b 100%);
    color: #f8fafc;
    padding: 46px 0;
    border-bottom: 1px solid rgba(129, 140, 248, 0.22);
  }

  .dash-welcome {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
  }

  .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.73rem;
    font-weight: 700;
    letter-spacing: 1.3px;
    text-transform: uppercase;
    color: var(--primary);
    margin-bottom: 8px;
  }

  .dashboard-hero .eyebrow {
    background: rgba(129, 140, 248, 0.15);
    border: 1px solid rgba(129, 140, 248, 0.35);
    color: #c7d2fe;
    padding: 5px 14px;
    border-radius: 50px;
  }

  .dash-welcome h1 {
    font-size: clamp(1.85rem, 3.4vw, 2.5rem);
    font-weight: 800;
    margin: 0 0 6px;
  }

  .dash-welcome p {
    color: #cbd5e1;
    margin: 0;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.92rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--blue), var(--violet));
    color: #fff !important;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.35);
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 26px rgba(124, 58, 237, 0.5);
  }

  .btn-lime {
    background: var(--accent-lime);
    color: #090d1f !important;
    font-weight: 700;
    padding: 12px 24px;
  }

  .btn-lime:hover {
    background: #bef264;
    transform: translateY(-2px);
  }

  .btn-soft {
    background: #eef2ff;
    color: var(--primary) !important;
    border: 1px solid #c7d2fe;
    padding: 8px 18px;
    font-size: 0.86rem;
  }

  .btn-soft:hover {
    background: linear-gradient(135deg, var(--blue), var(--violet));
    color: #fff !important;
    border-color: transparent;
  }

  /* Main Section */
  .dashboard-section {
    background: var(--bg-main);
    padding: 44px 0 84px;
  }

  .section-subhead {
    margin-bottom: 20px;
  }

  .section-subhead h2 {
    margin: 0 0 4px;
    font-size: 1.45rem;
    font-weight: 800;
  }

  .section-subhead p {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.92rem;
  }

  /* Top 3 Overview Cards */
  .overview-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 36px;
  }

  .stat-card {
    background: #fff;
    border: 1px solid var(--border-light);
    border-radius: 16px;
    padding: 22px 24px;
    box-shadow: var(--shadow-sm);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
  }

  .stat-card small.label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 8px;
  }

  .stat-card strong {
    display: block;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--text-dark);
    line-height: 1.2;
    margin-bottom: 10px;
  }

  .stat-card strong.branch-val {
    font-size: 1.18rem;
  }

  .stat-card em {
    font-style: normal;
    font-size: 0.84rem;
    color: var(--primary);
    font-weight: 500;
  }

  .stat-badge {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #eef2ff;
    color: var(--primary);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
  }

  /* Main 2-Column Workspace */
  .workspace-grid {
    display: grid;
    grid-template-columns: 1.45fr 0.85fr;
    gap: 24px;
    align-items: start;
  }

  .panel {
    background: #fff;
    border: 1px solid var(--border-light);
    border-radius: 20px;
    padding: 28px;
    box-shadow: var(--shadow-sm);
  }

  .challenge-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 10px;
  }

  .view-all-link {
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--primary);
    text-decoration: none;
  }

  .challenge-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 22px;
  }

  .challenge-header-row h2 {
    margin: 0 0 4px;
    font-size: 1.65rem;
    font-weight: 800;
  }

  .challenge-header-row p {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.92rem;
  }

  .branch-selector-box {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 240px;
  }

  .branch-selector-box label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--text-muted);
  }

  .branch-selector-box select {
    padding: 10px 14px;
    border-radius: 12px;
    border: 1px solid #c7d2fe;
    background: #f8faff;
    color: var(--text-dark);
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 0.92rem;
    outline: none;
    cursor: pointer;
  }

  .branch-selector-box select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
  }

  /* Recommended Dark Blue-Violet Card */
  .featured-challenge {
    background: linear-gradient(135deg, #090d1f 0%, #1e1b4b 60%, #312e81 100%);
    color: #fff;
    border-radius: 18px;
    padding: 26px;
    margin-bottom: 26px;
    box-shadow: var(--shadow-md);
  }

  .rec-tag {
    display: inline-block;
    background: var(--accent-lime);
    color: #090d1f;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 6px;
    margin-bottom: 14px;
  }

  .featured-challenge h3 {
    margin: 0 0 8px;
    font-size: 1.55rem;
    font-weight: 800;
    color: #fff;
  }

  .featured-challenge > p {
    margin: 0 0 18px;
    color: #cbd5e1;
    font-size: 0.94rem;
    max-width: 560px;
  }

  .meta-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
  }

  .meta-pills span {
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #e2e8f0;
    font-size: 0.82rem;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 8px;
  }

  .featured-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
  }

  .featured-footer strong {
    display: block;
    font-size: 0.95rem;
  }

  .featured-footer small {
    color: #a5b4fc;
    font-size: 0.82rem;
  }

  /* More Challenges List */
  .more-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
  }

  .more-head h3 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
  }

  .more-head span {
    font-size: 0.82rem;
    color: var(--text-muted);
    font-weight: 600;
  }

  .challenge-list-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    padding: 15px 18px;
    border: 1px solid #e0e7ff;
    border-radius: 14px;
    background: #f8faff;
    margin-bottom: 12px;
    transition: all 0.2s ease;
  }

  .challenge-list-item:last-child {
    margin-bottom: 0;
  }

  .challenge-list-item:hover {
    background: #eef2ff;
    border-color: #818cf8;
  }

  .challenge-list-item b {
    display: block;
    font-size: 0.98rem;
    color: var(--text-dark);
    margin-bottom: 3px;
  }

  .challenge-list-item small {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
  }

  /* Profile Sidebar Card */
  .profile-card h3 {
    margin: 0 0 18px;
    font-size: 1.25rem;
    font-weight: 800;
  }

  .profile-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #eef2ff;
    font-size: 0.9rem;
  }

  .profile-row span {
    color: var(--text-muted);
  }

  .profile-row strong {
    color: var(--text-dark);
    text-align: right;
    font-weight: 600;
  }

  .profile-link {
    display: inline-block;
    margin-top: 16px;
    color: var(--primary);
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
  }

  .profile-link:hover {
    text-decoration: underline;
  }

  @media (max-width: 980px) {
    .overview-grid { grid-template-columns: 1fr; }
    .workspace-grid { grid-template-columns: 1fr; }
  }
</style>

<section class="dashboard-hero">
 <div class="container dash-welcome">
  <div>
   <span class="eyebrow">STUDENT WORKSPACE · 2026-27</span>
   <h1>Welcome back, <?= e(explode(' ', $student['full_name'])[0]) ?>.</h1>
   <p>Your next opportunity to improve starts here.</p>
  </div>
  <a class="btn btn-primary" href="#branch-challenges">Explore challenges →</a>
 </div>
</section>

<section class="dashboard-section">
 <div class="container">
  <div class="section-subhead">
   <h2>Your performance overview</h2>
   <p>A quick look at your learning progress and selected branch.</p>
  </div>

  <div class="overview-grid">
   <div class="stat-card">
    <div>
     <small class="label">CHALLENGES COMPLETED</small>
     <strong><?= $completed_count ?></strong>
     <em>• Total completed attempts</em>
    </div>
    <span class="stat-badge">◎</span>
   </div>

   <div class="stat-card">
    <div>
     <small class="label">PERSONAL BEST</small>
     <strong><?= e($best_score) ?></strong>
     <em>• Your highest assessment score</em>
    </div>
    <span class="stat-badge">★</span>
   </div>

   <div class="stat-card">
    <div>
     <small class="label">ENGINEERING BRANCH</small>
     <strong class="branch-val"><?= e($selected_branch) ?></strong>
     <em>• Active challenge track</em>
    </div>
    <span class="stat-badge">◈</span>
   </div>
  </div>

  <div class="workspace-grid" id="branch-challenges">
   <!-- Left: Branch Challenges -->
   <div class="panel">
    <div class="challenge-top-bar">
     <span class="eyebrow" style="margin:0;">◎ PERSONALIZED FOR YOU</span>
     <a class="view-all-link" href="#all-branch-list">View all challenges &gt;</a>
    </div>

    <div class="challenge-header-row">
     <div>
      <h2>Your next challenge</h2>
      <p>Build your confidence, test your knowledge, and discover where your skills stand.</p>
     </div>

     <form method="get" class="branch-selector-box" id="branchForm">
      <label for="branchSelect">YOUR ENGINEERING BRANCH</label>
      <select id="branchSelect" name="branch" onchange="document.getElementById('branchForm').submit();">
       <?php foreach($branches as $b): ?>
        <option value="<?= e($b) ?>" <?= ($b === $selected_branch) ? 'selected' : '' ?>><?= e($b) ?></option>
       <?php endforeach; ?>
      </select>
     </form>
    </div>

    <div class="featured-challenge">
     <span class="rec-tag">RECOMMENDED</span>
     <h3><?= e($recommended['title']) ?></h3>
     <p><?= e($recommended['desc']) ?></p>
     <div class="meta-pills">
      <span>🎓 <?= e($selected_branch) ?></span>
      <span>⏱ <?= (int)$recommended['mins'] ?> min</span>
      <span>◎ <?= (int)$recommended['questions'] ?> questions</span>
      <span>✦ <?= e($recommended['level']) ?></span>
     </div>
     <div class="featured-footer">
      <div>
       <strong>Ready to test your skills?</strong>
       <small>Take the challenge and review your performance.</small>
      </div>
      <a class="btn btn-lime" href="reports.php?start=<?= urlencode($recommended['slug']) ?>&amp;branch=<?= urlencode($selected_branch) ?>">Start challenge →</a>
     </div>
    </div>

    <div id="all-branch-list">
     <div class="more-head">
      <h3>More challenges in <?= e($selected_branch) ?></h3>
      <span><?= count($branch_challenges) ?> available</span>
     </div>

     <?php foreach($more_challenges as $mc): ?>
      <div class="challenge-list-item">
       <div>
        <b><?= e($mc['title']) ?></b>
        <small><?= e($mc['level']) ?> · <?= (int)$mc['mins'] ?> min · <?= (int)$mc['questions'] ?> questions</small>
       </div>
       <a class="btn btn-soft" href="reports.php?start=<?= urlencode($mc['slug']) ?>&amp;branch=<?= urlencode($selected_branch) ?>">Start →</a>
      </div>
     <?php endforeach; ?>
    </div>
   </div>

   <!-- Right: Student Profile -->
   <aside class="panel profile-card">
    <h3>Your profile</h3>
    <div class="profile-row"><span>Full name</span><strong><?= e($student['full_name']) ?></strong></div>
    <div class="profile-row"><span>Email</span><strong><?= e($student['email']) ?></strong></div>
    <div class="profile-row"><span>Phone</span><strong><?= e($student['phone'] ?: 'Not provided') ?></strong></div>
    <div class="profile-row"><span>College</span><strong><?= e($student['college'] ?: 'Not provided') ?></strong></div>
    <div class="profile-row"><span>Academic year</span><strong><?= e($student['year_of_study'] ?: 'Not provided') ?></strong></div>
    <div class="profile-row"><span>Branch</span><strong><?= e($selected_branch) ?></strong></div>
    <a class="profile-link" href="profile.php">View full profile &gt;</a>
   </aside>
  </div>
 </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>