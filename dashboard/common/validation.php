<?php
// !defined('ACCESS_ALLOWED') is the constant defined to ensure the page is accesed via the right path

session_start();
if(!isset($_SESSION['email']) || $_SESSION['role'] != 'admin' ||$_SESSION['role'] != 'intern'|| $_SESSION['role'] != 'company' || !defined('ACCESS_ALLOWED')){
    header("Location: /internmarga/auth/login");
}
?>