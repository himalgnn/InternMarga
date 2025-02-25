<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Monitor Companies";
require '../common/dashnav.php';
require '../common/sidebar.php';
include "../../common/conn.php";

$companies = [];
$sql = "SELECT company_id, email, status, name, phone, address, website, logo, crn, description,users.created_at as user_created_at FROM users join company_details on users.id = company_details.company_id";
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
            <!-- <div class="flex items-center justify-start flex-column flex-wrap md:flex-row space-y-4 md:space-y-0 pb-6 bg-white light:bg-gray-900">
                
                <label for="table-search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 light:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="text" id="table-search-users" class="block p-[10px] ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 outline-hidden light:bg-gray-700 light:border-gray-600 light:placeholder-gray-400 light:text-white light:focus:ring-blue-500 light:focus:border-blue-500" placeholder="Search for companies">
                </div>
            </div> -->
            <table class="w-full text-sm text-center text-gray-500 light:text-gray-400">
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
                            Joined Date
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
                            <tr class="bg-white border-b light:bg-gray-800 border-gray-300 hover:bg-gray-50 light:hover:bg-gray-600">
                        <td class="w-4 p-4 text-center">
                            <?php echo $index + 1; ?>
                        </td>
                        <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white">
                            <img class="w-14 h-14 rounded-lg" src="<?php echo  $company['logo'] ? $company['logo']: '/internmarga/assets/img/companysvg.svg'?>" alt="Company Logo">
                            <div class="ps-3">
                                <div class="text-base font-semibold"><?php echo  $company['name']?></div>
                                <div class="font-normal text-gray-500"><?php echo  $company['email']?></div>
                            </div>  
                        </th>
                        <td class="px-6 py-4">
                        <a class="text-blue-700" href="<?php echo $company['website']?>" target="_blank"><?php echo $company['website']?></a>
                        </td>
                        <td class="px-6 py-4">
                        <?php echo date('F j, Y h:i A', strtotime($company['user_created_at'])) ?>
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
                                                
                        <button title="View Company" data-id="<?= $company['company_id'] ?>" class="view-details rounded-full mt-1 cursor-pointer bg-blue-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button">
                            <svg fill="#fff" enable-background="new 0 0 32 32" height="24px" width="20px" id="svg2" version="1.1" viewBox="0 0 32 32" width="32px" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:cc="http://creativecommons.org/ns#" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#" xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" xmlns:svg="http://www.w3.org/2000/svg"><g id="background"><rect fill="none" height="32" width="32"/></g><g id="view"><circle cx="16" cy="16" r="6"/><path d="M16,6C6,6,0,15.938,0,15.938S6,26,16,26s16-10,16-10S26,6,16,6z M16,24c-8.75,0-13.5-8-13.5-8S7.25,8,16,8s13.5,8,13.5,8   S24.75,24,16,24z"/></g></svg>
                        </button>
                        
                        <button title="Approve Company" data-id="<?= $company['company_id'] ?>" id="approve-btn-<?= $company['company_id'] ?>" <?= ($company['status'] === 'active' || $company['status']==='inactive') ? 'style="display:none;"' : '' ?> class="update-status rounded-full mt-1 cursor-pointer bg-green-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none " type="button" data-status="active">
                        
                        <svg height="24px" width="18px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	                    viewBox="0 0 344.963 344.963" xml:space="preserve">
                            <g>
                                <path style="fill:#fff;" d="M321.847,86.242l-40.026-23.11l-23.104-40.02h-46.213l-40.026-23.11l-40.026,23.11H86.239
                                    l-23.11,40.026L23.11,86.242v46.213L0,172.481l23.11,40.026v46.213l40.026,23.11l23.11,40.026h46.213l40.02,23.104l40.026-23.11
                                    h46.213l23.11-40.026l40.026-23.11v-46.213l23.11-40.026l-23.11-40.026V86.242H321.847z M156.911,243.075
                                    c-3.216,3.216-7.453,4.779-11.671,4.72c-4.219,0.06-8.455-1.504-11.671-4.72l-50.444-50.444c-6.319-6.319-6.319-16.57,0-22.889
                                    l13.354-13.354c6.319-6.319,16.57-6.319,22.889,0l25.872,25.872l80.344-80.35c6.319-6.319,16.57-6.319,22.889,0l13.354,13.354
                                    c6.319,6.319,6.319,16.57,0,22.889L156.911,243.075z"/>
                            </g>
                        </svg>
                        </button>


                        <button title="Reject Company" data-id="<?= $company['company_id'] ?>" id="reject-btn-<?= $company['company_id'] ?>" <?= ($company['status'] === 'suspended' || $company['status']==='inactive') ? 'style="display:none;"' : '' ?> class="update-status rounded-full mt-1 cursor-pointer bg-red-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none" type="button" data-status="suspended">
                            <svg fill="#fff" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" height="24px" width="18px" viewBox="0 0 50 50">
                                <path d="M25,2C12.317,2,2,12.318,2,25s10.317,23,23,23s23-10.318,23-23S37.683,2,25,2z M7,25c0-4.062,1.371-7.8,3.65-10.815 L35.815,39.35C32.8,41.629,29.062,43,25,43C15.075,43,7,34.925,7,25z M39.35,35.815L14.185,10.65C17.2,8.371,20.938,7,25,7 c9.925,0,18,8.075,18,18C43,29.062,41.629,32.8,39.35,35.815z"></path>
                            </svg>
                        </button>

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