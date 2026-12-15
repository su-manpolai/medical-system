<?php
$page_title = $page_title ?? 'MediCare Hospital';
$active_page = $active_page ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?> | MediCare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php"><i class="bi bi-heart-pulse-fill me-2"></i>MediCare</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link <?= $active_page==='dashboard'?'active':'' ?>" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link <?= $active_page==='doctors'?'active':'' ?>" href="<?= BASE_URL ?>/doctors.php">Doctors</a></li>
          <li class="nav-item"><a class="nav-link <?= $active_page==='appointments'?'active':'' ?>" href="<?= BASE_URL ?>/my-appointments.php">Appointments</a></li>
          <li class="nav-item"><a class="nav-link <?= $active_page==='rooms'?'active':'' ?>" href="<?= BASE_URL ?>/rooms.php">Room & Beds</a></li>
          <li class="nav-item"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
        <?php elseif (is_admin()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php">Admin</a></li>
          <li class="nav-item"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/doctors.php">Doctors</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/rooms.php">Room Availability</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= BASE_URL ?>/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main>
<?php if ($flash = get_flash()): ?>
  <div class="container pt-3"><div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert"><?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
<?php endif; ?>
