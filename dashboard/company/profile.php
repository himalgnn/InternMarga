<?php 
// display error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Company Profile";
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


// Prefill the existing profile details if any 
$id = $_SESSION['id'];
$sql = "SELECT email,status FROM users WHERE id='$id'";
$result = $conn->query($sql);
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $email = $row['email'];
    $status = $row['status'];
}
$sql = "SELECT * FROM company_details WHERE company_id='$id'";
$result = $conn->query($sql);   
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $companyname = $row['name'];
    $phone = $row['phone'];
    $address = $row['address'];
    $website = $row['website'];
    $crn = $row['crn'];
    $description = $row['description'];
    $logo = $row['logo'];
}


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // Validate company name
    if (empty($_POST['companyname'])) {
        $errors['companyname'] = "Company name is required.";
    } else {
        $companyname = trim($_POST['companyname']);
        if (!preg_match("/[a-zA-Z]/", $companyname) || is_numeric($companyname)) {
            $errors['companyname'] = "Company name must contain letters and cannot be entirely numeric.";
        }
    }

    // Validate phone number
    if (empty($_POST['phone'])) {
        $errors['phone'] = "Phone number is required.";
    } else {
        $phone = trim($_POST['phone']);
        if (!preg_match("/^\d{10}$/", $phone)) {
            $errors['phone'] = "Phone number must be a valid 10-digit number.";
        }
    }

    // Validate address
    if (empty($_POST['address'])) {
        $errors['address'] = "Address is required.";
    } else {
        $address = trim($_POST['address']);
    }

    // Validate website
    if (empty($_POST['website'])) {
        $errors['website'] = "Website is required.";
    } else {
        $website = trim($_POST['website']);
        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $errors['website'] = "Website must be a valid URL.";
        }
    }

    // Validate CRN
    if (empty($_POST['crn'])) {
        $errors['crn'] = "CRN is required.";
    } else {
        $crn = trim($_POST['crn']);
        if (!is_numeric($crn)) {
            $errors['crn'] = "CRN must be a numeric value.";
        }
    }

    // Validate description
    if (empty($_POST['description'])) {
        $errors['description'] = "Description is required.";
    } else if (strlen($_POST["description"]) < 10) {
        $errors['description'] = "Description must be at least 10 characters long.";
    } else {
        $description = trim($_POST['description']);
    }

    // Validate and process file upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['logo']['tmp_name'];
        $fileName = $_FILES['logo']['name'];
        $fileSize = $_FILES['logo']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['png', 'jpg', 'jpeg'];
        $maxFileSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors['logo'] = "Invalid file type. Only PNG, JPG, and JPEG are allowed.";
        }

        if ($fileSize > $maxFileSize) {
            $errors['logo'] = "File size should not exceed 5MB.";
        }
    } elseif ($_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors['logo'] = "Error uploading file.";
    } elseif (!empty($logo)){
        $fileUrl = $logo;
    }else{
        $errors['logo'] = "Please upload a logo.";
    }

    // If no errors, process the data
    if (empty($errors)) {
        // Handle file upload
        if (isset($fileTmpPath)) {
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/internmarga/assets/uploads/company/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = "company_logo_{$_SESSION['id']}.jpg";
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $fileUrl = '/internmarga/assets/uploads/company/' . $newFileName;
            } else {
                $errors['logo'] = "Failed to move uploaded file.";
            }
        }

        // Update database
        $sql1 = "UPDATE company_details SET 
            name='$companyname', 
            phone='$phone', 
            address='$address', 
            website='$website', 
            crn='$crn', 
            description='$description'";

        if (isset($fileUrl)) {
            $sql1 .= ", logo='$fileUrl'";
        }
        $sql1 .= " WHERE company_id='$id'";
        if($status!=="active"){
            $sql2 = "UPDATE users SET status='pending' WHERE id='$id'";
            if ($conn->query($sql2)) {
                // echo "<script>console.log('Company details updated successfully');</script>";
                $errors['success'] = true;
            } else {
                $errors['database'] = "Status Update error: " . $conn->error;
            }
        }
        if ($conn->query($sql1)) {
            // echo "<script>console.log('Company details updated successfully');</script>";
            $errors['success'] = true;
        } else {
            $errors['database'] = "Database error: " . $conn->error;
        }
    }
}

?>
<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">

        <!-- component -->
        <section class="max-w-4xl p-5 mx-auto">
            <?php if (isset($errors['success'])): ?>
                 <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-sm relative mb-6' role='alert'>
                     <strong class='font-bold'>Profile Updated Successfully!</strong>
                     <span class='block sm:inline'>You can post internships once verified by admin</span>
                     <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 py-3'>
                         <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                     </span>
                 </div>
            <?php endif; ?>
            <h1 class="text-xl font-bold capitalize">Complete your profile</h1>
            <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" name="profileForm" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-6 mt-4 sm:grid-cols-2">
                    <div>
                        <label class="text-black" for="username">Company Name</label>
                        <input name="companyname" id="companyname" type="text"
                            class="outline-hidden block w-full px-4 py-2 mt-2 text-g border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600"
                            value="<?php echo $companyname ? $companyname : '' ?>">
                        <?php if (isset($errors['companyname'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['companyname'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="text-black" for="emailAddress">Email Address</label>
                        <input name="email" id="emailAddress" type="email"
                            class="outline-hidden block w-full px-4 py-2 mt-2 text-gray-700 border disabled bg-gray-200 border-gray-300 rounded-md dark:border-gray-600"
                            disabled value="<?php echo $email ? $email : '' ?>">

                    </div>

                    <div>
                        <label class="text-black" for="phone">Phone Number</label>
                        <input name="phone" id="phone" type="tel"
                            class="outline-hidden block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600 "
                            value="<?php echo $phone ? $phone : '' ?>">
                        <?php if (isset($errors['phone'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['phone'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="text-black" for="address">Address</label>
                        <input name="address" id="address" type="text"
                            class="outline-hidden block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600"
                            value="<?php echo $address ? $address : '' ?>">
                        <?php if (isset($errors['address'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['address'] ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="text-black" for="website">Company Website</label>
                        <input name="website" id="website" type="text"
                            class="outline-hidden block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600"
                            value="<?php echo $website ? $website : '' ?>">
                        <?php if (isset($errors['website'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['website'] ?></p>
                        <?php endif; ?>
                    </div>


                    <div>
                        <label class="text-black" for="crn">CRN (Company Registration Number)</label>
                        <input name="crn" id="crn" type="number"
                            class="outline-hidden block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:border-gray-600"
                            value="<?php echo $crn ? $crn : '' ?>">
                        <?php if (isset($errors['crn'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['crn'] ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="text-black" for="passwordConfirmation">Company Description</label>
                        <textarea name="description" id="textarea" type="textarea"
                            class="outline-hidden h-[130px] block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600"
                            value="<?php echo $description ? $description : '' ?>"><?php echo $description ? $description : '' ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['description'] ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Logo</label>
                        <div id="drop-zone"
                            class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                            <div class="space-y-1 text-center">
                                <?php echo $logo ? "<img src='$logo' id='uploaded-image' class='mx-auto h-[80px] w-[80px] rounded-full' alt='Company Logo'>" :
                                    '
                <img id="uploaded-image" class="h-20 w-20 mx-auto rounded-full" src="/internmarga/assets/img/fileicon.svg">
            '; ?>


                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="file-upload"
                                        class="relative cursor-pointer rounded-md font-medium text-red-600 hover:text-red-500 focus-within:outline-hidden focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-red-500">
                                        <span>Upload a file</span>
                                        <input id="file-upload" name="logo" type="file" class="sr-only"
                                            enctype="multipart/form-data">
                                    </label>
                                    <p class="pl-1 text-black">or drag and drop</p>
                                </div>
                                <p id="file-name" class="text-xs text-black mt-2"></p>
                                <p class="text-xs text-black">PNG, JPG up to 5MB</p>
                                <p id="file-error" class="text-xs text-red-600 mt-2"></p>
                                <?php echo "<script src='../../assets/js/upload.js'></script>"; ?>
                            </div>
                        </div>
                        <?php if (isset($errors['logo'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?= $errors['logo'] ?></p>
                        <?php endif; ?>
                    </div>

                </div>
                <div class="flex justify-end mt-6">
                    <button
                        class="px-6 py-2 leading-5 text-white transition-colors duration-200 transform bg-red-600 rounded-md hover:bg-red-700 focus:outline-hidden focus:bg-gray-600">Send
                        for Verification</button>
                </div>
            </form>
        </section>

    </div>
</div>
<?php require '../common/footer.php'; ?>


