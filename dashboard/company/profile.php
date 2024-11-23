<?php 
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Company Profile";
require '../common/dashnav.php';
require '../common/sidebar.php';

//include the database connection file
require '../../common/conn.php';
if ($conn->connect_error) {
    //console the error message
    echo "<script>console.log('Connection failed: $conn->connect_error')</script>";
}else{
    //console the success message
    echo "<script>console.log('Connection successful')</script>";
}

//first check whether the session id is set and display in console
// if(isset($_SESSION['id'])){
//     echo "<script>console.log('User ID: ".$_SESSION['id']."')</script>";
// }
$id = $_SESSION['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(!empty($_POST['companyname']) && !empty($_POST['phone']) && !empty($_POST['address']) && !empty($_POST['website']) && !empty($_POST['crn']) && !empty($_POST['description'])){
        echo "<script>console.log('Form data received')</script>";
        //get the form data
        $companyname = $_POST['companyname'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $website = $_POST['website'];
        $crn = $_POST['crn'];
        $description = $_POST['description'];
        // $logo = $_POST['logo'];

        //Console the user of the form data
        echo "<script>console.log('Company name: $companyname, Phone: $phone, Address: $address, Website: $website, CRN: $crn, Description: $description, Logo: $logo')</script>";
        // update the company details table
        
        $sql = "UPDATE company_details SET name='$companyname', phone='$phone', address='$address', website='$website', crn='$crn', description='$description' WHERE company_id='$id'";
        
        //check if the query is successful

        if($conn->query($sql)){
            echo "<script>console.log('Company details updated successfully')</script>";
        }else{
            echo "<script>console.log('Error updating company details: $conn->error')</script>";
        }  
    }else{
        echo "<script>alert('Please fill all the company details');</script>";
    }
}
$sql = "SELECT email FROM users WHERE id='$id'";
$result = $conn->query($sql);
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $email = $row['email'];
}
$sql = "SELECT * FROM company_details WHERE company_id='$id'";
$result = $conn->query($sql);   
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $companyname = $row['name'];
    $phone = $row['phone'];
    $address = $row['address'];
    $website = $row['website'];
    $crn = $row['crn'];
    $description = $row['description'];
    $logo = $row['logo'];
}
?>
<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <?php # echo '<h4 class="my-5 text-center">Welcome company to your profile page</h4>'; ?>

    

<!-- component -->
<section class="max-w-4xl p-6 mx-auto">
    <h1 class="text-xl font-bold capitalize">Complete your profile</h1>
    <form action="<?php $_SERVER['PHP_SELF']?>" method="post" name="profileForm">
        <div class="grid grid-cols-1 gap-6 mt-4 sm:grid-cols-2">
            <div>
                <label class="text-black" for="username">Company Name</label>
                <input name="companyname" id="companyname" type="text" class="outline-none block w-full px-4 py-2 mt-2 text-g border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" value="<?php echo $companyname?$companyname:''?>">
            </div>

            <div>
                <label class="text-black" for="emailAddress">Email Address</label>
                <input name="email" id="emailAddress" type="email" class="outline-none block w-full px-4 py-2 mt-2 text-gray-700 border disabled bg-gray-200 border-gray-300 rounded-md dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" disabled value="<?php echo $email?$email:''?>">
            </div>

            <div>
                <label class="text-black" for="phone">Phone Number</label>
                <input name="phone" id="phone" type="tel" class="block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" value="<?php echo $phone?$phone:''?>">
            </div>

            <div>
                <label class="text-black" for="address">Address</label>
                <input name="address" id="address" type="text" class="block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" value="<?php echo $address?$address:''?>">
            </div>

            <div>
                <label class="text-black" for="website">Company Website</label>
                <input name="website" id="website" type="text" class="block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" value="<?php echo $website?$website:''?>">
            </div>
            
            
            <div>
                <label class="text-black" for="crn">CRN (Company Registration Number)</label>
                <input name="crn" id="crn" type="number" class="block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" value="<?php echo $crn?$crn:''?>">
            </div>
            <div>
                <label class="text-black" for="passwordConfirmation">Company Description</label>
                <textarea name="description" id="textarea" type="textarea" class="h-[130px] block w-full px-4 py-2 mt-2 text-gray-700 border border-gray-300 rounded-md dark:text-black-300 dark:border-gray-600 focus:border-red-500 dark:focus:border-red-500 focus:outline-none focus:ring" value="<?php echo $description?$description:''?>"><?php echo $description?$description:''?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium ">
                Logo
              </label>
              <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                <div class="space-y-1 text-center">
                  <svg class="mx-auto h-12 w-12 text-black" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="flex text-sm text-gray-600">
                    <label for="file-upload" class="relative cursor-pointer rounded-md font-medium text-red-600 hover:text-red-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-red-500">
                      <span class="">Upload a file</span>
                      <!-- <input id="file-upload" name="file-upload" type="file" class="sr-only" name="logo" > -->
                    </label>
                    <p class="pl-1 text-black">or drag and drop</p>
                  </div>
                  <p class="text-xs text-black">
                    PNG, JPG, GIF up to 5MB
                  </p>
                </div>
              </div>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button class="px-6 py-2 leading-5 text-white transition-colors duration-200 transform bg-red-600 rounded-md hover:bg-red-700 focus:outline-none focus:bg-gray-600">Send for Verification</button>
        </div>
    </form>
</section>


    </div>
</div>
<?php require '../common/footer.php'; ?>