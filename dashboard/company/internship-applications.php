<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Internship Applications";
require '../common/dashnav.php';
require '../common/sidebar.php';
include "../../common/conn.php";


//check if the company status is suspended or not
$id = $_SESSION['id'];
$sql = "SELECT status FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
if ($row['status'] == 'suspended') {
    echo "<script>window.location.href='/internmarga/dashboard'</script>";
    exit();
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
    vacancies v ON a.internship_id = v.id where v.company_id = $id AND u.status NOT IN ('suspended','pending') AND a.astatus NOT IN ('Interview','Selected')
ORDER BY a.applied_date DESC";


$error = [];

$result = $conn->query($sql);
if ($result->num_rows < 1) {
    $error['errorMsg'] = 'No Pending Internship Applicants Found';
}
while ($row = $result->fetch_assoc()) {
    $interns[] = $row;
}


?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <?php #echo '<h4 class="my-5 text-center">Welcome admin to your interns management page</h4>'; ?>
        <!-- Filter Bar Component - User-Friendly Version -->
        <div class="w-full bg-white rounded-xl p-5 border border-gray-100 mb-4">
                    <div class="flex flex-col lg:flex-row items-center justify-between gap-5">
                        <!-- Sort Dropdown (Left) -->
                        <div class="w-full lg:w-1/4">
                            <label for="sort-select" class="block mb-2 text-sm font-medium text-gray-700">Sort by</label>
                            <div class="relative">
                                <select id="sort-select"
                                    class="appearance-none w-full cursor-pointer bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 block p-3 pr-10 transition-all duration-200 ease-in-out hover:border-blue-300">
                                    <option value="" selected>Newest first</option>
                                    <option value="oldest">Oldest first</option>
                                    <option value="name-asc">Name (A-Z)</option>
                                    <option value="name-desc">Name (Z-A)</option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Search Bar with Button (Middle) -->
                        <div class="w-full lg:w-2/4">
                            <label for="search-input" class="block mb-2 text-sm font-medium text-gray-700">Search By
                                Name</label>
                            <div class="flex">
                                <div class="relative flex-grow">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                        </svg>
                                    </div>
                                    <input id="internshipSearch-input" type="search"
                                        class="outline-none block w-full p-3 pl-12 text-sm text-gray-700 border border-gray-200 rounded-l-xl bg-gray-50 transition-all duration-200 ease-in-out hover:border-blue-300"
                                        placeholder="Type to search...">
                                </div>
                                <button id="internshipSearch" type="submit"
                                    class="inline-flex items-center py-3 px-5 text-sm font-medium text-white bg-blue-500 rounded-r-xl border border-blue-600 hover:bg-blue-600 focus:ring-4 focus:outline-none transition-all duration-200 ease-in-out shadow-sm">
                                    <svg class="w-5 h-5 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                    </svg>
                                    Search
                                </button>
                            </div>
                        </div>

                        <!-- Status Filter (Right) -->
                        <div class="w-full lg:w-1/4">
                            <label for="status-select" class="block mb-2 text-sm font-medium text-gray-700">Filter by
                                status</label>
                            <div class="relative">
                                <select id="status-select"
                                    class="appearance-none w-full cursor-pointer bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 block p-3 pr-10 transition-all duration-200 ease-in-out hover:border-blue-300">
                                    <option value="" selected>All statuses</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Not Selected">Not Selected</option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Filters Section with Search Query -->
                    <div class="flex flex-wrap gap-2 mt-5 pt-4 border-t border-gray-100">
                        <span class="text-sm font-medium text-gray-500">Active filters:</span>
                        <div id="active-filters" class="flex gap-3">
                            <!-- Sort Filter Tag -->
                            <div id="sortFilter"
                                class="hidden items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-gray-700">

                            </div>

                            <!-- Status Filter Tag -->
                            <div id="statusFilter"
                                class="hidden items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700">

                            </div>

                            <!-- Search Query Tag -->
                            <div id="searchFilter"
                                class="hidden items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">

                            </div>
                        </div>
                        <!-- Clear All Button -->
                        <button id="clearAllFilters" type="button"
                            class="hidden text-sm font-medium text-blue-500 hover:text-blue-700 hover:underline">
                            Clear all
                        </button>
                    </div>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const sortSelect = document.querySelector("#sort-select");
                        const statusSelect = document.querySelector("#status-select");
                        const internshipSearch = document.querySelector("#internshipSearch");
                        const clearAllFilters = document.querySelector("#clearAllFilters");
                        let sortType = '';
                        let statusType = '';
                        let internshipQuery = '';


                        // Define globally so it's accessible
                        function handleRemove(targetElement = null, all = false) {
                            // Select elements
                            const sortElement = document.querySelector("#sortFilter");
                            const statusElement = document.querySelector("#statusFilter");
                            const searchElement = document.querySelector("#searchFilter");
                            let internshipSearchInput = document.querySelector("#internshipSearch-input");

                            // Function to remove a specific filter element
                            function removeFilterElement(element, selectInput, resetValue) {
                                if (element) {
                                    element.classList.add("hidden");
                                    element.classList.remove("inline-flex");
                                    element.innerHTML = "";
                                    if (selectInput) selectInput.value = resetValue; // Reset dropdowns or inputs
                                }
                            }

                            if (all === true) {
                                // Remove all filters
                                removeFilterElement(sortElement, sortSelect, "");
                                removeFilterElement(statusElement, statusSelect, "");
                                removeFilterElement(searchElement, internshipSearchInput, "");

                                // Reset filter variables
                                sortType = "";
                                statusType = "";
                                internshipQuery = "";
                            } else {
                                // Remove only the clicked filter
                                if (targetElement === "sort") {
                                    removeFilterElement(sortElement, sortSelect, "");
                                    sortType = "";
                                } else if (targetElement === "status") {
                                    removeFilterElement(statusElement, statusSelect, "");
                                    statusType = "";
                                } else if (targetElement === "search") {
                                    removeFilterElement(searchElement, internshipSearchInput, "");
                                    internshipQuery = "";
                                }
                            }

                            // Call filters to update results
                            filters();
                        }


                        sortSelect.addEventListener("change", (e) => {
                            sortType = e.target.value;
                            
                            filters();

                            let sortElement = document.querySelector("#sortFilter");
                            sortElement.classList.remove("hidden");
                            sortElement.classList.add("inline-flex");
                            clearAllFilters.classList.remove("hidden");

                            // Set innerHTML without inline onclick
                            sortElement.innerHTML = `
                        ${(sortType=="")?"newest":sortType}
                        <button id="removeSortFilter" type="button" class="inline-flex items-center p-1 ml-2 text-sm text-gray-400 bg-transparent rounded-full hover:bg-gray-200 hover:text-gray-900" aria-label="Remove filter">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    `;

                            // Attach event listener dynamically
                            document.querySelector("#removeSortFilter").addEventListener("click", () => {
                                handleRemove('sort');
                            });
                        });



                        statusSelect.addEventListener("change", (e) => {
                            statusType = e.target.value;
                            filters();

                            let statusElement = document.querySelector("#statusFilter");
                            statusElement.classList.remove("hidden");
                            statusElement.classList.add("inline-flex");

                            clearAllFilters.classList.remove("hidden");

                            // Set innerHTML without inline onclick
                            statusElement.innerHTML = `
                        ${statusType}
                        <button id="removeStatusFilter" type="button" class="inline-flex items-center p-1 ml-2 text-sm text-blue-400 bg-transparent rounded-full hover:bg-blue-200 hover:text-blue-900" aria-label="Remove filter">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    `;

                            // Attach event listener dynamically
                            document.querySelector("#removeStatusFilter").addEventListener("click", () => {
                                handleRemove('status');
                            });
                        });

                        internshipSearch.addEventListener("click", (e) => {
                            internshipQuery = document.querySelector("#internshipSearch-input").value;
                            filters();


                            clearAllFilters.classList.remove("hidden");

                            let searchElement = document.querySelector("#searchFilter");
                            searchElement.classList.remove("hidden");
                            searchElement.classList.add("inline-flex");

                            searchElement.innerHTML = `
                    Search: "${internshipQuery}"
                    <button id="removeSearchFilter" type="button" class="inline-flex items-center p-1 ml-2 text-sm text-green-400 bg-transparent rounded-full hover:bg-green-200 hover:text-green-900" aria-label="Remove search query">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    `;

                            // Attach event listener dynamically
                            document.querySelector("#removeSearchFilter").addEventListener("click", () => {
                                handleRemove('search');
                            });
                        });

                        //Clear All Filters Event Handler
                        document.querySelector("#clearAllFilters").addEventListener("click", () => {
                            handleRemove(null, true);

                        })


                        function filters() {
                            let xhr = new XMLHttpRequest();
                            xhr.open("POST", "/internmarga/api/filters.php", true);
                            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                            xhr.onreadystatechange = function () {
                                if (xhr.status == 200 && xhr.readyState === 4) {
                                    document.querySelector("#displayResults").innerHTML = xhr.responseText;
                                }
                            }
                            xhr.send(`sortType=${sortType}&statusType=${statusType}&internshipQuery=${internshipQuery}` + '&companyId=<?php echo $id ?>');
                        }

                    });
                </script>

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
                <tbody id="displayResults">
                    <?php if (!isset($error['errorMsg'])): ?>
                        <?php foreach ($interns as $index => $intern): ?>
                            <tr class="bg-white border-b border-gray-300 hover:bg-gray-50 light:hover:bg-gray-600">
                                <td class="w-4 p-4 text-center">
                                    <?php echo $index + 1; ?>
                                </td>
                                <th scope="row"
                                    class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white">
                                    <img class="w-14 h-14 rounded-lg"
                                        src="<?php echo $intern['profileImage'] ? $intern['profileImage'] : '/internmarga/assets/img/internsvg.svg'; ?>"
                                        alt="intern Logo">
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
                                            <div
                                                class="h-2.5 w-2.5 rounded-full cursor-pointer <?= $intern['astatus'] === 'Pending' ? 'bg-yellow-500' : ($intern['astatus'] === 'Selected' ? 'bg-green-500' : ($intern['astatus'] === 'Not Selected' ? 'bg-red-500' : ($intern['astatus'] === 'Interview' ? 'bg-purple-700' : 'bg-gray-500'))) ?> me-2">
                                            </div>
                                            <!-- Yedi remarks ma new application cha vane astatus matra dekhaune, yedi interview cha vane astatus ani remarks(jasma interview date hunecha) both dekhaune  -->
                                            <span
                                                class="capitalize"><?= $intern['astatus'] !== 'Interview' ? $intern['astatus'] : $intern['astatus'] . ' (' . $intern['remarks'] . ') ' ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <!-- View Button -->
                                    <button title="View intern" idata-id="<?= $intern['user_id'] ?>"
                                        class="iview-details rounded-full mt-1 cursor-pointer bg-blue-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
                                        type="button">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64">
                                            <circle cx="32" cy="32" r="28" fill="#3b82f6" stroke="#2563eb" stroke-width="2" />
                                            <!-- Eye symbol -->
                                            <g fill="white">
                                                <circle cx="32" cy="32" r="8" />
                                                <path
                                                    d="M32,16c-12,0-20,16-20,16s8,16,20,16s20-16,20-16S44,16,32,16z M32,44c-10,0-16-12-16-12s6-12,16-12s16,12,16,12S42,44,32,44z" />
                                            </g>
                                        </svg>
                                    </button>

                                    <!-- Approve Button -->
                                    <button data-status="Interview" title="Approve Application"
                                        internship-id="<?= $intern['vacancy_id'] ?>" idata-id="<?= $intern['user_id'] ?>"
                                        data-id="<?= $intern['application_id'] ?>"
                                        id="approve-btn-<?= $intern['application_id'] ?>" <?= ($intern['astatus'] === 'Selected' || $intern['astatus'] === 'Interview') ? 'style="display:none;"' : '' ?>
                                        class="update-application-status rounded-full mt-1 cursor-pointer bg-green-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
                                        type="button">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64">
                                            <circle cx="32" cy="32" r="28" fill="#22c55e" stroke="#16a34a" stroke-width="2" />
                                            <path d="M16 34L28 46L48 26" stroke="white" stroke-width="4" stroke-linecap="round"
                                                stroke-linejoin="round" fill="none" />
                                        </svg>
                                    </button>



                                    <!-- Reject Button -->
                                    <button data-status="Not Selected" title="Reject Application"
                                        internship-id="<?= $intern['vacancy_id'] ?>" idata-id="<?= $intern['user_id'] ?>"
                                        data-id="<?= $intern['application_id'] ?>"
                                        id="reject-btn-<?= $intern['application_id'] ?>" <?= ($intern['astatus'] === 'Not Selected' || $intern['astatus'] === 'Interview') ? 'style="display:none;"' : '' ?>
                                        class="update-application-status rounded-full mt-1 cursor-pointer bg-red-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
                                        type="button">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 64 64">
                                            <circle cx="32" cy="32" r="28" fill="#dc2626" stroke="#b91c1c" stroke-width="2" />
                                            <!-- X symbol -->
                                            <path d="M20 20L44 44M44 20L20 44" stroke="white" stroke-width="4"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php elseif (isset($error['errorMsg'])): ?>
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