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
	<?php
		session_start();
		if(!isset($_SESSION['username'])) {
			header('Location:login.php');
			exit;
    	}
	?>



	<?php include 'header.inc'; ?>

	<div id="manage-layout">

	
	<aside id="manage-aside">
		<h2>EOI MANAGEMENT OPTIONS</h2>
		<p id="instructions">Click heading to complete action.</p>
		
		<!-- View All form -->
		<form method="POST" action="manage.php">
			<input class="manage-btn" type="submit" value="VIEW ALL">
			<input type="hidden" name="request" value="view-all">
		</form>
		<hr>

		<!-- By Reference Code form -->
		<form method="POST" action="manage.php">
			<input class="manage-btn" type="submit" value="VIEW BY POSITION">
			<br>
			<label class="indent" for="view-reference">REFERENCE CODE&colon;</label>
			<input type="text" name="view-reference" placeholder="e.g. ATCM1">
			<input type="hidden" name="request" value="view-by-position">
		</form>
		<hr>

		<!-- Search for applicant form -->
		<form method="POST" action="manage.php">
			<input class="manage-btn" type="submit" value="SEARCH FOR APPLICANT">
			<br>
			<label class="indent" for="fname">FIRSTNAME&colon;</label>
			<input type="text" name="fname" placeholder="e.g. John">
			<br>
			<label class="indent" for="lname">LASTNAME&colon;&nbsp;</label>
			<input type="text" name="lname" placeholder="e.g. Smith">
			<input type="hidden" name="request" value="search-applicant">
		</form>
		<hr>

		<!-- Change Status form -->
		<form method="POST" action="manage.php">
			<input class="manage-btn" type="submit" value="CHANGE APPLICATION STATUS">
			<br>
			<label class="indent" for="eoi-id">EOI ID&colon;</label>
			<input type="text" name="eoi-id" placeholder="e.g. 1">
			<br>
			<label class="indent" for="new-status">UPDATED STATUS&colon;&nbsp;</label>
			<select name="new-status" class="manage-text-input">
				<option value="" disabled selected>-- Please Select --</option>
				<option value="New">New</option>
				<option value="Current">Current</option>
				<option value="Final">Final</option>
			</select>
			<input type="hidden" name="request" value="change-status">
		</form>
		<hr>

		<!-- Delete EOIs form -->
		<form method="POST" action="manage.php">
			<input class="manage-btn" type="submit" value="DELETE E.O.I.s BY POSITION">
			<br>
			<label class="indent" for="del-reference">REFERENCE CODE&colon;</label>
			<input type="text" name="del-reference" placeholder="e.g. ATCM1">
			<input type="hidden" name="request" value="delete">
		</form>
		<hr>

	</aside>


	<main id="manage-main">
		<h2>Manage E.O.I.s</h2>

		<section id="menu-options-section">
			<table id="eoi-table">
				<tr>
					<th>EOI ID</th>
					<th>JOB REFERENCE</th>
					<th>FIRSTNAME</th>
					<th>LASTNAME</th>
					<th>D.O.B.</th>
					<th>GENDER</th>
					<th>STREET ADDRESS</th>
					<th>SUBURB</th>
					<th>STATE</th>
					<th>POSTCODE</th>
					<th>EMAIL ADDRESS</th>
					<th>PHONE NUMBER</th>
					<th>SKILL 1</th>
					<th>SKILL 2</th>
					<th>SKILL 3</th>
					<th>SKILL 4</th>
					<th>SKILL 5</th>
					<th>SKILL 6</th>
					<th>OTHER SKILLS</th>
					<th>STATUS</th>
					<th>CREATED AT</th>
				</tr>
				<?php
					require_once "settings.php";
					$dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);
					if ($dbconn) {
						$error = TRUE;

						$query = "SELECT * FROM eoi";
						if (isset($_POST['request'])) {

							switch ($_POST['request']) {
								case "view-all":
									$error = FALSE;
									break;

								case "view-by-position":
									if (isValidInput($_POST['view-reference'])) {
										$reference = mysqli_real_escape_string($dbconn, $_POST['view-reference']);
										$query = "SELECT * FROM eoi WHERE job_ref = '$reference'";
										$error = FALSE;
									}
									break;

								case "search-applicant":
									if (isValidInput($_POST['fname']) or isValidInput($_POST['lname']))  {
										echo isValidInput($_POST['fname']) ? "FNAME SET" : "";
										echo isValidInput($_POST['lname']) ? "LNAME SET" : "";
										$fname = (isValidInput($_POST['fname'])) ? mysqli_real_escape_string($dbconn, $_POST['fname']) : NULL;
										$lname = (isValidInput($_POST['lname'])) ? mysqli_real_escape_string($dbconn, $_POST['lname']) : NULL;
										
										$fname_query = $fname ? "first_name = '$fname'" : NULL;
										$lname_query = $lname ? "last_name = '$lname'" : NULL;

										if ($fname_query and $lname_query) {
											$query = "SELECT * FROM eoi WHERE $fname_query AND $lname_query";
										} else {
											$query = "SELECT * FROM eoi WHERE $fname_query $lname_query";
										}
										$error = FALSE;
									}
									break;

								case "change-status":
									if (isValidInput($_POST['eoi-id']) and isValidInput($_POST['new-status'])) {
										$eoi_id = mysqli_real_escape_string($dbconn, $_POST['eoi-id']);
										$new_status = mysqli_real_escape_string($dbconn, $_POST['new-status']);
										if (!(in_array($new_status, ["New", "Current", "Final"]))) {
											break;
										}

										$query = "UPDATE eoi SET status = '$new_status' WHERE EOInumber = '$eoi_id'";
										$result = mysqli_query($dbconn, $query);
										$query = "SELECT * FROM eoi";
										$error = FALSE;
									}
									break;

								case "delete":
									if (isValidInput($_POST['del-reference'])) {
										$reference = mysqli_real_escape_string($dbconn, $_POST['del-reference']);
										$query = "DELETE FROM eoi WHERE job_ref = '$reference'";
										$result = mysqli_query($dbconn, $query);
										$query = "SELECT * FROM eoi";
										$error = FALSE;
									}

									break;
									
								default:
									// Invalid reference
									break;
							}
						}
							
						$result = mysqli_query($dbconn, $query);
						if ($result) {
							if (mysqli_num_rows($result) > 0) {
								while ($row = mysqli_fetch_assoc($result)) {
									echo "<tr>";
									echo "<td class='eoi-id'>" . $row['EOInumber'] . "</td>";
									echo "<td>" . $row['job_ref'] . "</td>";
									echo "<td>" . $row['first_name'] . "</td>";
									echo "<td>" . $row['last_name'] . "</td>";
									echo "<td>" . $row['dob'] . "</td>";
									echo "<td>" . $row['gender'] . "</td>";
									echo "<td>" . $row['street_address'] . "</td>";
									echo "<td>" . $row['suburb_town'] . "</td>";
									echo "<td>" . $row['state'] . "</td>";
									echo "<td>" . $row['postcode'] . "</td>";
									echo "<td>" . $row['email'] . "</td>";
									echo "<td>" . $row['phone'] . "</td>";
									echo "<td>" . $row['skill1'] . "</td>";
									echo "<td>" . $row['skill2'] . "</td>";
									echo "<td>" . $row['skill3'] . "</td>";
									echo "<td>" . $row['skill4'] . "</td>";
									echo "<td>" . $row['skill5'] . "</td>";
									echo "<td>" . $row['skill6'] . "</td>";
									echo "<td>" . $row['other_skills'] . "</td>";
									echo "<td>" . $row['status'] . "</td>";
									echo "<td>" . $row['created_at'] . "</td>";
									echo "</tr>";
								}
							} else {
								echo "<tr><td colspan='21'>No entries found, try another option.</td></tr>";
							}
							mysqli_close($dbconn);
						} 
					} else {
						echo "<p>Unable to connect to DB</p>";
					}

					// Delete all stored $_POST variables
					$_POST = array();

					function isValidInput($input) {
						if (isset($input)) {
							if (is_string($input)) {
								if ($input != "") {
									return TRUE;
								} else {
									return FALSE;
								}
							} else {
								return TRUE;
							}
						} else {
							return FALSE;
						}
					}

				?>


			</table>
			

		</section>
	
	</main>

	</div>



	<?php include 'footer.inc'; ?>
</body>

</html>