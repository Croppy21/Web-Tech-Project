<?php
    session_start();
    if (isset($_SESSION['user_booted']) && $_SESSION['user_booted'] == true) {  // check if booted user
        header('Location:booted.php');   // sends to boot page
        exit;
    } else {
        // clears session, and destroys
        session_unset();      
        session_destroy();    
        header('Location:login.php');
        exit;
    } 
?>