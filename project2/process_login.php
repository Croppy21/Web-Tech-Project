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

        if (empty($username)) {
            $errors[] = "Name is empty";
        }

        if (empty($password)) {
            $errors[] = "Password is empty";
        }

        if (count($errors) == 0) {
            $query = "SELECT * FROM managers WHERE username = '$username' AND password = '$password'";
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);
            if ($user['username'] == $username){
                $_SESSION['username'] = $user['username'];
                header('Location:manage.php');
                exit;
            } else {
                $errors[] = "Incorrect username or password";
            }
        }

        if (count($errors) > 0) {
            $_SESSION['errors'] = $errors;
            header('Location:login.php');
            exit;
        }

    } elseif(isset($_SESSION['username'])) {
        header('Location:manage.php');
        exit;
    } else {
        header('Location:login.php');
        exit;
    }
?>