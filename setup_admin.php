<?php require_once 'functions.php';
if ((int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()>0) { exit('An admin already exists. Delete this setup file.'); }
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??''; if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($pass)>=10){$s=db()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);$msg='Admin created. Delete setup_admin.php now, then log in.';}else $msg='Enter valid details and a password of at least 10 characters.';}
page_start('Create First Admin'); ?>
<div class="form-card"><h2>One-time admin setup</h2><?php if($msg): ?><div class="alert alert-info"><?=e($msg)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input class="form-control mb-2" name="name" placeholder="Admin name" required><input class="form-control mb-2" type="email" name="email" placeholder="Admin email" required><input class="form-control mb-3" type="password" name="password" placeholder="Password (10+ characters)" minlength="10" required><button class="btn btn-primary">Create admin</button></form></div>
<?php page_end(); ?>
