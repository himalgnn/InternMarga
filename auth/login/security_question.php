<?php
session_start();  
include '../../common/conn.php';  

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password");
    exit();
}

$email = $_SESSION['reset_email'];
$query = "SELECT security_qna FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $security_qna = json_decode($row['security_qna'], true);
    //extract 2 questions from json data
    $securityQuestions = array_keys(json_decode($row['security_qna'], true));
    $question = $securityQuestions[0];
    $question2 = $securityQuestions[1];
} else {
    echo "Email not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Questions</title>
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
        input[type="text"] {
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
    </style>
</head>
<body>
    <form action="verify_security" method="POST">
        <h2>Security Questions</h2>
        <p>Please answer the following security questions to reset your password.</p>
        <label for="security_answer"><?php echo htmlspecialchars($question); ?></label>
        <input type="text" name="security_answer" id="security_answer" required placeholder="Enter your answer">
        <label for="security_answer"><?php echo htmlspecialchars($question2); ?></label>
        <input type="text" name="security_answer2" id="security_answer2" required placeholder="Enter your answer">
        <button type="submit">Verify Answer</button>
    </form>
</body>
</html>
