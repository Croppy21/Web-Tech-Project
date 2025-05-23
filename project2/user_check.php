<?php
    session_start();
    if (isset($_SESSION['user_booted']) && $_SESSION['user_booted'] == true){
        header('Location:booted.php');
        exit;
    } else if(isset($_SESSION['manager_id'])) {
        header('Location:manage.php');
        exit;
    } else {
        header('Location:login.php');
        exit;
    }
?>