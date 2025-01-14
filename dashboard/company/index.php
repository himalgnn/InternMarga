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
$id = $_SESSION['id'];
//Fetch the intern application details
$sql = "
    SELECT 
        SUM(CASE WHEN a.astatus = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN v.status = 'Active' THEN 1 ELSE 0 END) AS active_vacancies,
        SUM(CASE WHEN v.status = 'Inactive' THEN 1 ELSE 0 END) AS inactive_vacancies
        
    FROM vacancies v
    LEFT JOIN applications a ON v.id =  a.internship_id
    WHERE v.company_id = $id
";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $active_vacancies = $row['active_vacancies'];
        $inactive_vacancies = $row['inactive_vacancies'];
        $pending_count = $row['pending_count'];

    }
}


//Proceed to fetch the internship applications
$interns = [];
$sql = "SELECT 
    *, v.id as vacancy_id
FROM 
    applications a
JOIN 
    users u ON a.user_id = u.id
JOIN 
    intern_details id ON u.id = id.intern_id
JOIN 
    vacancies v ON a.internship_id = v.id where v.company_id = $id AND u.status NOT IN ('suspended','pending')
ORDER BY a.applied_date DESC";



$result = $conn->query($sql);   
while ($row = $result->fetch_assoc()) {
    $interns[] = $row;
}


?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
            <?php
            // Assume $conn is already initialized
            $id = $_SESSION['id'];
            $sql = "SELECT company_id, email, status, name, phone, address, website, logo, crn, description 
                    FROM users 
                    JOIN company_details ON users.id = company_details.company_id 
                    WHERE company_id = $id";
                    
            $result = $conn->query($sql);

            $company = $result->fetch_assoc();

            if (!$company || empty($company["logo"]) || empty($company["name"]) || empty($company["phone"]) || 
                empty($company["address"]) || empty($company["website"]) || empty($company["crn"]) || empty($company["description"])) {
                // Show the message to complete the profile
                echo '
                <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-red-500">
                    <svg viewBox="0 0 24 24" class="w-8 h-8 text-red-500 stroke-current" 
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="white"></path>
                    </svg>
                    <a class="ml-3" href="profile">
                        <div class="font-bold text-left text-black">Complete your profile </div>
                        <div class="w-full text-gray-900 mt-1">Please complete your profile to begin posting the internships.</div>
                    </a>
                </div>';
            } elseif($company['status']=='suspended'){
                echo '
                <div class="flex bg-white items-center px-6 py-4 text-sm border-t-2 rounded-b shadow-sm border-red-500">
                    <svg viewBox="0 0 24 24" class="w-8 h-8 text-red-500 stroke-current" 
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 8V12V8ZM12 16H12.01H12ZM21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="white"></path>
                    </svg>
                    <a class="ml-3" href="#">
                        <div class="font-bold text-left text-black">Suspended due to misuse! </div>
                        <div class="w-full text-gray-900 mt-1">You cannot post internships or approve internship applications. Please contact the administrator</div>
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
                        <div class="w-full text-gray-900 mt-1">You can now begin posting the internships.</div>
                    </a>
                </div>';
            }
            ?>

                
            <section class="container p-6 mx-auto mt-10 space-y-3 light:bg-gray-800 light:text-white">

            <h4 class="text-xl font-bold text-gray-700 capitalize light:text-gray-300 md:text-3xl text-center">📊 Stats for <?php echo $_SESSION['role']?> 📊</h4>
            <p class="text-center light:text-gray-400">Your Vacancy & Application Statuses.</p>

            <div class="flex items-center justify-center">
                <div class="grid content-center gap-8 my-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">
                    <!-- cards -->
                    <div class="w-full min-w-[300px] max-w-xs text-center">

                        <a href="vacancies">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-blue-700 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $active_vacancies ?></h2>
                                    <span class="mt-2 text-white">Active Vacancies</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="w-full max-w-xs text-center">

                        <a href="vacancies">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-green-700 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $inactive_vacancies ?></h2>
                                    <span class="mt-2 text-white">Inactive Vacancies </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="w-full max-w-xs text-center">

                        <a href="internship-applications">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-yellow-600 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $pending_count ?></h2>
                                    <span class="mt-2 text-white">Pending Internship Application(s)</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- View All -->
                </div>
            </div>
            <div class="text-center">
                <a href="vacancies" class="text-center text-xl py-[0.65rem] px-5 rounded-lg bg-red-700 text-white font-medium duration-500 hover:bg-red-800 xl:text-[15px] cursor-pointer inline-block ltr:mr-4 rtl:ml-4">Add More Internships</a>
            </div>
            </section>

            <?php 
            $sql = "SELECT status FROM users WHERE id = $id";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($result);
            if($row['status'] != 'suspended') : ?>
            <div class="relative overflow-x-auto sm:rounded-lg">
            <h3 class="ltr:mr-auto rtl:ml-auto mt-3 mb-8 text-lg">Internship Applications to Review</h3>
                        <!-- <div class="flex items-center justify-start flex-column flex-wrap md:flex-row space-y-4 md:space-y-0 pb-6 bg-white light:bg-gray-900">
                            
                            <label for="table-search" class="sr-only">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-500 light:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                    </svg>
                                </div>
                                <input type="text" id="table-search-users" class="block p-[10px] ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 outline-none light:bg-gray-700 light:border-gray-600 light:placeholder-gray-400 light:text-white light:focus:ring-blue-500 light:focus:border-blue-500" placeholder="Search for interns">
                            </div>
                        </div> -->
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 light:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 light:bg-gray-700 light:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            SN
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Intern Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Position Applied For
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Applied Date
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($interns as $index => $intern) : ?>
                    <tr class="bg-white border-b light:bg-gray-800 light:border-gray-700 hover:bg-gray-50 light:hover:bg-gray-600">
                        <td class="w-4 p-4 text-center">
                            <?php echo $index + 1; ?>
                        </td>
                        <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white">
                            <img class="w-14 h-14 rounded-lg" src="<?php echo $intern['profileImage'] ? $intern['profileImage'] : '/internmarga/assets/img/internsvg.svg'; ?>" alt="intern Logo">
                            <div class="ps-3">
                                <div class="text-base font-semibold"><?php echo $intern['iname']; ?></div>
                                <div class="font-normal text-gray-500"><?php echo $intern['email']; ?></div>
                            </div>  
                        </th>
                        <td class="px-6 py-4">
                            <?php echo $intern['title']; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php echo date('F j, Y h:i A', strtotime($intern['applied_date'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div id="status-<?= $intern['application_id'] ?>" class="flex items-center">
                                    <div class="h-2.5 w-2.5 rounded-full <?= $intern['astatus'] === 'Pending' ? 'bg-yellow-500' : ($intern['astatus'] === 'Selected' ? 'bg-green-500' : ($intern['astatus'] === 'Not Selected' ? 'bg-red-500' : 'bg-gray-500')) ?> me-2"></div>
                                    <span class="capitalize"><?= htmlspecialchars($intern['astatus'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <!-- View Button -->
                            <button title="View intern" idata-id="<?= $intern['user_id'] ?>" class="iview-details rounded-full bg-blue-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-sm hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64">
                                    <circle 
                                        cx="32" 
                                        cy="32" 
                                        r="28" 
                                        fill="#3b82f6" 
                                        stroke="#2563eb" 
                                        stroke-width="2"
                                    />
                                    <!-- Eye symbol -->
                                    <g fill="white">
                                        <circle cx="32" cy="32" r="8"/>
                                        <path d="M32,16c-12,0-20,16-20,16s8,16,20,16s20-16,20-16S44,16,32,16z M32,44c-10,0-16-12-16-12s6-12,16-12s16,12,16,12S42,44,32,44z"/>
                                    </g>
                                </svg>
                            </button>

                            <!-- Approve Button -->
                            <button data-status="Selected" title="Approve Application" internship-id="<?= $intern['vacancy_id'] ?>" idata-id="<?= $intern['user_id'] ?>" data-id="<?= $intern['application_id'] ?>" id="approve-btn-<?= $intern['application_id'] ?>" <?= ($intern['astatus'] === 'Selected') ? 'style="display:none;"' : '' ?> class="update-application-status rounded-full bg-green-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-sm hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64">
                                    <circle 
                                        cx="32" 
                                        cy="32" 
                                        r="28" 
                                        fill="#22c55e" 
                                        stroke="#16a34a" 
                                        stroke-width="2"
                                    />
                                    <path 
                                        d="M16 34L28 46L48 26" 
                                        stroke="white" 
                                        stroke-width="4" 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        fill="none"
                                    />
                                </svg>
                            </button>

                            <!-- Reject Button -->
                            <button data-status="Not Selected" title="Reject Application" internship-id="<?= $intern['vacancy_id'] ?>" idata-id="<?= $intern['user_id'] ?>" data-id="<?= $intern['application_id'] ?>" id="reject-btn-<?= $intern['application_id'] ?>" <?= ($intern['astatus'] === 'Not Selected') ? 'style="display:none;"' : '' ?> class="update-application-status rounded-full bg-red-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-sm hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64">
                                    <circle 
                                        cx="32" 
                                        cy="32" 
                                        r="28" 
                                        fill="#dc2626" 
                                        stroke="#b91c1c" 
                                        stroke-width="2"
                                    />
                                    <!-- X symbol -->
                                    <path 
                                        d="M20 20L44 44M44 20L20 44" 
                                        stroke="white" 
                                        stroke-width="4" 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
        <?php endif; ?>

    </div>
</div>

<?php require '../common/footer.php' ?>