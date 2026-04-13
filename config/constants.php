<?php 

    //Start Session
    session_start();


    //Create Constants to Store Non Repeating Values
    define('SITEURL', 'http://localhost/Food-Order/');
    define('LOCALHOST', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
    define('DB_NAME', 'Food-Order');


    // Execute Query and save Data in Database
    $conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD) or die(mysqli_error());   //Database connection
    $db_selec = mysqli_select_db($conn, DB_NAME) or die(mysqli_error()); // selecting Database

?>