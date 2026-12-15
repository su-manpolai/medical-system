<?php
require_once __DIR__.'/config/database.php';require_once __DIR__.'/config/app.php';
$sql="SELECT r.*, CASE WHEN EXISTS(SELECT 1 FROM admissions a WHERE a.room_id=r.id AND a.status='Admitted') THEN 0 ELSE 1 END AS is_available FROM rooms r WHERE r.is_active=1 ORDER BY r.room_number,r.bed_number";
$rooms=$pdo->query($sql)->fetchAll();$available=count(array_filter($rooms,fn($r)=>(int)$r['is_available']===1));
$page_title='Room & Bed Availability';$active_page='rooms';include __DIR__.'/includes/header.php';
?>
<div class="container py-4"><div class="page-heading"><div class="section-kicker">Hospital facilities</div><h1>Room & bed availability</h1><p class="text-secondary">Availability is calculated from current admission records in the database.</p></div>
<div class="row g-3 mb-4"><div class="col-sm-6"><div class="stat-card"><div class="text-secondary">Total active beds</div><div class="stat-number"><?= count($rooms) ?></div></div></div><div class="col-sm-6"><div class="stat-card"><div class="text-secondary">Currently available</div><div class="stat-number text-success"><?= $available ?></div></div></div></div>
<div class="card p-3 p-md-4"><div class="table-responsive"><table class="table"><thead><tr><th>Room</th><th>Bed</th><th>Room type</th><th>Daily charge</th><th>Availability</th></tr></thead><tbody><?php foreach($rooms as $r): ?><tr><td class="fw-bold"><?= e($r['room_number']) ?></td><td><?= e($r['bed_number']) ?></td><td><?= e($r['room_type']) ?></td><td>₹<?= number_format((float)$r['daily_charge'],0) ?></td><td><?php if($r['is_available']): ?><span class="availability available"><i class="bi bi-check-circle-fill me-1"></i>Available</span><?php else: ?><span class="availability occupied"><i class="bi bi-x-circle-fill me-1"></i>Occupied</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div><p class="small text-secondary mb-0">Note: This page shows bed status only. A patient cannot reserve or select a bed; admission decisions are handled by hospital staff.</p></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>

