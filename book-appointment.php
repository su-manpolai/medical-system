<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/config/app.php'; require_login();
$doctor_id=(int)($_GET['doctor_id']??$_POST['doctor_id']??0);
$stmt=$pdo->prepare('SELECT * FROM doctors WHERE id=? AND is_active=1');$stmt->execute([$doctor_id]);$doctor=$stmt->fetch();
if(!$doctor){set_flash('Please choose a valid doctor.','warning');redirect('/doctors.php');}
$slots=['09:00 AM','10:00 AM','11:00 AM','12:00 PM','02:00 PM','03:00 PM','04:00 PM'];
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$date=$_POST['appointment_date']??'';$slot=$_POST['time_slot']??'';$reason=trim($_POST['reason']??'');
 if(!$date || $date<date('Y-m-d'))$errors[]='Choose today or a future date.';
 if(!in_array($slot,$slots,true))$errors[]='Choose a valid time slot.';
 if(!$errors){
  try{
   $pdo->beginTransaction();
   $check=$pdo->prepare("SELECT id FROM appointments WHERE doctor_id=? AND appointment_date=? AND time_slot=? AND status IN ('Pending','Confirmed') FOR UPDATE");
   $check->execute([$doctor_id,$date,$slot]);
   if($check->fetch()){$pdo->rollBack();$errors[]='This slot was just booked. Please select another time.';}
   else{
    $ins=$pdo->prepare("INSERT INTO appointments(patient_id,doctor_id,appointment_date,time_slot,reason) VALUES(?,?,?,?,?)");
    $ins->execute([$_SESSION['patient_id'],$doctor_id,$date,$slot,$reason?:null]);$pdo->commit();set_flash('Appointment request submitted successfully.');redirect('/my-appointments.php');
   }
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$errors[]='Could not book appointment. Please try again.';}
 }
}
$page_title='Book Appointment';include __DIR__.'/includes/header.php';
?>
<div class="container py-4"><div class="card form-card p-4 p-md-5"><div class="section-kicker">Appointment booking</div><h2 class="fw-bold">Book your visit</h2><div class="bg-light rounded-4 p-3 my-3"><strong><?= e($doctor['full_name']) ?></strong><div class="text-secondary"><?= e($doctor['specialty']) ?> · ₹<?= number_format((float)$doctor['consultation_fee'],0) ?> consultation</div></div>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="doctor_id" value="<?= (int)$doctor_id ?>">
<div class="mb-3"><label class="form-label">Appointment date</label><input type="date" class="form-control" name="appointment_date" min="<?= date('Y-m-d') ?>" required value="<?= e($_POST['appointment_date']??'') ?>"></div>
<div class="mb-3"><label class="form-label">Available time slot</label><select class="form-select" name="time_slot" required><option value="">Select a time</option><?php foreach($slots as $slot): ?><option <?= (($_POST['time_slot']??'')===$slot)?'selected':'' ?>><?= e($slot) ?></option><?php endforeach; ?></select><div class="form-text">The system checks whether this doctor already has a booking in the selected slot.</div></div>
<div class="mb-4"><label class="form-label">Reason for visit <span class="text-secondary">(optional)</span></label><textarea class="form-control" name="reason" rows="3" maxlength="255" placeholder="Briefly describe your concern"><?= e($_POST['reason']??'') ?></textarea></div>
<button class="btn btn-primary w-100 rounded-pill py-3">Confirm appointment request</button></form></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
