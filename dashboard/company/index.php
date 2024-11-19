<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'company') {
    header("Location: /internmarga/auth/login");
}

?>