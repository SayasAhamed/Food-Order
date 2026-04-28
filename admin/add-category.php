<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Category</h1>
        <br><br>

        <?php
            if(isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <br><br>

        <!--Add Category Form Starts-->
        <form action="" method="POST" enctype="multipart/form-data">     <!--enctype this property allow us to input files/Images-->

            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Category Title">
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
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
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary"> 
                    </td>
                </tr>

            </table>

        </form>
          <!--Add Category Form Ends-->  
        
        <?php
            //Check whether the submit Button is Clicked or Not
            if(isset($_POST['submit']))
            {
                //echo "Clicked";

                //1.Get the Value from Category Form
                $title = mysqli_real_escape_string($conn, $_POST['title']);     //SQL INJECTION ATTACK

                //For Radio input, we need to check whether the Button is clicked or not
                if(isset($_POST['featured']))
                {
                    //Get the value from form
                    $featured =  mysqli_real_escape_string($conn,$_POST['featured']);   //SQL INJECTION ATTACK
                } 
                else
                {
                    //Set the Default Value
                    $featured = "No";
                }

                if(isset($_POST['active']))
                {
                    $active = mysqli_real_escape_string($conn,$_POST['active']);    //SQL INJECTION ATTACK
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
                    $image_name = mysqli_real_escape_string($conn,$_FILES['image']['name']);    //SQL INJECTION ATTACK
                    
                    //Upload the image only if image is selected
                    if($image_name != "")
                    {

                        //Auto Rename our image 
                        //Get the Extension of our image (jpg, png, gif, etc) e.g. "specialfood1.jpg"
                        $ext = end(explode('.', $image_name));

                        //Rename the image
                        $image_name = "Food_Category_".rand(000, 999).'.'.$ext;  //e.g. Food_Category_843.jpg

                        $source_path = mysqli_real_escape_string($conn,$_FILES['image']['tmp_name']);   //SQL INJECTION ATTACK
                        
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
                            header('location:'.SITEURL.'admin/add-category.php');
                            //stop the process
                            die();
                        }
                    }
                }

                else
                {
                    //Don't Upload image and set the image_name Value as blank
                    $image_name="";
                }



                //2. Create SQL Query to INSERT Category into Database
                $sql = "INSERT INTO tbl_category SET
                    title='$title',
                    image_name='$image_name',
                    featured='$featured',
                    active='$active'
                ";

                //3. Execute the Query and save in Database
                $res = mysqli_real_escape_string($conn,mysqli_query($conn, $sql));   //SQL INJECTION ATTACK

                //4. Check whether the query executed or not and data added or not
                if($res==true)
                {
                    //Failed to Add Category
                    $_SESSION['add'] = "<div class='success'>Category Added Successfully.";
                    //Redirect to Manage Category Page
                    header('location:'.SITEURL.'admin/manage-category.php');
                }
                else
                {
                    //Failed to Add Category
                    $_SESSION['add'] = "<div class='error'>Failed to Add Category</div>";
                    //Redirect to Manage Category Page
                    header('location:'.SITEURL.'admin/add-category.php');
                }
            } 
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>