<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

requireRole('admin');

$status   = $_GET['status'] ?? '';
$catId    = (int)($_GET['category'] ?? 0);
$search   = clean($_GET['q'] ?? '');
if (!in_array($status, allowedStatuses(), true)) { $status = ''; }

$sql = 'SELECT c.id, c.tracking_number, c.title, c.status, c.priority, c.is_anonymous, c.created_at, u.name AS student_name, u.email, cat.category_name
        FROM complaints c
        JOIN users u ON u.id = c.student_id
        JOIN categories cat ON cat.id = c.category_id
        WHERE 1=1';
$params = [];
if ($status !== '') { $sql .= ' AND c.status = :status'; $params[':status'] = $status; }
if ($catId > 0)     { $sql .= ' AND c.category_id = :cid'; $params[':cid'] = $catId; }
if ($search !== '') {
    $sql .= ' AND (c.title LIKE :q1 OR u.name LIKE :q2)';
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $search) . '%';
    $params[':q1'] = $like; $params[':q2'] = $like;
}
$sql .= ' ORDER BY c.created_at DESC, c.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$categories = getCategories($pdo);

$pageTitle = 'All complaints';
$layout = 'app';
$activeNav = 'complaints';
include __DIR__ . '/../includes/header.php';
?>
<div class="card-box">
  <form method="get" class="row g-2 align-items-end mb-3">
    <div class="col-12 col-md-4">
      <label for="q" class="form-label small mb-1">Search title or student name</label>
      <input type="text" class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="Search">
    </div>
    <div class="col-6 col-md-3">
      <label for="status" class="form-label small mb-1">Status</label>
      <select class="form-select" id="status" name="status">
        <option value="">All statuses</option>
        <?php foreach (allowedStatuses() as $s): ?><option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-3">
      <label for="category" class="form-label small mb-1">Category</label>
      <select class="form-select" id="category" name="category">
        <option value="0">All categories</option>
        <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $catId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
      <button class="btn btn-navy flex-grow-1" type="submit">Filter</button>
      <a class="btn btn-outline-navy" href="complaints.php">Reset</a>
    </div>
  </form>

  <p class="text-muted small mb-2"><?= count($rows) ?> complaint<?= count($rows) === 1 ? '' : 's' ?> found</p>
  <?php if (!$rows): ?>
    <div class="empty-state">No complaints match these filters.</div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table table-clean">
      <thead><tr><th>Tracking ID</th><th>Title</th><th>Student</th><th>Category</th><th>Priority</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= e($r['tracking_number'] ?? ('#'.$r['id'])) ?></td>
          <td><?= e($r['title']) ?></td>
          <td><?= $r['is_anonymous'] ? 'Anonymous' : e($r['student_name']) ?><div class="small text-muted"><?= e($r['email']) ?></div></td>
          <td><?= e($r['category_name']) ?></td>
          <td><?= e($r['priority']) ?></td><td><?= statusBadge($r['status']) ?></td>
          <td><?= e(formatDate($r['created_at'])) ?></td>
          <td><a class="btn btn-gold btn-sm" href="complaint_details.php?id=<?= (int)$r['id'] ?>">Manage</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
