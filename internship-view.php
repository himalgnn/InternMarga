<?php

    require 'common/conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship View</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/output.css">
</head>
<body>
    <!-- Navbar -->
     <?php require 'common/navbar.php';

     $internshipId = $_GET['id'];
echo "<script>console.log('The id from get parameter is :', $internshipId)</script>";

if (empty($internshipId)){
    echo "<script>window.location.href='/internmarga/internships'</script>";
}

//select all from vacancies and join company details and users table to get the company details and user details of the company who posted the internship and check if the internship is still active
$sql = "Select * from vacancies v 
        join company_details c on v.company_id = c.company_id 
        join categories cat on v.category_id = cat.category_id
        JOIN users u ON c.company_id = u.id
        WHERE u.status NOT IN ('suspended', 'pending', 'inactive')
        AND v.id = $internshipId
        AND v.closing_date >= NOW()
        AND v.status NOT IN ('Inactive')";
$result = mysqli_query($conn, $sql);
$data = [];
if (mysqli_num_rows($result) > 0){
    while ($row = mysqli_fetch_array($result)) {
        $data = $row;
    }
}else{
    header("Location: /internmarga/internships");
}


$errors=[];
// Check if the apply button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_internship'])) {
    // $internshipId = $_POST['internship_id'];
    $internId = $_SESSION['id'];
    $sql = "SELECT users.status as user_status FROM users WHERE id = $internId";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_array($result)) {
            if($row['user_status'] == 'suspended'){
                $errors['failure'] = true;
                $errors['msg'] = "You are suspended due to misuse and cannot apply to internships. Please contact the administrator.";
            }elseif($row['user_status'] == 'pending'){
                $errors['failure'] = true;
                $errors['msg'] = 'Your profile is pending! You will be able to apply to internships once approved by the Admin';
            }elseif($row['user_status'] == 'inactive'){
                $errors['failure'] = true;
                $errors['msg'] = 'Your profile is inactive! You cannot apply to internships. Please complete your profile first.';

            }else{
                // Prepare SQL to check if application already exists
                $checkSql = "SELECT * FROM applications 
                            WHERE internship_id = ? AND user_id = ?";
                $checkStmt = $conn->prepare($checkSql);
                $checkStmt->bind_param("ii", $internshipId, $internId);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                
                if ($checkResult->num_rows == 0) {
                    // Prepare SQL to insert new application
                    $insertSql = "INSERT INTO applications 
                                (internship_id, user_id, applied_date, astatus, remarks) 
                                VALUES (?, ?, NOW(), 'Pending', 'New Application')";
                    $insertStmt = $conn->prepare($insertSql);
                    $insertStmt->bind_param("ii", $internshipId, $internId);
                    
                    if ($insertStmt->execute()) {
                        // Redirect with success message
                        $errors['success'] = true;
                        $errors['msg'] = "Successfully applied to the internship.";
                    } else {
                        // Redirect with error message
                        $errors['failure'] = true;
                        $errors['msg'] = "Failed to apply to the internship";
                    }
                } else {
                    $errors['failure'] = true;
                    $errors['msg'] = "You have already applied to this internship.";
                }
            }
        }
    }
}

?>

<div class="content-body" style="min-height: 75vh;">
    
    <div class="container-fluid container mx-auto">
    <?php if (isset($errors['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 mt-4" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline"><?php echo $errors['msg']; ?></span>
                <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 pt-[0.35rem] px-3'>
                    <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                </span>
            </div>
        <?php elseif (isset($errors['failure'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 mt-4" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline"><?php echo $errors['msg']; ?></span>
                <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 pt-[0.35rem] px-3'>
                    <svg class='fill-current h-5 w-6 text-red-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                </span>
            </div>
        <?php endif; ?>

<div class="container-fluid m-5">
<h2 class="text-left text-2xl my-5">Internship View Page</h2>
        <div class="flex flex-col xl:flex-row gap-6">
            <!-- Left Column -->
            <div class="xl:w-2/4 w-full">
                <div class="bg-white rounded-lg " style="border: 1px solid black">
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
                                <label class="inline-block text-dark min-w-[140px] font-medium">No. of Vacancy:</label>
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
                                <p class="capitalize"><?php echo $data['status'] ?></p>
                            </li>
                            
                        </ul>
                    </div>
                    <div class="px-4 sm:px-[1.875rem] pb-5 sm:pb-6">
                        <div class="flex gap-3">
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'intern'): ?>
                        <form method="POST" action="" class="w-full">
                            <input type="hidden" name="internship_id" value="<?php echo $data['id']; ?>">
                            <button type="submit" name="apply_internship" class="cursor-pointer w-full py-2 px-4 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition duration-300 flex items-center justify-center">
                                Apply Now
                            </button>
                        </form>

                        <?php elseif(isset($_SESSION['role']) && $_SESSION['role']==='admin' || $_SESSION['role']==='company'): ?>
                            <button type="submit" disabled name="apply_internship" class="w-full py-2 px-4 bg-red-600 text-white rounded-md cursor-not-allowed opacity-70">
                                Apply Now
                            </button>
                        <?php else: ?>
                            <button onclick="redirectToLogin(<?php echo $internshipId; ?>)" class="w-full py-2 px-4 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition duration-300 flex items-center justify-center">
                                Apply Now
                            </button>
                        <?php endif; ?>

                        <a href="tel:<?php echo '+977-'.$data['phone'] ?>" class="w-full py-2 px-4 text-red-600 border border-red-600 rounded-lg text-sm font-medium hover:bg-red-100 hover:text-red-800 transition duration-300 flex items-center justify-center">
                            Contact Now
                        </a>

                        <script>
                        function redirectToLogin(internshipId) {
                            // Store the internship ID in session or localStorage to redirect back after login
                            localStorage.setItem('intendedInternshipId', internshipId);
                            // Redirect to login page
                            window.location.href = '/internmarga/auth/login?internship-view-id=' + internshipId;
                        }
                        </script>
                             
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="xl:w-3/4 w-full rounded-lg" style="border: 1px solid black">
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
                                <a href="tel:<?php echo '+977-'.$data['phone'] ?>" class="text-gray-600 hover:underline">
                                <svg class="h-4 w-4 inline-block icon-office text-red-500 mr-2">
                                <use xlink:href="#icon-phone"></use>
                                </svg><?php echo '+977-'.$data['phone'] ?>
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

                    <!-- Action Buttons -->
                    <div class="px-4 sm:px-[1.875rem] py-5 sm:py-6 flex flex-wrap items-center space-x-3">
                        
                        <a href="javascript:void(0);" onclick="copyUrlAndChange(this)" class="py-2 px-5 bg-orange-500 text-white rounded-lg text-sm font-medium hover:bg-orange-600 transition duration-300 inline-flex items-center">
                            Share Internship
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

    <?php require 'common/footer.php' ?>
</body>
</html>