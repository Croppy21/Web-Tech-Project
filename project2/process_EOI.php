<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="Author" content="Mack Cropman" />
    <meta name="description" content="Application form for job position" />
    <meta name="keywords" content="form, application, job, position, apply, submit" />
    <title>Confirmation</title>
    <link rel="icon" href="images/favicon.png" type="image/x-icon" />
    <link rel="stylesheet" href="styles/styles.css" />
    <?php $current_page = "confirmation"; ?>
</head>
<body>
    <div class="page-wrapper">
        <?php
        require_once 'settings.php';
        include 'header.inc';

        // Redirect if not POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit();
        }

        // Connect to database
        $conn = new mysqli($host, $user, $pwd, $sql_db);
        if ($conn->connect_error) {
            die("<p class='error'>Connection failed: " . $conn->connect_error . "</p>");
        }

        // Create EOI table if it doesn't exist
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
    ) ENGINE=InnoDB;
    ";
        $conn->query($create_table_sql);

        // Sanitize input function
        function sanitise_input($data)
        {
            return htmlspecialchars(stripslashes(trim($data)));
        }

        // Initialize errors array and eoi_number
        $errors = [];
        $eoi_number = null;

        // Process and validate form inputs
        $job_ref = sanitise_input($_POST['job_ref'] ?? '');
        if (empty($job_ref)) {
            $errors[] = "Job Reference is required.";
        }

        $first_name = sanitise_input($_POST['first_name'] ?? '');
        if (empty($first_name) || !preg_match("/^[A-Za-z]{1,20}$/", $first_name)) {
            $errors[] = "First Name is required and must contain only alphabetic characters with a max length of 20.";
        }

        $last_name = sanitise_input($_POST['last_name'] ?? '');
        if (empty($last_name) || !preg_match("/^[A-Za-z]{1,20}$/", $last_name)) {
            $errors[] = "Last Name is required and must contain only alphabetic characters with a max length of 20.";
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
        if (empty($phone)) {
            $errors[] = "Phone Number is required.";
        } elseif (!preg_match('/^[0-9\s]{8,12}$/', $phone)) {
            $errors[] = "Phone Number must be 8 to 12 digits or spaces only.";
        }

        $email = sanitise_input($_POST['email'] ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "A valid Email Address is required.";
        }

        $street_address = sanitise_input($_POST['street_address'] ?? '');
        if (empty($street_address) || !preg_match("/^[A-Za-z0-9\s,.'-]{1,100}$/", $street_address)) {
            $errors[] = "Street Address is required and must be a valid address (e.g., Unit 1, 123 Main St).";
        }

        $suburb_town = sanitise_input($_POST['suburb_town'] ?? '');
        if (empty($suburb_town) || !preg_match("/^[A-Za-z\s]{1,40}$/", $suburb_town)) {
            $errors[] = "Suburb/Town is required and must contain only alphabetic characters with a max length of 40.";
        }

        $state = sanitise_input($_POST['state'] ?? '');
        if (empty($state)) {
            $errors[] = "State is required.";
        }

        $postcode = sanitise_input($_POST['postcode'] ?? '');
        if (empty($postcode) || !preg_match("/^(0[2-9]\d{2}|[1-7]\d{3}|8\d{3}|9\d{3})$/", $postcode)) {
            $errors[] = "A valid Postcode is required.";
        }

        $skills = $_POST['skills'] ?? [];
        $skill1 = sanitise_input($skills[0] ?? '');
        $skill2 = sanitise_input($skills[1] ?? '');
        $skill3 = sanitise_input($skills[2] ?? '');
        $skill4 = sanitise_input($skills[3] ?? '');
        $skill5 = sanitise_input($skills[4] ?? '');
        $skill6 = sanitise_input($skills[5] ?? '');

        $other_skills_text = sanitise_input($_POST['other_skills_text'] ?? '');

        $status = 'New';

        // If errors, display them
        if (count($errors) > 0) {
            $fixedFooter = false;
            echo "<h2 class='errorHeading'>Unable to submit application. Please correct the following errors:</h2>";
            foreach ($errors as $error) {
                echo "<p class='error'>" . htmlspecialchars($error) . "</p>";
            }
            echo "<h2 id='GoBackError'><a href='" . htmlspecialchars($_SERVER['HTTP_REFERER'] ?? 'apply.php') . "'>Go back and correct the errors</a></h2>";
        } else {
            // Insert into database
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
            } else {
                echo "<p class='error'>Error submitting application: " . htmlspecialchars($stmt->error) . "</p>";
            }

            $stmt->close();
            $conn->close();

            // Show success message if insert succeeded
            if ($eoi_number) {
                ?>
                <div class="success">
                    <h1 class="success">Application Submitted Successfully</h1>
                    <p>Thank you, <?= htmlspecialchars($first_name) ?>         <?= htmlspecialchars($last_name) ?>.</p>
                    <p>Your Expression of Interest number is: <strong><?= htmlspecialchars($eoi_number) ?></strong></p>
                    <p>We will review your application and get back to you soon.</p>
                    <p>You may now <a href="index.php">return to homepage</a> or <a href="apply.php">submit another
                            application</a>.
                    </p>
                </div>
                <?php
            } else {
                // Insert failed without error message shown above
                echo "<p class='error'>There was a problem with your submission. Please try again.</p>";
                echo "<p><a href='apply.php'>Return to the application form</a></p>";
            }
        }
        ?>
    </div>
    </body>
    <?php include 'footer.inc'; ?>
</html>