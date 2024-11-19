<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternMarga - Register as Company</title>
    <link rel="stylesheet" href="/internmarga/assets/css/style.css">
    <link rel="stylesheet" href="/internmarga/assets/css/output.css">

</head>

<body>
    <!-- Navbar -->

    <?php require '../../../common/navbar.php' ?>

    <div class="custom-container">
        <div class="left-column">
            <h2>Register Your <span style="color: rgb(238 47 47)">Company</span></h2>
            <p>Join InternMarga and connect with talented interns. Complete the form to get started and enjoy our
                services.</p>
        </div>
        <div class="right-column">
            <form method="post" class="registerForm" onsubmit="return checkForm()">
                <label for="email" class="mb-3">Company Email*</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" autofocus value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                <span id="emailError" class="mt-2 error"></span>
                <label for="password" class="mt-6 mb-3">Password*</label>
                <!-- <input type="password" id="password" name="password" placeholder="Enter your password"> -->
                <div class="relative">
                    <input id="password" class="block w-full border p-3 text-t-md text-brand-black focus:outline-none  border-gray-200 rounded-lg " placeholder="Enter your password" type="password" name="password" data-gtm-form-interact-field-id="1" data-rr-is-password="true">
                    <button onclick="javascript:togglePassword(1)" type="button" class="absolute right-1 top-2.5 flex h-7 w-10 items-center justify-center rounded-md border-gray-300 hover:border-gray-400 passwordToggle">
                        <svg class="icon h-5 w-5 text-gray-400" id="toggleIcon1">
                            <use xlink:href="#icon-passwordHide"></use>
                        </svg>
                    </button>
                </div>
                <span id="passwordError" class="mt-2 error"></span>
                <label for="confirm-password" class="mt-6 mb-3">Confirm Password*</label>
                <div class="relative">
                    <input id="confirm-password" class="block w-full border p-3 text-t-md text-brand-black focus:outline-none  border-gray-200 rounded-lg " placeholder="Confirm your password" type="password" name="confirm-password" data-gtm-form-interact-field-id="1" data-rr-is-password="true">
                    <button onclick="javascript:togglePassword(2)" type="button" class="absolute right-1 top-2.5 flex h-7 w-10 items-center justify-center rounded-md border-gray-300 hover:border-gray-400 passwordToggle">
                        <svg class="icon h-5 w-5 text-gray-400" id="toggleIcon2">
                            <use xlink:href="#icon-passwordHide"></use>
                        </svg>
                    </button>
                </div>
                <!-- <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password"> -->
                <span id="confirmPasswordError" class="mt-2 error"></span>
                <label class="checkbox mt-6">
                    <input type="checkbox" id="termsAndConditions" name="termsAndConditions">
                    <span> I agree with your <a href="#">terms and conditions</a></span>
                </label>
                <span id="termsAndConditionsError" class="mt-2 error"></span>
                <button type="submit" class="btn submitBtn mt-6">Sign Up</button>
                <span id="isEmptyError" class="mt-2 error"></span>
                <span id="successMsg" class="success"></span>
            </form>

            <div class="noaccount">
                <p>Already have an account? <a href="/internmarga/auth/login">Login</a></p>
            </div>

        </div>
    </div>


    <?php
    //Submit form
    if (isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm-password']) && isset($_POST['termsAndConditions'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm-password'];
        if (isset($_POST['termsAndConditions'])) {
            $termsAndConditions = $_POST['termsAndConditions'];
        }
        // echo $termsAndConditions;

        if (empty($email) || empty($password) || empty($confirmPassword) || empty($termsAndConditions)) {
            echo "<script>document.getElementById('isEmptyError').innerHTML = 'All fields are required serverside'</script>";
        } else {
            if ($password != $confirmPassword) {
                echo "<script>document.getElementById('confirmPasswordError').innerHTML = 'Passwords do not match serverside'</script>";
            } else {
                if ($termsAndConditions != 'on') {
                    echo "<script>document.getElementById('termsAndConditionsError').innerHTML = 'Please agree to our terms and conditions'</script>";
                } else {
                    //Hash password
                    $password = password_hash($password, PASSWORD_DEFAULT);
                    //Save to database
                    $sql1 = "INSERT INTO users (id, email, password,role,status) VALUES (NULL, '$email', '$password','company','pending')";
                    $sql2 = "INSERT INTO company_details (company_id) VALUES (LAST_INSERT_ID())";
                    if (($conn->query($sql1) && $conn->query($sql2)) === TRUE) {
                        //     echo "<script>
                        //     let successMsg = document.getElementById('successMsg');
                        //     successMsg.innerHTML = 'Company registered successfully. Please proceed to login';
                        //     successMsg.style.display = 'block';
                        //    </script>";
                        echo "<script>
                        let successMsg = document.getElementById('successMsg');
                        successMsg.innerHTML = `
                            <div class='bg-teal-50 border-t-2 border-teal-500 rounded-lg p-4 pl-6 mt-5' role='alert' tabindex='-1' aria-labelledby='hs-bordered-success-style-label'>
                                <div class='flex gap-1 items-center'>
                                    <div class='shrink-0'>
                                        <!-- Icon -->
                                        <span
                                            class='inline-flex justify-center items-center size-10 rounded-full border-4 border-teal-100 bg-teal-200 text-teal-800'>
                                            <svg class='shrink-0 size-6' xmlns='http://www.w3.org/2000/svg' width='24' height='24'
                                                viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round'
                                                stroke-linejoin='round'>
                                                <path d='M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z'></path>
                                                <path d='m9 12 2 2 4-4'></path>
                                            </svg>
                                        </span>
                                        <!-- End Icon -->
                                    </div>
                                    <div class='ms-3'>
                                        <h3 id='hs-bordered-success-style-label' class='text-gray-800 font-semibold text-lg'>
                                            Company registered successfully.
                                        </h3>
                                        <p class='text-base text-start text-gray-700'>
                                            Please proceed to login.
                                        </p>
                                    </div>
                                </div>
                            </div>`;
                        successMsg.style.display = 'block';
                       </script>";
                    } else {
                        // Handle duplicate email error
                        if ($conn->errno == 1062) {
                            // Error code 1062 means a duplicate entry
                            echo "<script>
                            let emailError = document.getElementById('emailError');
                            emailError.innerHTML = 'This email is already registered';
                            emailError.style.display = 'block';
                           </script>";
                        } else {
                            // Other errors
                            echo "Company Registration failed: " . $conn->error;
                        }
                    }
                }
            }
        }
    }
    ?>


    <?php require '../../../common/footer.php' ?>

</body>

</html>