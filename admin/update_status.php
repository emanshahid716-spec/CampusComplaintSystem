<?php
/** Handles the status form from complaint_details.php (POST only). */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('complaints.php');
}

$id     = (int)($_POST['id'] ?? 0);
$status = (string)($_POST['status'] ?? '');

if (!csrfValid()) {
    setFlash('danger', 'Your session expired. Please try again.');
    redirect('complaints.php');
}
if (!in_array($status, allowedStatuses(), true)) {
    setFlash('danger', 'Invalid status value.');
    redirect('complaint_details.php?id=' . $id);
}

$stmt = $pdo->prepare('SELECT id FROM complaints WHERE id = :id');
$stmt->execute([':id' => $id]);
if (!$stmt->fetch()) {
    setFlash('danger', 'Complaint not found.');
    redirect('complaints.php');
}

changeComplaintStatus($pdo, $id, $status, (int)$_SESSION['user_id'], 'Status updated by administrator.');

setFlash('success', 'Status updated to "' . $status . '".');
redirect('complaint_details.php?id=' . $id);
