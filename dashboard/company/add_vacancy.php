<?php
//dislay errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Add Vacancy";
require '../common/dashnav.php';
require '../common/sidebar.php';

//include the database connection file
require '../../common/conn.php';
if ($conn->connect_error) {
    //console the error message
    // echo "<script>console.log('Connection failed: $conn->connect_error')</script>";
}else{
    //console the success message
    // echo "<script>console.log('Connection successful')</script>";
}

//get all categories 
$categories = [];
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

//fetch company name
$companyId = $_SESSION['id'];
$companyName = null;
$sql = 'SELECT c.name, u.status AS user_status FROM company_details c join users u on c.company_id = u.id  WHERE c.company_id = '.$companyId;
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    if($row['user_status'] == 'suspended'){
        echo "<script>window.location.href='/internmarga/dashboard/company/'</script>";
        exit();
    }
    $companyName = $row['name'];
}


//Form processing starts

// Initialize error array
$errors = [];
// Validation functions

// Function to check if position already exists
function isPositionUnique($conn, $title, $companyId) {
    // Prepare a statement to check for existing position
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM vacancies 
                            WHERE title = ? AND company_id = ?");
    
    // Bind parameters
    $stmt->bind_param("si", $title, $companyId);
    
    // Execute the query
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Close the statement
    $stmt->close();
    
    // Return true if count is 0 (unique), false if count > 0 (not unique)
    return $row['count'] == 0;
}

// Enhanced Date Validation Function
function validateClosingDate($closingDate) {
    // Validate if closing date is provided
    if (empty($closingDate)) {
        return "Last Date to Apply is required";
    }

    // Convert closing date and today's date to timestamps
    $closingTimestamp = strtotime($closingDate);
    $todayTimestamp = strtotime(date('Y-m-d')); // Current date at midnight

    // Scenarios to check:
    // 1. Invalid date format
    if ($closingTimestamp === false) {
        return "Invalid date format";
    }

    // 2. Date is in the past
    if ($closingTimestamp < $todayTimestamp) {
        return "Last Date to Apply must be in the future";
    }

    // 3. Optional: Set a maximum future date (e.g., not more than 1 year from now)
    $maxFutureTimestamp = strtotime('+1 year');
    if ($closingTimestamp > $maxFutureTimestamp) {
        return "Last Date to Apply cannot be more than one year in the future";
    }

    // If all checks pass, return null (no error)
    return null;
}
function validateForm($conn, $data) {
    $errors = [];

    // Position Validation
    if (empty($data['title'])) {
        $errors['title'] = "Position is required";
    } elseif (strlen($data['title']) > 100) {
        $errors['title'] = "Position cannot exceed 100 characters";
    }elseif(is_numeric($data["title"])){
        $errors['title'] = "Position cannot be numeric.";
    } else {
        // Additional check for position uniqueness
        // Note: You'll need to pass the company ID appropriately
        $companyId = $_SESSION['id']; // This should come from your authentication system
        if (!isPositionUnique($conn, $data['title'], $companyId)) {
            $errors['title'] = "This position already exists for your company";
        }
    }

    // Description Validation
    if (empty($data['description'])) {
        $errors['description'] = "Description is required";
    } elseif (strlen($data['description']) < 20) {
        $errors['description'] = "Description must be at least 20 characters long";
    }

    // Location Validation
    if (empty($data['location'])) {
        $errors['location'] = "Location is required";
    }

    // Salary Range Validation
    if (empty($data['salary_from']) || empty($data['salary_to'])) {
        $errors['salary_range'] = "Salary range is required";
    } else {
        // Create salary range string
        $salary_range = $data['salary_from'] . '-' . $data['salary_to'];
    }

    //internship category
    if (empty($data['category_id']) || $data['category_id'] === 'Choose...') {
        $errors['category_id'] = 'Internship category is required';
    }

    // Employment Type Validation
    if (empty($data['employment_type']) || $data['employment_type'] === 'Choose...') {
        $errors['employment_type'] = "Employment type is required";
    }

    // Closing Date Validation
    $closingDateError = validateClosingDate($data['closing_date']);
    if ($closingDateError !== null) {
        $errors['closing_date'] = $closingDateError;
    }

    //number of vacancies validation
    if (empty($data['numberof_vacancies']) || $data['numberof_vacancies'] < 1) {
        $errors['numberof_vacancies'] = "Number of vacancies is required";
    }

    //Minimum salary validation
    if (empty($data["salary_from"]) || $data["salary_from"] < 1) {
        $errors["salary_from"] = "Minimum salary is required";
    }

    //Maximum salary validation
    if (empty($data["salary_to"]) || $data["salary_to"] < 1) {
        $errors["salary_to"] = "Maximum salary is required";
    }

    //if Minimum salary is greater than Maximum salary
    if ($data["salary_from"]>$data["salary_to"]) {
        $errors["salary_to"] = "Maximum salary must be greater than Minimum salary";

    }


    // Requirements Validation
    if (empty($data['education_level'])) {
        $errors['education_level'] = "Education level is required";
    }

    // Status Validation
    if (empty($data["status"])){
        $errors["status"] = "Status is required";
    }
    return $errors;
}

// Process Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate Form
    $errors = validateForm($conn, $_POST);

    // If no errors, proceed with database insertion
    if (empty($errors)) {
        // Prepare SQL statement to match the vacancies table structure
        $stmt = $conn->prepare("INSERT INTO vacancies (
            company_id, title, vdescription, location, 
            salary_range, employment_type, closing_date, requirements, status, category_id, numberof_vacancies
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Bind parameters
        $stmt->bind_param(
            "issssssssii", 
            $companyId, 
            $title, 
            $description, 
            $location, 
            $salaryRange, 
            $employmentType, 
            $closingDate, 
            $requirements,
            $status,
            $categoryId,
            $numberof_vacancies,
        );

        // Prepare values
        // Note: You'll need to determine how to get the company_id 
        // This might come from a session, parameter, or logged-in user
        //$companyId = 1; // Example: hardcoded for now
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        $location = sanitizeInput($_POST['location']);
        
        // Create salary range string
        $salaryRange = sanitizeInput($_POST['salary_from'] . '-' . $_POST['salary_to']);
        
        $employmentType = sanitizeInput($_POST['employment_type']);
        $closingDate = $_POST['closing_date'];
        
        // Use education level as requirements
        $requirements = sanitizeInput($_POST['education_level']);

        // Status
        $status = $_POST['status'];

        // Category ID
        $categoryId = sanitizeInput($_POST['category_id']);
        $numberof_vacancies = $_POST['numberof_vacancies'];

        // Execute statement
        if ($stmt->execute()) {
            echo "<script>console.log('Record inserted successfully')</script>";
            $errors['success'] = true;
            $_POST = array(); // clear the form values afer successful submission
        } else {
            $errors['database'] = "Error inserting record: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Sanitization function (from previous script)
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

?>

<div class="content-body" style="min-height: 75vh;">
<div class="container-fluid" style="margin-top: 4.5rem">
        <?php if (isset($errors['success'])): ?>
                 <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-sm relative mb-6' role='alert'>
                     <strong class='font-bold'>Success!</strong>
                     <span class='block sm:inline'>Vacancy added successfully!</span>
                     <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 py-3'>
                         <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                     </span>
                 </div>
            <?php endif; ?>

    <div id="addnewMsg" class="hidden"></div>
    <div class="grid grid-cols-1">
        <div class="w-full">
            <form class="bg-white rounded-lg" method="post" action="<?php $_SERVER['PHP_SELF']?>">
                <div class="p-4 sm:p-7.5 flex-1" >
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Company Name
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo $companyName; ?>"
                                disabled
                                type="text" 
                                placeholder="Name" 
                                class="cursor-not-allowed w-full px-4 py-2 border border-gray-300 bg-gray-100 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Position
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($_POST['title']) ? $_POST['title'] : ''; ?>"
                                name="title"
                                type="text" 
                                placeholder="Position" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['title'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['title']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Internship Category
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['category_id'] ?>"><?php echo $category['category_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($errors['category_id'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['category_id']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Internship Type
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select name="employment_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>

                                <option value="Part-Time">Part-Time</option>
                                <option value="Full-Time">Full-Time</option>
                                <option value="Remote">Remote</option>
                            </select>
                            <?php if(isset($errors['employment_type'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['employment_type']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Number of Vacancies
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input
                                value = "<?php echo isset($_POST['numberof_vacancies']) ? $_POST['numberof_vacancies'] : ''; ?>"
                                name = "numberof_vacancies" 
                                type="number" 
                                placeholder="Vacancies" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['numberof_vacancies'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['numberof_vacancies']; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Last Date to Apply
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    value = "<?php echo isset($_POST['closing_date']) ? $_POST['closing_date'] : ''; ?>"
                                    min="<?php echo date('Y-m-d'); ?>"
                                    name = "closing_date"
                                    type="date" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                                />
                                <?php if(isset($errors['closing_date'])): ?>
                                    <p class="text-red-500 text-sm mt-1"><?php echo $errors['closing_date']; ?></p>
                                <?php endif; ?>

                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Minimum Salary
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($_POST['salary_from']) ? $_POST['salary_from'] : ''; ?>"
                                name = "salary_from"
                                type="text" 
                                placeholder="NPR" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['salary_from'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['salary_from']; ?></p>
                            <?php endif; ?>

                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Maximum Salary
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($_POST['salary_to']) ? $_POST['salary_to'] : ''; ?>"
                                name = "salary_to"
                                type="text" 
                                placeholder="NPR" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['salary_to'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['salary_to']; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Location
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($_POST['location']) ? $_POST['location'] : ''; ?>"
                                name="location"
                                type="text" 
                                placeholder="Enter the desired location for the internship" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['location'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['location']; ?></p>
                            <?php endif; ?>

                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Education Level
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($_POST['education_level']) ? $_POST['education_level'] : ''; ?>"
                                name = "education_level"
                                type="text" 
                                placeholder="Required Education Level" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['education_level'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['education_level']; ?></p>
                            <?php endif; ?>

                        </div>
                    </div>

                    <div class="mb-4 w-full">
                        <label class="block text-gray-700 mb-2">
                            Description
                            <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                        </label>
                        <textarea 
                            
                            name = "description"
                            rows="5" 
                            placeholder="Enter Internship description" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300 resize-y"
                        ><?php echo isset($_POST['vdescription']) ? $_POST['vdescription'] : ''; ?></textarea>
                    </textarea>
                        <?php if(isset($errors['description'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['description']; ?></p>
                        <?php endif; ?>

                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-gray-700 mb-2">Status:</label>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    id="activeStatus" 
                                    class="form-radio text-blue-500"
                                    value = "Active"
                                >
                                <label for="activeStatus" class="ml-2 text-gray-700">Active</label>
                            </div>
                            <div class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    id="inactiveStatus" 
                                    class="form-radio text-blue-500"
                                    value = "Inactive"
                                >
                                <label for="inactiveStatus" class="ml-2 text-gray-700">Inactive</label>
                            </div>
                            <?php if(isset($errors['status'])): ?>
                                 <p class="text-red-500 text-sm mt-1"><?php echo $errors['status']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 px-4 py-6 flex justify-end space-x-4">
                    <button class="px-4 py-2 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition duration-300">
                        <a href="vacancies">Close</a>
                    </button>
                    <button type="submit" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-300">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


<?php require '../common/footer.php' ?>