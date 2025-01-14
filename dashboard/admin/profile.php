<?php 
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
header('Location: /internmarga/dashboard'); //temporary redirect to dashboard till we have a profile page
exit();
$pageTitle = "Admin Profile";
require '../common/dashnav.php';
require '../common/sidebar.php';
?>
<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <?php echo '<h4 class="my-5 text-center">Welcome admin to your profile page</h4>'; ?>

    </div>
</div>
<?php require '../common/footer.php'; ?>