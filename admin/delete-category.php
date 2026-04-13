<?php
    //Include Constants File
    include('../config/constants.php');

    //echo "Delete Page";
    //Check whether the id and image_name value is set or not
    if(isset($_GET['id']) AND isset($_GET['image_name']))       //Security Added. Without id or image_name user can't 
    {                                                           //pass through to Delete-category.php Page,
        //Get the value and Delete                                            //Hack prevented
        //echo "Get value and Delete";
        $id = $_GET['id'];
        $image_name = mysqli_real_escape_string($conn, $_GET['image_name']);

        //Remove the physical image File is available
        if($image_name != "")
        {
            //Image is Available. So remove it
            $path = "../images/category/".$image_name;
            //Remove the image
            $remove = unlink($path);

            //If failed to remove image then add an error message and stop the process 
            if($remove==false)
            {
                //Set the session Message
                $_SESSION['remove'] = "<div class='error'>Failed to Remove Category Image.</div>";
                //Redirect to Manage Category Page
                header('location:'.SITEURL.'admin/manage-category.php');
                //Stop the process
                die();

            }
        } 

        else
        {

        }

        //Delete Data from database
        //Sql Query Delete Data from database
        $sql = "DELETE FROM tbl_category WHERE id=$id";
        
        //Execute the query
        $res = mysqli_query($conn, $sql);

        //Check whether the data is delete from database or not
        if($res==true)
        {
            //Set Success Message and Redirect
            $_SESSION['delete'] = "<div class='success'>Category Deleted Successfully.</div>";
            //Redirect to Manage Category
            header('location:'.SITEURL.'admin/manage-category.php');
        }
        else
        {
            //Set Fail Message and Redirect
            $_SESSION['delete'] = "<div class='error'>Failed to Delete Category.</div>";
            //Redirect to Manage Category
            header('location:'.SITEURL.'admin/manage-category.php');
        }

        //Redirect to manage Category page with message
    }

    else
    {
        //Redirect to Manage Category Page
        header('location:'.SITEURL.'admin/manage-category.php');
    }

?>