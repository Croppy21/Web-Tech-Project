<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Asha Burdack">
	<meta name="description" content="The offical home page of ATCM. Austech Computing and Manufacturing, is an industry leading information technology service provider and hardware developer. Learn about what we do and what we care about.">
	<meta name="keywords" content="home, navigation, menu, welcome, start, company name">
	<title>AusTech</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "index"; ?>
</head>

<!-- Websites used as inspiration for this page: -->
<!-- https://imsx.com.au/ -->
<!-- https://www.vic.gov.au/school-jobs -->

<body class="decorated_page">
	<?php include 'header.inc'; ?>

	<main class="main_general" id="main_home">
		<!-- Groups lefthand content -->
		<div id="lefthand_home">
			<!-- Introduction -->
			<section id="introduction">
				<h2 id="home_page_title">Austech CM</h2>
				<br>
				<h3 id="slogan">The forefront of technological innovation, finding the solutions of the future.</h3>
				<br>
			</section>

			<!-- Who we are -->
			<section id="who_are_we">
				<h2>Who are we?</h2>
				<p>Austech is an industry leading information technology service provider and hardware developer. We
					provide IT services for other companies or independent bodies, including contract work, reviews, and
					labour outsourcing. Austech is also a certified hardware manufacturer, with decades of experience,
					and ongoing research into nanotechnology.</p>
			</section>
		</div>

		<!-- Company Benefits -->
		<section id="benefits">
			<h2>Why Join Us?</h2>
			<p>Not only do you get to be part of one of the world's best IT service providers and researchers, but we
				care about your health, wellbeing, and growth. Thats why working at Austech means:</p>
			<ul>
				<li>Excellent healthcare plans</li>
				<li>Fantastic rates on paid leave</li>
				<li>Modern, well kept, and safe workplaces</li>
				<li>Work-at-home flexibility</li>
				<li>Friendly and inclusive working environment (see our <a title="Company values"
						href="#values">values</a>)</li>
				<li>World class training programs</li>
				<li>Public transport assistance</li>
				<li>Free childcare services</li>
				<li>Company-paid yearly international travel</li>
				<li>Up to &dollar;1000 bonus to spend on personal development</li>
			</ul>

			<!-- Link to job listing page -->
			<p>Sounds good? Check out our <a target="self" title="To Job listing" href="jobs.html">job listing page</a>.
			</p>
		</section>
		<br>

		<!-- Company values -->
		<section id="values">
			<h2>Our Company Values</h2>
			<section id="value_boxes">
				<div>
					<h4 class="value_heading">Respect</h4>
					<p>Respect is our most important core values, it is what allows us to collaborate, communicate and
						open our minds to new ideas. We believe all workplaces should be safe and inclusive places.</p>
				</div>

				<div>
					<h4 class="value_heading">Innovation</h4>
					<p>There are always better, more efficient and effective solutions, in a world that is constantly
						evolving we embrace change and radical thinking.</p>
				</div>

				<div>
					<h4 class="value_heading">Learning and Curiosity</h4>
					<p>We believe that our employees should always have the opportunities to further their skills, and
						diversify their knowledge. Here at Austech we allow every employee the room for growth.</p>
				</div>
			</section>
		</section>
		<br>
	</main>
	<!-- Footer -->
	<?php include 'footer.inc'; ?>
</body>

</html>