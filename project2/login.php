<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Asha Burdack">
	<meta name="description" content="Login to ATCM system management">
	<meta name="keywords" content="cmaa, login, signin, management">
	<title>Management Login</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "login"; ?>
</head>

<body>
    <div class="page-wrapper">

        <?php include 'header.inc'; ?>

        <main id="main_login">
            <!-- Title and description -->
            <h2>Management Login</h2>
            <h3>Please login to access ATCM management</h3>

            <!-- Login form -->
            <form action="process_login.php" method="post" id="login">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" required>
                <br>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <br>
                <input type="submit" value="Sign In">
            </form>

            <?php
                unset($_SESSION['manager_id']);
                // checks if user is booted, if so sends to boot page
                if (isset($_SESSION['user_booted']) && $_SESSION['user_booted'] == true){
                    header('Location:booted.php');
                    exit;
                }
                if(isset($_SESSION['login_error'])) {       // checks for error messages, if so displays errors
                    $error = $_SESSION['login_error'];
                    echo "<p class='error'>" . $error . "</p>";
                    unset($_SESSION['login_error']);        // clears error messages
                }
                if(isset($_SESSION['failed_attempts'])) {   // checks if user has previously failed
                    $failed_attempts = $_SESSION['failed_attempts'];
                    if (5 - $failed_attempts == 1) {        // displays remaining attempts
                        echo "<p class='error'>You have " . (5 - $failed_attempts) . " login attempt remaining</p>";
                    } else {
                        echo "<p class='error'>You have " . (5 - $failed_attempts) . " login attempts remaining</p>";
                    }
                    if ($failed_attempts >= 5) {            // checks if exceeded max attempts
                        $_SESSION['user_booted'] = true;
                        $_SESSION['boot_start_time'] = microtime(true);     // gets the start time of boot status, learnt from: https://www.w3schools.com/php/func_date_microtime.asp
                        unset($_SESSION['failed_attempts']);         // resets attempts
                        header('Location:booted.php');              // sends to boot page
                        exit;
                    }
                }
            ?>
        </main>

        <?php include 'footer.inc'; ?>

    </div>
</body>
</html>
