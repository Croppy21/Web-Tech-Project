<?php
    session_start();
    if(isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $query = "SELECT * FROM managers WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        if (!$result) {
            header('Location:login.php');
            exit;
        }
        
        header('Location:manage.php');
        exit;
    } else {
        header('Location:login.php');
        exit;
    }
?>