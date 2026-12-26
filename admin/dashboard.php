<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

requireRole('admin');

$counts = getSummaryCounts($pdo);

// Extra feature 2: category breakdown for the summary report
$byCategory = $pdo->query("SELECT cat.category_name,
                                  COUNT(c.id) AS total,
                                  COALESCE(SUM(c.status IN ('Submitted','Pending','Under Review','Approved','Assigned')),0) AS pending,
                                  COALESCE(SUM(c.status='In Progress'),0) AS in_progress,
                                  COALESCE(SUM(c.status IN ('Resolved','Closed')),0) AS resolved
                           FROM categories cat LEFT JOIN complaints c ON c.category_id = cat.id
                           GROUP BY cat.id, cat.category_name ORDER BY total DESC, cat.category_name")->fetchAll();

$recent = $pdo->query('SELECT c.id, c.title, c.status, c.created_at, c.is_anonymous, u.name AS student_name, cat.category_name
                       FROM complaints c
                       JOIN users u ON u.id = c.student_id
                       JOIN categories cat ON cat.id = c.category_id
                       ORDER BY c.created_at DESC, c.id DESC LIMIT 5')->fetchAll();

$resolvedPct = $counts['total'] > 0 ? round($counts['resolved'] / $counts['total'] * 100) : 0;

$pageTitle = 'Admin dashboard';
$layout = 'app';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat-card stat-total"><div class="stat-num"><?= $counts['total'] ?></div><div class="stat-label">Total complaints</div></div></div>
  <div class="col-6 col-lg-3"><a class="text-decoration-none" href="complaints.php?status=Pending"><div class="stat-card stat-pending"><div class="stat-num"><?= $counts['pending'] ?></div><div class="stat-label">Pending</div></div></a></div>
  <div class="col-6 col-lg-3"><a class="text-decoration-none" href="complaints.php?status=In+Progress"><div class="stat-card stat-progress"><div class="stat-num"><?= $counts['in_progress'] ?></div><div class="stat-label">In progress</div></div></a></div>
  <div class="col-6 col-lg-3"><a class="text-decoration-none" href="complaints.php?status=Resolved"><div class="stat-card stat-resolved"><div class="stat-num"><?= $counts['resolved'] ?></div><div class="stat-label">Resolved</div></div></a></div>
</div>

<div class="card-box mb-4" id="summary">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0">Complaint summary</h2>
    <!-- Extra feature 1: print-friendly summary -->
    <button type="button" class="btn btn-outline-navy btn-sm no-print" onclick="window.print()">Print summary</button>
  </div>
  <p class="mb-3">Generated on <?= e(date('d M Y, h:i A')) ?>.
    <?= $counts['total'] ?> complaint<?= $counts['total'] === 1 ? '' : 's' ?> in total;
    <strong><?= $resolvedPct ?>%</strong> resolved,
    <?= $counts['pending'] ?> still pending and <?= $counts['in_progress'] ?> being worked on.</p>
  <div class="table-responsive">
    <table class="table table-clean align-middle">
      <thead><tr><th>Category</th><th>Total</th><th>Pending</th><th>In progress</th><th>Resolved</th><th style="min-width:140px">Share of all complaints</th></tr></thead>
      <tbody>
      <?php foreach ($byCategory as $row):
          $share = $counts['total'] > 0 ? round($row['total'] / $counts['total'] * 100) : 0; ?>
        <tr>
          <td><?= e($row['category_name']) ?></td>
          <td><?= (int)$row['total'] ?></td>
          <td><?= (int)$row['pending'] ?></td>
          <td><?= (int)$row['in_progress'] ?></td>
          <td><?= (int)$row['resolved'] ?></td>
          <td><div class="d-flex align-items-center gap-2"><div class="bar-track flex-grow-1"><div class="bar-fill" style="width: <?= $share ?>%"></div></div><span class="small text-muted"><?= $share ?>%</span></div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card-box no-print">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Latest complaints</h2>
    <a href="reports.php" class="btn btn-outline-primary btn-sm me-2">Reports</a><a href="complaints.php" class="btn btn-gold btn-sm">View all</a>
  </div>
  <?php if (!$recent): ?>
    <div class="empty-state">No complaints have been submitted yet.</div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table table-clean">
      <thead><tr><th>#</th><th>Title</th><th>Student</th><th>Category</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($recent as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= e($r['title']) ?></td>
          <td><?= $r['is_anonymous'] ? 'Anonymous' : e($r['student_name']) ?></td>
          <td><?= e($r['category_name']) ?></td>
          <td><?= statusBadge($r['status']) ?></td>
          <td><?= e(formatDate($r['created_at'])) ?></td>
          <td><a class="btn btn-outline-navy btn-sm" href="complaint_details.php?id=<?= (int)$r['id'] ?>">Open</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
