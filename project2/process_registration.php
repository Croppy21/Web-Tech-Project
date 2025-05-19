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

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $query = "SELECT * FROM managers WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        $person = mysqli_fetch_assoc($result);
        if ($person['admin'] != '1') {
            header('Location:login.php');
            exit;
        }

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
            $query = "SELECT * FROM employees WHERE email = '$email'";
            $result = mysqli_query($conn, $query);
            $person = mysqli_fetch_assoc($result);
            
            if (!$person){
                $errors[] = "ATCM employee email not found";
            } elseif($person['stat'] != 'management') {
                $errors[] = "This employee doesn't have management access";
            } else {
                $query = "SELECT * FROM managers WHERE username = '$username' OR  email = '$email'";
                $result = mysqli_query($conn, $query);
                $person = mysqli_fetch_assoc($result);
                if ($person){
                    $errors[] = "Email or username already associated with an account";
                }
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
                $success_msg[] = "Registration successful:";
                $success_msg[] = "Username: " . $username;
                $success_msg[] = "Email: " . $email;
                $_SESSION['success_msg'] = $success_msg;
                header('Location:register.php');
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
    mysqli_close($conn);
?>