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
    <div class="page-wrapper">

        <?php include 'header.inc'; ?>

        <main id="main_logsign">
            <h2>Management Login</h2>
            <h3>Please login to access ATCM management</h3>

            <form action="process_login.php" method="post">
                <label for="email">Email:</label>
                <input type="text" id="username" name="email" required>
                <br>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <br>
                <input type="submit" value="Sign In">
            </form>

            <?php
                if(isset($_SESSION['login_error'])) {
                    $error = $_SESSION['login_error'];
                    echo "<p class='error'>" . $error . "</p>";
                    unset($_SESSION['login_error']);
                }
            ?>
        </main>

        <?php include 'footer.inc'; ?>

    </div>
</body>
</html>
