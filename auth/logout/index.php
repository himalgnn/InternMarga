<?php
session_start();
if (isset($_SESSION['email'])) {
    session_unset();
    session_destroy();
    header("Location: /internmarga/");
} else {
    header("Location: /internmarga/404.php");
}
