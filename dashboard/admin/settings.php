<?php 
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Admin Settings";
require '../common/dashnav.php';
require '../common/sidebar.php';
?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
    </div>
</div>

<?php require '../common/footer.php' ?>