<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Campbell Leishman">
	<meta name="description" content="Details about the group who designed the offical ATCM website. Learn who did what, who is who, and about their intrests!">
	<meta name="keywords" content="about, technology, austech, computing, company">
	<title>About Us</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "about"; ?>
</head>

<body>
	<?php include 'header.inc'; ?>

	<!-- Student IDs side bar -->
	<aside id="student-ids">
		<h3>Student IDs</h3>
		<dl>
			<dt>Aaron Dimovski</dt>
			<dd>104550486</dd>

			<dt>Asha Burdack</dt>
			<dd>105932603</dd>

			<dt>Campbell Leishman</dt>
			<dd>105934094</dd>

			<dt>Mack Cropman</dt>
			<dd>104546647</dd>
		</dl>
	</aside>

	<!-- Main article -->
	<article id="about-article">

		<!-- About Us page title -->
		<h2 id="about-us">About Us</h2>
		<p>Here's a quick overview of our group:</p>

		<!-- Section for general group info -->
		<section class="body-section">
			<h3>Group Info</h3>

			<div id="group-info-list" class="panel-holder">

				<!-- Group name panel -->
				<div class="group-info-section panel">
					<dl>
						<dt>Group Name</dt>
						<dd>C.M.A.A.</dd>
					</dl>
				</div>

				<!-- Class time panel -->
				<div class="group-info-section panel">
					<dl>
						<dt>Class</dt>
						<dd>Thu 12:30 - 2:30pm</dd>
					</dl>
				</div>

				<!-- Tutor panel -->
				<div class="group-info-section panel">
					<dl>
						<dt>Our Tutor</dt>
						<dd>Nick</dd>
					</dl>
				</div>
			</div>
		</section>

		<!-- Section for our contributions -->
		<section class="body-section">
			<h3>Our Contributions</h3>

			<div id="contributions-list" class="panel-holder">

				<div class="contribution-section panel">
					<dl>
						<dt>Aaron Dimovski</dt>
						<dd>
							<ul>
								<li><a href="jobs.html">Job Listing page</a></li>
								<li>CSS styling for job listing page</li>
								<li>Accessibility / Responsive styling</li>
								<li>Validation and testing</li>
								<li>Jira Management</li>
								<li>SQL Job datatable</li>
								<li>Dynamic PHP job descriptions</li>
							</ul>
						</dd>
					</dl>
				</div>

				<div class="contribution-section panel">
					<dl>
						<dt>Asha Burdack</dt>
						<dd>
							<ul>
								<li><a href="index.html">Home page</a></li>
								<li>CSS styling for home page</li>
								<li>Accessibility / Responsive styling</li>
								<li>Header and footer</li>
								<li>Validation and testing</li>
								<li>Jira Management</li>
								<li>Web modularisation</li>
								<li>Manager login and registration</li>
								<li>Enhancements page</li>
							</ul>
						</dd>
					</dl>
				</div>

				<div class="contribution-section panel">
					<dl>
						<dt>Campbell Leishman</dt>
						<dd>
							<ul>
								<li><a href="about.html">About page</a></li>
								<li>CSS styling for about page</li>
								<li>Accessibility / Responsive styling</li>
								<li>Validation and testing</li>
								<li>Jira Management</li>
								<li>Mangement page</li>
								<li>CSS styling for Mangement pages</li>
								<li>Dynamic EOI and manager tables</li>
								<li>Admin management</li>
							</ul>
						</dd>
					</dl>
				</div>

				<div class="contribution-section panel">
					<dl>
						<dt>Mack Cropman</dt>
						<dd>
							<ul>
								<li><a href="apply.html">Job Application page</a></li>
								<li>CSS styling for job application page</li>
								<li>Accessibility / Responsive styling</li>
								<li>Validation and testing</li>
								<li>Jira Management</li>
								<li>SQL EOI datatable</li>
								<li>EOI validation and confirmation</li>
							</ul>
						</dd>

					</dl>
				</div>
			</div>
		</section>

		<!-- Section for table and group photo -->
		<section class="body-section">
			<h3>Meet the Team</h3>

			<figure id="group-photo">
				<img src="images/group_photo.jpg" alt="A photo of our group" loading="lazy">
			</figure>

			<div id="individual-info-list">

				<!-- Table of interests -->
				<table id="about-table">
					<caption>Here's some extra info about our team!</caption>

					<thead>
						<tr>
							<th>Name</th>
							<th>Interests</th>
						</tr>
					</thead>

					<tbody>
						<tr>
							<td rowspan="3" class="name-cell">Aaron</td>
							<td>Sport</td>
						</tr>
						<tr>
							<td>Hip-Hop Music</td>
						</tr>
						<tr>
							<td>Astronomy</td>
						</tr>

						<tr>
							<td rowspan="3" class="name-cell">Asha</td>
							<td>Movies</td>
						</tr>
						<tr>
							<td>Video and Board Games</td>
						</tr>
						<tr>
							<td>Random Science</td>
						</tr>

						<tr>
							<td rowspan="3" class="name-cell">Campbell</td>
							<td>Game Development</td>
						</tr>
						<tr>
							<td>Video Games</td>
						</tr>
						<tr>
							<td>Music</td>
						</tr>

						<tr>
							<td rowspan="3" class="name-cell">Mack</td>
							<td>Listening to Music</td>
						</tr>
						<tr>
							<td>Play and Watching Sport</td>
						</tr>
						<tr>
							<td>Video Games</td>
						</tr>
					</tbody>
				</table>

			</div>
		</section>
	</article>

	<!-- Footer -->
	<?php include 'footer.inc'; ?>

</body>

</html>