<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';

$pageTitle = "Manage Categories";
require '../common/dashnav.php';
require '../common/sidebar.php';

//include the database connection file
require '../../common/conn.php';
if ($conn->connect_error) {
    //console the error message
    // echo "<script>console.log('Connection failed: $conn->connect_error')</script>";
}else{
    //console the success message
    // echo "<script>console.log('Connection successful')</script>";
}
?>


<?php
if (isset($_POST['categoryname']) && isset($_POST['categorydescription'])) {
    $errors = [];
    $categoryname = trim($_POST['categoryname']);
    $categorydescription = trim($_POST['categorydescription']);

    //same logic for editing category
    $editCategoryId = $_POST['edit_category_id'] ?? null;

    // Fetch all existing category names
    $query = "SELECT category_name FROM categories";
    $result = $conn->query($query);

    $isDuplicate = false;
 
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if (strcasecmp($row['category_name'], $categoryname) === 0) {
                $isDuplicate = true;
                break;
            }
        }
    }

    //if the category is being edited, the category name should not be considered as duplicate
    if(isset($editCategoryId)){
        $isDuplicate = false;
    }

    if ($isDuplicate) {
        $errors['failure'] = true;
        $errors['msg'] = "Category name already exists. Please choose a different name.";
    } elseif(strlen($categoryname) > 15 || strlen($categoryname) < 3) {
        $errors['failure'] = true;
        $errors['msg'] = "Category name must be within 3 to 15 characters.";
    } else {
        // Insert category if not duplicate or update if editing
        if(isset($editCategoryId)){
            $query = "UPDATE categories SET category_name = '$categoryname', description = '$categorydescription' WHERE category_id = $editCategoryId";
            if ($conn->query($query) === TRUE) {
                $errors['success'] = true;
                $errors['msg'] = "Category edited successfully.";
            } else {
                $errors['failure'] = true;
                $errors['msg'] = "Failed to edit category. Please try again.";
            }
            
        }else{

            $query = "INSERT INTO categories (category_name, description) VALUES ('$categoryname', '$categorydescription')";
            if ($conn->query($query) === TRUE) {
                $errors['success'] = true;
                $errors['msg'] = "Category added successfully.";
            } else {
                $errors['failure'] = true;
                $errors['msg'] = "Failed to add category. Please try again.";
            }
        }
            
    }

}
?>




<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <!-- <?php echo  '<h4 class="my-5 text-center">Welcome admin to your categories management page</h4>'; ?> -->
        <!-- component -->
<div>
        
     

<?php if (isset($errors['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-sm relative mb-6" role="alert">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline"><?php echo $errors['msg']; ?></span>
        <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 pt-[0.35rem] px-3'>
                    <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                </span>
    </div>
<?php elseif (isset($errors['failure'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-sm relative mb-6" role="alert">
        <strong class="font-bold">Error!</strong>   
        <span class="block sm:inline"><?php echo $errors['msg']; ?></span>
        <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 pt-[0.35rem] px-3'>
                    <svg class='fill-current h-5 w-6 text-red-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                </span>
    </div>
<?php endif; ?>




        <div class="flex flex-col mx-3 lg:flex-row">
            <div class="w-full lg:w-1/3 m-1">
                <form class="w-full bg-white p-6" action="<?php $_SERVER['PHP_SELF']?>" method="POST">
                    <div class="flex flex-wrap -mx-3 mb-6">
                        <div class="w-full md:w-full px-3 mb-6">
                            <label class="py-4 block uppercase tracking-wide text-gray-700 text-sm font-bold mb-2" htmlFor="category_name">Category Details</label>
                            <input class="appearance-none block w-full bg-white text-gray-900 font-medium border border-gray-400 rounded-lg py-3 px-3 leading-tight focus:outline-hidden focus:border-[#98c01d]" type="text" id="categoryname" name="categoryname" placeholder="Category Name" required />
                        </div>
                        <div class="w-full px-3 mb-6">
                            <textarea textarea rows="4" class="appearance-none block w-full bg-white text-gray-900 font-medium border border-gray-400 rounded-lg py-3 px-3 leading-tight focus:outline-hidden focus:border-[#98c01d]"  type="text" id="categorydescription" name="categorydescription" required  placeholder="Category Description"></textarea>
                        </div>                        
                        
                        <div class="w-full md:w-full px-3 mb-6">
                            <button id="categorysubmitbtn" class="cursor-pointer appearance-none block w-full bg-green-700 text-gray-100 font-bold border border-gray-200 rounded-lg py-3 px-3 leading-tight hover:bg-green-600 focus:outline-hidden focus:bg-white focus:border-gray-500"
                            >Add a New Category</button>
                        </div>
                        
                        
                    </div>
                </form>
            </div>
            <div class="w-full lg:w-2/3 m-1 text-lg rounded-md border border-gray-200">
                <div class="overflow-x-auto rounded-lg p-3">
                <table class="table-auto w-full text-center">
    <thead class="text-sm font-semibold uppercase text-gray-800 bg-gray-50 mx-auto">
        <tr>
            <th>SN.</th>
            <th class="p-2">
                <div class="font-semibold">Category</div>
            </th>
            <th class="p-2">
                <div class="font-semibold text-center">Description</div>
            </th>
            <th class="p-2">
                <div class="font-semibold text-center">Action</div>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Fetch categories from the database
        $query = "SELECT category_id, category_name, description FROM categories";
        $result = $conn->query($query);

        // Check if there are categories
        if ($result->num_rows > 0) {
            $sn = 1; // Serial number counter
            while ($row = $result->fetch_assoc()) {
                echo "<tr id='category-{$row['category_id']}' class='category'>
                        <td>{$sn}</td>
                        <td>{$row['category_name']}</td>
                        <td>{$row['description']}</td>
                        <td class='p-2'>
                            <div class='flex justify-center'>
                                <a data-id='{$row['category_id']}' class='category-edit cursor-pointer rounded-md hover:bg-green-100 text-green-600 p-2 flex justify-between items-center'>
                                    Edit
                                </a>
                                <a data-id='{$row['category_id']}'  class='category-delete cursor-pointer rounded-md hover:bg-red-100 text-red-600 p-2 flex justify-between items-center'>
                                    Delete
                                </a>
                                
                            </div>
                        </td>
                    </tr>";
                $sn++;
            }

        } else {
            echo "<tr>
                    <td colspan='4' class='py-6 text-center'>No categories found.</td>
                  </tr>";
        }

        ?>
        <tr><td colspan='4' id="empty-message" class='py-6 hidden text-center'>No categories found.</td></tr>
    </tbody>
</table>

                </div>
            </div>
            
        </div>
        
    </div>
    </div>
</div>








<?php require '../common/footer.php'; ?>