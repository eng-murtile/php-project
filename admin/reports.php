<?php
require_once '../includes/header.php';
$auth->requireRole('admin');

$pageTitle = "Reports";
ob_start();
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> Reports</h5>
    </div>
    <div class="card-body">
        <div class="text-center py-5">
            <i class="fas fa-chart-bar fa-4x text-muted mb-4"></i>
            <h4 class="text-muted">Reports Module</h4>
            <p class="text-muted">This feature will be available in the next update.</p>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Planned features:</strong> User activity reports, exam statistics, system usage analytics.
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>