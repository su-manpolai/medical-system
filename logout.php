<?php
require_once __DIR__.'/config/app.php';
$_SESSION=[]; session_regenerate_id(true); set_flash('You have been logged out.','info'); redirect('/index.php');
