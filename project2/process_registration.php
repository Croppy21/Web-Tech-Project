<?php
    session_start();
    include 'settings.php';

    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
    if(!$conn){
        die("Database connection failed: " . mysqli_connect_error);
    }

    function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
    }
    
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        unset($_SESSION['username']);
        $username = clean_input($_POST['username']);
        $password = clean_input($_POST['password']);
        $email = clean_input($_POST['email']);

        if (empty($username)) {
            $errors[] = "Username is empty";
        }

        if (empty($email)) {
            $errors[] = "Email is empty";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = "Invalid email";
        }

        if (empty($password)) {
            $errors[] = "Password is empty";
        }

        if (count($errors) == 0) {
<<<<<<< Updated upstream
            $query = "SELECT * FROM managers WHERE username = '$username' OR  email = '$email'";
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);
            if ($user){
                $errors[] = "Email or username already associated with an account";
=======
            $query = "SELECT * FROM employees WHERE email = '$email' AND stat = 'management'";
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);
            
            if (!$user){
                $errors[] = "Please use your ATCM employee email";
            } else {
                $query = "SELECT * FROM managers WHERE username = '$username' OR  email = '$email'";
                $result = mysqli_query($conn, $query);
                $user = mysqli_fetch_assoc($result);
                if ($user){
                    $errors[] = "Email or username already associated with an account";
                }
>>>>>>> Stashed changes
            }
        }

        if (count($errors) > 0) {
            $_SESSION['register_errors'] = $errors;
            header('Location:register.php');
            exit;
        } else {
            $query = "INSERT INTO managers (username, email, password) VALUES ('$username', '$email', '$password')";
            $result = mysqli_query($conn, $query);
            if ($result) {
                $success_msg = "Registration successful, please login";
                $_SESSION['success_msg'] = $success_msg;
                header('Location:login.php');
                exit;
            } else {
                $errors[] = "Registration failed, please try again";
                $_SESSION['register_errors'] = $errors;
                header('Location:register.php');
                exit;
            }
        }

    } else {
        header('Location:register.php');
        exit;
    }
?>