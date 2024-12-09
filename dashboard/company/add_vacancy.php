<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Add Vacancy";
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

<div class="content-body" style="min-height: 75vh;">
<div class="container-fluid">
    <div class="flex flex-wrap items-center justify-between mb-6">
        <h3 class="text-xl font-semibold grow-0 shrink-0 basis-auto mb-2">New Internship</h3>
       
    </div>
    <div class="grid grid-cols-1">
        <div class="w-full">
            <div class="bg-white rounded-lg">
                <div class="p-4 sm:p-7.5 flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Company Name
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="Name" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Position
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="Position" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Internship Category
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>
                                <option>QA Analyst</option>
                                <option>IT Manager</option>
                                <option>Systems Analyst</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Internship Type
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>
                                <option>Part-Time</option>
                                <option>Full-Time</option>
                                <option>Remote</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Number of Vacancies
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="number" 
                                placeholder="Vacancies" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Posted Date
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="date" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                                />
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Last Date to Apply
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="date" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                                />
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Close Date
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="date" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                                />
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Select Gender
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Salary From
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="$" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Salary To
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="$" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Country
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="Country" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                State
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="State" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                City
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="City" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Education Level
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                type="text" 
                                placeholder="Education Level" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                    </div>

                    <div class="mb-4 w-full">
                        <label class="block text-gray-700 mb-2">
                            Description
                            <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                        </label>
                        <textarea 
                            rows="5" 
                            placeholder="Enter Internship description" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300 resize-y"
                        ></textarea>
                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-gray-700 mb-2">Status:</label>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    id="activeStatus" 
                                    class="form-radio text-blue-500"
                                >
                                <label for="activeStatus" class="ml-2 text-gray-700">Active</label>
                            </div>
                            <div class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    id="inactiveStatus" 
                                    class="form-radio text-blue-500"
                                >
                                <label for="inactiveStatus" class="ml-2 text-gray-700">Inactive</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 px-4 py-6 flex justify-end space-x-4">
                    <button class="px-4 py-2 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition duration-300">
                        <a href="vacancies">Close</a>
                    </button>
                    <button class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-300">
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php require '../common/footer.php' ?>