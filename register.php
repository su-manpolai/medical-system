<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
if (is_logged_in()) redirect('/dashboard.php');
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['full_name']??''); $mobile=trim($_POST['mobile']??'');
 $age=(int)($_POST['age']??0); $email=trim($_POST['email']??'');
 $password=$_POST['password']??'';
 if (strlen($name)<2) $errors[]='Please enter your full name.';
 if (!preg_match('/^[0-9]{10,15}$/',$mobile)) $errors[]='Enter a valid mobile number (10–15 digits).';
 if ($age<1 || $age>120) $errors[]='Enter a valid age.';
 if ($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email address.';
 if (strlen($password)<8) $errors[]='Password must contain at least 8 characters.';
 if (!$errors) {
  try {
   $stmt=$pdo->prepare('INSERT INTO patients(full_name,mobile,age,email,password_hash) VALUES(?,?,?,?,?)');
   $stmt->execute([$name,$mobile,$age,$email?:null,password_hash($password,PASSWORD_DEFAULT)]);
   session_regenerate_id(true); $_SESSION['patient_id']=(int)$pdo->lastInsertId(); $_SESSION['patient_name']=$name;
   redirect('/dashboard.php');
  } catch(PDOException $ex) { if ($ex->getCode()==='23000') $errors[]='This mobile number is already registered. Please log in.'; else $errors[]='Registration failed. Please try again.'; }
 }
}
$page_title='Patient Registration'; include __DIR__.'/includes/header.php';
?>
<div class="container"><div class="card form-card overflow-hidden"><div class="row g-0">
 <div class="col-md-5 d-none d-md-block"><div class="auth-side d-flex flex-column justify-content-between"><div><i class="bi bi-heart-pulse fs-1"></i><h2 class="mt-4">Welcome to better care.</h2><p class="text-white-50">Create your patient account to manage appointments and view hospital services.</p></div><div><i class="bi bi-shield-lock me-2"></i>Your account is protected.</div></div></div>
 <div class="col-md-7 p-4 p-lg-5"><div class="section-kicker">Patient portal</div><h2 class="fw-bold mb-1">Create account</h2><p class="text-secondary mb-4">Enter your details to get started.</p>
 <?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
 <form method="post" novalidate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="full_name" required maxlength="100" value="<?= e($_POST['full_name']??'') ?>" placeholder="Your full name"></div>
  <div class="row"><div class="col-sm-7 mb-3"><label class="form-label">Mobile number</label><input class="form-control" name="mobile" inputmode="numeric" pattern="[0-9]{10,15}" required value="<?= e($_POST['mobile']??'') ?>" placeholder="10 digit mobile"></div><div class="col-sm-5 mb-3"><label class="form-label">Age</label><input type="number" class="form-control" name="age" min="1" max="120" required value="<?= e($_POST['age']??'') ?>" placeholder="Age"></div></div>
  <div class="mb-3"><label class="form-label">Email <span class="text-secondary">(optional)</span></label><input type="email" class="form-control" name="email" value="<?= e($_POST['email']??'') ?>" placeholder="you@example.com"></div>
  <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="8" required placeholder="At least 8 characters"></div>
  <button class="btn btn-primary w-100 py-3 rounded-pill">Create my account</button>
 </form><p class="text-center text-secondary mt-4 mb-0">Already registered? <a href="<?= BASE_URL ?>/login.php">Login</a></p>
 </div></div></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
