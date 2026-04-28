<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>

        <br><br>

        <?php

            //Check whether the id is set or not
            if(isset($_GET['id']))
            {
                //Get the ID and all other details
                //echo "Getting the Data";
                $id = mysqli_real_escape_string($conn, $_GET['id']);
                //Create SQL Query to get all other details
                $sql = "SELECT * FROM tbl_category WHERE id=$id";

                //Execute the query
                $res = mysqli_query($conn, $sql);
                
                //Count the Rows to check whether the id is valid or not
                $count = mysqli_num_rows($res);

                if($count==1)
                {
                    //Get all data
                    $row = mysqli_fetch_assoc($res);
                    $title = mysqli_real_escape_string($conn, $row['title']);
                    $current_image = mysqli_real_escape_string($conn, $row['image_name']);
                    $featured = mysqli_real_escape_string($conn, $row['featured']);
                    $active = mysqli_real_escape_string($conn, $row['active']);
                
                }
                else
                {
                    //Redirect to manage category with session message
                    $_SESSION['no-category-found'] = "<div class='error'>Category not Found.";
                    header('location:'.SITEURL.'admin/manage-category.php');
                }
            }
            else
            {
                //Redirect to Manage Category Page
                header('location:'.SITEURL.'admin/manage-category.php');
            }

        ?>

        

        <form action="" method="POST" enctype="multipart/form-data">

            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" value="<?php echo $title; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Current Image: </td>
                    <td>
                        <?php
                            if($current_image != "")
                            {
                                //Display the image
                                ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $current_image ?>" width="150px">
                                <?php
                            }
                            else
                            {
                                //Display Message
                                echo "<div class='error'>Image Not Added.";
                            }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>New Image: </td>
                    <td>
                        <input type="file" name="image" >
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input <?php if($featured=="Yes"){echo "checked";} ?> type="radio" name="featured" value="Yes"> Yes

                        <input <?php if($featured=="No"){echo "checked";} ?> type="radio" name="featured" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input <?php if($active=="Yes"){echo "checked";} ?> type="radio" name="active" value="Yes"> Yes

                        <input <?php if($active=="No"){echo "checked";} ?> type="radio" name="active" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td>
                    <input type="hidden" name="current_image" value="<?php echo $current_image;?>">
                    <input type="hidden" name="id" value="<?php echo $id;?>">
                    <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                    </td>
                </tr>

            </table>
<br>
        </form>

        <?php
            //Check whether the submit Button is Clicked or Not
            if(isset($_POST['submit']))
            {
                //echo "Clicked";

                //1.Get the Value from Category Form
                $title = mysqli_real_escape_string($conn, $_POST['title']);

                //For Radio input, we need to check whether the Button is clicked or not
                if(isset($_POST['featured']))
                {
                    //Get the value from form
                    $featured = mysqli_real_escape_string($conn, $_POST['featured']);
                } 
                else
                {
                    //Set the Default Value
                    $featured = "No";
                }

                if(isset($_POST['active']))
                {
                    $active = mysqli_real_escape_string($conn, $_POST['active']);
                }
                else
                {
                    $active = "No";
                }

          //Check whether the image is Selected or not and set the value for image name accordingly
                //print_r($_FILES['image']);

                //die(); //Break the code here
                
                if(isset($_FILES['image']['name']))
                {
                    //Upload the image 
                    //To upload image we need image name, source path and Destination path
                    $image_name = mysqli_real_escape_string($conn, $_FILES['image']['name']);
                    
                    //Upload the image only if image is selected
                    if($image_name != "")
                    {
                        //Image Available

                        //A. Upload the new image

                        //Auto Rename our image 
                        //Get the Extension of our image (jpg, png, gif, etc) e.g. "specialfood1.jpg"
                        $ext = end(explode('.', $image_name));

                        //Rename the image
                        $image_name = "Food_Category_".rand(000, 999).'.'.$ext;  //e.g. Food_Category_843.jpg

                        $source_path = mysqli_real_escape_string($conn, $_FILES['image']['tmp_name']);
                        
                        $destination_path = "../images/category/".$image_name;

                        //Finally Upload the image
                        $upload = move_uploaded_file($source_path, $destination_path);

                        //Check whether the image is uploaded or not
                        //And if the image not uploaded then we will stop the process and redirect with error message
                        if($upload==false)
                        {
                            //Set message
                            $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.";
                            //Redirect to Add Category page
                            header('location:'.SITEURL.'admin/manage-category.php');
                            //stop the process
                            die();
                        }

                        //B. Remove the Current Image if available
                        if($current_image !="")
                        {
                            $remove_path = "../images/category/".$current_image;

                            $remove = unlink($remove_path);

                            //Check whether the image is removed or not
                            //If failed to remove the display message and stop the process
                            if($remove==false)
                            {
                                //Failed to remove image
                                $_SESSION['failed-remove'] = "<div class='error'>Failed to update current image.</div>";
                                header('location:'.SITEURL.'admin/manage-category.php');
                                die(); //Stop the process
                            }
                        }
                        
                    }
                    else
                    {
                        $image_name = $current_image;  
                    }
                }
                else
                {
                    $image_name = $current_image;
                }


                //2. Create SQL Query to INSERT Category into Database
                $sql2 = "UPDATE tbl_category SET
                    title='$title',
                    image_name='$image_name',
                    featured='$featured',
                    active='$active'
                    WHERE id=$id
                ";

                //3. Execute the Query and save in Database
                $res2 = mysqli_query($conn, $sql2);

                //4. Check whether the query executed or not and data added or not
                if($res2==true)
                {
                    //Failed to Add Category
                    $_SESSION['add'] = "<div class='success'>Category Updated Successfully.";
                    //Redirect to Manage Category Page
                    header('location:'.SITEURL.'admin/manage-category.php');
                }
                else
                {
                    //Failed to Add Category
                    $_SESSION['add'] = "<div class='error'>Failed to Update Category</div>";
                    //Redirect to Manage Category Page
                    header('location:'.SITEURL.'admin/add-category.php');
                }
            } 
        ?>


    </div>
</div>


<?php include('partials/footer.php'); ?>