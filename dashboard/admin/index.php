<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Admin Dashboard";
require '../common/dashnav.php';
require '../common/sidebar.php';
require '../../common/conn.php';


$id = $_SESSION['id'];
//Fetch the details of intern, company, category and vacancy count
$sql = "
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'intern') AS intern_count,
        (SELECT COUNT(*) FROM users WHERE role = 'company') AS company_count,
        (SELECT COUNT(*) FROM categories) AS category_count,
        (SELECT COUNT(*) FROM vacancies) AS vacancy_count
";


$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $intern_count = $row['intern_count'];
        $company_count = $row['company_count'];
        $vacancy_count = $row['vacancy_count'];
        $category_count = $row['category_count'];

    }
}


?>
<div class="content-body" style="min-height: 75vh;">
    <div class="container-fluid">
        <?php #echo '<h4 class="my-5 text-center">Welcome admiiiiin</h4>'; ?>

        <section class="container p-6 mx-auto mt-10 space-y-3 light:bg-gray-800 light:text-white">

            <h4 class="text-xl font-bold text-gray-700 capitalize light:text-gray-300 md:text-3xl text-center">📊 Stats for <?php echo $_SESSION['role']?> 📊</h4>
            <p class="text-center light:text-gray-400">Interns, Company and Vacancy Statuses.</p>

            <div class="flex items-center justify-center">
                <div class="grid content-center gap-8 my-8 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2">
                    <!-- cards -->
                    <div class="w-full min-w-[300px] max-w-xs text-center">

                        <a href="monitor-interns">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-blue-700 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $intern_count ?></h2>
                                    <span class="mt-2 text-white">Interns</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="w-full max-w-xs text-center">

                        <a href="monitor-companies">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-green-700 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $company_count ?></h2>
                                    <span class="mt-2 text-white">Companies </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="w-full max-w-xs text-center">

                        <a href="monitor-vacancies">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-yellow-600 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $vacancy_count ?></h2>
                                    <span class="mt-2 text-white">Vacancies</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="w-full max-w-xs text-center">
                        <a href="internship-applications">
                            <div
                                class="object-cover object-center w-full h-48 mx-auto rounded-3xl bg-purple-600 border-4 border-white-200 light:bg-gray-900 light:border-gray-600">
                                <div class="flex flex-col justify-center h-full">
                                    <h2 class="text-6xl text-white"><?php echo $category_count ?></h2>
                                    <span class="mt-2 text-white">Categories</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- View All -->
                </div>
            </div>
            <!-- <div class="text-center">
                <a href="vacancies" class="text-center text-xl py-[0.65rem] px-5 rounded-lg bg-red-700 text-white font-medium duration-500 hover:bg-red-800 xl:text-[15px] cursor-pointer inline-block ltr:mr-4 rtl:ml-4">Add More Internships</a>
            </div> -->
            </section>
    </div>
</div>

<?php require '../common/footer.php' ?>