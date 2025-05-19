<?php
    session_start();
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
		<h3>Register for an ATCM management account</h3>
		<form action="process_registration.php" method="post">
		<label for="username">Username:</label>
		<input type="text" id="username" name="username" required>
		<br>
		<label for="email">Company email:</label>
		<input type="text" id="email" name="email" required>
		<br>
		<label for="password">Secure password:</label>
		<!-- <section id="pass_reqs">
			<h4>Requires:</h4>
			<ul>
				<li>At least 6 characters</li>
				<li>At least 1 number</li>
				<li>At least 1 uppercase letter</li>
				<li>At least 1 lowercase letter</li>
			</ul>
		</section> -->
		<input type="text" id="password" name="password" required>
		<br>
		<input type="submit" value="Register">
		</form>

		<?php
			unset($_SESSION['username']);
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
		?>

		<h3>Already have an account? <a hreflang="en" target="_self" title="To management login page" href="login.php">Login page</a></h3>
	</main>
    <?php include 'footer.inc'; ?>
	</div>
</body>

</html>