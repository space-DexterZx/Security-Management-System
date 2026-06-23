<?php
// HR Manager - people & complaints focused
$user = current_user();
?>
<?php 
$pageTitle = 'HR Manager Dashboard | NextGen Shield Security Ops';
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>HR Manager Dashboard</h2>
    <p class="text-muted">Focus: Guard behaviour complaints, personnel incidents, handover issues, and staff-related matters across all contracts.</p>
    
    <?php include __DIR__ . '/management.php'; ?>
    
    <div class="alert alert-secondary mt-3">
        <strong>HR Note:</strong> All complaints with categories like "Guard Behaviour", "Theft", or "Other" involving people are highlighted here for follow-up with operations.
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
