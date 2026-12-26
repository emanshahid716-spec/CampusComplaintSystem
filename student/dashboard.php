<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

requireRole('student');
$sid = (int)$_SESSION['user_id'];

$counts = getSummaryCounts($pdo, $sid);

$stmt = $pdo->prepare('SELECT c.id, c.title, c.status, c.created_at, cat.category_name
                       FROM complaints c JOIN categories cat ON cat.id = c.category_id
                       WHERE c.student_id = :sid ORDER BY c.created_at DESC, c.id DESC LIMIT 5');
$stmt->execute([':sid' => $sid]);
$recent = $stmt->fetchAll();

$pageTitle = 'Student dashboard';
$layout = 'app';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<p class="mb-4">Welcome back, <strong><?= e($_SESSION['name']) ?></strong>. Here is where your complaints stand.</p>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat-card stat-total"><div class="stat-num"><?= $counts['total'] ?></div><div class="stat-label">My complaints</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card stat-pending"><div class="stat-num"><?= $counts['pending'] ?></div><div class="stat-label">Pending</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card stat-progress"><div class="stat-num"><?= $counts['in_progress'] ?></div><div class="stat-label">In progress</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card stat-resolved"><div class="stat-num"><?= $counts['resolved'] ?></div><div class="stat-label">Resolved</div></div></div>
</div>

<div class="card-box">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Recent complaints</h2>
    <a href="submit_complaint.php" class="btn btn-gold btn-sm">Submit complaint</a>
  </div>
  <?php if (!$recent): ?>
    <div class="empty-state">You have not submitted any complaints yet.<br><a href="submit_complaint.php">Submit your first complaint</a></div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-clean">
        <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Submitted</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= e($r['title']) ?></td>
            <td><?= e($r['category_name']) ?></td>
            <td><?= statusBadge($r['status']) ?></td>
            <td><?= e(formatDate($r['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-3"><a href="my_complaints.php">View all my complaints</a></div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
