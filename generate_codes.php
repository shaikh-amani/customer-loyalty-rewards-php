<?php require_once 'functions.php'; require_admin(); $generated=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $count=max(1,min(500,(int)($_POST['count']??1))); $points=max(1,min(10000,(int)($_POST['points']??10))); $pdo=db();
 $ins=$pdo->prepare('INSERT INTO product_codes(code_hash,points) VALUES(?,?)');
 for($i=0;$i<$count;$i++) {
  do { $code=strtoupper(bin2hex(random_bytes(8))); $hash=hash('sha256',$code); $check=$pdo->prepare('SELECT id FROM product_codes WHERE code_hash=?'); $check->execute([$hash]); } while($check->fetch());
  $ins->execute([$hash,$points]); $generated[]=$code;
 }
}
page_start('Generate Product Codes'); ?>
<h2>Generate box codes</h2><p>Generate unique codes to print and place inside product boxes. Plain codes are displayed only on this page after creation.</p>
<form method="post" class="card p-3 mb-4"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">Number of codes (1–500)</label><input class="form-control mb-3" type="number" name="count" min="1" max="500" value="10" required><label class="form-label">Points per box</label><input class="form-control mb-3" type="number" name="points" min="1" max="10000" value="10" required><button class="btn btn-primary">Generate</button></form>
<?php if($generated): ?><div class="alert alert-warning">Save or print these codes now. They cannot be retrieved later.</div><textarea class="form-control" rows="12" readonly><?php foreach($generated as $c) echo $c."\n"; ?></textarea><?php endif; ?>
<?php page_end(); ?>
