<?php
// Include the database connection settings
require_once 'settings.php';


// Create a connection to the MySQL database
$conn = new mysqli($host, $user, $pwd, $sql_db);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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
    if (empty($first_name)) {
        $errors[] = "First Name is required.";
    }

    // Last Name
    $last_name = isset($_POST['last_name']) ? sanitise_input($_POST['last_name']) : '';
    if (empty($last_name)) {
        $errors[] = "Last Name is required.";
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
    if (empty($phone)) {
        $errors[] = "Phone Number is required.";
    }

    // Email
    $email = isset($_POST['email']) ? sanitise_input($_POST['email']) : '';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid Email Address is required.";
    }

    // Address Fields
    $street_address = isset($_POST['street_address']) ? sanitise_input($_POST['street_address']) : '';
    $suburb_town = isset($_POST['suburb_town']) ? sanitise_input($_POST['suburb_town']) : '';
    $state = isset($_POST['state']) ? sanitise_input($_POST['state']) : '';
    $postcode = isset($_POST['postcode']) ? sanitise_input($_POST['postcode']) : '';

    // Skills (Checkboxes) - sanitize and store each skill in the individual skill columns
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
        $stmt = $conn->prepare("INSERT INTO EOI (job_ref, first_name, last_name, dob, street_address, suburb_town, state, postcode, email, phone, skill1, skill2, skill3, skill4, skill5, skill6, other_skills, status, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        // Bind the parameters
        $stmt->bind_param(
            "ssssssssssssssssss", 
            $job_ref, 
            $first_name, 
            $last_name, 
            $dob, 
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