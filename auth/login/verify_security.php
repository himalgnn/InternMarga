<?php
session_start();  
include '../../common/conn.php';  

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['security_answer']) && isset($_POST['security_answer2']) && isset($_SESSION['reset_email'])) {
    $email = $_SESSION['reset_email']; 
    $security_answer = $_POST['security_answer'];
    $security_answer2 = $_POST['security_answer2'];

    $query = "SELECT security_qna FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        $security_qna = json_decode($row['security_qna'], true);
        

        if (is_array($security_qna) && !empty($security_qna)) { 

            $securityQuestions = array_keys(json_decode($row['security_qna'], true));
            $question = $securityQuestions[0];
            $question2 = $securityQuestions[1];
            $correct_answer = $security_qna[$question];
            $correct_answer2 = $security_qna[$question2];

            if ($security_answer === $correct_answer && $security_answer2 === $correct_answer2) {
            
                 header("Location: reset_password");
            } else {
                echo "Incorrect answer.";
            }
        } else {
            echo "No valid security question found.";
        }
    } else {
        echo "Email not found.";
    }
} else {
    echo "Invalid request.";
}
?>
