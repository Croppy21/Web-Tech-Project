<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Asha Burdack">
	<meta name="description" content="Documentation of website enhancements">
	<meta name="keywords" content="enhancements, discription, requirements, documentation">
	<title>AusTech</title>

	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "enhancements"; ?>
</head>


<body class="decorated_page">
    <!-- Header -->
	<?php include 'header.inc'; ?>

    <main class="main_general">
        <!-- Page introduction -->
        <section>
            <h2>Enhancements</h2>
            <h3>The following is documentation of the additional features our group has implemented into this website for part 2.</h3>
            <br>
        </section>

		<!-- Enhancements -->
		<?php 
			require_once "settings.php";
			$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

			if($conn){
				$query = "SELECT * FROM enhancements";
        		$result = mysqli_query($conn, $query);

				if ($result && mysqli_num_rows($result) > 0) {
					while ($row = mysqli_fetch_assoc($result)) {
						echo "<section>";
						echo "<h3>" . $row['title'] . "</h3>";
						echo "<p>" . $row['description'] . "</p>";
						echo "</section>";
					}
				} else {
					echo "<h3>There are no enhancments found</h3>";
				}

			} else {
				die("Something went wrong! Try again later.");
			}
		?>
		<section>
			<h3>Enhancment page reads from database?</h3>
			<p>x</p>
		</section>
	</main>

	<!-- Footer -->
	<?php include 'footer.inc'; ?>
</body>

</html>