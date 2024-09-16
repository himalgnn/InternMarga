<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternMarga - Login</title>
    <link rel="stylesheet" href="/internmarga/assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <?php require '../../common/navbar.php' ?>

    <div class="container">
        <div class="login left-column">
            <form action="#" method="post" onsubmit="return checkLoginForm()">
                <label for="loginEmail">Email:</label>
                <input type="email" id="email" name="loginEmail" autofocus>
                <span id="emailError" class="error"></span>
                <label for="loginPassword">Password:</label>
                <input type="password" id="password" name="loginPassword">
                <span id="passwordError" class="error"></span>
                <fieldset>
                    <legend>Login as:</legend>
                    <label>
                        <input type="radio" name="userType" value="intern"checked>
                        Intern
                    </label>
                    <label>
                        <input type="radio" name="userType" value="company">
                        Company
                    </label>
                </fieldset>
                <span id="userTypeError" class="error"></span>

                <button type="submit" class="btn submitBtn">Login</button>
            </form>
        </div>
        <div class="login-right right-column">
            <h2>Welcome Back!</h2>
            <p>Access your company dashboard or intern dashboard</p>
        </div>
    </div>

    <?php require '../../common/footer.php' ?>
</body>
</html>