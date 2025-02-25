<?php
// Define a constant or flag before including the common files to prevent direct url access
define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Internship Vacancies";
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


$vacancies = [];
$companyId = $_SESSION['id'];
$sql = "SELECT v.id, v.title, v.location, v.salary_range, v.employment_type, v.posted_date, v.closing_date, v.status, c.name AS company_name, u.status AS user_status
FROM vacancies v
JOIN company_details c ON v.company_id = c.company_id
JOIN users u ON c.company_id = u.id
WHERE c.company_id = '$companyId'";

$result = $conn->query($sql);   
while ($row = $result->fetch_assoc()) {
    $vacancies[] = $row;
}
$str = json_encode($vacancies);

echo "<script>console.log('Vacancies : ',$str)</script>";

?>

<div class="content-body" style="min-height: 75vh;">
<div class="container-fluid">
				<div class="flex justify-between mb-6 flex-wrap">
					<h3 class="ltr:mr-auto rtl:ml-auto mb-2">List of Internships</h3>
					<div>
					<a href="add_vacancy" class="py-[0.65rem] px-5 rounded-lg bg-red-500 text-white font-medium duration-500 hover:bg-red-700 xl:text-[15px] cursor-pointer inline-block ltr:mr-4 rtl:ml-4">Add a New Internship</a>
					
					</div>
				</div>
				<div class="row">
					<div class="w-full">
						<div class="overflow-x-auto">
							<div>
                                <table class="w-full mb-6 bg-card text-sm text-gray rounded-lg ItemsCheckboxSec dataTable no-footer" id="example5" aria-describedby="example5_info">
								<thead>
                                <tr class="bg-gray-50">
                                    <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark border-none font-medium whitespace-nowrap text-center" rowspan="1" colspan="1" style="width: 45.7125px;">No</th>
                                    <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark text-center border-none font-medium whitespace-nowrap" rowspan="1" colspan="1" style="width: 210.712px;">Position</th>
                                    <!-- <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark border-none font-medium whitespace-nowrap text-center" rowspan="1" colspan="1" style="width: 69.175px;">Type</th> -->
                                    <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark border-none font-medium whitespace-nowrap text-center" rowspan="1" colspan="1" style="width: 102.925px;">Posted Date</th>
                                    
                                    <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark border-none font-medium whitespace-nowrap text-center" rowspan="1" colspan="1" style="width: 94.425px;">Close Date</th>
                                    <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark border-none font-medium whitespace-nowrap text-center" rowspan="1" colspan="1" style="width: 76.0375px;">Status</th>
                                    <th class="py-4 ltr:pl-[15px] rtl:pr-[15px] text-dark border-none font-medium whitespace-nowrap text-center" rowspan="1" colspan="1" style="width: 193.363px;">Actions</th>
                                </tr>

								</thead>
								<tbody>
									
								<?php 
                                foreach ($vacancies as $index => $vacancy) { ?>
								<tr class="hover:bg-gray-50 text-center border-b border-gray-300">
										<td class="py-[.85rem] px-[30px] whitespace-nowrap"><?php echo $index + 1; ?></td>
										<td class="py-[.85rem] px-[15px] whitespace-nowrap cursor-pointer" ><a href="internship-view?id=<?php echo $vacancy['id']?>"><?php echo $vacancy['title'] ?></a></td>
										<!-- <td class="py-[.85rem] px-[15px] whitespace-nowrap text-center border-t border-border">Full-Time</td> -->
										<td class="py-[.85rem] px-[15px] whitespace-nowrap">
                                        <?php
                                                $date=date_create($vacancy['posted_date']);
                                                echo date_format($date,"Y/m/d"); 
                                            ?>
                                        </td>
										<td class="py-[.85rem] px-[15px] whitespace-nowrap">
                                            <?php
                                                $date=date_create($vacancy['closing_date']);
                                                echo date_format($date,"Y/m/d"); 
                                            ?>
                                        </td>
										
										<td class="py-[.85rem] px-[15px] whitespace-nowrap"><span class="inline-block font-semibold px-2.5 leading-[30px] rounded-lg min-w-[23px] min-h-[23px] bg-success-light text-success"><?php echo $vacancy['status'];?></span></td>
										<td class="py-[.85rem] px-[30px] whitespace-nowrap sorting_1">
											<div class="action-buttons flex justify-center">
												<a title="Internship Applications for this Vacancy" href="internship-application?id=<?php echo $vacancy['id']?>" class="mx-1 size-[40px] leading-[40px] rounded-full duration-500 text-center bg-red-800 hover:bg-success btn btn-success light ltr:mr-2 rtl:ml-2">
													<svg xmlns="http://www.w3.org/2000/svg" class="svg-main-icon" width="22px" height="22px" viewBox="0 0 36 32" x="0px" y="0px"><g data-name="Layer 21">
													<path fill="white" d="M24 24.082v-1.649c2.203-1.241 4-4.337 4-7.432 0-4.971 0-9-6-9s-6 4.029-6 9c0 3.096 1.797 6.191 4 7.432v1.649c-6.784 0.555-12 3.888-12 7.918h28c0-4.030-5.216-7.364-12-7.918z"></path>
													<path fill="white" d="M10.225 24.854c1.728-1.13 3.877-1.989 6.243-2.513-0.47-0.556-0.897-1.176-1.265-1.844-0.95-1.726-1.453-3.627-1.453-5.497 0-2.689 0-5.228 0.956-7.305 0.928-2.016 2.598-3.265 4.976-3.734-0.529-2.39-1.936-3.961-5.682-3.961-6 0-6 4.029-6 9 0 3.096 1.797 6.191 4 7.432v1.649c-6.784 0.555-12 3.888-12 7.918h8.719c0.454-0.403 0.956-0.787 1.506-1.146z"></path>
													</svg>

												</a>
												<a title="View this Vacancy" href="internship-view?id=<?php echo $vacancy['id']?>" class="mx-1 size-[40px] leading-[40px] rounded-full duration-500 text-center bg-green-200 hover:bg-success btn btn-success light ltr:mr-2 rtl:ml-2">
													<svg xmlns="http://www.w3.org/2000/svg" class="svg-main-icon" width="24px" height="24px" viewBox="0 0 32 32" x="0px" y="0px"><g data-name="Layer 21"><path d="M29,14.47A15,15,0,0,0,3,14.47a3.07,3.07,0,0,0,0,3.06,15,15,0,0,0,26,0A3.07,3.07,0,0,0,29,14.47ZM16,21a5,5,0,1,1,5-5A5,5,0,0,1,16,21Z" fill="#000000" fill-rule="nonzero"></path><circle cx="16" cy="16" r="3" fill="#000000" fill-rule="nonzero"></circle></g></svg>
												</a>

												<?php if ($vacancy['user_status'] === 'active') : ?>
													<a title="Edit this Vacancy" href="edit-vacancy?id=<?php echo $vacancy['id']?>" class="mx-1 size-[40px] leading-[40px] rounded-full duration-500 text-center bg-blue-50 hover:bg-secondary btn btn-secondary light ltr:mr-2 rtl:ml-2">
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24"></rect>
																<path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>
																<rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>
															</g>
														</svg>
													</a>
													<a title="Delete this Vacancy" href="delete-vacancy?id=<?php echo $vacancy['id']?>" class="mx-1 size-[40px] leading-[40px] rounded-full duration-500 text-center bg-red-100  hover:bg-danger btn btn-danger light">
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<rect x="0" y="0" width="24" height="24"></rect>
																<path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>
																<path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>
															</g>
														</svg>
													</a>
												<?php endif;?>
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