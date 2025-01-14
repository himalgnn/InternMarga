<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Company Notifications";
require '../common/dashnav.php';
require '../common/sidebar.php';
?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid flex flex-col items-center justify-center">
        <?php #echo '<h4 class="my-5 text-center">Welcome company to your notifications page</h4>'; 
        include '../common/notifications.php';
        ?>
    </div>
</div>

<?php require '../common/footer.php'; ?>