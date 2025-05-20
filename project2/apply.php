<?php
session_start();

if (isset($_GET['clear'])) {
	unset($_SESSION['old_inputs']);
	header("Location: apply.php");
	exit();
}

$old_inputs = $_SESSION['old_inputs'] ?? [];

function old($key, $default = '')
{
	global $old_inputs;
	if (isset($old_inputs[$key])) {
		if (is_array($old_inputs[$key])) {
			return $old_inputs[$key];  // for arrays like skills
		}
		return htmlspecialchars($old_inputs[$key]);
	}
	return $default;
}

function checked($key, $value)
{
	global $old_inputs;
	if (isset($old_inputs[$key])) {
		if (is_array($old_inputs[$key])) {
			return in_array($value, $old_inputs[$key]) ? 'checked' : '';
		} else {
			return ($old_inputs[$key] === $value) ? 'checked' : '';
		}
	}
	return '';
}

function selected($key, $value)
{
	global $old_inputs;
	if (isset($old_inputs[$key]) && $old_inputs[$key] === $value) {
		return 'selected';
	}
	return '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="Author" content="Mack Cropman" />
	<meta name="description" content="Application form for job position" />
	<meta name="keywords" content="form, application, job, position, apply, EOI, submit" />
	<title>Apply</title>
	<link rel="icon" href="images/favicon.png" type="image/x-icon" />
	<link rel="stylesheet" type="text/css" href="styles/styles.css" />
	<?php $current_page = "apply"; ?>
</head>

<body>
	<?php include 'header.inc'; ?>

	<main>
		<section id="apply-section">
			<h2 id="AppForm_h1">Application Form</h2>
			<p id="Instructions">Please fill out the form below to apply for the job position. <br /> All fields are
				required unless otherwise specified.</p>

			<form id="applicationForm" action="process_eoi.php" method="post" novalidate>
				<fieldset>
					<legend>Job Details</legend>
					<p>Please select valid option below</p>
					<label for="job_ref">Job Reference Number:</label>
					<select id="job_ref" name="job_ref" required>
						<option value="" disabled <?php echo old('job_ref') === '' ? 'selected' : ''; ?>>-- Please Select
							--</option>
						<option value="ATCM1" <?php echo selected('job_ref', 'ATCM1'); ?>>ATCM1</option>
						<option value="ATCM2" <?php echo selected('job_ref', 'ATCM2'); ?>>ATCM2</option>
					</select>
				</fieldset>

				<fieldset>
					<legend>Personal Details</legend>

					<label for="first_name">First Name:</label>
					<input class="apply-input" type="text" id="first_name" name="first_name"
						pattern="[A-Za-z\s'-]{1,20}" maxlength="20" required title="Max 20 alphabetic characters"
						value="<?php echo old('first_name'); ?>">
					<br><br>

					<label for="last_name">Last Name:</label>
					<input class="apply-input" type="text" id="last_name" name="last_name" pattern="[A-Za-z\s'-]{1,20}"
						maxlength="20" required title="Max 20 alphabetic characters"
						value="<?php echo old('last_name'); ?>">
					<br><br>

					<label for="dob">Date of Birth:</label>
					<input type="date" id="dob" name="dob" required value="<?php echo old('dob'); ?>" />
					<br><br>

					<fieldset id="Gender">
						<legend>Gender:</legend>
						<label><input class="apply-input" type="radio" name="gender" value="Male" required <?php echo checked('gender', 'Male'); ?>> Male</label>
						<label><input class="apply-input" type="radio" name="gender" value="Female" <?php echo checked('gender', 'Female'); ?>> Female</label>
						<label><input class="apply-input" type="radio" name="gender" value="Other" <?php echo checked('gender', 'Other'); ?>> Other</label>
					</fieldset>

					<label for="phone">Phone Number:</label>
					<input type="tel" id="phone" name="phone" pattern="(\d\s*){8,12}" required
						title="Enter a phone number with 8 to 12 digits and optional spaces"
						value="<?php echo old('phone'); ?>"><br>


					<label for="email">Email Address:</label>
					<input class="apply-input" type="email" id="email" name="email" required maxlength="50"
						title="must be a valid email address" value="<?php echo old('email'); ?>">
				</fieldset>

				<br>

				<fieldset>
					<legend>Address</legend>

					<label for="street_address">Street Address:</label>
					<input class="apply-input" type="text" id="street_address" name="street_address" maxlength="40"
						required pattern="^(?=.*\d)[A-Za-z0-9\s,.'\/#-]{5,40}$"
						title="Must be a valid street address, such as Unit 1, 123 Main St or Flat 5/456 Elm Rd"
						value="<?php echo old('street_address'); ?>">
					<br><br>


					<label for="suburb_town">Suburb/Town:</label>
					<input class="apply-input" type="text" id="suburb_town" name="suburb_town" maxlength="40"
						pattern="[A-Za-z ]{1,40}" required title="Max 40 alphabetic characters"
						value="<?php echo old('suburb_town'); ?>">
					<br>

					<label for="state">State:</label>
					<select id="state" name="state" required>
						<option value="" disabled <?php echo old('state') === '' ? 'selected' : ''; ?>>-- Please Select --
						</option>
						<option value="VIC" <?php echo selected('state', 'VIC'); ?>>VIC</option>
						<option value="NSW" <?php echo selected('state', 'NSW'); ?>>NSW</option>
						<option value="QLD" <?php echo selected('state', 'QLD'); ?>>QLD</option>
						<option value="NT" <?php echo selected('state', 'NT'); ?>>NT</option>
						<option value="WA" <?php echo selected('state', 'WA'); ?>>WA</option>
						<option value="SA" <?php echo selected('state', 'SA'); ?>>SA</option>
						<option value="TAS" <?php echo selected('state', 'TAS'); ?>>TAS</option>
						<option value="ACT" <?php echo selected('state', 'ACT'); ?>>ACT</option>
					</select>
					<br>

					<label for="postcode">Postcode:</label>
					<input class="apply-input" type="text" id="postcode" name="postcode" maxlength="4" required
						title="4 digits, valid postcode" pattern="\d{4}" value="<?php echo old('postcode'); ?>">
					<br>
				</fieldset>

				<fieldset id="Skills-group">
					<legend>Skills:</legend>
					<label>
						<input class="apply-input" type="checkbox" id="skill1" name="skills[]"
							value="Excellent problem-solving skills" <?php echo checked('skills', 'Excellent problem-solving skills'); ?>>
						Excellent problem-solving skills
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill2" name="skills[]"
							value="Ability to manage various projects and tasks simultaneously" <?php echo checked('skills', 'Ability to manage various projects and tasks simultaneously'); ?>>
						Ability to manage various projects and tasks simultaneously
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill3" name="skills[]"
							value="Strong communication skills, including verbal and written" <?php echo checked('skills', 'Strong communication skills, including verbal and written'); ?>>
						Strong communication skills, including verbal and written
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill4" name="skills[]"
							value="Work proficientlly in a team envirnoment" <?php echo checked('skills', 'Work proficientlly in a team envirnoment'); ?>>
						Work proficientlly in a team environment
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill5" name="skills[]"
							value="Attention to detail" <?php echo checked('skills', 'Attention to detail'); ?>>
						Attention to detail
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill6" name="skills[]"
							value="Professional organisational skills" <?php echo checked('skills', 'Professional organisational skills'); ?>>
						Professional organisational skills
					</label>
					<br>
					<input class="apply-input" type="checkbox" id="other_skills" name="skills[]" value="Other" <?php echo checked('skills', 'Other'); ?>>
					<label for="other_skills">Other skills:</label>
					<label for="other_skills_text">select to open</label>
					<textarea id="other_skills_text" name="other_skills_text" rows="4" cols="50"
						placeholder="Please describe your other skills here if applicable."><?php echo old('other_skills_text'); ?></textarea>
				</fieldset>

				<br>

				<div id="button-container">
					<button class="FormButton" type="submit">Apply</button>
					<a href="apply.php?clear=1" class="FormButton">Reset Form</a>
				</div>
			</form>

		</section>
	</main>

	<?php include 'footer.inc'; ?>
</body>

</html>
<?php
unset($_SESSION['old_inputs']);
unset($_SESSION['errors']);
?>