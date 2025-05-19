<?php
    session_start();
	include 'settings.php';

    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
    if(!$conn){
        die("Database connection failed: " . mysqli_connect_error);
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Asha Burdack">
	<meta name="description" content="Register ATCM management account">
	<meta name="keywords" content="cmaa, signup, register, management">
	<title>Management Registration</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "register"; ?>
</head>

<body>
	<div class="page-wrapper">
    <?php include 'header.inc'; ?>
	<main id="main_logsign">
		<h2>Management Registration</h2>
		<h3>Register ATCM employees for site management</h3>
		<form action="process_registration.php" method="post">
		<label for="username">Username:</label>
		<input type="text" id="username" name="username" required>
		<br>
		<label for="email">ATCM Email:</label>
		<input type="text" id="email" name="email" required>
		<br>
		<label for="password">Password:</label>
		<input type="text" id="password" name="password" required>
		<br>
		<input type="submit" value="Register">
		</form>

		<?php
			if (!isset($_SESSION['username'])) {
				header('Location:login.php');
        		exit;
			} else {
				$username = $_SESSION['username'];
				$query = "SELECT * FROM managers WHERE username = '$username'";
                $result = mysqli_query($conn, $query);
                $person = mysqli_fetch_assoc($result);

				if ($person['admin'] != '1') {
					header('Location:user_check.php');
        			exit;
				}
			}
			if(isset($_SESSION['success_msg'])) {
				echo "<p>" . $_SESSION['success_msg'][0] . "</p>";
				echo "<p>" . $_SESSION['success_msg'][1] . "</p>";
				echo "<p>" . $_SESSION['success_msg'][2] . "</p>";
				unset($_SESSION['success_msg']);
			}
			if(isset($_SESSION['register_errors'])) {
				$errors = $_SESSION['register_errors'];
				if (count($errors) > 0) {
					echo "<ul>";
					$index = count($errors);
					while ($index > 0){
						echo "<li>" . $errors[$index - 1] . "</li>";
						$index = $index - 1;
					}
					echo "</ul>";
					unset($_SESSION['register_errors']);
				}
			}
			mysqli_close($conn);
		?>
		<br>
		<a hreflang='en' target='_self' title='To Management Login' href='login.php'>Login with a different account</a>
		<br>
        <a hreflang='en' target='_self' title='To EOI Management' href='manage.php'>Back to EOI</a>
		<br>
		<a hreflang='en' target='_self' title='Logout of management' href='logout.php'>Log out</a>
	</main>
    <?php include 'footer.inc'; ?>
	</div>
</body>

</html>