<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternMarga - Register as Company</title>
    <link rel="stylesheet" href="/internmarga/assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
   
    <?php require '../../../common/navbar.php' ?>

     <div class="container">
        <div class="left-column">
            <h2>Register Your Company</h2>
            <p>Join InternMarga and connect with talented interns. Complete the form to get started and enjoy our
                services.</p>
        </div>
        <div class="right-column">
            <form action="#" method="post" class="registerForm" onsubmit="return checkForm()">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" autofocus>
                <span id="emailError" class="error"></span>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password">
                <span id="passwordError" class="error"></span>
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" 
                    placeholder="Confirm your password">
                <span id="confirmPasswordError" class="error"></span>
                <label class="checkbox">
                    <input type="checkbox" id="termsAndConditions">
                    I agree with your <a href="#">terms and conditions</a>
                </label>
                <span id="termsAndConditionsError" class="error"></span>
                <button type="submit" class="btn submitBtn">Submit</button>
                <span id="isEmptyError" class="error"></span>
            </form>
        </div>
    </div>

    <?php require '../../../common/footer.php' ?>

</body>
</html>