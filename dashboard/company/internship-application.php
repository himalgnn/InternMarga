<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Applications For an Specific Internship";
require '../common/dashnav.php';
require '../common/sidebar.php';
include "../../common/conn.php";


//check if the company status is suspended or not
$id = $_SESSION['id'];
$sql = "SELECT status FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
if($row['status'] == 'suspended'){
    echo "<script>window.location.href='/internmarga/dashboard'</script>";
    exit();
}

//Proceed to fetch the internship applications
$interns = [];
$internshipId = null;
if(isset($_GET['id']) && !empty($_GET['id']) && is_numeric($_GET['id'])){
    $internshipId = $_GET['id'];
}else{
   echo "<script>window.location.href='/internmarga/dashboard'</script>";
    exit();
}

$sql = "SELECT 
    *, v.id as vacancy_id
FROM 
    applications a
JOIN 
    users u ON a.user_id = u.id
JOIN 
    intern_details id ON u.id = id.intern_id
JOIN 
    vacancies v ON a.internship_id = v.id where v.company_id = $id AND u.status NOT IN ('suspended','pending') AND v.id = $internshipId AND a.astatus NOT IN ('Interview')
ORDER BY a.applied_date DESC ";

$error = [];

$sql1 = "SELECT title FROM vacancies WHERE id = $internshipId";
$result1 = $conn->query($sql1);
$error['tmp_title'] = $result1->fetch_assoc()['title'];


$result = $conn->query($sql);  
if($result->num_rows < 1){
   $error['errorMsg'] = 'No Pending Internship Applicants Found';
}
while ($row = $result->fetch_assoc()) {
    $interns[] = $row;
}


?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <?php #echo '<h4 class="my-5 text-center">Welcome admin to your interns management page</h4>'; ?>

        <h1 class="pb-10 text-xl">Internship Applications for the Position: <strong><a title="View Internship" class="text-blue-900 hover:underline" href="/internmarga/dashboard/company/internship-view?id=<?php echo $internshipId?>"><?php echo $error['tmp_title']?></a></strong> </h1>
        <div class="relative overflow-x-auto sm:rounded-lg">
            <!-- <div class="flex items-center justify-start flex-column flex-wrap md:flex-row space-y-4 md:space-y-0 pb-6 bg-white light:bg-gray-900">
                
                <label for="table-search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 light:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="text" id="table-search-users" class="block p-[10px] ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 outline-hidden light:bg-gray-700 light:border-gray-600 light:placeholder-gray-400 light:text-white light:focus:ring-blue-500 light:focus:border-blue-500" placeholder="Search for interns">
                </div>
            </div> -->
           <table class="w-full text-sm text-center text-gray-500 light:text-gray-400">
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
        <?php if(!isset($error['errorMsg'])):?>
        <?php foreach ($interns as $index => $intern) : ?>
        <tr class="bg-white border-b border-gray-300 hover:bg-gray-50 light:hover:bg-gray-600">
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
                        <div class="h-2.5 w-2.5 rounded-full cursor-pointer <?= $intern['astatus'] === 'Pending' ? 'bg-yellow-500' : ($intern['astatus'] === 'Selected' ? 'bg-green-500' : ($intern['astatus'] === 'Not Selected' ? 'bg-red-500':($intern['astatus']==='Interview'? 'bg-purple-700' : 'bg-gray-500'))) ?> me-2"></div>
                        <!-- Yedi remarks ma new application cha vane astatus matra dekhaune, yedi interview cha vane astatus ani remarks(jasma interview date hunecha) both dekhaune  -->
                        <span class="capitalize"><?= $intern['astatus']!=='Interview'? $intern['astatus'] : $intern['astatus'].' ('.$intern['remarks'].') ' ?></span>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4">
                <!-- View Button -->
                <button title="View intern" idata-id="<?= $intern['user_id'] ?>" class="iview-details rounded-full mt-1 cursor-pointer bg-blue-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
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
                <button data-status="Interview" title="Approve Application" internship-id="<?= $intern['vacancy_id'] ?>" idata-id="<?= $intern['user_id'] ?>" data-id="<?= $intern['application_id'] ?>" id="approve-btn-<?= $intern['application_id'] ?>" <?= ($intern['astatus'] === 'Selected' || $intern['astatus']==='Interview') ? 'style="display:none;"' : '' ?> class="update-application-status rounded-full mt-1 cursor-pointer bg-green-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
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
                <button data-status="Not Selected" title="Reject Application" internship-id="<?= $intern['vacancy_id'] ?>" idata-id="<?= $intern['user_id'] ?>" data-id="<?= $intern['application_id'] ?>" id="reject-btn-<?= $intern['application_id'] ?>" <?= ($intern['astatus'] === 'Not Selected' || $intern['astatus']==='Interview') ? 'style="display:none;"' : '' ?> class="update-application-status rounded-full mt-1 cursor-pointer bg-red-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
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
        <?php elseif(isset($error['errorMsg'])): ?>
            <tr></tr>
            <td colspan="6" class="text-center py-4">
                <?php echo $error['errorMsg']; ?>
            </td>
        <?php endif; ?>
        
    </tbody>
</table>

        </div>

</div>
    </div>
                   
    </div>
</div>

<?php require '../common/footer.php'; ?>