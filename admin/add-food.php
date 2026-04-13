<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>

        <br><br>

        <?php
        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        } 
        ?>

        <form action="" method="POST" enctype="multipart/form-data">

            <table class="tbl-30">   <!--CSS for table width 30%--> 

                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Title of the Food">
                    </td>
                </tr>

                <tr>
                    <td>Description: </td>
                    <td>
                        <textarea name="description" cols="30" rows="5" placeholder="Description of the Food"></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Price: </td>
                    <td>
                        Rs. <input type="number" name="price" >  <!--Only allow Numbers in the text box & Up and drop button displays-->
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category">

                            <?php
                                //Create PHP cod to display Categories from Database
                                //1. Create SQL to get all active categories from Database
                                $sql = "SELECT * FROM tbl_category WHERE active='Yes'";

                                //Executing Query
                                $res = mysqli_query($conn, $sql);
                                
                                //Count Rows to check whether we have categories or not
                                $count = mysqli_num_rows($res);

                                //If Count is greater than Zero, we have categories else we do not have categories
                                if($count>0)
                                {
                                    //We have Categories
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                        //Get the details of categories
                                        $id = $row['id'];
                                        $title = mysqli_real_escape_string($conn, $row['title']);   //SQL INJECTION ATTACK
                                        
                                        ?>

                                        <option value="<?php echo $id; ?>"><?php echo $title;?></option>
                                        
                                        <?php
                                    }
                                }
                                else
                                {
                                    //We do not have Category
                                    ?>
                                    <option value="0">No Category Found</option>
                                    <?php
                                }


                                //Display on Dropdown 
                            ?>

                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes"> Yes
                        <input type="radio" name="featured" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes
                        <input type="radio" name="active" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

        <?php 
        
            //Check whether the button is clicked or not
            if(isset($_POST['submit']))
            {
                //Add the Food in Database
                //echo "Clicked";
                
                //1. Get the Data from Form
                $title = mysqli_real_escape_string($conn, $_POST['title']);                 //SQL INJECTION ATTACK
                $description = mysqli_real_escape_string($conn, $_POST['description']);
                $price = mysqli_real_escape_string($conn, $_POST['price']);
                $category = mysqli_real_escape_string($conn, $_POST['category']);

                //Check whether radio button for featured and active are checked or not
                if(isset($_POST['featured']))
                {
                    $featured = mysqli_real_escape_string($conn, $_POST['featured']);
                }
                else
                {
                    $featured = "No"; //Setting Default Value
                }
                
                if(isset($_POST['active']))
                {
                    $active = mysqli_real_escape_string($conn, $_POST['active']);
                }
                else
                {
                    $active = "No"; //Setting Default Value
                }


                //2. Upload the Image if Selected
                //Check whether the select image is Clicked or not and upload the image only if the image is selected
                if(isset($_FILES['image']['name']))
                {
                    //Get the details of the selected image
                    $image_name = mysqli_real_escape_string($conn, $_FILES['image']['name']);
                    
                    //Check whether the image is selected or not and upload image only if selected
                    if($image_name!="")
                    {
                        //Image is Selected
                        //A. Rename the image
                        //Get the extension of selected image (jpg, png, gif, etc.) "Amigos.jpg" --->  Amigos   jpg
                        $temp = explode('.', $image_name); // Explode the image name
                        $ext = end($temp); // Get the extension

                        
                        //Create New Name for Image
                        $image_name = "Food-Name-".rand(0000,9999).".".$ext;   //New image name may be "Food-Name_657.jpg"

                        //B. Upload the image    
                        //Get the source path and Destination path

                        // Source path is the current location of the image 
                        $src = mysqli_real_escape_string($conn, $_FILES['image']['tmp_name']);

                        //Destination Path for the image to be uploaded
                        $dst = "../images/food/".$image_name;

                        //Finally Upload the Food image
                        $upload = move_uploaded_file($src, $dst);

                        //Check whether the image uploaded or not
                        if($upload==false)
                        {
                            //Failed to upload the image
                            //Redirect to Add Food Page with Error Message
                            $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                            header('location:'.SITEURL.'admin/add-food.php');
                            //Stop the process
                            die();
                        }

                    }

                }
                else
                {
                    $image_name = ""; //Setting Default Value as blank
                }

                //3. Insert into Database

                //Create a SQL QUery to Save or Add Food
                //For Numerical Value we do not need to pass value inside quotes '' But for string value it is compulsory to add quotes ''
                $sql2 = "INSERT INTO tbl_food SET
                    title = '$title',
                    description = '$description',
                    price = $price,
                    image_name = '$image_name',
                    category_id = $category,
                    featured = '$featured',
                    active = '$active' 

                ";

                //Execute the query
                $res2 = mysqli_query($conn, $sql2);
                //Check whether data inserted or not

                if($res2 == true)
                {
                    //Data inserted Successfully
                    $_SESSION['add'] = "<div class='success'>Food Added Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }
                else
                {
                    //Failed to Insert Data
                    $_SESSION['add'] = "<div class='error'>Failed to Add Food.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }

                //4. Redirect with Message to Manage Food Page
            }

        ?>

    </div>
</div>



<?php include('partials/footer.php'); ?>