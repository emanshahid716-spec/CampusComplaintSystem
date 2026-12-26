<?php /** Shared page footer. Closes the tags opened in header.php. */ ?>
<?php if (($layout ?? 'public') === 'public'): ?>
  </main>
  <footer class="site-footer" id="contact">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="footer-brand">
            <?= $logoHtml ?>
          </div>
          <div class="footer-name">COMSATS University Islamabad</div>
          <div class="footer-sub mb-3">Sahiwal Campus</div>
          <p>Report classroom, laboratory, furniture, electricity and internet problems and follow them until they are resolved.</p>
        </div>
        <div class="col-6 col-lg-2">
          <div class="footer-title">Quick Links</div>
          <ul class="list-unstyled mb-0">
            <li><a href="<?= baseUrl() ?>/index.php">Home</a></li>
            <li><a href="<?= baseUrl() ?>/login.php">Log in</a></li>
            <li><a href="<?= baseUrl() ?>/register.php">Register</a></li>
            <li><a href="<?= baseUrl() ?>/index.php#how">How it works</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-3">
          <div class="footer-title">Complaint Categories</div>
          <ul class="list-unstyled mb-0">
            <li>Classroom</li><li>Laboratory</li><li>Furniture</li><li>Electricity</li><li>Internet</li>
          </ul>
        </div>
        <div class="col-lg-3">
          <div class="footer-title">Contact Us</div>
          <ul class="list-unstyled mb-0">
            <li>COMSATS Road, off GT Road, Sahiwal, Pakistan</li>
            <li>Info@cuisahiwal.edu.pk</li>
            <li>+92-40-4305001</li>
            <li>+92-40-4305002</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">Complaint &amp; Maintenance Portal &middot; COMSATS University Islamabad, Sahiwal Campus</div>
    </div>
  </footer>
<?php else: ?>
      </main>
    </div>
  </div>
<?php endif; ?>
<script src="<?= baseUrl() ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= baseUrl() ?>/js/script.js"></script>
</body>
</html>
