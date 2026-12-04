<?php require_once 'functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
 $s=db()->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?'); $s->execute([$email]); $u=$s->fetch();
 if ($u && password_verify($password,$u['password_hash'])) { session_regenerate_id(true); unset($u['password_hash']); $_SESSION['user']=$u; redirect('dashboard.php'); }
 flash('Incorrect email or password.');
}
page_start('Login'); ?>
<div class="form-card"><h2>Sign in</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required><button class="btn btn-primary w-100">Login</button></form></div>
<?php page_end(); ?>
