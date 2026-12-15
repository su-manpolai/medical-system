<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/config/app.php';
if(is_logged_in()) redirect('/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $mobile=trim($_POST['mobile']??''); $password=$_POST['password']??'';
 $stmt=$pdo->prepare('SELECT id,full_name,password_hash FROM patients WHERE mobile=? LIMIT 1'); $stmt->execute([$mobile]); $patient=$stmt->fetch();
 if($patient && password_verify($password,$patient['password_hash'])){
  session_regenerate_id(true); $_SESSION['patient_id']=(int)$patient['id']; $_SESSION['patient_name']=$patient['full_name']; redirect('/dashboard.php');
 } else $error='Incorrect mobile number or password.';
}
$page_title='Patient Login'; include __DIR__.'/includes/header.php';
?>
<div class="container"><div class="card form-card p-4 p-md-5"><div class="text-center mb-4"><div class="icon-tile mx-auto mb-3"><i class="bi bi-person-lock"></i></div><div class="section-kicker">Patient portal</div><h2 class="fw-bold">Welcome back</h2><p class="text-secondary">Login to manage your healthcare.</p></div>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
 <div class="mb-3"><label class="form-label">Mobile number</label><input class="form-control" name="mobile" required inputmode="numeric" value="<?= e($_POST['mobile']??'') ?>" placeholder="Registered mobile number"></div>
 <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required placeholder="Your password"></div>
 <button class="btn btn-primary w-100 rounded-pill py-3">Login</button>
</form><p class="text-center text-secondary mt-4 mb-0">New patient? <a href="<?= BASE_URL ?>/register.php">Create account</a></p></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
