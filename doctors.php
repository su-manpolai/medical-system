<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/config/app.php';
$q=trim($_GET['q']??'');
$sql="SELECT * FROM doctors WHERE is_active=1";$params=[];
if($q!==''){$sql.=" AND (full_name LIKE ? OR specialty LIKE ?)";$params=["%$q%","%$q%"];}
$sql.=" ORDER BY full_name";$stmt=$pdo->prepare($sql);$stmt->execute($params);$doctors=$stmt->fetchAll();
$page_title='Find Doctors';$active_page='doctors';include __DIR__.'/includes/header.php';
?>
<div class="container py-4"><div class="page-heading"><div class="section-kicker">Our medical team</div><h1>Find the right doctor</h1><p class="text-secondary">Explore specialties, experience and consultation fees.</p></div>
<form class="row g-2 mb-4"><div class="col-md-6"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search doctor or specialty"></div><div class="col-auto"><button class="btn btn-primary rounded-pill px-4">Search</button></div><div class="col-auto"><a href="<?= BASE_URL ?>/doctors.php" class="btn btn-soft rounded-pill px-4">Clear</a></div></form>
<div class="row g-4"><?php foreach($doctors as $d): ?><div class="col-md-6 col-lg-4"><div class="card doctor-card p-4"><div class="d-flex align-items-center gap-3 mb-3"><div class="icon-tile"><i class="bi bi-person-badge"></i></div><div><h5 class="fw-bold mb-0"><?= e($d['full_name']) ?></h5><span class="text-secondary small"><?= e($d['specialty']) ?></span></div></div><p class="small text-secondary mb-2"><?= e($d['qualification']) ?></p><div class="d-flex justify-content-between small mb-2"><span><i class="bi bi-award me-1"></i><?= (int)$d['experience_years'] ?> years experience</span><span><?= e($d['available_days']) ?></span></div><hr><div class="d-flex justify-content-between align-items-center"><div><small class="text-secondary">Consultation</small><div class="fw-bold fs-5">₹<?= number_format((float)$d['consultation_fee'],0) ?></div></div><a class="btn btn-primary rounded-pill" href="<?= BASE_URL ?>/book-appointment.php?doctor_id=<?= (int)$d['id'] ?>">Book now</a></div></div></div><?php endforeach; ?></div>
<?php if(!$doctors): ?><div class="empty-state mt-3">No doctors found for that search.</div><?php endif; ?>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
