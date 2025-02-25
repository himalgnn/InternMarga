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
    $input = preg_replace('!\s+!', ' ', $input);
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
    $education = $_POST['education'] ?? '';
    if ($education == "[]") {
        $errors['education'] = "Education is required.";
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
            // echo "<script>window.location.href = window.location.href;</script>";
        } else {
            $errors['database'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <section class="max-w-[80rem] p-5 mx-auto">
            <?php if (isset($successMessage)): ?>
                <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-sm relative mb-6' role='alert'>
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
            <div class="flex items-center space-x-2">
                <h1 class="text-xl font-bold capitalize">Complete your profile</h1>
                <p class="text-sm font-medium text-red-600">All fields are required</p>
            </div>

            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" name="profileForm" enctype="multipart/form-data" class="bg-white rounded-sm px-8 pt-6 pb-8 mb-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Intern Name -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="Internname">
                            Intern Name
                        </label>
                        <input name="Internname" id="Internname" type="text"
                            class="shadow-sm appearance-none border <?= isset($errors['Internname']) ? 'border-red-500' : 'border-gray-600' ?> rounded-sm w-full py-2 px-3 text-gray-700 leading-tight focus:outline-hidden focus:shadow-outline"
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
                            class="shadow-sm appearance-none border border-gray-600 rounded-sm w-full py-2 px-3 text-gray-700 bg-gray-200 leading-tight cursor-not-allowed"
                            value="<?= htmlspecialchars($profileData['email'] ?? '') ?>"
                            disabled>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">
                            Phone Number
                        </label>
                        <input name="phone" id="phone" type="tel"
                            class="shadow-sm appearance-none border <?= isset($errors['phone']) ? 'border-red-500' : 'border-gray-600' ?> rounded-sm w-full py-2 px-3 text-gray-700 leading-tight focus:outline-hidden focus:shadow-outline"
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
                            class="shadow-sm appearance-none border <?= isset($errors['address']) ? 'border-red-500' : 'border-gray-600' ?> rounded-sm w-full py-2 px-3 text-gray-700 leading-tight focus:outline-hidden focus:shadow-outline"
                            value="<?= htmlspecialchars($profileData['address'] ?? '') ?>"
                            placeholder="Your current address">
                        <?php if (isset($errors['address'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['address']) ?></p>
                        <?php endif; ?>
                    </div>

                  <!-- Education Details -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Education Details
                        </label>

                        <!-- Button to Add Education -->
                        <button type="button" id="addEducationBtn"
                            class="bg-blue-500 text-sm text-white px-3  py-2 rounded-md shadow-md hover:bg-blue-600 transition-colors">
                            + Add Education
                        </button>

                        <!-- Education Display Section -->
                        <div id="educationList" class="mt-4 space-y-4"></div>

                        <!-- Hidden Input for Storing JSON Data -->
                        <input type="hidden" name="education" id="educationData" value='<?= htmlspecialchars($profileData['education'] ?? '[]') ?>'>

                        <?php if (isset($errors['education'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['education']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Popup Modal for Adding/Editing Education -->
                    <div id="educationModal" class="fixed inset-0 bg-gray-600/50 flex justify-center items-center hidden z-50">
                        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
                            <div class="flex justify-between items-center mb-4">
                                <h2 id="modalTitle" class="text-xl font-bold text-gray-800">Add Education</h2>
                                <button type="button" id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div id="educationForm">
                                <div class="mb-4">
                                    <label for="instituteName" class="block text-gray-700 text-sm font-bold mb-2">Institute Name</label>
                                    <input type="text" id="instituteName" class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p id="instituteError" class="text-red-500 text-xs mt-1 hidden">Institute name is required</p>
                                </div>

                                <div class="mb-4">
                                    <label for="degree" class="block text-gray-700 text-sm font-bold mb-2">Degree</label>
                                    <input type="text" id="degree" class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p id="degreeError" class="text-red-500 text-xs mt-1 hidden">Degree is required</p>
                                </div>

                                <div class="mb-6">
                                    <label for="year" class="block text-gray-700 text-sm font-bold mb-2">Year</label>
                                    <input type="text" id="year" class="w-full border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                        placeholder="e.g., 2020-2025" pattern="\d{4}(-\d{4})?" title="Enter year or year range (e.g., 2020 or 2020-2025)">
                                    <p id="yearError" class="text-red-500 text-xs mt-1 hidden">Valid year is required (e.g., 2020 or 2020-2025)</p>
                                </div>

                                <div class="flex justify-end space-x-3">
                                    <button type="button" id="cancelModalBtn" class="bg-gray-400 text-white px-4 py-2 rounded-md hover:bg-gray-500 transition-colors">Cancel</button>
                                    <button type="button" id="saveEducationBtn" class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition-colors">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const addEducationBtn = document.getElementById("addEducationBtn");
                        const educationList = document.getElementById("educationList");
                        const educationData = document.getElementById("educationData");

                        // Modal Elements
                        const educationModal = document.getElementById("educationModal");
                        const modalTitle = document.getElementById("modalTitle");
                        const instituteName = document.getElementById("instituteName");
                        const degree = document.getElementById("degree");
                        const year = document.getElementById("year");
                        const saveEducationBtn = document.getElementById("saveEducationBtn");
                        const cancelModalBtn = document.getElementById("cancelModalBtn");
                        const closeModalBtn = document.getElementById("closeModalBtn");
                        
                        // Error Elements
                        const instituteError = document.getElementById("instituteError");
                        const degreeError = document.getElementById("degreeError");
                        const yearError = document.getElementById("yearError");

                        let educationArray = JSON.parse(educationData.value || "");
                        let editIndex = null; // Tracks the index being edited

                        function renderEducationList() {
                            educationList.innerHTML = "";
                            if (educationArray.length === 0) {
                                educationList.innerHTML = "<p class='text-gray-500 text-sm'>No education details added yet.</p>";

                            }
                            educationArray.forEach((edu, index) => {
                                let div = document.createElement("div");
                                div.className = "bg-gray-100 p-4 rounded-lg shadow-sm flex justify-between items-center";
                                div.innerHTML = `
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800">${escapeHTML(edu.degree)} (${escapeHTML(edu.year)})</p>
                                        <p class="text-sm text-gray-600">${escapeHTML(edu.institute)}</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button type="button" class="edit-btn bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition-colors" data-index="${index}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </button>
                                        <button type="button" class="delete-btn bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition-colors" data-index="${index}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                `;
                                educationList.appendChild(div);
                            });

                            // Attach event listeners to edit and delete buttons
                            document.querySelectorAll('.edit-btn').forEach(btn => {
                                btn.addEventListener('click', function() {
                                    editEducation(parseInt(this.getAttribute('data-index')));
                                });
                            });

                            document.querySelectorAll('.delete-btn').forEach(btn => {
                                btn.addEventListener('click', function() {
                                    removeEducation(parseInt(this.getAttribute('data-index')));
                                });
                            });

                            // Update hidden input with JSON data
                            educationData.value = JSON.stringify(educationArray);
                        }

                        function escapeHTML(str) {
                            return str
                                .replace(/&/g, '&amp;')
                                .replace(/</g, '&lt;')
                                .replace(/>/g, '&gt;')
                                .replace(/"/g, '&quot;')
                                .replace(/'/g, '&#039;');
                        }

                        function validateForm() {
                            let isValid = true;
                            
                            // Reset errors
                            instituteError.classList.add('hidden');
                            degreeError.classList.add('hidden');
                            yearError.classList.add('hidden');
                            
                            // Validate institute name
                            if (!instituteName.value.trim()) {
                                instituteError.classList.remove('hidden');
                                isValid = false;
                            }
                            
                            // Validate degree
                            if (!degree.value.trim()) {
                                degreeError.classList.remove('hidden');
                                isValid = false;
                            }
                            
                            // Validate year (basic format validation)
                            const yearPattern = /^\d{4}(-\d{4})?$/;
                            if (!year.value.trim() || !yearPattern.test(year.value.trim())) {
                                yearError.classList.remove('hidden');
                                isValid = false;
                            }
                            
                            return isValid;
                        }

                        function openModal(edit = false) {
                            educationModal.classList.remove("hidden");
                            modalTitle.textContent = edit ? "Edit Education" : "Add Education";
                            setTimeout(() => instituteName.focus(), 100);
                        }

                        function closeModal() {
                            educationModal.classList.add("hidden");
                            resetForm();
                        }

                        function resetForm() {
                            instituteName.value = "";
                            degree.value = "";
                            year.value = "";
                            editIndex = null;
                            
                            // Hide all error messages
                            instituteError.classList.add('hidden');
                            degreeError.classList.add('hidden');
                            yearError.classList.add('hidden');
                        }

                        function editEducation(index) {
                            editIndex = index;
                            instituteName.value = educationArray[index].institute;
                            degree.value = educationArray[index].degree;
                            year.value = educationArray[index].year;
                            openModal(true);
                        }

                        function removeEducation(index) {
                            if (confirm("Are you sure you want to remove this education?")) {
                                educationArray.splice(index, 1);
                                renderEducationList();
                            }
                        }

                        // Event Listeners
                        addEducationBtn.addEventListener("click", function () {
                            openModal();
                        });

                        saveEducationBtn.addEventListener("click", function () {
                            if (!validateForm()) {
                                return;
                            }

                            const newEducation = {
                                institute: instituteName.value.trim(),
                                degree: degree.value.trim(),
                                year: year.value.trim()
                            };

                            if (editIndex !== null) {
                                // Edit existing record
                                educationArray[editIndex] = newEducation;
                            } else {
                                // Add new record
                                educationArray.push(newEducation);
                            }

                            closeModal();
                            renderEducationList();
                        });

                        cancelModalBtn.addEventListener("click", closeModal);
                        closeModalBtn.addEventListener("click", closeModal);

                        // Close modal when clicking outside
                        educationModal.addEventListener("click", function (e) {
                            if (e.target === educationModal) {
                                closeModal();
                            }
                        });

                        // Keyboard accessibility - close on escape
                        document.addEventListener("keydown", function (e) {
                            if (e.key === "Escape" && !educationModal.classList.contains("hidden")) {
                                closeModal();
                            }
                        });

                        // Initialize list with existing data
                        renderEducationList();
                    });
                    </script>

                    <!-- Skills -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="skills">
                            Skills (Comma Separated Values)
                        </label>
                        <textarea name="skills" id="skills"
                            class="shadow-sm appearance-none border <?= isset($errors['skills']) ? 'border-red-500' : 'border-gray-600' ?> rounded-sm w-full py-2 px-3 text-gray-700 leading-tight focus:outline-hidden focus:shadow-outline h-32"
                            placeholder="List your skills"><?= htmlspecialchars($profileData['skills'] ?? '') ?></textarea>
                        
                        <?php if (isset($errors['skills'])): ?>
                            <p class="text-red-500 text-xs italic"><?= htmlspecialchars($errors['skills']) ?></p>
                        <?php endif; ?>

                        <!-- Skill Tags Display -->
                        <div id="skillTags" class="mt-2 flex flex-wrap gap-2"></div>
                    </div>

                    <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const skillsInput = document.getElementById("skills");
                        const skillTags = document.getElementById("skillTags");

                        function updateSkillsDisplay() {
                            // Clear previous skill tags
                            skillTags.innerHTML = "";

                            // Get the skills, split by comma, and trim spaces
                            const skills = skillsInput.value.split(",").map(skill => skill.trim()).filter(skill => skill !== "");

                            // Create button-like elements for each skill
                            skills.forEach(skill => {
                                let skillElement = document.createElement("span");
                                skillElement.textContent = skill;
                                skillElement.className = "bg-red-500 text-white px-3 py-1 rounded-full text-sm shadow-md";
                                skillTags.appendChild(skillElement);
                            });
                        }

                        // Update skill tags when the textarea content changes
                        skillsInput.addEventListener("input", updateSkillsDisplay);

                        // Initialize display with prefilled values
                        updateSkillsDisplay();
                    });
                    </script>


                    <!-- Resume Upload -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Upload Resume <?php if (!empty($profileData['resume'])): ?>
                                <a href="<?= htmlspecialchars($profileData['resume']) ?>" target="_blank" class="text-blue-500">(View your Uploaded Resume)</a>
                            <?php endif; ?>
                        </label>
                        <input type="file" name="resume" 
                            class="w-full text-sm text-gray-500 
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-gray-50 file:text-gray-700
                            hover:file:bg-gray-100 
                            <?= isset($errors['resume']) ? 'border-red-500' : 'border-gray-600' ?>"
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
                                    <?= isset($errors['photo']) ? 'border-red-500' : 'border-gray-600' ?>"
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
                <div class="flex items-center justify-start mt-6">
                    <button type="submit" 
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-sm focus:outline-hidden focus:shadow-outline">
                        Submit Profile
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>


<?php require '../common/footer.php'; ?>


