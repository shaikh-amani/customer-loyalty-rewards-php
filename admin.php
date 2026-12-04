<?php require_once 'functions.php'; require_admin(); $pdo=db();
$customers=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$codes=(int)$pdo->query("SELECT COUNT(*) FROM product_codes")->fetchColumn();
$used=(int)$pdo->query("SELECT COUNT(*) FROM product_codes WHERE status='redeemed'")->fetchColumn();
$pending=(int)$pdo->query("SELECT COUNT(*) FROM redemptions WHERE status='pending'")->fetchColumn();
$recent=$pdo->query("SELECT p.id,p.points,p.created_at,u.name,u.email FROM point_transactions p JOIN users u ON u.id=p.user_id ORDER BY p.id DESC LIMIT 10")->fetchAll();
$reds=$pdo->query("SELECT r.id,r.status,r.points_spent,r.created_at,u.name AS customer,w.name AS reward FROM redemptions r JOIN users u ON u.id=r.user_id JOIN rewards w ON w.id=r.reward_id ORDER BY r.id DESC LIMIT 20")->fetchAll();
page_start('Admin Dashboard'); ?>
<h2>Factory owner dashboard</h2><div class="row g-3 my-3"><?php foreach(['Customers'=>$customers,'Codes generated'=>$codes,'Codes redeemed'=>$used,'Pending rewards'=>$pending] as $k=>$v): ?><div class="col-6 col-lg-3"><div class="stat"><div><?=$v?></div><small><?=e($k)?></small></div></div><?php endforeach; ?></div>
<div class="d-flex gap-2 flex-wrap mb-4"><a class="btn btn-primary" href="generate_codes.php">Generate product codes</a><a class="btn btn-outline-primary" href="manage_rewards.php">Manage rewards</a></div>
<h4>Recent point activity</h4><div class="table-responsive"><table class="table"><tr><th>Customer</th><th>Email</th><th>Points</th><th>Date</th></tr><?php foreach($recent as $x): ?><tr><td><?=e($x['name'])?></td><td><?=e($x['email'])?></td><td><?=$x['points']?></td><td><?=e($x['created_at'])?></td></tr><?php endforeach; ?></table></div>
<h4 class="mt-4">Reward redemptions</h4><div class="table-responsive"><table class="table"><tr><th>Customer</th><th>Reward</th><th>Points</th><th>Status</th><th>Action</th></tr><?php foreach($reds as $x): ?><tr><td><?=e($x['customer'])?></td><td><?=e($x['reward'])?></td><td><?=$x['points_spent']?></td><td><?=e($x['status'])?></td><td><?php if($x['status']==='pending'): ?><form method="post" action="fulfill.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn btn-sm btn-success">Mark fulfilled</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
<?php page_end(); ?>
