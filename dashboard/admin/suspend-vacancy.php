<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
require '../../common/conn.php';
if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $stmt = $conn->prepare("update vacancies set status='Inactive' where id=?");
    $stmt->bind_param("i", $id);
    $id = trim($_GET['id']);
    if ($stmt->execute()) {
        header("Location: /internmarga/dashboard/admin/monitor-vacancies");
    }
    

    
}

?>
