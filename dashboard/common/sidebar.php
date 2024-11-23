<?php
// Check if the constant is defined meaning the page is accesed via the right path
if (!defined('ACCESS_ALLOWED')) {
    header("Location: /internmarga/auth/login");
}
?>

<div class="dlabnav">
    <div class="dlabnav-scroll mm-active">
        <div class="dropdown header-profile2" x-data="{ open: false }">
            <a class="nav-link " href="javascript:void(0);" @click="open = true">
                <div class="header-info2 flex items-center p-2 bg-[#f5f5f5] m-2 mt-5">
                    <img src="/internmarga/assets/img/internmarga-logo-small.png" alt="" class="mr-2 size-[2.8rem] rounded-lg ltr:mr-[.8rem] rtl:ml-[.8rem]">
                    <div class="flex items-center sidebar-info flex-1">
                        <div>
                            <span class="block font-medium text-[15px]"><?php echo $_SESSION['email'] ?></span>
                            <small class="text-xs"><?php echo $_SESSION['role'] ?></small>
                        </div>

                    </div>

                </div>
            </a>


        </div>
        <ul class="metismenu mm-show " id="menu">
            <?php
            if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                echo '
                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/" . $_SESSION['role'] . "/") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/' . $_SESSION['role'] . '" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-dashboard">
                                <use xlink:href="#icon-dashboard"></use>
                            </svg>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/" . $_SESSION['role'] . "/profile") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/' . $_SESSION['role'] . '/profile" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-user">
                                <use xlink:href="#icon-user"></use>
                            </svg>
                            <span class="nav-text">Profile</span>
                        </a>
                    </li>

                     <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/admin/notifications") ? "mm-active" : "") . '"> 
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/admin/notifications" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-notification">
                                <use xlink:href="#icon-notification"></use>
                            </svg>
                            <span class="nav-text">Notifications</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/admin/monitor-vacancies") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/admin/monitor-vacancies" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-flag">
                                <use xlink:href="#icon-flag"></use>
                            </svg>
                            <span class="nav-text">Monitor Vacancies</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/admin/monitor-interns") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/admin/monitor-interns" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-users">
                                <use xlink:href="#icon-users"></use>
                            </svg>
                            <span class="nav-text">Monitor Interns</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/admin/monitor-companies") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/admin/monitor-companies" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-office">
                                <use xlink:href="#icon-office"></use>
                            </svg>
                            <span class="nav-text">Monitor Companies</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/" . $_SESSION['role'] . "/settings") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/' . $_SESSION['role'] . '/settings" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-cog">
                                <use xlink:href="#icon-cog"></use>
                            </svg>
                            <span class="nav-text">Site Settings</span>
                        </a>
                    </li>
                    ';
            }else if($_SESSION['role']==='intern'){
                echo '
                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/intern/") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/intern" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-dashboard">
                                <use xlink:href="#icon-dashboard"></use>
                            </svg>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/intern/profile") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/intern/profile" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-user">
                                <use xlink:href="#icon-user"></use>
                            </svg>
                            <span class="nav-text">Profile</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/intern/notifications") ? "mm-active" : "") . '"> 
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/intern/notifications" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-notification">
                                <use xlink:href="#icon-notification"></use>
                            </svg>
                            <span class="nav-text">Notifications</span>
                        </a>
                    </li>

                    <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/intern/vacancies") ? "mm-active" : "") . '"> 
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/intern/vacancies" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-flag">
                                <use xlink:href="#icon-flag"></use>
                            </svg>
                            <span class="nav-text">Vacancies</span>
                        </a>
                    </li>
                    ';

            }else if($_SESSION['role']==='company'){
                echo '
                <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/company/") ? "mm-active" : "") . '">
                    <a class="has-arrow flex gap-4" href="/internmarga/dashboard/company" aria-expanded="false">
                        <svg class="h-5 w-5 inline-block icon-dashboard">
                            <use xlink:href="#icon-dashboard"></use>
                        </svg>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/company/profile") ? "mm-active" : "") . '">
                    <a class="has-arrow flex gap-4" href="/internmarga/dashboard/company/profile" aria-expanded="false">
                        <svg class="h-5 w-5 inline-block icon-user">
                            <use xlink:href="#icon-user"></use>
                        </svg>
                        <span class="nav-text">Profile</span>
                    </a>
                </li>

                <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/company/notifications") ? "mm-active" : "") . '"> 
                    <a class="has-arrow flex gap-4" href="/internmarga/dashboard/intern/notifications" aria-expanded="false">
                        <svg class="h-5 w-5 inline-block icon-notification">
                            <use xlink:href="#icon-notification"></use>
                        </svg>
                        <span class="nav-text">Notifications</span>
                    </a>
                </li>

                <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/company/vacancies") ? "mm-active" : "") . '"> 
                    <a class="has-arrow flex gap-4" href="/internmarga/dashboard/company/vacancies" aria-expanded="false">
                        <svg class="h-5 w-5 inline-block icon-flag">
                            <use xlink:href="#icon-flag"></use>
                        </svg>
                        <span class="nav-text">Vacancies</span>
                    </a>
                </li>
                <li class="' . (($_SERVER['REQUEST_URI'] == "/internmarga/dashboard/company/internship-applications") ? "mm-active" : "") . '">
                        <a class="has-arrow flex gap-4" href="/internmarga/dashboard/company/internship-applications" aria-expanded="false">
                            <svg class="h-5 w-5 inline-block icon-users">
                                <use xlink:href="#icon-users"></use>
                            </svg>
                            <span class="nav-text">Internship Applications</span>
                        </a>
                    </li>
                ';
            }   
            ?>

        </ul>

    </div>
</div>