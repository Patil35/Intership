<?php require_once __DIR__.'/config/config.php'; require_login(); $student=current_student(); $page_title='My reports | Avsarmarg'; include __DIR__.'/includes/header.php'; $s=db()->prepare('SELECT title,score,total_score,created_at,remarks FROM reports WHERE student_id=? ORDER BY created_at DESC'); $s->execute([$student['id']]); $rows=$s->fetchAll(); ?>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

  :root {
    --bg-main: #f8faff;
    --primary: #4f46e5;
    --violet: #7c3aed;
    --blue: #2563eb;
    --text-dark: #0f172a;
    --text-muted: #475569;
    --border-light: #e0e7ff;
    --shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.04);
    --shadow-md: 0 14px 34px rgba(79, 70, 229, 0.10);
  }

  .page-banner, .section {
    font-family: 'Inter', sans-serif;
    color: var(--text-dark);
    line-height: 1.6;
  }

  .page-banner h1, .section h2, .eyebrow {
    font-family: 'Plus Jakarta Sans', sans-serif;
  }

  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 2;
  }

  /* Page Banner */
  .page-banner {
    background:
      radial-gradient(circle at 82% 25%, rgba(124, 58, 237, 0.30), transparent 45%),
      radial-gradient(circle at 18% 75%, rgba(37, 99, 235, 0.25), transparent 45%),
      linear-gradient(135deg, #090d1f 0%, #141937 55%, #1e1b4b 100%);
    color: #f8fafc;
    padding: 58px 0;
    border-bottom: 1px solid rgba(129, 140, 248, 0.22);
  }

  .page-banner .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: #c7d2fe;
    background: rgba(129, 140, 248, 0.14);
    border: 1px solid rgba(129, 140, 248, 0.32);
    padding: 5px 14px;
    border-radius: 50px;
    margin-bottom: 12px;
  }

  .page-banner h1 {
    font-size: clamp(1.9rem, 3.6vw, 2.7rem);
    font-weight: 800;
    margin: 0 0 8px;
    line-height: 1.2;
  }

  .page-banner p {
    color: #cbd5e1;
    margin: 0;
    font-size: 1rem;
    max-width: 620px;
  }

  /* Content Section */
  .section {
    background: var(--bg-main);
    padding: 52px 0 88px;
    min-height: 45vh;
  }

  .panel.table-panel {
    background: #fff;
    border: 1px solid var(--border-light);
    border-radius: 20px;
    padding: 28px;
    box-shadow: var(--shadow-sm);
  }

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: 48px 20px;
    max-width: 480px;
    margin: 0 auto;
  }

  .empty-state > span {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(124, 58, 237, 0.16));
    color: var(--primary);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin-bottom: 16px;
  }

  .empty-state h2 {
    font-size: 1.5rem;
    font-weight: 800;
    margin: 0 0 8px;
    color: var(--text-dark);
  }

  .empty-state p {
    color: var(--text-muted);
    font-size: 0.95rem;
    margin: 0 0 24px;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.94rem;
    text-decoration: none;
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

  /* Table Styling */
  .table-scroll {
    width: 100%;
    overflow-x: auto;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
  }

  thead tr {
    background: #eef2ff;
    border-bottom: 2px solid #c7d2fe;
  }

  th {
    padding: 14px 18px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.84rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #3730a3;
  }

  th:first-child { border-radius: 12px 0 0 12px; }
  th:last-child { border-radius: 0 12px 12px 0; }

  td {
    padding: 16px 18px;
    border-bottom: 1px solid #e0e7ff;
    font-size: 0.94rem;
    color: var(--text-dark);
    vertical-align: top;
  }

  td:nth-child(2) {
    font-weight: 700;
    color: var(--primary);
    white-space: nowrap;
  }

  td:nth-child(3) {
    color: var(--text-muted);
    white-space: nowrap;
  }

  tbody tr:hover {
    background: #f8faff;
  }

  tbody tr:last-child td {
    border-bottom: none;
  }

  @media (max-width: 600px) {
    .panel.table-panel {
      padding: 18px;
      border-radius: 16px;
    }
    th, td {
      padding: 12px;
      font-size: 0.88rem;
    }
  }
</style>

<section class="page-banner">
 <div class="container">
  <span class="eyebrow">INTERNSHIP CHALLENGES 2026-27</span>
  <h1>My performance reports</h1>
  <p>Review your 2026-27 internship challenge scores, skill feedback, and assessment history in one place.</p>
 </div>
</section>

<section class="section">
 <div class="container panel table-panel">
  <?php if(!$rows): ?>
   <div class="empty-state">
    <span>▤</span>
    <h2>No reports yet</h2>
    <p>Your 2026-27 internship challenge performance reports and feedback will appear here once an assessment is evaluated.</p>
    <a class="btn btn-primary" href="index.php#challenges">Explore challenges ↗</a>
   </div>
  <?php else: ?>
   <div class="table-scroll">
    <table>
     <thead>
      <tr><th>Assessment</th><th>Score</th><th>Date</th><th>Feedback</th></tr>
     </thead>
     <tbody>
      <?php foreach($rows as $r): ?>
       <tr>
        <td><?= e($r['title']) ?></td>
        <td><?= e((string)$r['score']) ?> / <?= e((string)$r['total_score']) ?></td>
        <td><?= e(date('d M Y',strtotime($r['created_at']))) ?></td>
        <td><?= e($r['remarks']) ?></td>
       </tr>
      <?php endforeach; ?>
     </tbody>
    </table>
   </div>
  <?php endif; ?>
 </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>