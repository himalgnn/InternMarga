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
		";	


	$result = mysqli_query($conn,$sql);
	while($row = mysqli_fetch_assoc($result)){
		$notifications[] = $row;

	}

}
?>

<div 
    class="border border-gray-300 lg:w-3/4 sm:w-full bg-white shadow-[0_0_37px_rgba(8,21,66,0.05)] min-w-[310px] pb-4 mt-0.5 top-full sm:right-0 max-sm:right-0 rounded-lg bg-card "
    x-transition.duration.100ms="" x-show.transition.origin.top.right="open">
    <!--mark as read btn  -->
    <div class="notificationstopbar w-full flex justify-between items-center border-b border-gray-300 border-border p-3 px-4">
        <a class="text-left font-semibold cursor-pointer text-gray-500 hover:text-black duration-500"
            id="mark-notifications-page" data-id="<?php echo $id ?>" data-status="read">Mark all as Read</a>
        <?php
        echo "<script>
                    document.getElementById('mark-notifications-page').addEventListener('click', function(){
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
                </script>" ?>
    </div>
    <div class="widget-media dz-scroll overflow-y-scroll overflow-x-hidden relative p-4 min-h-[200px]">
        <ul class="timeline">

            <?php if (!empty($notifications) && is_array($notifications)): ?>
                <?php foreach ($notifications as $notification): ?>
                    <li
                        data-userid="<?php echo $notification['user_id'] ?>" data-notifid="<?php echo $notification['id'] ?>"
                        class="<?php echo $notification['status'] == 'unread' ? 'bg-teal-50' : '' ?> notificationLi last:mb-16 rounded-lg p-2 mb-3 border-b border-gray-300 border-border">
                        <div class="timeline-panel flex items-center gap-3 justify-center ">
                            <div
                                class="media flex items-center justify-center size-[45px] rounded-xl text-lg text-center overflow-hidden font-bold ltr:mr-2 rtl:ml-2 mr-2">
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
                            <div class="flex justify-center space-x-5">
                                <?php if ($notification['status'] == 'unread') :?>
                                    <!-- <a title="Mark as Read" href="#" class="text-gray-500 hover:text-black duration-500"> 
                                        <svg xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 30 30" width="26px" height="26px"><path d="M 26.980469 5.9902344 A 1.0001 1.0001 0 0 0 26.292969 6.2929688 L 11 21.585938 L 4.7070312 15.292969 A 1.0001 1.0001 0 1 0 3.2929688 16.707031 L 10.292969 23.707031 A 1.0001 1.0001 0 0 0 11.707031 23.707031 L 27.707031 7.7070312 A 1.0001 1.0001 0 0 0 26.980469 5.9902344 z"/></svg>
                                    </a> -->
                                <?php endif; ?>
                                 <!-- Three Dots Button -->
                                <a title="Notification Options" href="#" 
                                class="text-gray-500 hover:text-black duration-500 dropdown-toggle">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" width="24px" height="24px">
                                        <path d="M 8 20 C 4.6875 20 2 22.6875 2 26 C 2 29.3125 4.6875 32 8 32 C 11.3125 32 14 29.3125 14 26 C 14 22.6875 11.3125 20 8 20 Z M 25 20 C 21.6875 20 19 22.6875 19 26 C 19 29.3125 21.6875 32 25 32 C 28.3125 32 31 29.3125 31 26 C 31 22.6875 28.3125 20 25 20 Z M 42 20 C 38.6875 20 36 22.6875 36 26 C 36 29.3125 38.6875 32 42 32 C 45.3125 32 48 29.3125 48 26 C 48 22.6875 45.3125 20 42 20 Z" />
                                    </svg>
                                </a>
                                <!-- Dropdown -->
                                <div class="hidden absolute z-[9999] right-1 mt-8 w-44 bg-white rounded-md shadow-lg ring-1 ring-3-black ring-opacity-5 dropdown-menu">
                                    <!-- Arrow -->
                                    <div class="absolute -top-2 right-6 w-4 h-4 bg-white rotate-45 transform shadow-sm ring-1 ring-gray-200"></div>
                                    <!-- Menu Items -->
                                    <div class="py-1">
                                        <a href="#" class="mark-notification-individual flex gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-black">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="18px" height="18px"><path d="M 26.980469 5.9902344 A 1.0001 1.0001 0 0 0 26.292969 6.2929688 L 11 21.585938 L 4.7070312 15.292969 A 1.0001 1.0001 0 1 0 3.2929688 16.707031 L 10.292969 23.707031 A 1.0001 1.0001 0 0 0 11.707031 23.707031 L 27.707031 7.7070312 A 1.0001 1.0001 0 0 0 26.980469 5.9902344 z"/></svg>
                                            <p class="markAsRead-content">Mark as <?php echo $notification['status'] == 'unread' ? 'Read' : 'Unread' ?></p>
                                        </a>
                                        <a  href="#" class="delete-notification-individual flex gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-black">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" width="18px" height="18px"><path d="M 49 1 C 47.34 1 46 2.34 46 4 C 46 5.66 47.34 7 49 7 L 79 7 C 80.66 7 82 5.66 82 4 C 82 2.34 80.66 1 79 1 L 49 1 z M 24 15 C 16.83 15 11 20.83 11 28 C 11 35.17 16.83 41 24 41 L 101 41 L 101 104 C 101 113.37 93.37 121 84 121 L 44 121 C 34.63 121 27 113.37 27 104 L 27 52 C 27 50.34 25.66 49 24 49 C 22.34 49 21 50.34 21 52 L 21 104 C 21 116.68 31.32 127 44 127 L 84 127 C 96.68 127 107 116.68 107 104 L 107 40.640625 C 112.72 39.280625 117 34.14 117 28 C 117 20.83 111.17 15 104 15 L 24 15 z M 24 21 L 104 21 C 107.86 21 111 24.14 111 28 C 111 31.86 107.86 35 104 35 L 24 35 C 20.14 35 17 31.86 17 28 C 17 24.14 20.14 21 24 21 z M 50 55 C 48.34 55 47 56.34 47 58 L 47 104 C 47 105.66 48.34 107 50 107 C 51.66 107 53 105.66 53 104 L 53 58 C 53 56.34 51.66 55 50 55 z M 78 55 C 76.34 55 75 56.34 75 58 L 75 104 C 75 105.66 76.34 107 78 107 C 79.66 107 81 105.66 81 104 L 81 58 C 81 56.34 79.66 55 78 55 z"/></svg>
                                            Delete Notification
                                        </a>
                                    </div>
                                </div>
                                <?php
                                echo "<script>
                                        document.addEventListener('click', function (event) {
                                    // Close all dropdowns if clicking outside
                                    document.querySelectorAll('.dropdown-menu').forEach((menu) => {
                                        if (!menu.classList.contains('hidden')) {
                                            menu.classList.add('hidden');
                                        }
                                    });

                                    // If clicked on a dropdown toggle, show the corresponding dropdown
                                    if (event.target.closest('.dropdown-toggle')) {
                                        event.preventDefault();
                                        const button = event.target.closest('.dropdown-toggle');
                                        const dropdown = button.nextElementSibling; // Get the corresponding dropdown
                                        dropdown.classList.toggle('hidden');

                                    }
                                });

                                // Mark individual notification as read/unread
                                document.querySelectorAll('.mark-notification-individual').forEach((button) => {
                                    button.addEventListener('click', function (event) {
                                        event.preventDefault();
                                        const userId = this.closest('.notificationLi').getAttribute('data-userid');
                                        const status = this.textContent.includes('Read') ? 'read' : 'unread';
                                        const notificationId = this.closest('.notificationLi').getAttribute('data-notifid');
                                        // Perform AJAX request
                                        fetch('/internmarga/api/mark_notifications.php', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                            },
                                            body: JSON.stringify({ id: userId, status: status, notifid: notificationId }),
                                        })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {

                                                        
                                                    //remove bg-teal-50 class
                                                    const notification = this.closest('.notificationLi');
                                                    if (status === 'read') {
                                                        notification.classList.remove('bg-teal-50');
                                                        this.innerHTML = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30' width='18px' height='18px'><path d='M 26.980469 5.9902344 A 1.0001 1.0001 0 0 0 26.292969 6.2929688 L 11 21.585938 L 4.7070312 15.292969 A 1.0001 1.0001 0 1 0 3.2929688 16.707031 L 10.292969 23.707031 A 1.0001 1.0001 0 0 0 11.707031 23.707031 L 27.707031 7.7070312 A 1.0001 1.0001 0 0 0 26.980469 5.9902344 z'/></svg>
                                                                            <p class='markAsRead-content'>Mark as Unread</p>
                                                                        `;
                                                    } else {
                                                        notification.classList.add('bg-teal-50');
                                                        this.innerHTML = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30' width='18px' height='18px'><path d='M 26.980469 5.9902344 A 1.0001 1.0001 0 0 0 26.292969 6.2929688 L 11 21.585938 L 4.7070312 15.292969 A 1.0001 1.0001 0 1 0 3.2929688 16.707031 L 10.292969 23.707031 A 1.0001 1.0001 0 0 0 11.707031 23.707031 L 27.707031 7.7070312 A 1.0001 1.0001 0 0 0 26.980469 5.9902344 z'/></svg>
                                                                            <p class='markAsRead-content'>Mark as Read</p>
                                                                        `;
                                                    }
                                                   
                                                } else {
                                                    alert('Failed to update notification: ' + data.error);
                                                }
                                            })
                                            .catch(error => console.error('Error:', error));
                                    });
                                });

                                // Delete Notification
                                document.querySelectorAll('.delete-notification-individual').forEach((button) => {
                                    button.addEventListener('click', function (event) {
                                        event.preventDefault();
                                        const userId = this.closest('.notificationLi').getAttribute('data-userid');
                                        const notificationId = this.closest('.notificationLi').getAttribute('data-notifid');
                                        // Perform AJAX request
                                        fetch('/internmarga/api/delete_notification.php', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                            },
                                            body: JSON.stringify({ id: userId, notifid: notificationId }),
                                        })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {

                                                    //Remove the notification from the list
                                                    const notification = this.closest('.notificationLi');
                                                    notification.remove();
                                                   
                                                } else {
                                                    alert('Failed to delete notification: ' + data.error);
                                                }
                                            })
                                            .catch(error => console.error('Error:', error));
                                    });
                                });
                                </script>"
                                ?>
                                <!-- <a title="Delete Notification" href="#" class="text-gray-500 hover:text-black duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 128 128" width="26px" height="26px"><path d="M 49 1 C 47.34 1 46 2.34 46 4 C 46 5.66 47.34 7 49 7 L 79 7 C 80.66 7 82 5.66 82 4 C 82 2.34 80.66 1 79 1 L 49 1 z M 24 15 C 16.83 15 11 20.83 11 28 C 11 35.17 16.83 41 24 41 L 101 41 L 101 104 C 101 113.37 93.37 121 84 121 L 44 121 C 34.63 121 27 113.37 27 104 L 27 52 C 27 50.34 25.66 49 24 49 C 22.34 49 21 50.34 21 52 L 21 104 C 21 116.68 31.32 127 44 127 L 84 127 C 96.68 127 107 116.68 107 104 L 107 40.640625 C 112.72 39.280625 117 34.14 117 28 C 117 20.83 111.17 15 104 15 L 24 15 z M 24 21 L 104 21 C 107.86 21 111 24.14 111 28 C 111 31.86 107.86 35 104 35 L 24 35 C 20.14 35 17 31.86 17 28 C 17 24.14 20.14 21 24 21 z M 50 55 C 48.34 55 47 56.34 47 58 L 47 104 C 47 105.66 48.34 107 50 107 C 51.66 107 53 105.66 53 104 L 53 58 C 53 56.34 51.66 55 50 55 z M 78 55 C 76.34 55 75 56.34 75 58 L 75 104 C 75 105.66 76.34 107 78 107 C 79.66 107 81 105.66 81 104 L 81 58 C 81 56.34 79.66 55 78 55 z"/></svg>
                                </a> -->
                             </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <h6 class="text-center py-36">No Notifications</h6>
            <?php endif; ?>


        </ul>
    </div>
</div>