<?php
ob_start();
?>
 
<div class="d-flex flex-column justify-content-center align-items-center text-center" style="min-height: 80vh;">
    <!-- Clean Logo (without the grey background circle) -->
    <img src="images/SproutOut.png" alt="Company Logo" class="mb-4" style="width: 130px; height: 130px; object-fit: contain;">

    <!-- Title and Subtitle -->
    <h1 class="fw-bold mb-2 text-dark">SproutOut</h1>
    <p class="text-secondary fs-6 mb-0">Welcome to the ordering system of SproutOut</p>
</div>
<?php
$content = ob_get_clean();
require_once 'layout.php';
?>