<?php
session_start();
if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'intern'){
        header("Location: /internmarga/dashboard/intern");
        exit();
    }else if($_SESSION['role'] == 'company'){
        header("Location: /internmarga/dashboard/company");
        exit();
    }else if($_SESSION['role'] == 'admin'){
        header("Location: /internmarga/dashboard/admin");
        exit();
    }else{
        header("Location: /internmarga/404.php");
        session_unset();
        session_destroy();
        exit();
    }
}else{
    
    header("Location: /internmarga/auth/login");
    exit();
}