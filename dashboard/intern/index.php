<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Intern Dashboard";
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
            <?php
        // Assume $conn is already initialized
        $id = $_SESSION['id'];
        $sql = "SELECT intern_id, email, status, iname, phone, address, profileImage, education, skills, resume, users.status as user_status 
                FROM users 
                JOIN intern_details ON users.id = intern_details.intern_id 
                WHERE intern_id = $id";
                
        $result = $conn->query($sql);

        $intern = $result->fetch_assoc();

        if (!$intern || empty($intern["profileImage"]) || empty($intern["iname"]) || empty($intern["phone"]) || 
            empty($intern["address"]) || empty($intern["education"]) || empty($intern["skills"]) || empty($intern["resume"]) || $intern['user_status'] == 'inactive') {
            // Show the message to complete the profile
            echo '
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-red-500">
                <svg viewBox="0 0 24 24" class="w-8 h-8 text-red-500 stroke-current" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="white"></path>
                </svg>
                <a class="ml-3" href="profile">
                    <div class="font-bold text-left text-black">Complete your profile </div>
                    <div class="w-full text-gray-900 mt-1">Please complete your profile to begin applying to the internships.</div>
                </a>
            </div>';
        } elseif($intern['user_status'] == 'pending') {
            // Show the message to complete the profile
            echo '
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-yellow-500">
                <svg viewBox="0 0 24 24" class="w-8 h-8 text-yellow-500 stroke-current" 
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="white"></path>
                </svg>
                <a class="ml-3" href="#">
                    <div class="font-bold text-left text-black">Your profile is pending! </div>
                    <div class="w-full text-gray-900 mt-1">You will be able to apply to internships once approved by the Admin</div>
                </a>
            </div>';

        }
        elseif($intern['user_status'] == 'suspended') {
            // Show the message to complete the profile
            echo '
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-red-500">
                <svg viewBox="0 0 24 24" class="w-8 h-8 text-red-500 stroke-current" 
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="white"></path>
                </svg>
                <a class="ml-3" href="#">
                    <div class="font-bold text-left text-black">Suspended due to misuse! </div>
                    <div class="w-full text-gray-900 mt-1">You cannot apply to internships. Please contact the administrator</div>
                </a>
            </div>';

        }else {
            // Show the welcome message
            echo '
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-green-700">
                <svg height="30px" width="24px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                    viewBox="0 0 344.963 344.963" xml:space="preserve">
                <g>
                    <path style="fill:#15803d;" d="M321.847,86.242l-40.026-23.11l-23.104-40.02h-46.213l-40.026-23.11l-40.026,23.11H86.239
                        l-23.11,40.026L23.11,86.242v46.213L0,172.481l23.11,40.026v46.213l40.026,23.11l23.11,40.026h46.213l40.02,23.104l40.026-23.11
                        h46.213l23.11-40.026l40.026-23.11v-46.213l23.11-40.026l-23.11-40.026V86.242H321.847z M156.911,243.075
                        c-3.216,3.216-7.453,4.779-11.671,4.72c-4.219,0.06-8.455-1.504-11.671-4.72l-50.444-50.444c-6.319-6.319-6.319-16.57,0-22.889
                        l13.354-13.354c6.319-6.319,16.57-6.319,22.889,0l25.872,25.872l80.344-80.35c6.319-6.319,16.57-6.319,22.889,0l13.354,13.354
                        c6.319,6.319,6.319,16.57,0,22.889L156.911,243.075z"/>
                </g>
                </svg>
                <a class="ml-3" href="vacancies">
                    <div class="font-bold text-left text-black">Your profile is complete and approved </div>
                    <div class="w-full text-gray-900 mt-1">You can now begin applying to the internships.</div>
                </a>
            </div>';
        }
        ?>

    </div>
</div>

<?php require '../common/footer.php' ?>