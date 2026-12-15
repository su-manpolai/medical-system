<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$mobile=trim($_POST['mobile']??'');$password=$_POST['password']??'';
$stmt=$pdo->prepare('SELECT id,full_name,password_hash FROM patients WHERE mobile=?');$stmt->execute([$mobile]);$admin=$stmt->fetch();
if($admin && $mobile==='9999999999' && password_verify($password,$admin['password_hash'])){session_regenerate_id(true);$_SESSION['patient_id']=(int)$admin['id'];$_SESSION['patient_name']=$admin['full_name'];$_SESSION['is_admin']=true;redirect('/admin/dashboard.php');}else $error='Invalid admin credentials.';}
$page_title='Admin Login';include __DIR__.'/../includes/header.php';
?>
<div class="container"><div class="card form-card p-4 p-md-5"><div class="text-center"><div class="icon-tile mx-auto mb-3"><i class="bi bi-speedometer2"></i></div><h2 class="fw-bold">Admin login</h2><p class="text-secondary">Hospital management access</p></div><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">Admin mobile</label><input class="form-control" name="mobile" required></div><div class="mb-4"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary w-100 rounded-pill py-3">Login as admin</button></form><p class="small text-secondary mt-3 mb-0">Demo credentials are listed in README.md.</p></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
