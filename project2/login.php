<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Asha Burdack">
	<meta name="description" content="Login to ATCM management">
	<meta name="keywords" content="cmaa, login, signin, management">
	<title>Management Login</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "login"; ?>
</head>

<body>
<<<<<<< Updated upstream
    <?php include 'header.inc'; ?>
	<main id="main_logsign">
		<h2>Management Login</h2>
		<h3>Please login to acess ATCM management</h3>
		<form action="process_login.php" method="post">
		<label for="username">Username:</label>
		<input type="text" id="username" name="username" required>
		<br>
		<label for="password">Password:</label>
		<input type="password" id="password" name="password" required>
		<br>
		<input type="submit" value="Sign In">
		</form>
=======
    <div class="page-wrapper">
>>>>>>> Stashed changes

        <?php include 'header.inc'; ?>

        <main id="main_logsign">
            <h2>Management Login</h2>
            <h3>Please login to access ATCM management</h3>

            <form action="process_login.php" method="post">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
                <br>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <br>
                <input type="submit" value="Sign In">
            </form>

            <?php
                unset($_SESSION['username']);
                if(isset($_SESSION['success_msg'])) {
                    echo "<ul><li>" . $_SESSION['success_msg'] . "</li></ul>";
                    unset($_SESSION['success_msg']);
                }
                if(isset($_SESSION['login_errors'])) {
                    $errors = $_SESSION['login_errors'];
                    if (count($errors) > 0) {
                        echo "<ul>";
                        for ($i = count($errors) - 1; $i >= 0; $i--) {
                            echo "<li>" . $errors[$i] . "</li>";
                        }
                        echo "</ul>";
                        unset($_SESSION['login_errors']);
                    }
                }
            ?>

            <h3>Don't have an account? <a href="register.php">Register here</a></h3>
        </main>

        <?php include 'footer.inc'; ?>

    </div>
</body>
</html>
