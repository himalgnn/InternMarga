<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
require '../../common/conn.php';
if (isset($_GET['id']) && !empty(trim($_GET['id'])) && is_numeric($_GET['id']) && defined('ACCESS_ALLOWED')) {
    $stmt = $conn->prepare("delete from vacancies where id=?");
    $stmt->bind_param("i", $id);
    $id = trim($_GET['id']);
    if ($stmt->execute()) {
        header("Location: /internmarga/dashboard/company/vacancies");
    }
    

    
}else{
    echo "Access not allowed this way!";
}

?>
