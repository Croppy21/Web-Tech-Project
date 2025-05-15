<?php
session_start();
$error = "Invalid request";

if (isset($_POST['request'])) {
	echo '<p>You want to ' . $_POST['request'] . '</p>';

	switch ($_POST['request']) {
		case "view-all":
			echo 'viewing all';
			break;
		case "view-by-position":
			echo 'viewing all in position';
			break;
		case "search-applicant":
			echo 'showing all eois for applicants with this name';
			break;
		case "change-status":
			echo 'changing application status';
			break;
		case "delete":
			echo 'deleting these eois';
			break;
		default:
			echo "invalid request";
			break;
	
	
	
	}
}


?>