<?php

    //Authorization - Access Control
    //Check Whether the user is Logged in or not 
    if(!isset($_SESSION['user']))  //If user SESSION is not set
    {
        //User is not Logged in
        //Redirect to login page with message
        $_SESSION['no-login-message'] = "<div class='error text-center'>Please Login to access Admin Panel.</div>";
        //Redirect to Login Page
        header('location:'.SITEURL.'admin/login.php');
    }

?>