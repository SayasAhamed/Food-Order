<?php include('partials/menu.php');?>

<?php
    //Check whether id is set or not
    if(isset($_GET['id']))
    {
        //Get all the details
        $id = mysqli_real_escape_string($conn, $_GET['id']);

        //Sql Query to get the selected Food
        $sql2 = "SELECT * FROM tbl_food WHERE id=$id";
        //Execute the query
        $res2 = mysqli_query($conn, $sql2);

        //Get the value based on query executed
        $row2 = mysqli_fetch_assoc($res2);

        //Get the individual Values of Selected Food
        $title = mysqli_real_escape_string($conn, $row2['title']);
        $description = mysqli_real_escape_string($conn, $row2['description']);
        $price = mysqli_real_escape_string($conn, $row2['price']);
        $current_image = mysqli_real_escape_string($conn, $row2['image_name']);
        $current_category = mysqli_real_escape_string($conn, $row2['category_id']);
        $featured = mysqli_real_escape_string($conn, $row2['featured']);
        $active = mysqli_real_escape_string($conn, $row2['active']);

    }
    else
    {
        //Redirect to Manage Food
        header('location:'.'admin/manage-food.php');
    }
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br><br>

        <form action="" method="POST" enctype="multipart/form-data">

        <table class="tbl-30">

            <tr>
                <td>Title: </td>
                <td>
                    <input type="text" name="title" value="<?php echo $title; ?>">
                </td>
            </tr>

            <tr>
                <td>Description: </td>
                <td>
                    <textarea name="description" cols="30" rows="5"><?php echo $description; ?></textarea>
                </td>
            </tr>

            <tr>
                <td>Price: </td>
                <td>
                    Rs. <input type="number" name="price" value="<?php echo $price; ?>">
                </td>
            </tr>

            <tr>
                <td>Current Image: </td>
                <td>
                    <?php 
                        if($current_image == "")
                        {
                            //not available
                            echo "<div class='error'>Image Not Available. ";
                        }
                        else
                        {
                            //Image AVailable
                            ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $current_image; ?>" width="150px">
                            <?php
                        }
                    ?>
                </td>
            </tr>

            <tr>
                <td>Select New Image: </td>
                <td>
                    <input type="file" name="image">
                </td>
            </tr>

            <tr>
                <td>Category: </td>
                <td>
                    <select name="category">

                        <?php
                            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                            //Execute the query
                            $res = mysqli_query($conn, $sql);
                            //Count Rows
                            $count = mysqli_num_rows($res);

                            //Check whether category available or not
                            if($count>0)
                            {
                                //Category Available
                                while($row=mysqli_fetch_assoc($res))
                                {
                                    $category_title = mysqli_real_escape_string($conn, $row['title']);
                                    $category_id = mysqli_real_escape_string($conn, $row['id']);
                                    
                                    //echo "<option value='$category_id'>$category_title</option>";
                                    ?>
                                    <option <?php if($current_category==$category_id){echo "selected";} ?> value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                                    <?php

                                }
                            }
                            else
                            {
                                //Category Not Available
                                echo "<option value='0'>Category Not Available</option>";
                            }
                        ?>

                    </select>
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
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $current_image; ?>"> <!--we have to remove current image from the folder too-->
                    
                    <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                </td>
            </tr>

        </table>

        </form>

        <?php
        
            if(isset($_POST['submit']))
            {
                //echo "Button Clicked";

                //1. Get all the details from the Form
                $id = mysqli_real_escape_string($conn, $_POST['id']);
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $description = mysqli_real_escape_string($conn, $_POST['description']);
                $price = mysqli_real_escape_string($conn, $_POST['price']);
                $current_image = mysqli_real_escape_string($conn, $_POST['current_image']);
                $category = mysqli_real_escape_string($conn, $_POST['category']);

                $featured = mysqli_real_escape_string($conn, $_POST['featured']);
                $active = mysqli_real_escape_string($conn, $_POST['active']);


                //2. Upload the image if selected

                //Check whether upload button is clicked or not
                if(isset($_FILES['image']['name']))
                {
                    //Upload Button Clicked
                    $image_name = mysqli_real_escape_string($conn, $_FILES['image']['name']); //New Image Name

                    //Check whether the file is available or not 
                    if($image_name!="")
                    {
                        //Image is Available
                        //A. Uploading New Image
                        //Rename the image
                        $ext_parts = explode('.', $image_name);
                        $ext = end($ext_parts); //Gets the extension of the image

                        $image_name = "Food-Name-".rand(0000,9999).'.'.$ext; //This will be renamed image

                        //Create the Source Path and Destination Path
                        $src_path = mysqli_real_escape_string($conn, $_FILES['image']['tmp_name']); //Source path
                        $dest_path = "../images/food/".$image_name;  //Destination path

                        //Upload the image
                        $upload = move_uploaded_file($src_path, $dest_path);

                        //Check whether the image is uploaded or not 
                        if($upload==false)
                        {
                            //Failed to upload 
                            $_SESSION['upload'] = "<div class='error'>Failed to Upload new Image.";
                            //Redirect to Manage Food
                            header('location:'.SITEURL.'admin/manage-food.php'); 
                            //Stop the process
                            die();
                        }

                        //3. Remove the image if new image is uploaded and current image exists
                        // B. Remove current Image if available
                        if ($current_image != "") 
                        {
                            // Current Image is Available
                            // Remove the Image
                            $remove_path = "../images/food/" . $current_image;

                            // Check whether the file exists before unlinking
                            if (file_exists($remove_path)) 
                            {
                                $remove = unlink($remove_path);

                                // Check whether the image is removed or not
                                if ($remove == false) 
                                {
                                    // Failed to remove current image
                                    $_SESSION['remove-failed'] = "<div class='error'>Failed to Remove Current Image.</div>";
                                    // Redirect to manage food
                                    header('location:' . SITEURL . 'admin/manage-food.php');
                                    // Stop the process
                                    die();
                                }
                            }
                        }

                    }
                    else
                    {
                        $image_name = $current_image;  //Default image when Image is not selected
                    }
                }

                else
                {
                    $image_name = $current_image;   //Default image when Button is not clicked
                }

                
                //4. Update the Food in Database
                $sql3 = "UPDATE tbl_food SET
                    title = '$title',
                    description = '$description',
                    price = $price,
                    image_name = '$image_name',
                    category_id = '$category',
                    featured = '$featured',
                    active = '$active'
                    WHERE id=$id
                ";

                //Execute the sql query
                $res3 = mysqli_query($conn, $sql3);

                //Check whether query is executed or not
                if($res3==true)
                {
                    //Query Executed and Food Updated
                    $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }

                else
                {
                    //Failed to Update Food
                    $_SESSION['update'] = "<div class='error'>Failed to Update Food.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }

                //Redirect to Manage Food with Session Message
            }
        
        ?>

    </div>
</div>
    


<?php include('partials/footer.php');?>