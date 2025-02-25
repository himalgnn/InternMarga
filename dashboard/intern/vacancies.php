<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Internship Vacancies";
require '../common/dashnav.php';
require '../common/sidebar.php';

// Include the database connection file
require '../../common/conn.php';



$errors=[];
// Check if the apply button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_internship'])) {
    $internshipId = $_POST['internship_id'];
    $internId = $_SESSION['id'];

    //Check if the intern is suspended or not
    $sql = "SELECT status FROM users WHERE id = {$_SESSION['id']}";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['status'] == 'suspended' || $row['status'] == 'pending' || $row['status'] == 'inactive') {
                echo "<script>window.location.href = '/internmarga/dashboard'</script>";
                exit();
            }
        }
        mysqli_free_result($result);
    }
    
    // Prepare SQL to check if application already exists
    $checkSql = "SELECT * FROM applications 
                 WHERE internship_id = ? AND user_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ii", $internshipId, $internId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows == 0) {
        // Prepare SQL to insert new application
        $insertSql = "INSERT INTO applications 
                      (internship_id, user_id, applied_date, astatus, remarks) 
                      VALUES (?, ?, NOW(), 'Pending', 'New Application')";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("ii", $internshipId, $internId);
        
        if ($insertStmt->execute()) {
            // Redirect with success message
            $errors['success'] = true;
            $errors['msg'] = "Successfully applied to the internship.";
        } else {
            // Redirect with error message
            $errors['failure'] = true;
                $errors['msg'] = "Failed to apply to the internship";
        }
    } else {
       
    }
}

// Original query to fetch vacancies
$internId = $_SESSION['id'];
$sql = "
    SELECT 
        v.id, 
        v.title, 
        v.location, 
        v.salary_range, 
        v.employment_type, 
        v.posted_date, 
        v.closing_date, 
        v.status, 
        c.name AS company_name,
        IF(a.user_id IS NULL, 'Not Applied', a.astatus) AS application_status
    FROM 
        vacancies v
    JOIN 
        company_details c ON v.company_id = c.company_id
    LEFT JOIN 
        applications a ON v.id = a.internship_id AND a.user_id = $internId
";

$result = $conn->query($sql);
$vacancies = [];
while ($row = $result->fetch_assoc()) {
    if ($row['status'] == 'Active') {
        $vacancies[] = $row;
    }
}
?>

<div class="content-body" style="min-height: 75vh;">
<div class="container-fluid">
        <?php if (isset($errors['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-sm relative mb-6" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline"><?php echo $errors['msg']; ?></span>
                <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 py-3'>
                    <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                </span>
            </div>
        <?php elseif (isset($errors['failure'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-sm relative mb-6" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline"><?php echo $errors['msg']; ?></span>
                <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 py-3'>
                    <svg class='fill-current h-5 w-6 text-red-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                </span>
            </div>
        <?php endif; ?>
    <div class="flex justify-between mb-6 flex-wrap">
        <h3 class="ltr:mr-auto rtl:ml-auto mb-2">List of Internships</h3>
    </div>
    
    <div class="row">
        <div class="w-full">
            <div class="overflow-x-auto">
                <table class="w-full mb-6 bg-card text-sm text-gray rounded-lg ItemsCheckboxSec dataTable no-footer" id="example5">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="py-4 text-center">No</th>
                            <th class="py-4 text-center">Position</th>
                            <th class="py-4 text-center">Posted Date</th>
                            <th class="py-4 text-center">Close Date</th>
                            <th class="py-4 text-center">Selection Status</th>
                            <th class="py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    foreach ($vacancies as $index => $vacancy) { ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-[.85rem] px-[30px] whitespace-nowrap text-center border-t border-border">
                                <?php echo $index + 1; ?>
                            </td>
                            <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">
                                <?php echo $vacancy['title'] ?>
                            </td>
                            <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">
                                <?php
                                $date = date_create($vacancy['posted_date']);
                                echo date_format($date, "Y/m/d"); 
                                ?>
                            </td>
                            <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">
                                <?php
                                $date = date_create($vacancy['closing_date']);
                                echo date_format($date, "Y/m/d"); 
                                ?>
                            </td>
                            <td class="py-[.85rem] px-[15px] whitespace-nowrap flex justify-center align-middle border-t border-border">
                
                                <span class="inline-block font-semibold px-2.5 leading-[30px] rounded-lg min-w-[23px] min-h-[23px] 
                                <?php echo $vacancy['application_status'] == 'Not Applied' ? 'bg-yellow-200 text-black' :($vacancy['application_status']=='Selected'?'bg-green-600 text-white':($vacancy['application_status']=='Pending'?'bg-yellow-200 text-black':($vacancy['application_status']==='Interview'?'bg-purple-700 text-white':'bg-red-500 text-white'))); ?>">

                                    <?php echo $vacancy['application_status']; ?>
                                </span>
                            </td>
                            <td class="py-[.85rem] px-[30px] whitespace-nowrap text-center border-t border-border sorting_1">
                                <div class="action-buttons flex justify-center items-center gap-2">
                                    <a href="/internmarga/internship-view?id=<?php echo $vacancy['id']?>" class="px-4mx-1 size-[40px] leading-[40px] rounded-full duration-500 text-center bg-green-100 hover:bg-success btn btn-success light ltr:mr-2 rtl:ml-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="svg-main-icon" width="24px" height="24px" viewBox="0 0 32 32" x="0px" y="0px"><g data-name="Layer 21"><path d="M29,14.47A15,15,0,0,0,3,14.47a3.07,3.07,0,0,0,0,3.06,15,15,0,0,0,26,0A3.07,3.07,0,0,0,29,14.47ZM16,21a5,5,0,1,1,5-5A5,5,0,0,1,16,21Z" fill="#000000" fill-rule="nonzero"></path><circle cx="16" cy="16" r="3" fill="#000000" fill-rule="nonzero"></circle></g></svg>
                                    </a>
                                    
                                    <?php if ($vacancy['application_status'] == 'Not Applied'): ?>
                                    <form method="POST" action="" class="inline-block">
                                        <input type="hidden" name="internship_id" value="<?php echo $vacancy['id']; ?>">
                                        <button type="submit" name="apply_internship" class="bg-green-600 hover:bg-green-700 text-white py-2 px-[1.32rem] rounded-full cursor-pointer">
                                            Apply
                                        </button>
                                    </form>
                                    <?php else: ?>
                                    <span class="text-gray-500 py-2 px-4 rounded-full">Applied</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<?php require '../common/footer.php' ?>