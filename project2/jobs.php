<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Aaron Dimovski">
	<meta name="description" content="The official job listings page for all open ATCM positions. Work at the industry leading company, and receive exceptional salaries, benefits, and care plans. Join us today!">
	<meta name="keywords" content=" job, position, available, vacancy">
	<title>Jobs</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "jobs"; ?>
</head>

    <!-- Code structure inspired by: Lab 09 – MySQL & PHP -->
    <!-- https://swinburne.instructure.com/courses/64638/pages/week-09-lab-exercise-1-percent-running-sql-queries-and-connecting-php-to-your-database?module_item_id=5001308 -->

<body>
	<div>
		<?php include 'header.inc'; ?>

		<!-- Main heading of jobs page-->
		<div class="h1_jobs">
			<h1 class="h1_jobs">Available Positions</h1>
		</div>

		<!-- A container used to contain the sticky aside -->
		<main>
			<!-- Aside element used for quick naviagtion to available jobs-->
			<aside id="jobs_aside">
				<h2 class="aside_header">Quick Access for</h2>
				<h2 class="aside_header">Current employment oppurtunities:</h2>
				<ol id="aside_ol">
                <?php
                        require_once "settings.php";

                        $dbconn = @mysqli_connect($host, $user, $pwd, $sql_db); // Establishes connection to the MySQL database

                        if ($dbconn) {
                            $query = "SELECT job_ref_no, title FROM jobs ORDER BY job_ref_no"; 
                            $result = mysqli_query($dbconn, $query); // Executes query using the established database connection
                            
                            // Check if query was successfully and if any rows returned, iterates through each row in the database
                            if ($result && mysqli_num_rows($result) > 0) { 
                                // Query results in a MySQL object, coverts each row into an associative array of strings
                                while ($row = mysqli_fetch_assoc($result)) { 
                                    // htmlspecialchars() is used to prevent potential XSS, displays raw text instead of running a script
                                    $job_id = 'job_' . htmlspecialchars($row['job_ref_no']); 
                                    $job_title = htmlspecialchars($row['title']); 
                                    // Each job listing as an ordered list, internal link for access and class for CSS styling
                                    echo "<li> <a href=\"#{$job_id}\" class=\"jobs_link\">{$job_title}</a></li>\n";
                                }
                            } else {
                               // Executes if the query failed or returned no rows
                                echo "<p>There are no jobs to display.</p>";
                            }
                            // Closes the database connection
                            mysqli_close($dbconn);
                        } else {
                            echo "<p>Unable to connect to the database.</p>"; // Executes if database connection failed
                        }
                    ?>
                </ol>
            </aside>

            <!-- Job Position 1: Network Administrator -->
            <!-- Hyperlink to resource for reference, https://www.linkedin.com/jobs/view/4187493257?trk=li_appcast_Global_careers_jobsgtm_a26fdb21-e6c8-4e30-ac01-94f999ffd388_job-dist&utm_medium=jobdist&mcid=6810586802156523523&utm_source=appcast&ePP=CwEAAAGV2WVT73GJbpFzAVikb1o6028yo9kpqiCAcfUzzf9HBWhQiCYjCQi-myZRffvvyzPoCgUoln-wSvmjUiqmKHB59_BlHa63FUPw5A&ccuid=60879276924 -->
	        <!-- Job Position 2: Software Developer -->
            <!-- Hyperlink to resource for reference, https://www.linkedin.com/jobs/view/4187179429?trk=li_appcast_Global_careers_jobsgtm_fa4659c3-0501-447d-878b-e79b6bc5b4d0_job-dist&utm_medium=jobdist&mcid=6810586802156523522&utm_source=appcast&ePP=CwEAAAGV2WCLbjXDzSObNRuCVqBm6f4lUgGy34gLmQQJl2hSgo99F0-Ad_VgRbEbW2rMq8jvkrQk4W9f1l5hXe0GDSOZ7qHKZM79aO9nLg&ccuid=60907199002&original_referer=https%3A%2F%2Fclick.appcast.io%2F -->
                <div id="job_positions">
            <!-- Display of active job listings, including descriptions and other key qualifications/skills -->
<?php
    require_once "settings.php";
        
        $dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);

    if ($dbconn) {
        $query = "SELECT * FROM jobs";
        $result = mysqli_query($dbconn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<section class="jobs" id="job_' . htmlspecialchars($row['job_ref_no']) . '">'; // Generates class for CSS styling and id for hyperlink from aside
                echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
                echo "<h3> ATCM" . htmlspecialchars($row['job_ref_no']) . "</h3>";
                echo "<h3>" . htmlspecialchars($row['company']) . "</h3>";
                echo "<p>&#x1F4CD;" . htmlspecialchars($row['location']) . "</p>";
                echo "<p>&#36;" . htmlspecialchars($row['salary']) . "</p>";
                echo "<h4 class=\"job_desc_h\">Position Description</h4>"; // Slashes to escape a string wrapped in double quotes
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<h4 class=\"job_desc_h\">Key Responsibilities</h4>";
                // Returns an array of strings, ";" is used to split each string
                $responsibilities = explode(";", $row['responsibilities']);  // Iterates through each row in the database
                echo "<ul>";
                    for ($i = 0; $i < count($responsibilities); $i++) { // Executes until it reaches number of elements in array
                echo "<li>" . htmlspecialchars(trim($responsibilities[$i])) . "</li>\n"; // Trim removes any leading or trailing whitespace 
                }
                echo "</ul>";
                echo "<h4 class=\"job_desc_h\">Essential Qualifications</h4>";
                $qualifications = explode(";", $row['qualifications']);
                echo "<ul>";
                    for ($i = 0; $i < count($qualifications); $i++) {
                echo "<li>" . htmlspecialchars(trim($qualifications[$i])) . "</li>\n";
                }
                echo "</ul>";
                echo "<h4 class=\"job_desc_h\">Preferrable Skills</h4>";
                $skills = explode(";", $row['skills']);
                echo "<ul>";
                    for ($i = 0; $i < count($skills); $i++) {
                echo "<li>" . htmlspecialchars(trim($skills[$i])) . "</li>\n";
                }
                echo "</ul>";
                echo '<p>If successful, please contact Hiring Manager: Mack Cropman, <a class="jobs_link" href="mailto:cropmanmack@gmail.com">cropmanmack@gmail.com</a></p>';
                echo '<a href="apply.php" class="jobs_link">Apply Now</a>';
                echo '</section>';
            }
        } else {
            echo "<p>There are no jobs to display.</p>";
        }
        mysqli_close($dbconn);
    } else {
        echo "<p>Unable to connect to the database.</p>";
    }
?>
			</div>
		</main>
		<!-- Footer -->
		<?php include 'footer.inc'; ?>
	</div>
</body>
</html>