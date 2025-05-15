<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="Author" content="Mack Cropman">
	<meta name="description" content="Application form for job position">
	<meta name="keywords" content="form, application, job, position, apply, submit">
	<title>Apply</title>
	<!-- links -->
	<link rel="icon" href="images/favicon.png" type="image/x-icon">
	<link rel="stylesheet" type="text/css" href="styles/styles.css">
	<?php $current_page = "apply"; ?>
</head>

<body>
	<?php include 'header.inc'; ?>

	<main>
		<section id="apply-section">
			<h2 id="AppForm_h1">Application Form</h2>
			<p id="Instructions">Please fill out the form below to apply for the job position. <br> All fields are
				required unless otherwise specified.</p>

			<form id="applicationForm" action="processEOI.php" method="post" novalidate>
				<fieldset>
					<!-- Job Reference number -->
					<legend>Job Details</legend>
					<p>Please select valid option below</p>
					<label for="job_ref">Job Reference Number:</label>
					<select id="job_ref" name="job_ref" required>
						<option value="" disabled selected>-- Please Select --</option>
						<option value="ATCM1">ATCM1</option>
						<option value="ATCM2">ATCM2</option>
					</select>
				</fieldset>
				<fieldset>
					<legend>Personal Details</legend>
					<!-- First Name -->
					<label for="first_name">First Name:</label>
					<input class="apply-input" type="text" id="first_name" name="first_name"
						pattern="[A-Za-z\s'-]{1,20}" maxlength="20" required title="Max 20 alphabetic characters">
					<br><br>

					<!-- Last Name -->
					<label for="last_name">Last Name:</label>
					<input class="apply-input" type="text" id="last_name" name="last_name" pattern="[A-Za-z\s'-]{1,20}"
						maxlength="20" required title="Max 20 alphabetic characters">
					<br><br>

					<!-- Date of Birth -->
					<label for="dob">Date of Birth:</label>
					<input class="apply-input" type="date" id="dob" max="2007-12-31" name="dob" required
						title="YYY-MM-DD">
					<br><br>

					<!-- Gender selection radio buttons-->
					<fieldset id="Gender">
						<legend>Gender:</legend>
						<label><input class="apply-input" type="radio" name="gender" value="Male" required> Male</label>
						<label><input class="apply-input" type="radio" name="gender" value="Female"> Female</label>
						<label><input class="apply-input" type="radio" name="gender" value="Other"> Other</label>
					</fieldset>

					<!-- Phone Number -->
					<label for="phone">Phone Number:</label>
					<input class="apply-input" type="tel" id="phone" name="phone"
						pattern="^(02|03|04|07|08)[ ]?\d{4}[ ]?\d{4}$" maxlength="13" required
						title="Enter a valid 10-digit Australian phone number with optional spaces (e.g. 04 1234 5678)"><br>


					<!-- Email Address -->
					<label for="email">Email Address:</label>
					<input class="apply-input" type="email" id="email" name="email" required maxlength="50"
						title="must be a valid email address">
				</fieldset>
				<br>
				<fieldset>
					<legend>Address</legend>
					<!-- Street Address -->
					<label for="street_address">Street Address:</label>
					<input class="apply-input" type="text" id="street_address" name="street_address" maxlength="40"
						required pattern="^(Unit\s?\d{1,4}|Flat\s?\d{1,4})?\s?[\d\w\s,]+$"
						title="Must be a valid street address, such as Unit 1, 123 Main St or Flat 5/456 Elm Rd">
					<br>


					<br>

					<!-- Suburb/Town -->
					<label for="suburb_town">Suburb/Town:</label>
					<input class="apply-input" type="text" id="suburb_town" name="suburb_town" maxlength="40"
						pattern="[A-Za-z ]{1,40}" required title="Max 40 alphabetic characters">
					<br>

					<!-- State selection dropdown -->
					<label for="state">State:</label>
					<select id="state" name="state" required>
						<option value="" disabled selected>-- Please Select --</option>
						<option value="VIC">VIC</option>
						<option value="NSW">NSW</option>
						<option value="QLD">QLD</option>
						<option value="NT">NT</option>
						<option value="WA">WA</option>
						<option value="SA">SA</option>
						<option value="TAS">TAS</option>
						<option value="ACT">ACT</option>
					</select>
					<br>

					<!-- Postcode -->
					<!-- Postcode range is 0800 - 7799 from https://simple.wikipedia.org/wiki/Postcodes_in_Australia -->
					<!-- Matches exactly 4 digits in the range of 0800 to 7799 -->


					<!-- Hint messages (only one shows at a time) -->
					<div class="postcode-hint" id="vic-hint">Postcodes in VIC starts with 3XXX or 8XXX.</div>
					<div class="postcode-hint" id="nsw-hint">NSW postcodes have a range of 1000-1999, 2000-2599.
						2619-2899, and 2921-2999.
					</div>
					<div class="postcode-hint" id="qld-hint">QLD postcodes starts with 4XXX or 9XXX.</div>
					<div class="postcode-hint" id="nt-hint">NT postcodes starts with 08XX or 09XX.</div>
					<div class="postcode-hint" id="wa-hint">WA postcodes starts with 6XXX.</div>
					<div class="postcode-hint" id="sa-hint">SA postcodes starts with 5XXX.</div>
					<div class="postcode-hint" id="tas-hint">TAS postcodes start with 7XXX.</div>
					<div class="postcode-hint" id="act-hint">ACT postcodes have a range of 0200-0299, 2600-2618, and
						2900-2920</div>
					<label for="postcode">Postcode:</label>
					<input class="apply-input" type="text" id="postcode" name="postcode" maxlength="4" required
						title="4 digits, valid postcode" pattern="^(0[2-9]\d{2}|[1-7]\d{3}|8\d{3}|9\d{3})$">
					<br>

				</fieldset>

				<!-- Skills -->
				<fieldset id="Skills-group">
					<legend>Skills:</legend>
					<label>
						<input class="apply-input" type="checkbox" id="skill1" name="skills[]"
							value="Excellent problem-solving skills">
						Excellent problem-solving skills
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill2" name="skills[]"
							value="Ability to manage various projects and tasks simultaneously"> Ability to manage
						various projects and tasks simultaneously
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill3" name="skills[]"
							value="Strong communication skills, including verbal and written"> Strong communication
						skills, including verbal and written
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill4" name="skills[]"
							value="Work proficientlly in a team envirnoment"> Work proficientlly in a team
						environment
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill5" name="skills[]"
							value="Attention to detail"> Attention to
						detail
					</label>
					<br>
					<label>
						<input class="apply-input" type="checkbox" id="skill6" name="skills[]"
							value="Professional organisational skills">
						Professional organisational skills
					</label>
					<br>
					<!-- Other skills textarea-->
					<input class="apply-input" type="checkbox" id="other_skills" name="skills[]" value="Other">
					<label for="other_skills">Other skills:</label>
					<label for="other_skills_text">select to open</label>
					<textarea id="other_skills_text" name="other_skills_text" rows="4" cols="50"
						placeholder="Please describe your other skills here if applicable."></textarea>

				</fieldset>
				<br>
				<!-- submission -->
				<div id="button-container">
					<button class="FormButton" type="submit">Apply</button>
					<button class="FormButton" type="reset">Reset</button>
				</div>
			</form>

		</section>
	</main>
	<!-- Footer -->
	<?php include 'footer.inc'; ?>

</body>

</html>