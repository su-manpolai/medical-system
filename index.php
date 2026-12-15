<?php
require_once __DIR__ . '/config/app.php';
$page_title = 'mms';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
 <div class="container"><div class="row align-items-center g-5">
  <div class="col-lg-7">
   <span class="badge rounded-pill text-bg-light text-success mb-3 px-3 py-2">YOUR HEALTH, OUR PRIORITY</span>
   <h1>Healthcare made<br><span style="color:#64ccc5">simple and connected.</span></h1>
   <p class="mt-4">Find the right doctor, book appointments and check room and bed availability — all in one place.</p>
   <div class="d-flex flex-wrap gap-3 mt-4">
    <a class="btn btn-light btn-lg rounded-pill px-4" href="<?= BASE_URL ?>/register.php">Get started <i class="bi bi-arrow-right ms-1"></i></a>
    <a class="btn btn-outline-light btn-lg rounded-pill px-4" href="<?= BASE_URL ?>/doctors.php">Explore doctors</a>
   </div>
   <div class="d-flex gap-4 mt-5 small text-white-50"><span><i class="bi bi-shield-check me-1"></i> Secure login</span><span><i class="bi bi-calendar-check me-1"></i> Easy booking</span><span><i class="bi bi-hospital me-1"></i> Bed status</span></div>
  </div>
  <div class="col-lg-5"><div class="hero-art">
   <div class="d-flex justify-content-between align-items-center mb-4"><span class="fw-bold">Patient care overview</span><i class="bi bi-heart-pulse fs-3" style="color:#64ccc5"></i></div>
   <div class="bg-white text-dark rounded-4 p-3 mb-3"><div class="d-flex align-items-center gap-3"><div class="icon-tile"><i class="bi bi-calendar2-check"></i></div><div><div class="small-muted small">Appointments</div><strong>Book in a few clicks</strong></div><i class="bi bi-arrow-up-right ms-auto"></i></div></div>
   <div class="bg-white text-dark rounded-4 p-3 mb-3"><div class="d-flex align-items-center gap-3"><div class="icon-tile"><i class="bi bi-person-badge"></i></div><div><div class="small-muted small">Doctors</div><strong>Browse specialties</strong></div><i class="bi bi-arrow-up-right ms-auto"></i></div></div>
   <div class="bg-white text-dark rounded-4 p-3"><div class="d-flex align-items-center gap-3"><div class="icon-tile"><i class="bi bi-hospital"></i></div><div><div class="small-muted small">Rooms & beds</div><strong>Check current availability</strong></div><i class="bi bi-arrow-up-right ms-auto"></i></div></div>
  </div></div>
 </div></div>
</section>
<section class="container py-5">
 <div class="text-center mb-4"><div class="section-kicker">Everything in one place</div><h2 class="fw-bold mt-2">Your care journey, simplified</h2><p class="text-secondary">Helpful tools for patients and hospital teams.</p></div>
 <div class="row g-4">
 <?php $features=[['bi-person-plus','Patient account','Create your profile with your name, age and mobile number.'],['bi-people','Find doctors','Explore doctors, qualifications, specialties and fees.'],['bi-calendar2-week','Book appointments','Choose an available date and time slot.'],['bi-hospital','Room availability','View room types, beds and current occupancy.']]; foreach($features as $f): ?>
 <div class="col-md-6 col-lg-3"><div class="card feature-card p-4"><div class="icon-tile mb-3"><i class="bi <?= e($f[0]) ?>"></i></div><h5><?= e($f[1]) ?></h5><p class="text-secondary mb-0"><?= e($f[2]) ?></p></div></div>
 <?php endforeach; ?>
 </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
