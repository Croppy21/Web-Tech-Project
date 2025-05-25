<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Asha Burdack">
	<meta name="description" content="Too many failed login attempts, you have been booted from the login page.">
	<meta name="keywords" content="login, booted, timeout">
	<title>User Booted from login</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "booted"; ?>
</head>

<body class="page-wrapper">
    <?php
        session_start();

        include 'header.inc';
        echo "<main>";

        if (isset($_SESSION['user_booted']) && $_SESSION['user_booted'] == true){   // checks if the user is currently booted

            // calculated time passed
            $time_passed = 0;
            $current_time = microtime(true);
            $time_passed = $current_time - $_SESSION['boot_start_time'];

            if ($time_passed >= 300) {      // if 5 min have passed, unboots user
                unset($_SESSION['user_booted']);
                unset($_SESSION['boot_start_time']);
                header('Location:login.php');
                exit;
            } else {
                // Refresh page with header: https://www.tutorialrepublic.com/faq/how-to-refresh-a-page-periodically-using-php.php
                header("refresh: 10");      // refreshes boot page, checking the amount of time passed every 10 sec
            }
            
        } else {        // sends user to home page
            header('Location:index.php');
            exit;
        }

        // error messaging to inform user of booted status
        echo "<section class='error'>";
        echo "<p>Too many failed attempts</p>";
        echo "<p>Try again later</p>";
        echo "</section>";
        echo "</main>";

        include 'footer.inc';
    ?>
</body>
