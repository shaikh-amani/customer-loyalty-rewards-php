<?php
require_once 'functions.php'; $u=require_login();
if ($_SERVER['REQUEST_METHOD']!=='POST') redirect('dashboard.php');
verify_csrf(); $id=(int)($_POST['reward_id']??0); $pdo=db();
try {
 $pdo->beginTransaction();
 $r=$pdo->prepare('SELECT id,name,points_cost FROM rewards WHERE id=? AND active=1 FOR UPDATE'); $r->execute([$id]); $reward=$r->fetch();
 if (!$reward) { $pdo->rollBack(); flash('Reward is not available.'); redirect('dashboard.php'); }
 $b=$pdo->prepare('SELECT COALESCE(SUM(points),0) FROM point_transactions WHERE user_id=?'); $b->execute([$u['id']]); $current=(int)$b->fetchColumn();
 if ($current<(int)$reward['points_cost']) { $pdo->rollBack(); flash('You do not have enough points.'); redirect('dashboard.php'); }
 $ins=$pdo->prepare("INSERT INTO redemptions(user_id,reward_id,points_spent) VALUES(?,?,?)"); $ins->execute([$u['id'],$id,$reward['points_cost']]);
 $ledger=$pdo->prepare("INSERT INTO point_transactions(user_id,points,type,description) VALUES(?,?,'spend',?)");
 $ledger->execute([$u['id'],-(int)$reward['points_cost'],'Reward redeemed: '.$reward['name']]);
 $pdo->commit(); flash('Reward request submitted. The factory will process it.');
} catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); flash('Could not redeem reward. Please try again.'); }
redirect('dashboard.php');
