<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="Author" content="Mack Cropman" />
    <meta name="description" content="Application form confirmation" />
    <meta name="keywords" content="form, application, job, position, confirmation" />
    <title>Confirmation</title>
    <link rel="icon" href="images/favicon.png" type="image/x-icon" />
    <link rel="stylesheet" href="styles/styles.css" />
    <?php $current_page = "confirmation"; ?>
</head>

<body>
    <div class="page-wrapper">
        <?php include 'header.inc'; ?>
        <?php
        session_start();

        $submission_successful = false;
        $eoi_number = null;
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit();
        }

        require_once 'settings.php';

        // Connect to database
        $conn = new mysqli($host, $user, $pwd, $sql_db);
        if ($conn->connect_error) {
            $errors[] = "Connection failed: " . htmlspecialchars($conn->connect_error);
        } else {
            // Create table if not exists
            $create_table_sql = "
CREATE TABLE IF NOT EXISTS EOI (
    eoi_number INT AUTO_INCREMENT PRIMARY KEY,
    job_ref VARCHAR(10) NOT NULL,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    street_address VARCHAR(100) NOT NULL,
    suburb_town VARCHAR(40) NOT NULL,
    state VARCHAR(3) NOT NULL,
    postcode VARCHAR(4) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    skill1 VARCHAR(50),
    skill2 VARCHAR(50),
    skill3 VARCHAR(50),
    skill4 VARCHAR(50),
    skill5 VARCHAR(50),
    skill6 VARCHAR(50),
    other_skills TEXT,
    status VARCHAR(20) DEFAULT 'New',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";
            if (!$conn->query($create_table_sql)) {
                $errors[] = "Table creation failed: " . htmlspecialchars($conn->error);
            }
        }


        // Sanitise input function
        function sanitise_input($data)
        {
            $data = trim($data); // Remove extra whitespace
            $data = strip_tags($data); // Strip any HTML tags
            $data = htmlspecialchars($data, ENT_NOQUOTES, 'UTF-8'); // Convert special characters, but allow quotes
            return $data;
        }


        // Validate postcode by state
        function is_postcode_valid_for_state($postcode, $state)
        {
            $postcode = intval($postcode);

            $state_ranges = [
                "VIC" => [[3000, 3999], [8000, 8999]],
                "NSW" => [[1000, 2599], [2619, 2899], [2921, 2999]],
                "QLD" => [[4000, 4999], [9000, 9999]],
                "SA" => [[5000, 5799]],
                "WA" => [[6000, 6797], [6800, 6999]],
                "TAS" => [[7000, 7799]],
                "ACT" => [[200, 299], [2600, 2618]],
                "NT" => [[800, 899], [900, 999]]
            ];

            if (!array_key_exists($state, $state_ranges)) {
                return false;
            }

            foreach ($state_ranges[$state] as $range) {
                if ($postcode >= $range[0] && $postcode <= $range[1]) {
                    return true;
                }
            }
            return false;
        }

        // Only proceed with input validation and database insertion if no connection/table errors
        if (empty($errors)) {
            // Extract and validate inputs
            $job_ref = sanitise_input($_POST['job_ref'] ?? '');
            if (empty($job_ref)) {
                $errors[] = "Job Reference is required.";
            }

            $first_name = sanitise_input($_POST['first_name'] ?? '');
            if (empty($first_name) || !preg_match("/^[A-Za-z\s'-]{1,20}$/", $first_name)) {
                $errors[] = "First Name is required and must contain only letters (max 20).";
            }

            $last_name = sanitise_input($_POST['last_name'] ?? '');
            if (empty($last_name) || !preg_match("/^[A-Za-z\s'-]{1,20}$/", $last_name)) {
                $errors[] = "Last Name is required and must contain only letters (max 20).";
            }

            $dob = sanitise_input($_POST['dob'] ?? '');
            if (empty($dob)) {
                $errors[] = "Date of Birth is required.";
            }

            $allowed_genders = ["Male", "Female", "Other"];
            $gender = sanitise_input($_POST['gender'] ?? '');
            if (!in_array($gender, $allowed_genders)) {
                $errors[] = "Invalid gender selection.";
            }

            $phone = sanitise_input($_POST['phone'] ?? '');

            if (!preg_match("/^[0-9\s]+$/", $phone)) {
                $errors[] = "Phone Number can only contain digits and spaces.";
            } else {
                // Count digits only (ignore spaces)
                $digit_count = strlen(str_replace(' ', '', $phone));
                if ($digit_count < 8 || $digit_count > 12) {
                    $errors[] = "Phone Number must contain between 8 and 12 digits.";
                }
            }


            $email = sanitise_input($_POST['email'] ?? '');
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Valid Email Address is required.";
            }

            $street_address = sanitise_input($_POST['street_address'] ?? '');
            if (empty($street_address) || !preg_match("/^(?=.*\d)[A-Za-z0-9\s,.'\/#-]{5,40}$/", $street_address)) {
                $errors[] = "Valid Street Address required (max 40 characters).";
            }




            $suburb_town = sanitise_input($_POST['suburb_town'] ?? '');
            if (empty($suburb_town) || !preg_match("/^[A-Za-z\s.\'\-]{2,40}$/", $suburb_town)) {
                $errors[] = "Valid Suburb/Town required (max 40 letters).";
            }

            $state = sanitise_input($_POST['state'] ?? '');
            if (empty($state)) {
                $errors[] = "State is required.";
            }

            $postcode = sanitise_input($_POST['postcode'] ?? '');
            if (empty($postcode) || !preg_match("/^\d{4}$/", $postcode)) {
                $errors[] = "A valid 4-digit Postcode is required.";
            } elseif (!empty($state) && !is_postcode_valid_for_state($postcode, $state)) {
                $errors[] = "Postcode does not match the selected state.";
            }

            $skills = $_POST['skills'] ?? [];
            $sanitised_skills = array_map('sanitise_input', $skills);
            $skill1 = $sanitised_skills[0] ?? '';
            $skill2 = $sanitised_skills[1] ?? '';
            $skill3 = $sanitised_skills[2] ?? '';
            $skill4 = $sanitised_skills[3] ?? '';
            $skill5 = $sanitised_skills[4] ?? '';
            $skill6 = $sanitised_skills[5] ?? '';

            $other_skills_text = sanitise_input($_POST['other_skills_text'] ?? '');
            $status = 'New';

            $_SESSION['old_inputs'] = $_POST;

            if (count($errors) === 0) {
                $stmt = $conn->prepare("INSERT INTO EOI 
                (job_ref, first_name, last_name, dob, gender, street_address, suburb_town, state, postcode, email, phone, skill1, skill2, skill3, skill4, skill5, skill6, other_skills, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

                $stmt->bind_param(
                    "sssssssssssssssssss",
                    $job_ref,
                    $first_name,
                    $last_name,
                    $dob,
                    $gender,
                    $street_address,
                    $suburb_town,
                    $state,
                    $postcode,
                    $email,
                    $phone,
                    $skill1,
                    $skill2,
                    $skill3,
                    $skill4,
                    $skill5,
                    $skill6,
                    $other_skills_text,
                    $status
                );

                if ($stmt->execute()) {
                    $eoi_number = $stmt->insert_id;
                    $submission_successful = true;
                } else {
                    $errors[] = "Error submitting application: " . htmlspecialchars($stmt->error);
                }

                $stmt->close();
            }
            $conn->close();
        }
        ?>
        <?php if ($submission_successful): ?>
            <div class="success">
                <h1 class="success">Application Submitted Successfully</h1>
                <p>Thank you, <?= htmlspecialchars($first_name) ?> <?= htmlspecialchars($last_name) ?>.</p>
                <p>Your Expression of Interest number is: <strong><?= htmlspecialchars($eoi_number) ?></strong></p>
                <p>We will review your application and get back to you soon.</p>
                <p>You may now <a href="index.php">return to homepage</a> or <a href="apply.php">submit another
                        application</a>.</p>
            </div>
        <?php else: ?>
            <div class="error-container">
                <h2 class='errorHeading'>Unable to submit application.<br> Please fix the following errors:</h2>
                <?php foreach ($errors as $error): ?>
                    <p class='error'><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
                <?php
                $referrer = $_SESSION['old_inputs']['referrer'] ?? 'apply.php';
                ?>
                <h3 class="GoBackError"><a href='<?= htmlspecialchars($referrer) ?>'>Go back and correct the errors</a></h3>
            </div>
        <?php endif; ?>

    </div>
    <?php include 'footer.inc'; ?>
</body>

</html>