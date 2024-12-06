<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Company Dashboard";
require '../common/dashnav.php';
require '../common/sidebar.php';

//include the database connection file
require '../../common/conn.php';
if ($conn->connect_error) {
    //console the error message
    echo "<script>console.log('Connection failed: $conn->connect_error')</script>";
}else{
    //console the success message
    echo "<script>console.log('Connection successful')</script>";
}

?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
            <?php # echo '<h4 class="my-5 text-center">Welcome company</h4>'; ?>
            
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-red-500">
                <svg viewBox="0 0 24 24" class="w-8 h-8 text-red-500 stroke-current" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <a class="ml-3" href="profile">
                    <div class="font-bold text-left text-black">Complete your profile </div>
                    <div class="w-full text-gray-900 mt-1">Please complete your profile to begin posting the internships.</div>
                </a>
            </div>
    </div>
</div>

<?php require '../common/footer.php' ?>