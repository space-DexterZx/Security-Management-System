<?php
// Deputy Manager - strong operational focus
$user = current_user();
?>
<?php 
$pageTitle = 'Deputy Manager Dashboard | NextGen Shield Security Ops';
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Deputy Manager — Operations Dashboard</h2>
    <p class="lead">Real-time view of all sites. Focus on incidents, shift compliance and operational issues.</p>
    <?php 
    // Embed the core management content
    $GLOBALS['is_deputy'] = true;
    include __DIR__ . '/management.php'; 
    ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
