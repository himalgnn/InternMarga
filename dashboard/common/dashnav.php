<?php
// display error
ini_set('display_errors', 1);
// Check if the constant is defined meaning the page is accesed via the right path
if (!defined('ACCESS_ALLOWED')) {
    header("Location: /internmarga/auth/login");
}
include '../../common/conn.php';
if (isset($_SESSION['role'])) {
	$id = $_SESSION['id'];
	$logo = "";

	if(isset($_SESSION['role']) && $_SESSION['role'] == 'intern'){
		$sql = "SELECT profileImage FROM intern_details WHERE intern_id='$id'";
	}
	if(isset($_SESSION['role']) && $_SESSION['role'] == 'company'){
		$sql = "SELECT logo FROM company_details WHERE company_id='$id'";
	}
	if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
		$logo = '/internmarga/assets/img/internmarga-logo-small.png';
	}
	if(isset($_SESSION['role']) && $_SESSION['role'] !== 'admin'){
		$result = $conn->query($sql);   
		if($result->num_rows > 0){
			$row = $result->fetch_assoc();
			
			$logo = $_SESSION['role'] == 'intern' ? $row['profileImage'] : $row['logo'];
			if($_SESSION['role'] == 'intern' && $logo == null){
				$logo = '/internmarga/assets/img/internsvg.svg';
			}
			if($_SESSION['role'] == 'company' && $logo == null){
				$logo = '/internmarga/assets/img/companysvg.svg';
			}
		}
	}

	$notifications = [];
	$sql = "
    SELECT 
        n.*, 
        (SELECT COUNT(*) 
         FROM notifications 
         WHERE user_id = $id AND status = 'unread') AS unread_count 
    	FROM notifications n
    	WHERE user_id = $id
		GROUP BY id, user_id, message, type, status, created_at
    	ORDER BY created_at DESC
		LIMIT 4
		";	


	$result = mysqli_query($conn,$sql);
	while($row = mysqli_fetch_assoc($result)){
		$notifications[] = $row;

	}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo htmlspecialchars($pageTitle) ?> - InternMarga</title>
	<link rel="stylesheet" href="/internmarga/assets/css/output.css">
	<style>
		.header {
			height: 4.5rem;
			position: fixed;
			top: 0;
			padding: 0rem;
			background: white;
			z-index: 3;
			padding-left: 16.5rem;
			padding-top: 0rem;
			transition: all .2s ease;
			width: 100%;
		}

		.header .header-content {
			height: 100%;
			padding-left: 5rem;
			padding-right: 1.875rem;
			align-items: center;
			display: flex;
			position: relative;
		}

		.header .navbar {
			padding: 0;
			height: 100%;
			width: 100%;
			position: relative;
			display: flex;
			flex-wrap: wrap;
			align-items: center;
		}

		.header .navbar .navbar-collapse {
			height: 100%;
			width: 100%;
		}

		.navbar-expand .navbar-collapse {
			display: flex !important;
			flex-basis: auto;
		}

		.navbar-collapse {
			flex-grow: 1;
			align-items: center;
		}

		.header-left {
			height: 100%;
			display: flex;
			align-items: center;
		}

		.nav-header {
			height: 4.5rem;
			width: 16.5rem;
			display: inline-block;
			text-align: left;
			position: fixed;
			top: 0;
			background-color: var(--nav-headbg);
			transition: all .2s ease;
			z-index: 7;
		}

		.nav-header .brand-logo {
			display: flex;
			height: 100%;
			width: 100%;
			justify-content: flex-start;
			align-items: center;
			font-size: 1.125rem;
			color: #fff;
			text-decoration: none;
			padding-left: 1.5rem;
			padding-right: 1.5rem;
			font-weight: 700;
		}

		.nav-header .logo-abbr {
			max-width: 2.9375rem;
		}

		.nav-header .brand-title {
			margin-left: 15px;
			max-width: 8.75rem;
		}

		.nav-control {
			cursor: pointer;
			position: absolute;
			/* right: -4rem; */
			text-align: center;
			top: 55%;
			transform: translateY(-50%);
			z-index: 9999;
			font-size: 1.4rem;
			padding: 0.125rem 0.5rem 0;
			border-radius: 0.125rem;
		}

		.hamburger {
			display: inline-block;
			left: 0rem;
			position: relative;
			top: 0rem;
			transition: all 0.3s ease-in-out 0s;
			width: 1.625rem;
			z-index: 999;
		}

		.hamburger .line {
			background: #737B8B;
			display: block;
			height: 2px;
			border-radius: 0.1875rem;
			margin-top: 0.375rem;
			margin-bottom: 0.375rem;
			margin-right: auto;
			transition: all 0.3s ease-in-out;
		}

		.hamburger .line:nth-child(1) {
			width: 1.625rem;
		}

		.hamburger .line:nth-child(2) {
			width: 1.625rem;
		}

		.hamburger .line:nth-child(3) {
			width: 15px;
		}

		.hamburger:hover {
			cursor: pointer;
		}

		.hamburger.is-active .line:nth-child(1) {
			transform: translateY(4px) translateX(12px) rotate(45deg);
		}

		.hamburger.is-active .line:nth-child(1),
		.hamburger.is-active .line:nth-child(3) {
			width: 0.625rem;
			height: 0.125rem;
		}

		.hamburger.is-active .line:nth-child(2) {
			transform: translateX(0px);
			width: 1.375rem;
			height: 0.125rem;
		}

		.hamburger.is-active .line:nth-child(3) {
			transform: translateY(-4px) translateX(12px) rotate(-45deg);
		}

		.icon {
			display: inline-block;
			width: 1em;
			height: 1em;
			stroke-width: 0;
			stroke: currentColor;
			fill: currentColor;
		}

		ul {
			scrollbar-width: thin;
		}

		.text-body-text {
			color: #888888 !important;
		}

		h1,
		.h1,
		h3,
		.h3,
		h4,
		.h4,
		h5,
		.h5,
		h6,
		.h6 {
			line-height: 1.5;
			font-weight: 600;
			color: #312a2a;
		}

		body>* {
			scrollbar-color: rgba(111, 133, 147, 0.1) #fff0;
			scrollbar-width: thin;
		}

		.hover\:text-primary:hover {
			color: rgb(185 28 28) !important;
		}

		.hover\:bg-bs-dropdown-color:hover {
			background-color: #f5f5f5 !important;
		}

		.nav-notifications {
			visibility: hidden;
			opacity: 0;
		}

		.nav-profile-dropdown {
			visibility: hidden;
			opacity: 0;
		}

		.visible {
			transform: translateX(0);
			/* Slide in */
			opacity: 1;
			visibility: visible;
			transition: transform 0.2s linear, opacity 0.2s linear;
		}

		/* sidebar */
		.dlabnav {
			width: 16.5rem;
			padding-bottom: 0;
			height: calc(100% - 4.5rem);
			position: fixed;
			top: 4.5rem;
			padding-top: 0;
			z-index: 6;
			background-color: white;
			transition: all .2s ease;
			box-shadow: 0rem 15px 1.875rem 0rem rgba(0, 0, 0, 0.02);
		}

		.dlabnav .dlabnav-scroll {
			position: relative;
			height: 100%;
			overflow-y: scroll;
			scrollbar-width: none;
		}

		.dlabnav .dlabnav-scroll .metismenu {
			display: flex;
			flex-direction: column;
		}

		.dlabnav .metismenu {
			display: flex;
			flex-direction: column;
			padding-top: 15px;
		}

		.dlabnav .metismenu>li {
			display: flex;
			flex-direction: column;
		}

		.dlabnav .metismenu li {
			position: relative;
			display: flex;
			flex-direction: column;
		}

		.dlabnav .metismenu>li>a {
			font-size: 15px;
			font-weight: 500;
			padding: .85rem 1.5rem;
			margin: 0px;
			transition: all 0.2s;
		}

		.dlabnav .metismenu>li>a:before {
			position: absolute;
			content: "";
			background: #dc2626;
			width: 0;
			opacity: .8;
			height: 100%;
			top: 0;
			right: 0rem;
			transition: all 0.2s;
			border-radius: 1.25rem;
		}

		.dlabnav .metismenu>li.mm-active>a {
			color: #dc2626;
			background: #f93a0b1a;
		}

		.dlabnav .metismenu>li.mm-active>a:before {
			width: 0.3rem;
		}

		.dlabnav .metismenu li:hover>a {
			color: #F93A0B;
			background: #f93a0b1a;
		}


		.dlabnav .header-info2 {
			padding: 0.35rem 1rem 0.35rem 0.35rem;
			background-color: #f5f5f5;
			border-radius: .5rem;
			margin: 10px 15px 0;
			margin-right: 0;
		}

		.footer {
			padding-left: 15rem;
		}

		.content-body {
			margin-left: 17rem;
			z-index: 0;
			transition: all .2s ease;
		}

		.container-fluid {
			margin-top: 6.5rem;
			padding-right: 30px;
			padding-left: 30px;
		}

		.none {
			display: none;
		}

		/* Initial state - hidden and translated to the left */
		.slide-out {
			opacity: 0;
			transform: translateX(-100%);
			transition: transform 0.3s ease, opacity 0.3s ease;
			visibility: hidden;
		}

		/* Visible state - translated to its original position */
		.slide-in {
			opacity: 1;
			transform: translateX(0);
		}

		.nav-header .none {
			display: none;
		}

		.ml-0 {
			margin-left: 0;
		}

		.w-0 {
			width: 0;
		}

		.w-6 {
			width: 6rem;
		}

		.pl-5 {
			padding-left: 5rem;
		}

		.rightleftfix {
			/* right: 0; */
			left: 5.5rem;
		}

		@media screen and (max-width: 1100px) {
			.dlabnav {
				position: fixed;
				/* display: none; */
			}

			.content-body {
				margin-left: 0;
			}

		}

		@media screen and (max-width: 500px) {
			.nav-notifications {
				left: -9rem;
			}
		}
	</style>
</head>

<body>

	<div class="nav-header">
		<a href="/internmarga/dashboard" class="brand-logo">

			<img src="/internmarga/assets/img/logo.png" alt="Logo" class="image-brand">
		</a>
		<div class="nav-control" onclick="javascript:toggleDashNav()" style="right:-4rem">
			<div class="hamburger">
				<span class="line"></span><span class="line"></span><span class="line"></span>
			</div>
		</div>
	</div>

	<div class="header">
		<div class="header-content">
			<nav class="navbar navbar-expand">
				<div class="navbar-collapse justify-between">
					<div class="header-left">
						<div class="dashboard_bar max-md:hidden">
							<?php
							if (isset($pageTitle)) {
								echo htmlspecialchars($pageTitle);
							} else {
								echo "Dashboard";
							}
							?>
						</div>
						<!-- <div class="nav-item flex items-center">
							<form action="index.html">
								<div class="input-group ml-8 search-area input-group search-area flex flex-wrap items-stretch relative max-xl:hidden ltr:ml-28 rtl:mr-28">
									<input type="text" class="bg-gray-100 form-control py-1.5 px-5 h-[2.813rem] text-sm placeholder-ph text-ph outline-hidden w-[1%] flex-auto rounded-s-lg rounded-e-none" placeholder="Search">
									<span class="bg-gray-100 input-group-text min-w-[3.125rem] justify-center flex items-center text-sm py-[.4rem] px-3 leading-[1.5] text-center rounded-e-lg"><button type="submit" class="btn scale-[1.4]"><svg class="icon icon-search">
												<use xlink:href="#icon-search"></use>
											</svg></button></span>
								</div>
							</form>
							<div class="plus-icon max-sm:hidden">
								<a href="javascript:void(0);" class="size-12 block rounded-lg leading-[3rem] ltr:ml-4 rtl:mr-4 text-[1.2rem] text-center duration-500">
									<svg class="icon icon-plus">
										<use xlink:href="#icon-plus"></use>
									</svg></a>
							</div>
						</div> -->
					</div>
					<ul class="navbar-nav header-right flex h-full gap-4 justify-between">

						<li class="nav-item flex items-center h-full relative ltr:sm:pl-4 ltr:pl-[.4rem] rtl:sm:pr-4 rtl:pr-[.4rem] notification_dropdown">
							<a id="nav-notification-btn" class="cursor-pointer nav-link relative rounded-full p-[15px] max-xxl:p-2.5 leading-[1] text-lg ai-icon" onclick="javascript:toggleNotifications()">
								<svg class="size-[24px] icon-notification"><use xlink:href="#icon-notification"></use></svg>
								<?php if(isset($notifications[0]['unread_count']) && $notifications[0]['unread_count']>0) :?>
									<span class="notificationCountBadge badge rounded-full absolute text-[0.7rem] ltr:right-0 rtl:left-0 shadow-[0_0_5px_0_rgba(0,0,0,0.1)] top-0 size-[1.3rem] leading-[1.3rem] text-center right-0 text-white bg-red-600">
										<?php echo $notifications[0]['unread_count']?>
									</span>
								<?php endif; ?>
								</a>
							<div style="width: 400px" class="nav-notifications border border-gray-300 bg-white absolute z-[999999999] shadow-[0_0_37px_rgba(8,21,66,0.05)] min-w-[310px] pb-4 mt-0.5 top-[200%] sm:right-0 max-sm:right-0 max-sm:translate-x-[20%] max-lg: translate-y-[-20%] rounded-lg bg-card" x-transition.duration.100ms="" x-show.transition.origin.top.right="open">
								<!--mark as read btn  -->
								<div class="notificationstopbar w-full flex justify-between items-center border-b border-border border-gray-300 p-3 px-4">
									<a class="text-left font-extrabold">Notifications</a>
									<a class="text-right font-semibold cursor-pointer text-gray-500 hover:text-black duration-500" id="mark-notifications" data-id="<?php echo $id?>" data-status="read">Mark all as Read</a>
									<?php 
									echo "<script>
									document.getElementById('mark-notifications').addEventListener('click', function(){
										const userId = this.getAttribute('data-id');
										const status = this.getAttribute('data-status');
										// Perform AJAX request
										fetch('/internmarga/api/mark_notifications.php', {
											method: 'POST',
											headers: {
												'Content-Type': 'application/json',
											},
											body: JSON.stringify({ id: userId, status: status }),
										})
											.then(response => response.json())
											.then(data => {
												if (data.success) {
													//alert('Notification marked as read successfully!');
													const notifications = document.querySelectorAll('.notificationLi');
													notifications.forEach(notification => {
														notification.classList.remove('bg-teal-50');
													});
													const notificationsCountBadge = document.querySelector('.notificationCountBadge');
													if(notificationsCountBadge){
														notificationsCountBadge.remove();
													}			
												} else {
													alert('Failed to update notification: ' + data.error);
												}
											})
											.catch(error => console.error('Error:', error));
											});
									</script>"?>
								</div>
							<div id="DzNotificationDropdown" class="widget-media dz-scroll overflow-y-scroll overflow-x-hidden relative p-4" style="height:350px;">
									<ul class="timeline">
										
									<?php if (!empty($notifications) && is_array($notifications)) : ?>
										<?php foreach ($notifications as $notification) : ?>
											<li class="<?php echo $notification['status']=='unread'?'bg-teal-50':'' ?> notificationLi rounded-lg p-2 mb-3 border-b border-border border-gray-300">
												<div class="timeline-panel flex items-center gap-3 justify-center ">
													<div class="media flex items-center justify-center size-[45px] rounded-xl text-lg text-center overflow-hidden font-bold ltr:mr-2 rtl:ml-2 mr-2">
														<img alt="image" width="50" src="/internmarga/assets/img/internmarga-logo-small.png">
													</div>
													<div class="flex-1">
														<h6 class="mb-1 text-[14px] text-black"><?php echo ($notification['message']); ?></h6>
														<small class="block text-body-text">
														<?php
															// Set timezone to GMT+5:45 (Nepal)
															date_default_timezone_set('Asia/Kathmandu');

															// Create DateTime objects with Nepal timezone
															$createdAt = new DateTime($notification['created_at'], new DateTimeZone('Asia/Kathmandu'));
															$currentDate = new DateTime('now', new DateTimeZone('Asia/Kathmandu'));

															// Calculate time difference
															$diff = $createdAt->diff($currentDate);
															$totalSeconds = $currentDate->getTimestamp() - $createdAt->getTimestamp();

															// Determine display time
															if ($totalSeconds < 60) {
																$displayTime = "Just now";
															} elseif ($totalSeconds < 3600) {
																$minutes = $diff->i;
																$displayTime = $minutes == 1 ? "1 minute ago" : "$minutes minutes ago";
															} elseif ($totalSeconds < 86400) {
																$hours = $diff->h;
																$displayTime = $hours == 1 ? "1 hour ago" : "$hours hours ago";
															} elseif ($diff->days < 2) {
																$days = $diff->days;
																$displayTime = $days == 1 ? "1 day ago" : "$days days ago";
															} else {
																$displayTime = $createdAt->format('F j, Y h:i A');
															}

															// Format the full date for tooltip
															$fullDate = $createdAt->format('F j, Y h:i A');

															// For debugging
															#echo "Created at (Nepal time): " . $createdAt->format('Y-m-d h:i A') . "<br>";
															#echo "Current time (Nepal time): " . $currentDate->format('Y-m-d h:i A') . "<br>";
															#echo "Time difference: $displayTime<br>";
																												
															// Output the final result with tooltip
															echo "<span title='$fullDate'>$displayTime</span>";
															?>
														</small>
													</div>
												</div>
											</li>
										<?php endforeach; ?>
									<?php else : ?>
										<h6 class="text-center py-36">No Notifications</h6>
									<?php endif; ?>

										<!-- <li>
											<div class="timeline-panel flex items-center pb-[15px] mb-[15px] border-b border-border">
												<div class="media flex items-center justify-center size-[45px] rounded-xl text-lg text-center overflow-hidden font-bold ltr:mr-2 rtl:ml-2 mr-2">
													<img alt="image" width="50" src="/internmarga/assets/img/internmarga-logo-small.png">
												</div>
												<div class="flex-1">
													<h6 class="mb-1">Congrats you're selected as an intern in Tesla</h6>
													<small class="block text-body-text">19 October 2024 - 02:26 PM</small>
												</div>
											</div>
										</li>
										<li>
											<div class="timeline-panel flex items-center pb-[15px] mb-[15px] border-b border-border">
												<div class="media flex items-center justify-center size-[45px] rounded-xl text-lg text-center overflow-hidden font-bold ltr:mr-2 rtl:ml-2 mr-2">
													<img alt="image" width="50" src="/internmarga/assets/img/internmarga-logo-small.png">
												</div>
												<div class="flex-1">
													<h6 class="mb-1">Mr. Himal the Boss sent you a message</h6>
													<small class="block text-body-text">17 October 2024 - 01:11 PM</small>
												</div>
											</div>
										</li> -->

									</ul>
								</div>
								<a class="dropdown-item text-[15px] pt-[10px] px-[20px] text-center block border-t border-gray-300  border-border text-primary text-red-700" href="/internmarga/dashboard/<?php echo $_SESSION['role'] ?>/notifications">See all notifications ➜</a>
							</div>
						</li>
						<li class="nav-item flex items-center h-full relative ltr:sm:pl-4 ltr:pl-[.4rem] rtl:sm:pr-4 rtl:pr-[.4rem] notification_dropdown">
							<a class="nav-link relative rounded-full p-[15px] max-xxl:p-2.5 leading-[1] text-lg ai-icon" href="#">
								<svg xmlns="http://www.w3.org/2000/svg" class="size-5" width="23.262" height="24" viewBox="0 0 23.262 24">
									<g id="icon" transform="translate(-1565 90)">
										<path id="setting_1_" data-name="setting (1)" d="M30.45,13.908l-1-.822a1.406,1.406,0,0,1,0-2.171l1-.822a1.869,1.869,0,0,0,.432-2.385L28.911,4.293a1.869,1.869,0,0,0-2.282-.818l-1.211.454a1.406,1.406,0,0,1-1.88-1.086l-.213-1.276A1.869,1.869,0,0,0,21.475,0H17.533a1.869,1.869,0,0,0-1.849,1.567L15.47,2.842a1.406,1.406,0,0,1-1.88,1.086l-1.211-.454a1.869,1.869,0,0,0-2.282.818L8.126,7.707a1.869,1.869,0,0,0,.432,2.385l1,.822a1.406,1.406,0,0,1,0,2.171l-1,.822a1.869,1.869,0,0,0-.432,2.385L10.1,19.707a1.869,1.869,0,0,0,2.282.818l1.211-.454a1.406,1.406,0,0,1,1.88,1.086l.213,1.276A1.869,1.869,0,0,0,17.533,24h3.943a1.869,1.869,0,0,0,1.849-1.567l.213-1.276a1.406,1.406,0,0,1,1.88-1.086l1.211.454a1.869,1.869,0,0,0,2.282-.818l1.972-3.415a1.869,1.869,0,0,0-.432-2.385ZM27.287,18.77l-1.211-.454a3.281,3.281,0,0,0-4.388,2.533l-.213,1.276H17.533l-.213-1.276a3.281,3.281,0,0,0-4.388-2.533l-1.211.454L9.75,15.355l1-.822a3.281,3.281,0,0,0,0-5.067l-1-.822L11.721,5.23l1.211.454A3.281,3.281,0,0,0,17.32,3.151l.213-1.276h3.943l.213,1.276a3.281,3.281,0,0,0,4.388,2.533l1.211-.454,1.972,3.414h0l-1,.822a3.281,3.281,0,0,0,0,5.067l1,.822ZM19.5,7.375A4.625,4.625,0,1,0,24.129,12,4.63,4.63,0,0,0,19.5,7.375Zm0,7.375A2.75,2.75,0,1,1,22.254,12,2.753,2.753,0,0,1,19.5,14.75Z" transform="translate(1557.127 -90)"></path>
									</g>
								</svg>

							</a>
						</li>
						<li class="nav-item flex items-center h-full relative ltr:sm:pl-4 ltr:pl-[.4rem] rtl:sm:pr-4 rtl:pr-[.4rem] header-profile">
							<a id="nav-profile" class="cursor-pointer nav-link flex items-center ltr:2xxl:ml-4 rtl:2xxl:mr-4" onclick="javascript:toggleProfile()">
								<img src="<?php echo $logo?>" class="rounded-lg size-12 max-md:size-10" width="20" alt="">
							</a>
							<div class="nav-profile-dropdown right-0 absolute z-[9] bg-white shadow-[0_0_37px_rgba(8,21,66,0.05)] min-w-[12.5rem] py-[0] mt-0.5 top-full ltr:right-0 rtl:left-0 rounded-lg bg-card translate-y-[-20%]" x-transition.duration.100ms="" x-show.transition.origin.top.right="open">
								<a href="profile" class="dropdown-item block text-left w-full py-4 px-6 text-body-text duration-300 hover:bg-bs-dropdown-color hover:text-primary">
									<svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-red-700 inline-block" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
										<circle cx="12" cy="7" r="4"></circle>
									</svg>
									<span class="ltr:ml-2 rtl:mr-2">Profile </span>
								</a>
								<a href="/internmarga/auth/logout" class="dropdown-item block text-left w-full py-4 px-6 text-body-text duration-300 hover:bg-bs-dropdown-color hover:text-primary">
									<svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-red-700 inline-block" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
										<polyline points="16 17 21 12 16 7"></polyline>
										<line x1="21" y1="12" x2="9" y2="12"></line>
									</svg>
									<span class="ltr:ml-2 rtl:mr-2">Logout </span>
								</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>
		</div>
	</div>


