<?php require_once 'functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) flash('Enter a name, valid email and password of at least 8 characters.');
 else {
  try { $s=db()->prepare("INSERT INTO users(name,email,password_hash) VALUES(?,?,?)"); $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); flash('Registration successful. Please sign in.'); redirect('login.php'); }
  catch(PDOException $e) { flash('That email may already be registered.'); }
 }
}
page_start('Register'); ?>
<div class="form-card"><h2>Create customer account</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">Full name</label><input class="form-control mb-3" name="name" required maxlength="120"><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password (8+ characters)</label><input class="form-control mb-3" type="password" name="password" minlength="8" required><button class="btn btn-primary w-100">Register</button></form></div>
<?php page_end(); ?>
