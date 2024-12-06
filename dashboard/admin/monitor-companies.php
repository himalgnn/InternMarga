<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Monitor Companies";
require '../common/dashnav.php';
require '../common/sidebar.php';
include "../../common/conn.php";

$companies = [];
$sql = "SELECT company_id, email, status, name, phone, address, website, logo, crn, description FROM users join company_details on users.id = company_details.company_id";
$result = $conn->query($sql);   
while ($row = $result->fetch_assoc()) {
    $companies[] = $row;
}
$str = json_encode($companies);
echo "<script>console.log($str)</script>";

?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <?php #echo '<h4 class="my-5 text-center">Welcome admin to your companies management page</h4>'; ?>


        <div class="relative overflow-x-auto sm:rounded-lg">
            <div class="flex items-center justify-start flex-column flex-wrap md:flex-row space-y-4 md:space-y-0 pb-6 bg-white light:bg-gray-900">
                
                <label for="table-search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 light:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="text" id="table-search-users" class="block p-[10px] ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 outline-none light:bg-gray-700 light:border-gray-600 light:placeholder-gray-400 light:text-white light:focus:ring-blue-500 light:focus:border-blue-500" placeholder="Search for companies">
                </div>
            </div>
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 light:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 light:bg-gray-700 light:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            SN
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Company Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Website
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
                
                    <?php foreach ($companies as $index => $company) : ?>
                            <tr class="bg-white border-b light:bg-gray-800 light:border-gray-700 hover:bg-gray-50 light:hover:bg-gray-600">
                        <td class="w-4 p-4 text-center">
                            <?php echo $index + 1; ?>
                        </td>
                        <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white">
                            <img class="w-10 h-10 rounded-full" src="<?php echo  $company['logo'] ? $company['logo']: '/internmarga/assets/img/companysvg.svg'?>" alt="Company Logo">
                            <div class="ps-3">
                                <div class="text-base font-semibold"><?php echo  $company['name']?></div>
                                <div class="font-normal text-gray-500"><?php echo  $company['email']?></div>
                            </div>  
                        </th>
                        <td class="px-6 py-4">
                        <?php echo $company['website']?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                            <div id="status-<?= $company['company_id'] ?>" class="flex items-center">
                                <div class="h-2.5 w-2.5 rounded-full <?= $company['status'] === 'pending' ? 'bg-yellow-500' : ($company['status'] === 'active' ? 'bg-green-500' : ($company['status'] === 'suspended' ? 'bg-red-500':'bg-gray-500')) ?> me-2"></div>
                                <span class="capitalize"><?= htmlspecialchars($company['status'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            </div>
                        </td>
                        <td class="px-6 py-4">
                        <a href="#" class="px-3 mr-2 py-2 leading-5 text-white transition-colors duration-200 transform bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none view-details" data-id="<?= $company['company_id'] ?>">
                            View
                        </a>


                        <span id="approve-btn-<?= $company['company_id'] ?>" <?= ($company['status'] === 'active' || $company['status']==='inactive') ? 'style="display:none;"' : '' ?>>
                            <a href="#"
                                class="px-3 mr-2 py-2 leading-5 text-white transition-colors duration-200 transform bg-green-600 rounded-md hover:bg-green-700 focus:outline-none update-status"
                                data-id="<?= $company['company_id'] ?>" data-status="active">
                                Approve
                            </a>
                        </span>
                        <span id="reject-btn-<?= $company['company_id'] ?>" <?= ($company['status'] === 'suspended' || $company['status']==='inactive') ? 'style="display:none;"' : '' ?>>
                            <a href="#"
                                class="px-3 mr-2 py-2 leading-5 text-white transition-colors duration-200 transform bg-red-600 rounded-md hover:bg-red-700 focus:outline-none update-status"
                                data-id="<?= $company['company_id'] ?>" data-status="suspended">
                                Reject
                            </a>
                        </span>
                        
                        

                    </td>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>

        <!-- <div id="company-modal" style="position:absolute; z-index:9999; top:0;left: 0; right: 0; margin-inline: auto; width: fit-content;" class="bg-white hidden overflow-y-auto sm:p-0 pt-4 pr-4 pb-20 pl-4 opacity-0">

        </div> -->
        
                        
        
        
        
</div>
    </div>
                   
    </div>
</div>

<?php require '../common/footer.php'; ?>