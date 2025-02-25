<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Internship View";
require '../common/dashnav.php';
require '../common/sidebar.php';

$internshipId = $_GET['id'];
echo "<script>console.log('The id from get parameter is :', $internshipId)</script>";

if (empty($internshipId)){
    echo "<script>window.location.href='/internmarga/dashboard/company/vacancies'</script>";
}

//select all from vacancies and join company details
$sql = "Select *, u.status AS user_status, v.status as vacancy_status from vacancies v
         join company_details c on v.company_id = c.company_id 
         join categories cat on v.category_id = cat.category_id
         join users u on c.company_id=u.id 
         where v.id = $internshipId";
$result = mysqli_query($conn, $sql);
$data = [];
if (mysqli_num_rows($result) > 0){
    while ($row = mysqli_fetch_assoc($result)) {
        $data = $row;
        echo "<script>console.log('The data is :)</script>";
    }
}else{
    echo "<script>window.location.href='/internmarga/dashboard/company/vacancies'</script>";
}


?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid" style="margin-top: 3rem">
        <?php #echo '<h4 class="my-5 text-center">Welcome company to your intership applications page</h4>';
    
        ?>

        <div class="flex flex-col xl:flex-row pt-10 gap-6">
            <!-- Left Column -->
            <div class="xl:w-2/4 w-full">
                <div class="bg-white rounded-lg shadow-md border-black border">
                    <div class="px-4 sm:px-[1.875rem] pt-5 sm:pt-6 flex justify-between items-center">
                        <h4 class="text-xl font-semibold capitalize">Overview</h4>
                    </div>
                    <div class="px-4 sm:p-[1.875rem] sm:pt-4">
                        <ul>
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Internship Title:</label>
                                <p><?php echo $data['title'] ?></p>
                            </li>
                           
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Vacancy:</label>
                                <p><?php echo $data['numberof_vacancies']?></p>
                            </li>
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Internship Type:</label>
                                <p><?php echo $data['employment_type'] ?></p>
                            </li>
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Category:</label>
                                <p><?php echo $data['category_name'] ?></p>
                            </li>
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Posted Date:</label>
                                <p><?php echo date('Y-m-d', strtotime($data['posted_date'])) ?></p>
                            </li>
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Last Apply Date:</label>
                                <p><?php echo date('Y-m-d', strtotime($data['closing_date'])) ?></p>
                            </li>
                            <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                <label class="inline-block text-dark min-w-[140px] font-medium">Status:</label>
                                <p class="capitalize"><?php echo $data['vacancy_status'] ?></p>
                            </li>
                            
                        </ul>
                    </div>
                    <div class="px-4 sm:px-[1.875rem] pb-5 sm:pb-6">
                        <div class="flex space-x-3 text-center">
                            <?php if($data['user_status'] == 'active'): ?>
                            <a disabled href="/internmarga/dashboard/company/internship-application?id=<?php echo $internshipId?>" class="w-full py-2 px-4 bg-blue-800 text-white rounded-lg text-sm font-medium hover:bg-blue-900 transition duration-300 flex items-center justify-center">
                                View Applications
                            </a>
                            <a disabled href="/internmarga/dashboard/company/edit-vacancy?id=<?php echo $internshipId?>" class="w-full py-2 px-4 bg-green-700 text-white rounded-lg text-sm font-medium hover:bg-green-800 transition duration-300 flex items-center justify-center">
                                Edit Vacancy
                            </a>
                            <a disabled href="/internmarga/dashboard/company/delete-vacancy?id=<?php echo $internshipId?>" class="w-full py-2 px-4 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition duration-300 flex items-center justify-center">
                                Delete Vacancy
                            </a>
                           <?php endif;?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="xl:w-3/4 w-full border border-black rounded-lg">
                <div class="bg-white rounded-lg shadow-md">
                    <!-- Internship Header -->
                    <div class="px-4 sm:px-[1.875rem] py-5 sm:py-6 border-b border-gray-200">
                        <h4 class="text-xl font-semibold capitalize mb-2"><?php echo $data['title'] ?></h4>
                        <div class="space-x-4">
                            <span class="inline-block text-gray-600">
                                <a href="javascript:void(0);" class="text-gray-600 hover:underline">
                                <svg class="h-4 w-4 inline-block icon-office text-red-500 mr-2">
                                <use xlink:href="#icon-office"></use>
                                </svg><?php echo $data['name'] ?>
                                </a>
                            </span>
                            <span class="inline-block text-gray-600">
                                <a href="javascript:void(0);" class="text-gray-600 hover:underline">
                                <svg class="h-4 w-4 inline-block icon-office text-red-500 mr-2">
                                <use xlink:href="#icon-location"></use>
                                </svg><?php echo $data['location'] ?>
                                </a>
                            </span>
                            
                        </div>
                    </div>

                    <!-- Internship Description -->
                    <div class="px-4 sm:px-[1.875rem] py-6">
                        <h4 class="text-xl font-semibold capitalize mb-4">Description</h4>
                        <div>
                        <?php echo $data['vdescription'] ?>
                        </div>

                        <hr class="my-4 border-t border-gray-200">

                        <!-- Internship Details -->
                        <h4 class="text-xl font-semibold capitalize mb-4">Internship Details</h4>
                        <div class="grid xl:grid-cols-2 gap-4 mb-4">
                            <div>
                                <ul>
                                    <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                        <label class="inline-block text-dark min-w-[140px] font-medium">Role:</label>
                                        <p><?php echo $data['title'] ?></p>
                                    </li>
                                   
                                    <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                        <label class="inline-block text-dark min-w-[140px] font-medium">Min Salary:</label>
                                        <p>NPR <?php 
                                            $salary_range = $data['salary_range'];
                                            $parts = explode('-', $salary_range);
                                            $min_salary = $parts[0];
                                            echo $min_salary;
                                       ?></p>
                                    </li>
                                    <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                        <label class="inline-block text-dark min-w-[140px] font-medium">Max Salary:</label>
                                        <p>NPR <?php 
                                            $salary_range = $data['salary_range'];
                                            $parts = explode('-', $salary_range);
                                            $max_salary = $parts[1];
                                            echo $max_salary;
                                       ?></p>
                                    </li>
                                   
                                </ul>
                            </div>
                            <div>
                                <ul>
                                   
                                   
                                    <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                        <label class="inline-block text-dark min-w-[140px] font-medium">Location:</label>
                                        <p><?php echo $data['location'] ?></p>
                                    </li>
                                    <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                        <label class="inline-block text-dark min-w-[140px] font-medium">Eligibility:</label>
                                        <p><?php echo $data['requirements'] ?></p>
                                    </li>
                                    <li class="border-b border-dashed border-gray-200 py-3 flex items-center text-gray-600">
                                        <label class="inline-block text-dark min-w-[140px] font-medium">Company:</label>
                                        <p><?php echo $data['name'] ?></p>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="flex justify-between py-6 border-t border-gray-200 items-center">
                            <span class="text-gray-600">ID: #HJ-<?php echo $internshipId ?></span>
                            <span class="text-gray-600">Posted By <strong><?php echo $data['name'] ?></strong> / <?php echo date('Y-m-d', strtotime($data['posted_date'])) ?></span>
                        </div>
                    </div>

                   
                </div>
            </div>
        </div>
    </div>
</div>


<?php require '../common/footer.php'; ?>