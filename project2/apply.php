<?php
session_start();

// Clear old input data from session if 'clear' is present in the URL query string
if (isset($_GET['clear'])) {
	unset($_SESSION['old_inputs']);
	header("Location: apply.php");
	exit();
}

// Retrieve previously submitted form inputs from session if available
$old_inputs = $_SESSION['old_inputs'] ?? [];

// Function to return previously submitted value for an input field, or default if none
function old($key, $old_inputs, $default = '')
{
	if (isset($old_inputs[$key])) {
		if (is_array($old_inputs[$key])) {
			return $old_inputs[$key];
		}
		return htmlspecialchars($old_inputs[$key]);
	}
	return $default;
}

// Function to determine if a checkbox or radio button should be checked based on old inputs
function checked($key, $value, $old_inputs)
{
	if (isset($old_inputs[$key])) {
		if (is_array($old_inputs[$key])) {
			return in_array($value, $old_inputs[$key]) ? 'checked' : '';
		} else {
			return ($old_inputs[$key] === $value) ? 'checked' : '';
		}
	}
	return '';
}

// Function to determine if a <select> option should be marked as selected based on old inputs
function selected($key, $value, $old_inputs)
{
	if (isset($old_inputs[$key]) && $old_inputs[$key] === $value) {
		return 'selected';
	}
	return '';
}

require_once 'settings.php'; // Include database connection settings

$job_references_display_values = [];

// Establish database connection
$conn = new mysqli($host, $user, $pwd, $sql_db);

// Check connection and handle error if any
if ($conn->connect_error) {
	error_log("Connection failed: " . $conn->connect_error);
	$job_ref_error = "Could not load job references. Please try again later.";
} else {
	// Query to fetch job reference numbers from the 'jobs' table, ordered ascending
	$sql = "SELECT job_ref_no FROM jobs ORDER BY job_ref_no ASC";
	$result = $conn->query($sql);

	if ($result) {
		// Loop through results and prepend "ATCM" to each job reference number for display
		while ($row = $result->fetch_assoc()) {
			$full_job_ref = "ATCM" . $row['job_ref_no'];
			$job_references_display_values[] = htmlspecialchars($full_job_ref);
		}
		$result->free();
	} else {
		// Log and set error message if query fails
		error_log("Error fetching job references: " . $conn->error);
		$job_ref_error = "Error fetching job references. Please contact support.";
	}
	$conn->close(); // Close the database connection
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="Author" content="Mack Cropman">
	<meta name="description" content="The offical AusTech CM application page, apply for a rewarding and well paid position with great benefits.">
	<meta name="keywords" content="form, application, job, position, apply, EOI, submit">
	<title>Apply</title>
	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "apply"; ?>
</head>

<body>
	<?php include 'header.inc'; ?> <!-- Include page header -->

	<main>
		<section id="apply-section">
			<h2 id="AppForm_h1">Application Form</h2>
			<p id="Instructions">Please fill out the form below to apply for the job position. <br> All fields are
				required unless otherwise specified.</p>

			<!-- Job application form with POST method and client-side validation disabled -->
			<form id="applicationForm" action="process_eoi.php" method="post" novalidate>
				<!-- Job Details section with job reference dropdown -->
				<fieldset>
					<legend>Job Details</legend>
					<p>Please select valid option below</p>
					<label for="job_ref">Job Reference Number:</label>
					<select id="job_ref" name="job_ref" required>
						<!-- Default disabled option prompting user to select -->
						<option value="" disabled <?= old('job_ref', $old_inputs) === '' ? 'selected' : ''; ?>>-- Please
							Select --</option>
						<?php
						// Populate dropdown with job reference options from database
						foreach ($job_references_display_values as $full_ref) {
							echo "<option value=\"{$full_ref}\" " . selected('job_ref', $full_ref, $old_inputs) . ">{$full_ref}</option>";
						}
						?>
					</select>
				</fieldset>

				<!-- Personal Details section with various input fields -->
				<fieldset>
					<legend>Personal Details</legend>

					<label for="first_name">First Name:</label>
					<input class="apply-input" type="text" id="first_name" name="first_name"
						pattern="[A-Za-z\s'-]{1,20}" maxlength="20" required title="Max 20 alphabetic characters"
						value="<?= old('first_name', $old_inputs) ?>">
					<br><br>

					<label for="last_name">Last Name:</label>
					<input class="apply-input" type="text" id="last_name" name="last_name" pattern="[A-Za-z\s'-]{1,20}"
						maxlength="20" required title="Max 20 alphabetic characters"
						value="<?= old('last_name', $old_inputs) ?>">
					<br><br>

					<?php
					$maxDob = date('Y-m-d', strtotime('-18 years'));
					?>
					<label for="dob">Date of Birth:</label>
					<input type="date" id="dob" name="dob" required max="<?= $maxDob ?>"
						value="<?= old('dob', $old_inputs) ?>">

					<br><br>

					<!-- Gender selection radio buttons -->
					<fieldset id="Gender">
						<legend>Gender:</legend>
						<label class="RadioGender"><input class="apply-input" type="radio" name="gender" value="Male"
								required <?= checked('gender', 'Male', $old_inputs); ?>> Male</label>
						<label class="RadioGender"><input class="apply-input" type="radio" name="gender" value="Female"
								<?= checked('gender', 'Female', $old_inputs); ?>> Female</label>
						<label class="RadioGender"><input class="apply-input" type="radio" name="gender" value="Other"
								<?= checked('gender', 'Other', $old_inputs); ?>> Other</label>
					</fieldset>

					<label for="phone">Phone Number:</label>
					<input class="apply-input" type="tel" id="phone" name="phone" pattern="(\d\s*){8,12}" required
						title="Enter a phone number with 8 to 12 digits and optional spaces"
						value="<?= old('phone', $old_inputs) ?>"><br>

					<label for="email">Email Address:</label>
					<input class="apply-input" type="email" id="email" name="email" required maxlength="50"
						title="must be a valid email address" value="<?= old('email', $old_inputs) ?>">
				</fieldset>

				<br>

				<!-- Address section with street address, suburb, state, and postcode -->
				<fieldset>
					<legend>Address</legend>

					<label for="street_address">Street Address:</label>
					<input class="apply-input" type="text" id="street_address" name="street_address" maxlength="40"
						required pattern="^(?=.*\d)[A-Za-z0-9\s,.'\/#-]{5,40}$"
						title="Must be a valid street address, such as Unit 1, 123 Main St or Flat 5/456 Elm Rd"
						value="<?= old('street_address', $old_inputs); ?>">
					<br><br>

					<label for="suburb_town">Suburb/Town:</label>
					<input class="apply-input" type="text" id="suburb_town" name="suburb_town" maxlength="40"
						pattern="[A-Za-z ]{1,40}" required title="Max 40 alphabetic characters"
						value="<?= old('suburb_town', $old_inputs); ?>">
					<br>

					<label for="state">State:</label>
					<select id="state" name="state" required>
						<!-- Default disabled option prompting user to select -->
						<option value="" disabled <?= old('state', $old_inputs) === '' ? 'selected' : ''; ?>>-- Please
							Select --</option>
						<!-- List of Australian states with selected option persisted -->
						<option value="VIC" <?= selected('state', 'VIC', $old_inputs); ?>>VIC</option>
						<option value="NSW" <?= selected('state', 'NSW', $old_inputs); ?>>NSW</option>
						<option value="QLD" <?= selected('state', 'QLD', $old_inputs); ?>>QLD</option>
						<option value="NT" <?= selected('state', 'NT', $old_inputs); ?>>NT</option>
						<option value="WA" <?= selected('state', 'WA', $old_inputs); ?>>WA</option>
						<option value="SA" <?= selected('state', 'SA', $old_inputs); ?>>SA</option>
						<option value="TAS" <?= selected('state', 'TAS', $old_inputs); ?>>TAS</option>
						<option value="ACT" <?= selected('state', 'ACT', $old_inputs); ?>>ACT</option>
					</select>
					<br>

					<label for="postcode">Postcode:</label>
					<input class="apply-input" type="text" id="postcode" name="postcode" maxlength="4" required
						title="4 digits, valid postcode" pattern="\d{4}" value="<?= old('postcode', $old_inputs); ?>">
					<br>
				</fieldset>

				<!-- Skills section with checkboxes and an optional textarea for other skills -->
				<fieldset id="Skills-group">
					<legend>Skills:</legend>
					<label>
						<input class="apply-input" type="checkbox" id="skill1" name="skills[]"
							value="Excellent problem-solving skills" <?= checked('skills', 'Excellent problem-solving skills', $old_inputs); ?>>
						Excellent problem-solving skills
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill2" name="skills[]"
							value="Ability to manage various projects and tasks simultaneously" <?= checked('skills', 'Ability to manage various projects and tasks simultaneously', $old_inputs); ?>>
						Ability to manage various projects and tasks simultaneously
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill3" name="skills[]"
							value="Strong communication skills, including verbal and written" <?= checked('skills', 'Strong communication skills, including verbal and written', $old_inputs); ?>>
						Strong communication skills, including verbal and written
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill4" name="skills[]"
							value="Work proficiently in a team environment" <?= checked('skills', 'Work proficiently in a team environment', $old_inputs); ?>>
						Work proficiently in a team environment
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill5" name="skills[]"
							value="Attention to detail" <?= checked('skills', 'Attention to detail', $old_inputs); ?>>
						Attention to detail
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill6" name="skills[]"
							value="Professional organisational skills" <?= checked('skills', 'Professional organisational skills', $old_inputs); ?>>
						Professional organisational skills
					</label>
					<br>
					<!-- Checkbox for other skills with associated textarea for additional details -->
					<input class="apply-input" type="checkbox" id="other_skills" name="skills[]" value="Other"
						<?= checked('skills', 'Other', $old_inputs); ?>>
					<label for="other_skills">Other skills:</label>
					<label for="other_skills_text">select to open</label>
					<textarea id="other_skills_text" name="other_skills_text" rows="4" cols="50"
						placeholder="Please describe your other skills here if applicable."><?= old('other_skills_text', $old_inputs); ?></textarea>
				</fieldset>

				<br>

				<!-- Submit and Reset buttons -->
				<div id="button-container">
					<button class="FormButton" type="submit">Apply</button>
					<a href="apply.php?clear=1" class="FormButton">Reset Form</a>
				</div>
			</form>

		</section>
	</main>

	<?php include 'footer.inc'; ?> <!-- Include page footer -->
</body>

</html>
<?php
// Clear old input data and errors from session after form rendering
unset($_SESSION['old_inputs']);
unset($_SESSION['errors']);
?>