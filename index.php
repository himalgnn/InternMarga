<?php

    require 'common/conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternMarga - Homepage</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
     <?php require 'common/navbar.php' ?>

     <div class="hero">
            <div class="hero-content">
                <h1>Connect with Opportunities</h1>
                <p>Navigate the way to your professional future.</p>
                <form action="internships" class="searchForm" method="get">
                    <input type="text" name="search_query" placeholder="Find an Internship" autofocusz> 
                    <button class="btn searchBtn">Search</button>
                </form>
                <!-- <img id="productDesignerCard" src="assets/img/Product-Designer.png" alt="Product Designer">
                <img id="topInternshipsCard" src="assets/img/Top-Internships.png" alt="Top Internships">
                <img id="customerSatisfactionCard" src="assets/img/Customer-Satisfaction.png" alt="Customer Satisfaction">
                <img id="moreEfficientCard" src="assets/img/More-Efficient.png" alt="More Efficient"> -->
            </div>
     </div>
    <div class="cards">
        <h1>Browse by Category</h1>
        <p>Find the internships perfect for you.</p>
        <?php
            $sql = "SELECT * FROM categories";
            $result = mysqli_query($conn, $sql);
            
            while ($row = mysqli_fetch_assoc($result)) {
                // Fetch the count of vacancies for the current category
                $sql_count = "SELECT COUNT(*) as total FROM vacancies WHERE category_id = {$row['category_id']} AND status = 'active' AND closing_date >= CURDATE()";
                $result_count = mysqli_query($conn, $sql_count);
                $row1 = mysqli_fetch_assoc($result_count);
                
                // Display the category and available internships
                echo '<div class="card">
                    <span class="card-left">
                        <!-- <img src="assets/img/marketing.svg" alt="Web Development"> -->
                        <svg class="icon icon-marketing"><use xlink:href="#icon-marketing"></use></svg> 
                    </span>
                    <span class="card-right">
                        <h4>'.$row['category_name'].'</h4>
                        <svg class="icon icon-star"><use xlink:href="#icon-star-full"></use></svg> 
                        <p>'.$row1['total'].' internships available</p>
                    </span>
                </div>';
            }
        ?>

       

    </div>

    <div class="searchAndDiscover">
        <p>Connect. Learn. Grow. Your future starts here.</p>
        <h1>Search and Discover your Internships Here</h1>
    </div>

    <div class="displayInternships">

    <?php 

    // multiple joins for fetching data from multiple tables from company details, and categories

    $sql = "SELECT *, v.id as vacancy_id FROM vacancies v 
            JOIN company_details c ON v.company_id = c.company_id 
            JOIN categories cat ON v.category_id = cat.category_id 
            JOIN users u ON c.company_id = u.id
            WHERE u.status NOT IN ('suspended', 'pending', 'inactive') 
            AND v.status = 'active' 
            AND v.closing_date >= CURDATE()
            LIMIT 3;
            ";
     
     $result = mysqli_query($conn, $sql);
     while ($row = mysqli_fetch_assoc($result)) :?>
            <div class="displayInternships__card">
                <div class="displayInternships__top">
                    <span>
                        <img style="border-radius: 50%" width="43px" height="43px" src='<?php echo $row['logo']?>' alt="Company logo">
                        <h4><?php echo $row['name']?></h4>
                    </span>
                    <h2><?php echo $row['title']?></h2>
                    <span class="internshipsAttribs">
                        <ul>
                            <li><?php echo $row['location']?></li>
                            <li><?php echo $row['employment_type']?></li>
                            <li><?php echo $row['category_name']?></li>
                        </ul>
                    </span>
                    <button class="btn submitBtn applyBtn" onclick="window.location.href=`internship-view?id=<?php echo $row['vacancy_id']?>`">View</button>
                </div>
                    <div class="displayInternships__bottom">
                        <span>Posted at <?php echo date('Y-m-d', strtotime($row['posted_date']))?></span>
                    </div>
            </div>
            <?php endwhile;?>
        
        <!--View more button -->
        
    </div>
    <div style="display:flex;justify-content:center;padding: 20px">

        <a href="/internmarga/internships" class="btn submitBtn "style="text-align: center; color: white; text-decoration:none">View All Internships</a>
    </div>

    <?php require 'common/footer.php' ?>
</body>
</html>