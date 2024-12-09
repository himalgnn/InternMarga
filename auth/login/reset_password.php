<?php
include '../../common/conn.php';
session_start();

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_SESSION['reset_email'])) {
    $email = $_SESSION['reset_email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    // Update password
    $query = "UPDATE users SET password = ? WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $new_password, $email);
    if ($stmt->execute()) {
        $message = "Password reset successful!";
        session_destroy();
        
        // Redirect to the login page with a success message
        echo "<script>
                alert('$message');
                window.location.href = '/internmarga/auth/login'; // Update this path as necessary
              </script>";
        exit();
    } else {
        echo "Error resetting password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background-color: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
            color: #555;
        }

        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px 15px;
            background-color: #ee2f2f;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #27286f;
        }

        p {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: #888;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: -15px;
            margin-bottom: 10px;
        }
    </style>
    <script>
        function validatePassword() {
            const password = document.getElementById('new_password').value;
            const errorField = document.getElementById('error_message');
            const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()_+\-={};:'",.<>?]).{8,}$/;

            if (!regex.test(password)) {
                errorField.textContent = "Password must be at least 8 characters long, include an uppercase letter, a lowercase letter, a number, and a special character.";
                return false;
            }

            errorField.textContent = "";
            return true;
        }
    </script>
</head>
<body>
    <form method="POST" onsubmit="return validatePassword();">
        <h2>Reset Your Password</h2>
        <label for="new_password">Enter New Password:</label>
        <input type="password" name="new_password" id="new_password" required>
        <p id="error_message" class="error"></p>
        <button type="submit">Reset Password</button>
        <p>Please choose a strong password.</p>
    </form>
</body>
</html>
