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

//Fetch the intern application details
$sql = "
    SELECT 
        COUNT(*) AS total_count,
        SUM(CASE WHEN a.astatus = 'Selected' AND v.status='Active' THEN 1 ELSE 0 END) AS selected_count,
        SUM(CASE WHEN a.astatus = 'Not Selected' AND v.status='Active' THEN 1 ELSE 0 END) AS rejected_count
    FROM applications a
    JOIN vacancies v
    ON a.internship_id = v.id
    WHERE a.user_id = $id
";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $total_count = $row['total_count'];
        $selected_count = $row['selected_count'];
        $rejected_count = $row['rejected_count'];
    }
}


// Original query to fetch vacancies
$internId = $_SESSION['id'];
$sql = "
    SELECT 
        v.id, 
        v.title, 
        v.location, 
        v.salary_range, 
        v.employment_type, 
        v.posted_date, 
        v.closing_date, 
        v.status, 
        c.name AS company_name,
        IF(a.user_id IS NULL, 'Not Applied', a.astatus) AS application_status
    FROM 
        vacancies v
    JOIN 
        company_details c ON v.company_id = c.company_id
    LEFT JOIN 
        applications a ON v.id = a.internship_id AND a.user_id = $internId
    ORDER BY 
        v.posted_date DESC
    ";

$result = $conn->query($sql);
$vacancies = [];
while ($row = $result->fetch_assoc()) {
    if ($row['status'] == 'Active') {
        $vacancies[] = $row;
    }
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
            empty($intern["address"]) || empty($intern["education"]) || ($intern["education"]=="[]") || empty($intern["skills"]) || empty($intern["resume"]) || $intern['user_status'] == 'inactive') {
            // Show the message to complete the profile
            echo '
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-xs border-red-500">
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
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-xs border-yellow-500">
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
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-xs border-red-500">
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
            <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-xs border-green-700">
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

        <section class="container p-6 mx-auto mt-10 space-y-3 light:bg-gray-800 light:text-white">

        <h4 class="text-xl font-bold text-gray-700 capitalize light:text-gray-300 md:text-3xl text-center">📊 Stats for <?php echo $_SESSION['role']?> 📊</h4>
        <p class="text-center light:text-gray-400">Your Application Statuses.</p>

        <div class="flex items-center justify-center">
            <div class="grid content-center gap-8 my-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">
                <!-- cards -->
                <div class="w-full min-w-[300px] max-w-xs text-center">

                    <a href="vacancies">
                        <div
                            class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-blue-700 border-4 border-gray-300 light:bg-gray-900 light:border-gray-600">
                            <div class="flex flex-col justify-center h-full">
                                <h2 class="text-6xl text-white"><?php echo $total_count ?></h2>
                                <span class="mt-2 text-white">Internships Applied Till</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full max-w-xs text-center">

                    <a href="vacancies">
                        <div
                            class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-green-700 border-4 border-gray-300 light:bg-gray-900 light:border-gray-600">
                            <div class="flex flex-col justify-center h-full">
                                <h2 class="text-6xl text-white"><?php echo $selected_count ?></h2>
                                <span class="mt-2 text-white">Selected Internships</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full max-w-xs text-center">

                    <a href="vacancies">
                        <div
                            class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-red-700 border-4 border-gray-300 light:bg-gray-900 light:border-gray-600">
                            <div class="flex flex-col justify-center h-full">
                                <h2 class="text-6xl text-white"><?php echo $rejected_count ?></h2>
                                <span class="mt-2 text-white">Internships Rejected</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- View All -->
            </div>
        </div>
        <div class="text-center">
            <a href="vacancies" class="text-center text-xl py-[0.65rem] px-5 rounded-lg bg-green-700 text-white font-medium duration-500 hover:bg-green-800 xl:text-[15px] cursor-pointer inline-block ltr:mr-4 rtl:ml-4">Apply in More Internships</a>

        </div>
        </section>

        <!-- List of Internships - Dashboard -->
        <div class="flex justify-between mb-6 flex-wrap">
        <h3 class="ltr:mr-auto rtl:ml-auto mb-2 text-lg">Latest Internships</h3>
        </div>
    
        <div class="row">
            <div class="w-full">
                <div class="overflow-x-auto">
                    <table class="w-full mb-6 bg-card text-sm text-gray rounded-lg ItemsCheckboxSec dataTable no-footer" id="example5">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="py-4 text-center">No</th>
                                <th class="py-4 text-center">Position</th>
                                <th class="py-4 text-center">Posted Date</th>
                                <th class="py-4 text-center">Close Date</th>
                                <th class="py-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        foreach ($vacancies as $index => $vacancy) { ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-[.85rem] px-[30px] whitespace-nowrap text-center border-t border-border">
                                    <?php echo $index + 1; ?>
                                </td>
                                <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">
                                    <?php echo $vacancy['title'] ?>
                                </td>
                                <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">
                                    <?php
                                    $date = date_create($vacancy['posted_date']);
                                    echo date_format($date, "Y/m/d"); 
                                    ?>
                                </td>
                                <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">
                                    <?php
                                    $date = date_create($vacancy['closing_date']);
                                    echo date_format($date, "Y/m/d"); 
                                    ?>
                                </td>
                                
                                <td class="py-[.85rem] px-[30px] whitespace-nowrap text-center border-t border-border sorting_1">
                                    <div class="action-buttons flex justify-center items-center">
                                        <a href="/internmarga/internship-view?id=<?php echo $vacancy['id']?>" class="mx-1 size-[40px] leading-[40px] rounded-full duration-500 text-center bg-green-100 hover:bg-success btn btn-success light ltr:mr-2 rtl:ml-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="svg-main-icon" width="24px" height="24px" viewBox="0 0 32 32" x="0px" y="0px"><g data-name="Layer 21"><path d="M29,14.47A15,15,0,0,0,3,14.47a3.07,3.07,0,0,0,0,3.06,15,15,0,0,0,26,0A3.07,3.07,0,0,0,29,14.47ZM16,21a5,5,0,1,1,5-5A5,5,0,0,1,16,21Z" fill="#000000" fill-rule="nonzero"></path><circle cx="16" cy="16" r="3" fill="#000000" fill-rule="nonzero"></circle></g></svg>
                                        </a>
                                        
                                        
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require '../common/footer.php' ?>