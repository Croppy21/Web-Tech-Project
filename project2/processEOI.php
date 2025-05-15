<?php
// Include the database connection settings
require_once 'settings.php';

// Create a connection to the MySQL database
$conn = new mysqli($host, $user, $pwd, $sql_db);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Create the EOI table if it doesn't exist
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
    );
";
$conn->query($create_table_sql);
// Function to sanitize user input
function sanitise_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Process form if submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Initialize an array to hold errors
    $errors = [];

    // Job Reference
    $job_ref = isset($_POST['job_ref']) ? sanitise_input($_POST['job_ref']) : '';
    if (empty($job_ref)) {
        $errors[] = "Job Reference is required.";
    }

    // First Name
    $first_name = isset($_POST['first_name']) ? sanitise_input($_POST['first_name']) : '';
    if (empty($first_name) || !preg_match("/^[A-Za-z]{1,20}$/", $first_name)) {
        $errors[] = "First Name is required and must contain only alphabetic characters with a max length of 20.";
    }

    // Last Name
    $last_name = isset($_POST['last_name']) ? sanitise_input($_POST['last_name']) : '';
    if (empty($last_name) || !preg_match("/^[A-Za-z]{1,20}$/", $last_name)) {
        $errors[] = "Last Name is required and must contain only alphabetic characters with a max length of 20.";
    }

    // Date of Birth
    $dob = isset($_POST['dob']) ? sanitise_input($_POST['dob']) : '';
    if (empty($dob)) {
        $errors[] = "Date of Birth is required.";
    }

    // Gender (Radio button)
    $allowed_genders = ["Male", "Female", "Other"];
    $gender = isset($_POST['gender']) ? sanitise_input($_POST['gender']) : '';
    if (!in_array($gender, $allowed_genders)) {
        $errors[] = "Invalid gender selection.";
    }
    // Phone Number
    $phone = isset($_POST['phone']) ? sanitise_input($_POST['phone']) : '';

    // Remove spaces for validation
    $sanitised_phone = str_replace(' ', '', $phone);

    // Validate Australian phone number: must be 10 digits and start with valid prefix
    if (empty($sanitised_phone) || !preg_match('/^(02|03|04|07|08)[0-9]{8}$/', $sanitised_phone)) {
        $errors[] = "Phone Number is required and must be a valid Australian number (e.g. 0412 345 678 or 03 1234 5678).";
    }


    // Email
    $email = isset($_POST['email']) ? sanitise_input($_POST['email']) : '';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid Email Address is required.";
    }

    // Address Fields
    $street_address = isset($_POST['street_address']) ? sanitise_input($_POST['street_address']) : '';
    if (empty($street_address) || !preg_match("/^[A-Za-z0-9\s,.'-]{1,100}$/", $street_address)) {
        $errors[] = "Street Address is required and must be a valid address (e.g., Unit 1, 123 Main St).";
    }

    $suburb_town = isset($_POST['suburb_town']) ? sanitise_input($_POST['suburb_town']) : '';
    if (empty($suburb_town) || !preg_match("/^[A-Za-z\s]{1,40}$/", $suburb_town)) {
        $errors[] = "Suburb/Town is required and must contain only alphabetic characters with a max length of 40.";
    }

    $state = isset($_POST['state']) ? sanitise_input($_POST['state']) : '';
    if (empty($state)) {
        $errors[] = "State is required.";
    }

    $postcode = isset($_POST['postcode']) ? sanitise_input($_POST['postcode']) : '';
    if (empty($postcode) || !preg_match("/^(0[2-9]\d{2}|[1-7]\d{3}|8\d{3}|9\d{3})$/", $postcode)) {
        $errors[] = "A valid Postcode is required.";
    }

    // Skills (Checkboxes)
    $skills = isset($_POST['skills']) ? $_POST['skills'] : [];
    $skill1 = isset($skills[0]) ? sanitise_input($skills[0]) : '';
    $skill2 = isset($skills[1]) ? sanitise_input($skills[1]) : '';
    $skill3 = isset($skills[2]) ? sanitise_input($skills[2]) : '';
    $skill4 = isset($skills[3]) ? sanitise_input($skills[3]) : '';
    $skill5 = isset($skills[4]) ? sanitise_input($skills[4]) : '';
    $skill6 = isset($skills[5]) ? sanitise_input($skills[5]) : '';

    // Additional skills text if "Other" is selected
    $other_skills_text = isset($_POST['other_skills_text']) ? sanitise_input($_POST['other_skills_text']) : '';

    // Set the status to 'New'
    $status = 'New';

    // If there are errors, display them
    if (count($errors) > 0) {
        foreach ($errors as $error) {
            echo "<p class='error'>$error</p>";
        }
        // Go back link
        echo "<p><a href='" . $_SERVER['HTTP_REFERER'] . "'>Go back and correct the errors</a></p>";
    } else {
        // If no errors, proceed with the database insertion
        // Prepare and bind the SQL statement
        $stmt = $conn->prepare("INSERT INTO EOI (job_ref, first_name, last_name, dob, gender, street_address, suburb_town, state, postcode, email, phone, skill1, skill2, skill3, skill4, skill5, skill6, other_skills, status, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        // Bind the parameters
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
        // Execute the prepared statement
        if ($stmt->execute()) {
            // Get the auto-generated EOI number
            $eoi_number = $stmt->insert_id;
            echo "<p class='success'>Application submitted successfully! Your EOI number is: $eoi_number</p>";
            echo "<p class='success'>Thank you for applying. We will get back to you soon.</p>";
            echo "go back to <a href='index.php'>home</a>";
        } else {
            echo "<p class='error'>Error: " . $stmt->error . "</p>";
        }

        // Close the statement and connection
        $stmt->close();
        $conn->close();
    }
}
?>