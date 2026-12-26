<?php
/**
 * Shared page header.
 * Each page sets BEFORE including this file:
 *   $pageTitle  - text for the browser tab / page heading
 *   $layout     - 'public' (top navbar) or 'app' (sidebar for logged-in users)
 *   $activeNav  - key of the highlighted menu item
 */
$pageTitle = $pageTitle ?? 'Complaint & Maintenance Portal';
$layout    = $layout ?? 'public';
$activeNav = $activeNav ?? '';
$base      = baseUrl();
$flash     = getFlash();

$menus = [
    'student' => [
        'dashboard' => ['Dashboard',      '/student/dashboard.php'],
        'submit'    => ['Submit complaint','/student/submit_complaint.php'],
        'mine'      => ['My complaints',  '/student/my_complaints.php'],
        'notifications' => ['Notifications', '/notifications.php'],
        'profile' => ['Profile settings', '/profile.php'],
    ],
    'admin' => [
        'dashboard' => ['Dashboard','/admin/dashboard.php'], 'complaints'=>['All complaints','/admin/complaints.php'],
        'users'=>['Manage users','/admin/users.php'], 'departments'=>['Departments','/admin/departments.php'],
        'categories'=>['Categories','/admin/categories.php'], 'notifications'=>['Notifications','/notifications.php'], 'profile'=>['Profile settings','/profile.php'], 'summary'=>['Reports','/admin/reports.php'],
    ],
    'staff' => ['dashboard'=>['Dashboard','/staff/dashboard.php'],'assigned'=>['Review complaints','/staff/complaints.php'],'notifications'=>['Notifications','/notifications.php'],'profile'=>['Profile settings','/profile.php']],
    'handler' => ['dashboard'=>['Dashboard','/handler/dashboard.php'],'assigned'=>['Assigned work','/handler/complaints.php'],'notifications'=>['Notifications','/notifications.php'],'profile'=>['Profile settings','/profile.php']],
];
// Official logo: put the campus logo file at images/logo.png and it shows automatically.
$logoFile = __DIR__ . '/../images/logo.png';
$logoHtml = is_file($logoFile)
    ? '<img src="' . $base . '/images/logo.png" alt="CUI Sahiwal logo" class="brand-logo">'
    : '<span class="brand-mark">CUI</span>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | CUI Sahiwal Complaint Portal</title>
  <link rel="stylesheet" href="<?= $base ?>/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $base ?>/css/style.css">
</head>
<body class="<?= $layout === 'app' ? 'app-body' : 'public-body' ?>">

<?php if ($layout === 'public'): ?>
  <?php
    $heroPhoto = is_file(__DIR__ . '/../images/campus.jpg') ? $base . '/images/campus.jpg' : '';
    $topStyle  = $heroPhoto ? "background-image: linear-gradient(160deg, rgba(11,58,74,.92), rgba(7,47,63,.86)), url('" . $heroPhoto . "');" : '';
  ?>
  <header class="site-top dark-zone <?= $heroPhoto ? 'with-photo' : '' ?>" style="<?= $topStyle ?>">
    <div class="container">
      <nav class="navbar navbar-expand-lg nav-pill" aria-label="Main navigation">
        <a class="navbar-brand" href="<?= $base ?>/index.php">
          <?= $logoHtml ?>
          <span class="brand-text"><span class="brand-line1">COMSATS</span><span class="brand-line2">University Islamabad</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topNav">
          <ul class="navbar-nav mx-lg-auto gap-lg-1 my-3 my-lg-0">
            <li class="nav-item"><a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= $base ?>/index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $base ?>/index.php#how">How it works</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $base ?>/index.php#categories">Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          </ul>
          <div class="d-flex flex-wrap gap-2 align-items-center">
            <?php if (isLoggedIn()): ?>
              <a class="btn btn-navy" href="<?= dashboardFor(currentRole()) ?>">My dashboard &rarr;</a>
            <?php else: ?>
              <a class="btn btn-outline-navy" href="<?= $base ?>/login.php">Log in</a>
              <a class="btn btn-navy" href="<?= $base ?>/register.php">Register &rarr;</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </div>
    <?php if (!empty($banner)): ?>
      <div class="container banner">
        <div class="eyebrow">COMSATS University Islamabad, Sahiwal Campus</div>
        <h1><?= e($banner['title']) ?></h1>
        <p><?= e($banner['sub']) ?></p>
        <div class="crumbs"><a href="<?= $base ?>/index.php">Home</a><span>&rsaquo;</span><?= e($banner['title']) ?></div>
      </div>
    <?php endif; ?>
    <?= $heroHtml ?? '' ?>
  </header>
  <main class="public-main">
  <?php if ($flash): ?>
    <div class="container pt-3"><div class="alert alert-<?= e($flash['type']) ?> mb-0" role="alert"><?= e($flash['message']) ?></div></div>
  <?php endif; ?>

<?php else: $role = currentRole(); ?>
  <div class="app-shell">
    <aside class="sidebar offcanvas-md offcanvas-start" tabindex="-1" id="sidebar" aria-label="Main menu">
      <div class="sidebar-inner">
        <a class="sidebar-brand" href="<?= dashboardFor($role) ?>">
          <?= $logoHtml ?>
          <span class="brand-text"><span class="brand-line1">CUI Sahiwal</span><span class="brand-line2">Complaint Portal</span></span>
        </a>
        <p class="sidebar-role"><?= e(ucfirst($role)) ?></p>
        <nav class="nav flex-column sidebar-nav">
          <?php foreach ($menus[$role] as $key => [$label, $path]): ?>
            <a class="nav-link <?= $activeNav === $key ? 'active' : '' ?>" href="<?= $base . $path ?>"><?= e($label) ?></a>
          <?php endforeach; ?>
        </nav>
        <div class="sidebar-foot">
          <div class="small text-white-50">Signed in as</div>
          <div class="fw-semibold text-white text-truncate"><?= e($_SESSION['name']) ?></div>
          <a class="btn btn-outline-light btn-sm mt-2 w-100" href="<?= $base ?>/logout.php">Log out</a>
        </div>
      </div>
    </aside>

    <div class="app-content">
      <header class="topbar">
        <button class="btn btn-navy d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">Menu</button>
        <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
        <span class="topbar-user d-none d-sm-inline"><?= e($_SESSION['name']) ?></span>
      </header>
      <main class="app-main">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($flash['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>
<?php endif; ?>
