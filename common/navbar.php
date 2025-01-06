<?php
include 'conn.php';
session_start();

?>

<nav class="navbar">
    <a href="/internmarga/"><img src="/internmarga/assets/img/logo.png" alt="InternMarga"></a>
    <div class="navmenu">
        <ul class="navmenu-ul">
            <li id="closeToggle"><svg class="icon icon-cross">
                    <use xlink:href="#icon-cross"></use>
                </svg></li>
            <li><a href="/internmarga/">Home</a></li>
            <li><a href="/internmarga/internships">Internships</a></li>
            <li><a href="/internmarga/about">About Us</a></li>
        </ul>
    </div>
    <div class="navbuttons">
        <?php
        if (isset($_SESSION['email'])) {
            echo '<a class="btn loginBtn capitalize" href="/internmarga/dashboard/' . $_SESSION['role'] . '">'.$_SESSION['role'].' Dashboard</a>';
            echo '<a class="btn logoutBtn" href="/internmarga/auth/logout">Logout</a>';
        } else {
            echo '<a class="btn loginBtn" href="/internmarga/auth/login">Login</a>';
            echo '<div class="registerDropdown">
                            <button class="btn registerBtn" onclick="javascript:toggleRegister()">Register<svg class="icon icon-menu"><use xlink:href="#icon-menu"></use></svg></button>
                            <div class="dropdown-content">
                                <a href="/internmarga/auth/register/intern">Intern</a>
                                <a href="/internmarga/auth/register/company">Company</a>
                            </div>
                        </div>';
        }
        ?>


        <button class="btn navtoggle" id="navtoggle">
            <svg class="icon icon-toggle">
                <use xlink:href="#icon-toggle"></use>
            </svg>
        </button>
    </div>
</nav>