<?php
$pageTitle = 'Chairman Dashboard | NextGen Shield Security Ops';
$user = current_user();
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';

// Main content from unified management dashboard
include __DIR__ . '/management.php';
?>
