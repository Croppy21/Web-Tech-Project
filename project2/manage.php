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
		require_once "settings.php";
		
		if(!isset($_SESSION['username'])) {
			header('Location:login.php');
			exit;
    	}
    	
    	// Set default values for sorting
		// Sort ascending by default
		if (!isset($_SESSION['sort_asc'])) {
			$_SESSION['sort_asc'] = TRUE;
		}
		
    	// Sort the EOI ID by default
		if (isset($_POST['col'])) {
			if (isset($_SESSION['sort_col'])) {
				if ($_POST['col'] != $_SESSION['sort_col']) {
					set_session_sort_col();
				} else {
					$_SESSION['sort_asc'] = !$_SESSION['sort_asc'];
				}
			} else {
				set_session_sort_col();
			}
		} else {
			if (!isset($_SESSION['sort_col'])) {
				$_SESSION['sort_col'] = 0;
			}
		}
		
		function set_session_sort_col() {
			$_SESSION['sort_col'] = intval($_POST['col']);
			$_SESSION['sort_asc'] = TRUE;
		}
		
		// Set default value for 'previous query'
		// The previous query variable is used to keep track of what filtering the user has done
		// When changing status or deleting EOIs, the table should remain filtered by whatever previous action the user has done
		// e.g. User views all entries for job ref 'ATCM1', user changes status of EOI #2, table should still only show entries for ATCM1 after making the change
		if (!isset($_SESSION["previous_query"])) {
			$_SESSION["previous_query"] = "SELECT * FROM eoi";
		}
		
		$sort_col = $_SESSION["sort_col"];
		$sort_asc = $_SESSION["sort_asc"];
		
    	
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

		<a hreflang='en' target='_self' title='To Management Login' href='login.php'>Login with a different account</a>
		<br>
		<?php
			$conn = mysqli_connect($host, $user, $pwd, $sql_db);
			if(!$conn){
				die("Database connection failed: " . mysqli_connect_error);
			}
			$username = $_SESSION['username'];
			$query = "SELECT * FROM managers WHERE username = '$username'";
			$result = mysqli_query($conn, $query);
			$person = mysqli_fetch_assoc($result);
			if($person['admin'] == '1'){ 
				echo "<a hreflang='en' target='_self' title='To Management Registration' href='register.php'>Register new manager</a><br>"; 
			} 
			mysqli_close($conn);
		?>
		<a hreflang='en' target='_self' title='Logout of management' href='logout.php'>Log out</a>
	</aside>
	
	<!-- Perform the SQL Query -->
	<?php
		$dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);
		if ($dbconn) {
			$error = TRUE;

			$query = $_SESSION['previous_query'] . generate_sort_query($sort_col, $sort_asc);
			if (isset($_POST['request'])) {

				switch ($_POST['request']) {
					case "view-all":
						$query = "SELECT * FROM eoi" . generate_sort_query($sort_col, $sort_asc);
						$error = FALSE;
						break;

					case "view-by-position":
						if (isValidInput($_POST['view-reference'])) {
							$reference = mysqli_real_escape_string($dbconn, $_POST['view-reference']);
							$query = "SELECT * FROM eoi WHERE job_ref = '$reference'" . generate_sort_query($sort_col, $sort_asc);
							
							$error = FALSE;
						}
						break;

					case "search-applicant":
						if (isValidInput($_POST['fname']) or isValidInput($_POST['lname']))  {
							$fname = (isValidInput($_POST['fname'])) ? mysqli_real_escape_string($dbconn, $_POST['fname']) : NULL;
							$lname = (isValidInput($_POST['lname'])) ? mysqli_real_escape_string($dbconn, $_POST['lname']) : NULL;
							
							$fname_query = $fname ? "first_name = '$fname'" : NULL;
							$lname_query = $lname ? "last_name = '$lname'" : NULL;

							if ($fname_query and $lname_query) {
								$query = "SELECT * FROM eoi WHERE $fname_query AND $lname_query" . generate_sort_query($sort_col, $sort_asc);
							} else {
								$query = "SELECT * FROM eoi WHERE $fname_query $lname_query" . generate_sort_query($sort_col, $sort_asc);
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
							$query = $_SESSION['previous_query'] . generate_sort_query($sort_col, $sort_asc);
							$error = FALSE;
						}
						break;

					case "delete":
						if (isValidInput($_POST['del-reference'])) {
							$reference = mysqli_real_escape_string($dbconn, $_POST['del-reference']);
							$query = "DELETE FROM eoi WHERE job_ref = '$reference'";
							$result = mysqli_query($dbconn, $query);
							$query = $_SESSION['previous_query'] . generate_sort_query($sort_col, $sort_asc);
							$error = FALSE;
						}

						break;
						
					default:
						// Invalid reference
						break;
				}
			}
			// Assigning the previous query
			// explode() splits a string by another string, and is used here to remove the sorting from the query
			// Learnt from https://www.php.net/manual/en/function.explode.php
			$_SESSION['previous_query'] = explode("ORDER", $query)[0];
			
			// str_replace from https://www.php.net/manual/en/function.str-replace.php
			$entry_count_query = str_replace("*", "COUNT(*)", $_SESSION["previous_query"]);
			$entry_count = "An error has occurred. Please try again.";
			
			$dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);
			if ($dbconn) {
				$count_result = mysqli_query($dbconn, $entry_count_query);
				if ($count_result) {
					$entry_count = mysqli_fetch_assoc($count_result)["COUNT(*)"];
				}
			}
			
			$result = mysqli_query($dbconn, $query);
			
			
		} else {
			echo "<p>Unable to connect to DB</p>";
		}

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
		
		function generate_sort_query($sort_col, $sort_asc) {
			$order = "DESC";
			if ($sort_asc) {
				$order = "ASC";
			}
			return " ORDER BY " . $sort_col + 1 . " " . $order;
		}
	?>


	<main id="manage-main">
		<h2>Manage E.O.I.s</h2>
		<div id="entry-count-cont">
		<?php
			echo "<p>ENTRIES FOUND: " . $entry_count . "</p>";
		?>
		</div>

		<section id="menu-options-section">
			<table id="eoi-table">
				<tr>
				<!-- SYMBOLS for copy paste: ▲ ▼ ▬-->
				
					<?php
						$headers = ["EOI ID", "JOB REFERENCE", "FIRSTNAME", "LASTNAME",
							"D.O.B.", "GENDER", "STREET ADDRESS", "SUBURB", "STATE", "POSTCODE",
							"EMAIL ADDRESS", "PHONE NUMBER", "SKILL 1", "SKILL 2", "SKILL 3", 
							"SKILL 4", "SKILL 5", "SKILL 6", "OTHER SKILLS", "STATUS", "CREATED AT"
						];
						
						// Echo each header for the table
						// Each header is broken into 3 parts:
						// 1. General html setup + the text of the header
						// 2. Sort mode
						// 3. General html closing tags
						for ($i = 0; $i < count($headers); $i++) {
							
							// Part 1
							echo "<th> 
								<div class='th-cont'>
									<form action='manage.php' method='POST'>
									<input class='sort-btn' type='submit' value='" . $headers[$i] . "&nbsp;&nbsp;&nbsp;";
								
							// Part 2
							// Checking if the current column is the one being sorted
							if ($i == $sort_col) {
								// Check which way to sort
								if ($sort_asc) {
									echo "▼";
								} else {
									echo "▲";
								}
							} else {
								echo "▬";
							}
							
							// Part 3
							echo "'>
								<input type='hidden' name='col' value='" . $i . "'>
								</form><p></p>
								</div>
								</th>";
						}
					?>			
				
				</tr>
				
				<?php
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
				?>


			</table>
			

		</section>
	
	</main>

	</div>



	<?php include 'footer.inc'; ?>
</body>

</html>