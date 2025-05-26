<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Campbell Leishman">
	<meta name="description" content="View, delete, and register all managers of the ATCM system">
	<meta name="keywords" content="cmaa, admin, view, delete, register, management">
	<title>Admin Manager Controls</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "manage"; ?>
</head>

<body>
	<?php
		session_start();
		require_once "settings.php";
		
		if(!isset($_SESSION['manager_id'])) {
			header('Location:login.php');
			exit;
    	}

		// Handle the creation of a new manager

		// Checks if the user accessing the page has admin privileges
		$conn = mysqli_connect($host, $user, $pwd, $sql_db);
		if(!$conn){
			die("Sorry, something went wrong! Try again later.");
		}
		$manager_id = $_SESSION['manager_id'];
		$query = "SELECT * FROM managers WHERE manager_id = '$manager_id'";
		$result = mysqli_query($conn, $query);
		$person = mysqli_fetch_assoc($result);
		if($person['admin'] == '1'){ 
			$_SESSION["admin"] = TRUE; 
		} else {
			header('Location:login.php');
			exit;
		}

		$error = "";
		$duplicate_email = FALSE;

		// Check if POST data is present (and valid)
		if (isset($_POST["email"])) {
			$new_email = mysqli_real_escape_string($conn, $_POST["email"]);

			// filter_var found from https://stackoverflow.com/questions/19522092/should-i-use-filter-var-to-validate-email
			if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
				$error = "Improper email!";

			} else {
				// Check if email is already in table
				$stmt = $conn->prepare("SELECT COUNT(*) FROM `managers` WHERE `email` = ?");
				$stmt->bind_param("s", $new_email);
				$stmt->execute();
				$result = $stmt->get_result();
				if (mysqli_fetch_assoc($result)["COUNT(*)"]) {
					$duplicate_email = TRUE;
				}

			}
		}

		if (isset($_POST["man-password"])) {
			$manager_pwd = $_POST["man-password"];
			// Regex pattern from https://regexr.com/3bfsi
			// Matches 8 chars, uppercase, lowercase, numbers, and special characters
			if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/m', $manager_pwd)) {
				$error = "New password must contain 8 characters, upper and lowercase letters, numbers and symbols";
			}
		}

		if (isset($_POST["admin-password"])) {
			$admin_pwd = $_POST["admin-password"];
		}

		if (isset($_POST["is-admin"])) {
			$is_admin = 1;
		} else {
			$is_admin = 0;
		}

		if (isset($_POST["admin-password"]) and isset($_POST["man-password"]) and isset($_POST["email"]) and !$duplicate_email and empty($error)) {
			// Verify that the admin password is correct
			if (password_verify($admin_pwd, $person['password'])) {
			// if ($admin_pwd == $person['password']) {
				// Create new manager
				$hashed_manager_pwd = password_hash($manager_pwd, PASSWORD_DEFAULT);

				// Prepared statement
				$stmt = $conn->prepare("INSERT INTO `managers`(`email`, `password`, `admin`) VALUES (?,?, $is_admin)");
				$stmt->bind_param("ss", $new_email, $hashed_manager_pwd);
				$stmt->execute();
				$result = $stmt->get_result();				

			} else {
				$error = "Incorrect Password!";
			}
		} 
		
    	
    	// Set default values for sorting
		// Sort ascending by default
		if (!isset($_SESSION['admin_sort_asc'])) {
			$_SESSION['admin_sort_asc'] = TRUE;
		}
		
    	// Sort the Manager ID by default
		if (isset($_POST['col'])) {
			if (isset($_SESSION['admin_sort_col'])) {
				if ($_POST['col'] != $_SESSION['admin_sort_col']) {
					set_session_sort_col();
				} else {
					$_SESSION['admin_sort_asc'] = !$_SESSION['admin_sort_asc'];
				}
			} else {
				set_session_sort_col();
			}
		} else {
			if (!isset($_SESSION['admin_sort_col'])) {
				$_SESSION['admin_sort_col'] = 0;
			}
		}
		
		function set_session_sort_col() {
			$_SESSION['admin_sort_col'] = intval($_POST['col']);
			$_SESSION['admin_sort_asc'] = TRUE;
		}

		$sort_col = $_SESSION["admin_sort_col"];
		$sort_asc = $_SESSION["admin_sort_asc"];

		// Check if a manager has been deleted
		if (isset($_POST['delete'])) {
			$target_id = $_POST['delete'];
			// Make sure the user isn't deleting their aacount
			if ($target_id == $manager_id) {
				$error = "Can't delete the account you're logged into!";
			} else {
				$stmt = $conn->prepare("DELETE FROM `managers` WHERE `manager_id` = ?");
				$stmt->bind_param("i", $target_id);
				$stmt->execute();
				$result = $stmt->get_result();
			}


		}
    	



		mysqli_close($conn);
	?>
	<?php include 'header.inc'; ?>

	<div id="manage-layout">

	
	<aside id="manage-aside">
		<h2>REGISTER NEW MANAGER</h2>
		<p id="instructions">Click heading to complete action.</p>


		<!-- Search for applicant form -->
		<form method="POST" action="admin_manage.php">
			<input class="manage-btn" type="submit" value="REGISTER MANAGER">
			<br>
			<label class="indent" for="new-email">NEW MANAGER EMAIL&colon;</label>
			<input type="text" id="new-email" name="email" placeholder="e.g. john.s@atcm.com.au">
			<br>
			<label class="indent" for="man-password">NEW MANAGER PASSWORD&colon;</label>
			<input type="password" id="man-password" name="man-password">
			<br>
			<label class="indent" for="is-admin">HAS FULL ADMIN PERMISSIONS&colon;</label>
			<input type="checkbox" id="is-admin" name="is-admin">
			<br><br>
			<label class="indent" for="admin-password">YOUR ADMIN PASSWORD&colon;</label>
			<input type="password" id="admin-password" name="admin-password">

			<input type="hidden" name="request" value="search-applicant">
			<?php
				if (!empty($error)) {
					echo "<p class=error>" . $error . "</p>";
					$error = "";
				} elseif ($duplicate_email) {
					echo "<p class=error>Manager already exists!</p>";
					$duplicate_email = false;
				} {
				}

			?>
		</form>
		<hr>	
		<a hreflang='en' target='_self' title='To EOI Management' href='manage.php'>Back to EOI Management</a>
		<br>
		<a hreflang='en' target='_self' title='Logout of management' href='logout.php'>Log out</a>
	</aside>
	
	<!-- Perform the SQL Query -->
	<?php
		$dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);
		if ($dbconn) {
			$query = "SELECT * FROM managers" . generate_sort_query($sort_col, $sort_asc);

			
			// Get the number of entries
			// str_replace from https://www.php.net/manual/en/function.str-replace.php
			$entry_count_query = "SELECT COUNT(*) FROM managers";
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
			echo "<p>Something has gone wrong! Please try again later.</p>";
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
		<h2>All Managers</h2>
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
						$headers = ["MANAGER ID", "EMAIL", "HAS ADMIN PRIVILEGE"];
						
						// Echo each header for the table
						// Each header is broken into 3 parts:
						// 1. General html setup + the text of the header
						// 2. Sort mode
						// 3. General html closing tags
						for ($i = 0; $i < count($headers); $i++) {
							
							// Part 1
							echo "<th>SORT: 
								<div class='th-cont'>
									<form action='admin_manage.php' method='POST'>
									<input class='sort-btn' type='submit' value='" . $headers[$i] . "&nbsp;&nbsp;&nbsp;";
								
							// Part 2
							// Checking if the current column is the one being sorted
							if ($i == $sort_col) {
								// Check which way to sort
								if ($sort_asc) {
									echo "▲";
								} else {
									echo "▼";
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

						echo "<th><p id='del-header'>DELETE</p></th>"
					?>			
				</tr>
				
				<?php
					if ($result) {
						if (mysqli_num_rows($result) > 0) {
							while ($row = mysqli_fetch_assoc($result)) {
								echo "<tr>";
								echo "<td class='eoi-id'>" . $row['manager_id'] . "</td>";
								echo "<td>" . $row['email'] . "</td>";
								// echo "<td " . ((boolval($row['admin']) ? 'class="admin-true"' : 'class="admin-false"')  . ">" . (boolval($row['admin']) ? 'TRUE' : 'FALSE') . "</td>";
								echo "<td class='" . (boolval($row['admin']) ? 'admin-true' : 'admin-false') . "'>" . (boolval($row['admin']) ? 'TRUE' : 'FALSE') . "</td>";
								echo "<td> 
								<form class='delete-form' method='POST' action='admin_manage.php'> 
								<input class='delete-sym' type='submit' value='⌫'>
								<input type='hidden' name='delete' value='" . $row['manager_id'] . "'>
								</form> 
								</td>";
								echo "</tr>";
							}
						} else {
							echo "<tr><td colspan='3'>No entries found, try another option.</td></tr>";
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