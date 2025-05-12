<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Campbell Leishman">
	<meta name="description" content="Manage the current expressions of interest">
	<meta name="keywords" content="cmaa, eoi, expression of interest, management">
	<title>E.O.I. Management</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "manage"; ?>
</head>

<body>
	<?php include 'header.inc'; ?>

	<div id="manage-layout">

	
	<aside id="manage-aside">
		<h2>EOI MANAGEMENT OPTIONS</h2>
		<p id="instructions">Click heading to complete action.</p>
		
		<!-- View All form -->
		<form method="POST" action="https://mercury.swin.edu.au/it000000/formtest.php">
			<input class="manage-btn" type="submit" value="VIEW ALL">
		</form>
		<hr>

		<!-- By Reference Code form -->
		<form method="POST" action="https://mercury.swin.edu.au/it000000/formtest.php">
			<input class="manage-btn" type="submit" value="VIEW BY POSITION">
			<br>
			<label class="indent" for="reference">REFERENCE CODE&colon;</label>
			<input type="text" name="reference" placeholder="e.g. ATCM1">
		</form>
		<hr>

		<!-- Search for applicant form -->
		<form method="POST" action="https://mercury.swin.edu.au/it000000/formtest.php">
			<input class="manage-btn" type="submit" value="SEARCH FOR APPLICANT">
			<br>
			<label class="indent" for="fname">FIRSTNAME&colon;</label>
			<input type="text" name="fname" placeholder="e.g. John">
			<br>
			<label class="indent" for="lname">LASTNAME&colon;&nbsp;</label>
			<input type="text" name="lname" placeholder="e.g. Smith">
		</form>
		<hr>

		<!-- Change Status form -->
		<form method="POST" action="https://mercury.swin.edu.au/it000000/formtest.php">
			<input class="manage-btn" type="submit" value="CHANGE APPLICATION STATUS">
			<br>
			<label class="indent" for="eoi-id">EOI ID&colon;</label>
			<input type="text" name="eoi-id" placeholder="e.g. 1">
			<br>
			<label class="indent" for="new-status">UPDATED STATUS&colon;&nbsp;</label>
			<select name="new-status" class="manage-text-input">
				<option value="" disabled selected>-- Please Select --</option>
				<option value="NEW">New</option>
				<option value="CURRENT">Current</option>
				<option value="FINAL">Final</option>
			</select>
		</form>
		<hr>

		<!-- Delete EOIs form -->
		<form method="POST" action="https://mercury.swin.edu.au/it000000/formtest.php">
			<input class="manage-btn" type="submit" value="DELETE E.O.I.s BY POSITION">
			<br>
			<label class="indent" for="reference">REFEREBCE CODE&colon;</label>
			<input type="text" name="reference" placeholder="e.g. ATCM1">
		</form>
		<hr>

	</aside>


	<main id="manage-main">
		<h2>Manage E.O.I.s</h2>
		<p>Total EOIs&colon;</p>

		<section id="menu-options-section">
			<table id="eoi-table">
				<tr>
					<th>EOI ID</th>
					<th>JOB REFERENCE</th>
					<th>FIRSTNAME</th>
					<th>LASTNAME</th>
					<th>STREET ADDRESS</th>
					<th>SUBURB</th>
					<th>STATE</th>
					<th>POSTCODE</th>
					<th>EMAIL ADDRESS</th>
					<th>PHONE NUMBER</th>
					<th>SKILLS</th>
					<th>OTHER SKILLS</th>
					<th>STATUS</th>
				</tr>


			</table>
			

		</section>
	
	</main>

	</div>



	<?php include 'footer.inc'; ?>
</body>

</html>