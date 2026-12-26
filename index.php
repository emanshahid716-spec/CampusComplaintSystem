<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Home';
$layout = 'public';
$activeNav = 'home';
$categories = getCategories($pdo);
$hasPhoto = is_file(__DIR__ . '/images/campus.jpg');

$catInfo = [
    'Classroom'   => 'Broken boards, projectors, air conditioning, doors or windows in lecture theatres.',
    'Laboratory'  => 'Faulty computers, equipment or lab facilities that stop practical work.',
    'Furniture'   => 'Damaged chairs, desks, benches or fittings in any campus building.',
    'Electricity' => 'Power cuts, flickering lights, fans, sockets and wiring problems.',
    'Internet'    => 'Wi-Fi outages, weak signal or network problems in labs and classrooms.',
];
ob_start();
?>
  <div class="container hero">
    <div class="eyebrow">COMSATS University Islamabad, Sahiwal Campus</div>
    <h1>Report a Problem.<span>Track the Fix.</span></h1>
    <p class="lead">Send maintenance complaints about classrooms, laboratories and other campus facilities straight to the administration, and check their status at any time.</p>
    <div class="d-flex flex-wrap gap-2 mt-4">
      <?php if (isLoggedIn()): ?>
        <a href="<?= dashboardFor(currentRole()) ?>" class="btn btn-gold btn-lg px-4">Open my dashboard &rarr;</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-gold btn-lg px-4">Submit a complaint &rarr;</a>
        <a href="register.php" class="btn btn-outline-light btn-lg px-4">Register as student</a>
      <?php endif; ?>
    </div>
  </div>
<?php
$heroHtml = ob_get_clean();
include __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div class="stats-card">
    <div class="row g-0 text-center text-md-start">
      <div class="col-6 col-md-3 stat-cell"><div class="fact-num">49</div><div class="fact-label">Lecture theatres</div></div>
      <div class="col-6 col-md-3 stat-cell"><div class="fact-num">50</div><div class="fact-label">Laboratories</div></div>
      <div class="col-6 col-md-3 stat-cell"><div class="fact-num">1,100+</div><div class="fact-label">Lab computers</div></div>
      <div class="col-6 col-md-3 stat-cell"><div class="fact-num">13</div><div class="fact-label">Transport buses</div></div>
    </div>
  </div>
</div>

<section class="section-pad" id="how">
  <div class="container">
    <div class="row g-5 align-items-center">
      <?php if ($hasPhoto): ?>
        <div class="col-lg-5"><div class="photo-card"><img src="images/campus.jpg" alt="CUI Sahiwal campus"></div></div>
      <?php endif; ?>
      <div class="col-lg-<?= $hasPhoto ? '7' : '12' ?>">
        <div class="eyebrow">How it works</div>
        <h2 class="display-5 two-tone">Something Needs Fixing?<span>Tell Us Here</span></h2>
        <p class="lead-dark mt-3">Students can report facility problems in under a minute. The administration reviews each complaint and updates its status until it is resolved.</p>
        <div class="row g-3 mt-2">
          <div class="col-md-4"><div class="feature-card"><div class="feature-ico">1</div><div><strong>Register and log in</strong><small>Use your email address</small></div></div></div>
          <div class="col-md-4"><div class="feature-card"><div class="feature-ico">2</div><div><strong>Submit a complaint</strong><small>Choose a category and describe it</small></div></div></div>
          <div class="col-md-4"><div class="feature-card"><div class="feature-ico">3</div><div><strong>Track the status</strong><small>Pending, In Progress, Resolved</small></div></div></div>
        </div>
        <div class="mt-4">
          <?php if (isLoggedIn()): ?>
            <a class="btn btn-gold btn-lg px-4" href="<?= dashboardFor(currentRole()) ?>">Go to dashboard &rarr;</a>
          <?php else: ?>
            <a class="btn btn-gold btn-lg px-4" href="register.php">Create student account &rarr;</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad pt-0" id="categories">
  <div class="container">
    <div class="eyebrow">What you can report</div>
    <h2 class="display-6 two-tone mb-4">Choose the Right Category</h2>
    <div class="row g-3">
      <?php foreach ($categories as $c): ?>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="feature-ico"><?= e(strtoupper(substr($c['category_name'], 0, 1))) ?></div>
            <h3><?= e($c['category_name']) ?></h3>
            <p><?= e($catInfo[$c['category_name']] ?? 'Report a problem in this area.') ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
