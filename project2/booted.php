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

<body class="page-wrapper">
    <?php
        session_start();

        include 'header.inc';
        echo "<main>";

        if (isset($_SESSION['user_booted']) && $_SESSION['user_booted'] == true){

            $time_passed = 0;
            $current_time = microtime(true);
            $time_passed = $current_time - $_SESSION['boot_start_time'];

            if ($time_passed >= 300) {
                unset($_SESSION['user_booted']);
                unset($_SESSION['boot_start_time']);
                header('Location:login.php');
                exit;
            } else {
                header("refresh: 10");
            }
            
        } else {
            header('Location:index.php');
            exit;
        }

        echo "<section class='error'>";
        echo "<p>Too many failed attempts</p>";
        echo "<p>Try again later</p>";
        echo "</section>";
        echo "</main>";

        include 'footer.inc';
    ?>
</body>
