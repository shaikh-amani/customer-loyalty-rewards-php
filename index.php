<?php require_once 'functions.php'; page_start('Customer Loyalty Rewards'); ?>
<section class="hero p-5 rounded-4">
<h1 class="display-5 fw-bold">Every box brings you closer to a reward.</h1>
<p class="lead">Buy eligible products, enter the unique code inside the box, earn points and redeem rewards.</p>
<?php if (current_user()): ?><a class="btn btn-light btn-lg" href="dashboard.php">Open Dashboard</a><?php else: ?><a class="btn btn-light btn-lg me-2" href="register.php">Join now</a><a class="btn btn-outline-light btn-lg" href="login.php">Sign in</a><?php endif; ?>
</section>
<div class="row g-3 mt-3"><div class="col-md-4"><div class="card p-3 h-100"><h4>1. Purchase</h4><p>Buy a participating boxed product.</p></div></div><div class="col-md-4"><div class="card p-3 h-100"><h4>2. Verify</h4><p>Enter the one-time code printed inside the box.</p></div></div><div class="col-md-4"><div class="card p-3 h-100"><h4>3. Get rewards</h4><p>Collect points and redeem available offers.</p></div></div></div>
<?php page_end(); ?>
