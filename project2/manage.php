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

	<main id="manage-main">
		<h2>Manage E.O.I.s</h2>
		<p>Total EOIs&colon;</p>

		<section id="menu-options-section">

			<a href="" class="manage-grid-item" id="view-all">
				<div>
					<h3>LIST ALL</h3>
				</div>
			</a>

			<div class="manage-grid-item square-cells" id="view-by-ref">
				<form action="https://mercury.swin.edu.au/it000000/formtest.php">
					<h3>List All Applications for a Particular Position</h3>

					<div class="form-grid">
						<label for="reference" class="row1">Enter Job Reference: </label>
						<input type="text" class="row1" name="reference" placeholder="e.g. ATCM1" class="manage-text-input">
					</div>


				</form>
			</div>

			<div class="manage-grid-item square-cells" id="search-applicant">
				<form action="https://mercury.swin.edu.au/it000000/formtest.php">
					<h3>Search For An Applicant</h3>

					<div class="form-grid">
						<label for="fname" class="row1">Firstname: </label>
						<input type="text" class="row1" name="fname" placeholder="e.g. John" class="manage-text-input">

						<label for="lname" class="row2">Lastname: </label>
						<input type="text" class="row2" name="lname" placeholder="e.g. Smith" class="manage-text-input">
					</div>


				</form>
			</div>

			<div class="manage-grid-item square-cells" id="change-status">
				<form action="https://mercury.swin.edu.au/it000000/formtest.php">
					<h3>Change An Application Status</h3>

					<div class="form-grid">
						<label for="eoi-id" class="row1">Enter EOI ID: </label>
						<input type="text" class="row1" name="eoi-id" placeholder="e.g. 1" class="manage-text-input">

						<label for="new-status" class="row2">Updated Status: </label>
						<select name="new-status" class="manage-text-input">
							<option value="" disabled selected>-- Please Select --</option>
							<option value="NEW">New</option>
							<option value="CURRENT">Current</option>
							<option value="FINAL">Final</option>

						</select>
					</div>


				</form>
			</div>

			<div class="manage-grid-item square-cells" id="delete-eois">
				<form action="https://mercury.swin.edu.au/it000000/formtest.php">
					<h3>Delete All EOIs For Job Reference</h3>

					<div class="form-grid">
						<label for="reference" class="row1">Enter Job Reference: </label>
						<input type="text" class="row1" name="reference" placeholder="e.g. ATCM1" class="manage-text-input">
					</div>


				</form>
			</div>

		</section>
	
	</main>



	<?php include 'footer.inc'; ?>
</body>

</html>