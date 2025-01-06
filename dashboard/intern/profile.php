<?php 
// display error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Intern Profile";
require '../common/dashnav.php';
require '../common/sidebar.php';

//include the database connection file
require '../../common/conn.php';

// Function to sanitize and validate input
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

// Function to handle file uploads
function uploadFile($file, $allowedExtensions, $uploadDir, $prefix) {
    $errors = [];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'File upload error'];
    }

    $fileTmpPath = $file['tmp_name'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $maxFileSize = 5 * 1024 * 1024; // 5MB

    // Validate file extension
    if (!in_array($fileExtension, $allowedExtensions)) {
        return ['error' => "Invalid file type. Allowed types: " . implode(', ', $allowedExtensions)];
    }

    // Validate file size
    if ($fileSize > $maxFileSize) {
        return ['error' => "File size should not exceed 5MB."];
    }

    // Create upload directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate unique filename
    $newFileName = $prefix . '_' . uniqid() . '.' . $fileExtension;
    $destPath = $uploadDir . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($fileTmpPath, $destPath)) {
        return [
            'success' => true, 
            'path' => str_replace($_SERVER['DOCUMENT_ROOT'], '', $destPath)
        ];
    } else {
        return ['error' => "Failed to move uploaded file."];
    }
}

// Prefill the existing profile details 
$id = $_SESSION['id'];
$profileData = [
    'email' => '',
    'status' => '',
    'Internname' => '',
    'phone' => '',
    'address' => '',
    'education' => '',
    'skills' => '',
    'photo' => '',
    'resume' => ''
];

// Fetch user details
$stmt = $conn->prepare("SELECT email, status FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profileData['email'] = $row['email'];
    $profileData['status'] = $row['status'];
}
$stmt->close();

// Fetch intern details
$stmt = $conn->prepare("SELECT * FROM Intern_details WHERE Intern_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profileData['Internname'] = $row['iname'];
    $profileData['phone'] = $row['phone'];
    $profileData['address'] = $row['address'];
    $profileData['education'] = $row['education'];
    $profileData['skills'] = $row['skills'];
    $profileData['photo'] = $row['profileImage'];
    $profileData['resume'] = $row['resume'];
}
$stmt->close();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // Validate Intern name
    $Internname = sanitizeInput($_POST['Internname'] ?? '');
    if (empty($Internname)) {
        $errors['Internname'] = "Intern name is required.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $Internname)) {
        $errors['Internname'] = "Intern name must contain only letters and spaces.";
    }

    // Validate phone number
    $phone = sanitizeInput($_POST['phone'] ?? '');
    if (empty($phone)) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!preg_match("/^\d{10}$/", $phone)) {
        $errors['phone'] = "Phone number must be a valid 10-digit number.";
    }

    // Validate address
    $address = sanitizeInput($_POST['address'] ?? '');
    if (empty($address)) {
        $errors['address'] = "Address is required.";
    } elseif (strlen($address) < 10) {
        $errors['address'] = "Address must be at least 10 characters long.";
    }

    // Validate education
    $education = sanitizeInput($_POST['education'] ?? '');
    if (empty($education)) {
        $errors['education'] = "Education is required.";
    } elseif (strlen($education) < 10) {
        $errors['education'] = "Education details must be at least 10 characters long.";
    }

    // Validate skills
    $skills = sanitizeInput($_POST['skills'] ?? '');
    if (empty($skills)) {
        $errors['skills'] = "Skills are required.";
    } elseif (strlen($skills) < 10) {
        $errors['skills'] = "Skill details must be at least 10 characters long.";
    }

    // Upload photo
    $photoUpload = null;
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/internmarga/assets/uploads/Intern/';
        $photoUpload = uploadFile(
            $_FILES['photo'], 
            ['png', 'jpg', 'jpeg'], 
            $uploadDir, 
            "Intern_photo_{$id}"
        );
        if (isset($photoUpload['error'])) {
            $errors['photo'] = $photoUpload['error'];
        }
    } elseif (empty($profileData['photo'])) {
        $errors['photo'] = "Please upload a photo.";
    }

    // Upload resume
    $resumeUpload = null;
    if (!empty($_FILES['resume']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/internmarga/assets/uploads/Intern/';
        $resumeUpload = uploadFile(
            $_FILES['resume'], 
            ['png', 'jpg', 'jpeg', 'pdf'], 
            $uploadDir, 
            "Intern_resume_{$id}"
        );
        if (isset($resumeUpload['error'])) {
            $errors['resume'] = $resumeUpload['error'];
        }
    } elseif (empty($profileData['resume'])) {
        $errors['resume'] = "Please upload a resume.";
    }

    // If no errors, process the data
    if (empty($errors)) {
        // Prepare update statement
        $sql = "UPDATE Intern_details SET 
            iname = ?, 
            phone = ?,
            address = ?,
            education = ?,
            skills = ?";
        
        // Add photo if uploaded
        $photoPath = $profileData['photo'];
        if ($photoUpload && isset($photoUpload['path'])) {
            $sql .= ", profileImage = ?";
            $photoPath = $photoUpload['path'];
        }

        // Add resume if uploaded
        $resumePath = $profileData['resume'];
        if ($resumeUpload && isset($resumeUpload['path'])) {
            $sql .= ", resume = ?";
            $resumePath = $resumeUpload['path'];
        }

        $sql .= " WHERE Intern_id = ?";

        // Prepare and execute the statement
        $stmt = $conn->prepare($sql);
        
        // Dynamically bind parameters based on uploaded files
        $paramTypes = 'sssss';
        $params = [
            $Internname, 
            $phone, 
            $address, 
            $education, 
            $skills
        ];

        if ($photoUpload && isset($photoUpload['path'])) {
            $paramTypes .= 's';
            $params[] = $photoPath;
        }

        if ($resumeUpload && isset($resumeUpload['path'])) {
            $paramTypes .= 's';
            $params[] = $resumePath;
        }

        $paramTypes .= 'i';
        $params[] = $id;

        // Use call_user_func_array to dynamically bind parameters
        $stmt->bind_param($paramTypes, ...$params);

        // Update user status if not already active
        if ($profileData['status'] !== 'active') {
            $statusStmt = $conn->prepare("UPDATE users SET status = 'pending' WHERE id = ?");
            $statusStmt->bind_param("i", $id);
            $statusStmt->execute();
            $statusStmt->close();
        }

        // Execute the main update
        if ($stmt->execute()) {
            $successMessage = "Profile Updated Successfully! You can apply for internships once verified by admin.";
        } else {
            $errors['database'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <section class="max-w-4xl p-5 mx-auto">
            <?php if (isset($successMessage)): ?>
                <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6' role='alert'>
                    <strong class='font-bold'>Success!</strong>
                    <span class='block sm:inline'><?= htmlspecialchars($successMessage) ?></span>
                    <span onclick='this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 py-3 cursor-pointer'>
                        <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'>
                            <title>Close</title>
                            <path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/>
                        </svg>
                    </span>
                </div>
            <?php endif; ?>

            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" name="profileForm" enctype="multipart/form-data" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Intern Name -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="Internname">
                            Intern Name
                        </label>
                        <input name="Internname" id="Internname" type="text"
                            class="shadow appearance-none border <?= isset($errors['Internname']) ? 'border-red-500' : 'border-gray-300' ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            value="<?= htmlspecialchars($profileData['Internname'] ?? '') ?>"
                            placeholder="Enter your full name">
                        <?php if (isset($errors['Internname'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['Internname']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="emailAddress">
                            Email Address
                        </label>
                        <input name="email" id="emailAddress" type="email"
                            class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 bg-gray-200 leading-tight cursor-not-allowed"
                            value="<?= htmlspecialchars($profileData['email'] ?? '') ?>"
                            disabled>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">
                            Phone Number
                        </label>
                        <input name="phone" id="phone" type="tel"
                            class="shadow appearance-none border <?= isset($errors['phone']) ? 'border-red-500' : 'border-gray-300' ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            value="<?= htmlspecialchars($profileData['phone'] ?? '') ?>"
                            placeholder="10 digit phone number">
                        <?php if (isset($errors['phone'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['phone']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="address">
                            Address
                        </label>
                        <input name="address" id="address" type="text"
                            class="shadow appearance-none border <?= isset($errors['address']) ? 'border-red-500' : 'border-gray-300' ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                            value="<?= htmlspecialchars($profileData['address'] ?? '') ?>"
                            placeholder="Your current address">
                        <?php if (isset($errors['address'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['address']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Education Details -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="education">
                            Education Details
                        </label>
                        <textarea name="education" id="education"
                            class="shadow appearance-none border <?= isset($errors['education']) ? 'border-red-500' : 'border-gray-300' ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline h-32"
                            placeholder="Provide details about your education"><?= htmlspecialchars($profileData['education'] ?? '') ?></textarea>
                        <?php if (isset($errors['education'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['education']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Skills -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="skills">
                            Skills
                        </label>
                        <textarea name="skills" id="skills"
                            class="shadow appearance-none border <?= isset($errors['skills']) ? 'border-red-500' : 'border-gray-300' ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline h-32"
                            placeholder="List your skills"><?= htmlspecialchars($profileData['skills'] ?? '') ?></textarea>
                        <?php if (isset($errors['skills'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['skills']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Resume Upload -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Upload Resume
                        </label>
                        <input type="file" name="resume" 
                            class="w-full text-sm text-gray-500 
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-gray-50 file:text-gray-700
                            hover:file:bg-gray-100 
                            <?= isset($errors['resume']) ? 'border-red-500' : 'border-gray-300' ?>"
                            accept=".pdf,.jpg,.jpeg,.png"/>
                        <p class="text-xs text-gray-500 mt-1">PDF, JPG, PNG (Max 5MB)</p>
                        <?php if (isset($errors['resume'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['resume']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Profile Photo Upload -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Profile Photo
                        </label>
                        <div class="flex items-center space-x-4">
                            <div class="shrink-0">
                                <img id="preview-image" 
                                     class="h-16 w-16 object-cover rounded-full" 
                                     src="<?= !empty($profileData['photo']) ? htmlspecialchars($profileData['photo']) : '/internmarga/assets/img/placeholder-avatar.png' ?>" 
                                     alt="Profile Photo"/>
                            </div>
                            <label class="block">
                                <span class="sr-only">Choose profile photo</span>
                                <input type="file" name="photo" accept=".jpg,.jpeg,.png"
                                    class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-gray-50 file:text-gray-700
                                    hover:file:bg-gray-100
                                    <?= isset($errors['photo']) ? 'border-red-500' : 'border-gray-300' ?>"
                                    onchange="document.getElementById('preview-image').src = window.URL.createObjectURL(this.files[0])"/>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">JPG or PNG (Max 5MB)</p>
                        <?php if (isset($errors['photo'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['photo']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-center mt-6">
                    <button type="submit" 
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                        Submit Profile
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
<?php require '../common/footer.php'; ?>


