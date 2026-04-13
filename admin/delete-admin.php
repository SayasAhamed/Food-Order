<?php

    //Include constants.php file here
    include('../config/constants.php');


    //1. Get the ID Admin to be deleted
    $id = $_GET['id'];

    //2. Create SQL Query to Delete Admin
    $sql = "DELETE FROM tbl_admin WHERE id=$id";

    //Execute the Query
    $res = mysqli_query($conn, $sql);

    //Check whether the Query Executed Successfully or not
    if($res==true)
    {
        //Query Executed Successfully and Admin Deleted
        //echo "Admin Deleted";
        //Create Session
        $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.</div>";
        //Redirect to Manage Admin Page
        header('location:'.SITEURL.'admin/manage-admin.php');
    }

    else
    {
        //Failed to Delete
        //echo "Failed to Delete Admin"; 

        $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin. Try Again Later.</div>";
        header('location :'.SITEURL.'admin/manage-admin.php');
    }

    //3. Redirect to manage Admin page with message (Success/ Error)


?>