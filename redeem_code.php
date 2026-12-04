<?php
require_once 'functions.php'; $u=require_login();
if ($_SERVER['REQUEST_METHOD']!=='POST') redirect('dashboard.php');
verify_csrf();
$code=strtoupper(preg_replace('/[^A-Z0-9]/','',trim($_POST['code']??'')));
if (strlen($code)<10 || strlen($code)>40) { flash('Invalid product code.'); redirect('dashboard.php'); }
$pdo=db();
try {
 $pdo->beginTransaction();
 $s=$pdo->prepare('SELECT id,points,status FROM product_codes WHERE code_hash=? FOR UPDATE');
 $s->execute([hash('sha256',$code)]); $row=$s->fetch();
 if (!$row) { $pdo->rollBack(); flash('Code not found. Check the code and try again.'); redirect('dashboard.php'); }
 if ($row['status']!=='unused') { $pdo->rollBack(); flash('This product code has already been used.'); redirect('dashboard.php'); }
 $up=$pdo->prepare("UPDATE product_codes SET status='redeemed', redeemed_by=?, redeemed_at=NOW() WHERE id=? AND status='unused'");
 $up->execute([$u['id'],$row['id']]);
 if ($up->rowCount()!==1) { $pdo->rollBack(); flash('This code has already been redeemed.'); redirect('dashboard.php'); }
 $ins=$pdo->prepare("INSERT INTO point_transactions(user_id,points,type,description) VALUES(?,?,'earn',?)");
 $ins->execute([$u['id'],$row['points'],'Product code redeemed']);
 $pdo->commit(); flash('Success! '.(int)$row['points'].' points added to your account.');
} catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); flash('Could not process the code. Please try again.'); }
redirect('dashboard.php');
