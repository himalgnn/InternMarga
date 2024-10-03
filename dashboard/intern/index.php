<?php
session_start();
if(isset($_SESSION['email'])){
    echo "Hi ".$_SESSION['email'];
}else{
    header("Location: /internmarga/auth/login");
}
?>