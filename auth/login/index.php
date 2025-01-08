<?php
include '../../common/conn.php';
include_once '../../common/navbar.php';
include_once '../../common/navbar.php';
// Ensure no output before headers

if (isset($_SESSION['email'])) {
    header("Location: /internmarga/dashboard/" . $_SESSION['role']);
    exit(); // Ensure the script stops here
} else {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Assuming $conn is initialized correctly
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $row['password'])) {
                $_SESSION['id'] = $row['id'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['email'] = $row['email'];
                $internshipViewPage = "/internmarga/internship-view";
                // Determine redirection based on user role
                if ($row['role'] == 'intern') {
                        $internshipid = $_GET['internship-view-id'];
                        if(isset($internshipid) && !empty($internshipid)){
                            header("Location: /internmarga/internship-view?id=" . $internshipid);
                            exit();
                        }else{
                            header("Location: /internmarga/dashboard/intern");
                            exit();
                        }
                } else if ($row['role'] == 'company') {
                        $internshipid = $_GET['internship-view-id'];
                        if(isset($internshipid) && !empty($internshipid)){
                            header("Location: /internmarga/internship-view?id=" . $internshipid);
                            exit();
                        }else{
                            header("Location: /internmarga/dashboard/company");
                            exit();
                        }
                } else if ($row['role'] == 'admin') {
                        $internshipid = $_GET['internship-view-id'];
                        if(isset($internshipid) && !empty($internshipid)){
                            header("Location: /internmarga/internship-view?id=" . $internshipid);
                            exit();
                        }else{
                            header("Location: /internmarga/dashboard/admin");
                            exit();
                        }
                   
                } else {
                    // For undefined roles, redirect to a 404 page and destroy the session
                    header("Location: /internmarga/404.php");
                    session_unset();
                    session_destroy();
                    exit();
                }

            } else {
                echo "<script>
                        window.onload = function(){
                            let failedError = document.getElementById('failedError');
                            failedError.innerHTML = `
                                <div class='flex items-center p-4 text-sm text-red-900 border-2 rounded-lg bg-red-50 dark:text-red-700 border-red-800' role='alert'>
                                    <svg class='flex-shrink-0 inline w-4 h-4 me-3' aria-hidden='true' xmlns='http://www.w3.org/2000/svg' fill='currentColor' viewBox='0 0 20 20'>
                                        <path d='M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z' />
                                    </svg>
                                    <span class='sr-only'>Info</span>
                                    <div class='text-base'>
                                        <span class='font-medium'>Login failed:</span> Invalid email or password.
                                    </div>
                                </div>`;
                        }
                    </script>";
            }
        } else {
            echo "<script>
                    window.onload = function(){
                        let failedError = document.getElementById('failedError');
                        failedError.innerHTML = `
                            <div class='flex items-center p-4 text-sm text-red-900 border-2 rounded-lg bg-red-50 dark:text-red-700 border-red-800' role='alert'>
                                <svg class='flex-shrink-0 inline w-4 h-4 me-3' aria-hidden='true' xmlns='http://www.w3.org/2000/svg' fill='currentColor' viewBox='0 0 20 20'>
                                    <path d='M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z' />
                                </svg>
                                <span class='sr-only'>Info</span>
                                <div class='text-base'>
                                    <span class='font-medium'>Login failed:</span> Invalid email or password.
                                </div>
                            </div>`;
                    }
                    </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternMarga - Login</title>
    <link rel="stylesheet" href="/internmarga/assets/css/style.css">
    <link rel="stylesheet" href="/internmarga/assets/css/output.css">
</head>

<body>
    <!-- Navbar -->

    <div class="custom-container">
        <div class="login left-column">
            <h3>Welcome back to <span style="color: rgb(238 47 47)">InternMarga</span></h3>
            <form method="post" onsubmit="return checkLoginForm()">
                <label for="loginEmail">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" autofocus>
                <span id="emailError" class="error"></span>
                <label for="loginPassword">Password:</label>
                <!-- <input type="password" id="password" name="loginPassword"> -->
                <div class="relative">
                    <input id="password" class="block w-full border p-3 text-t-md text-brand-black focus:outline-none  border-gray-200 rounded-lg " placeholder="Enter your password" type="password" name="password" data-gtm-form-interact-field-id="1" data-rr-is-password="true">
                    <button onclick="javascript:togglePassword(1)" type="button" class="absolute right-1 top-2.5 flex h-7 w-10 items-center justify-center rounded-md border-gray-300 hover:border-gray-400 passwordToggle">
                        <svg class="icon h-5 w-5 text-gray-400" id="toggleIcon1">
                            <use xlink:href="#icon-passwordHide"></use>
                        </svg>
                    </button>
                </div>
                <span id="passwordError" class="error"></span>
                <!-- <fieldset class="loginFieldset">
                    <legend>Login as:</legend>
                    <div class="loginTypeLabels">
                        <label>
                            <input type="radio" name="userType" value="intern"checked>
                            Intern
                        </label>
                        <label>
                            <input type="radio" name="userType" value="company">
                            Company
                        </label>
                    </div>
                </fieldset> -->
                <span id="userTypeError" class="error"></span>
                
                <button type="submit" class="btn submitBtn">Login</button>
            </form>
            <span id="failedError"></span>
            <a href="forgot_password" class="text-gray-700">Forgot Password?</a>
            <div class="noaccount mt-4">
                <p>Don't have an account? Register as</p>
                <p class="text-center">
                    <a href="/internmarga/auth/register/intern">Intern</a> &#47;
                    <a href="/internmarga/auth/register/company">Company</a>
                </p>
            </div>
        </div>
        <!-- <div class="login-right right-column">
            <h2>Welcome Back!</h2>
            <p>Access your company dashboard or intern dashboard</p>
        </div> -->
    </div>




    <?php require '../../common/footer.php' ?>
</body>

</html>