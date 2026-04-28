<?php include('partials/menu.php');?>

<div class="main-content">
    < class="wrapper">
        <h1>Add Category</h1>

        <br><br>

        <!--Add Category Form Starts-->
        <form action="" method="POST">

        <table class="tbl-30">
            <tr>
                <td>Title: </td>
                <td>
                    <input type="text" name="title" placeholder="Category Title">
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
            
            //Check whether the submit button clcked or not
            if(isset($_POST['submit']))
            {
                //echo "Clicked";

                //1. Get the value from Category Form
                $title = mysqli_real_escape_string($conn, $_POST['title']);

                //For Radio input type, we need to check whether the button is selected or not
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
                    //Get the value from form
                    $active = mysqli_real_escape_string($conn, $_POST['active']);
                }

                else
                {
                    $active = "No";
                }

                //2. Create SQL Query to INSERT Category into Database
                $sql = "INSERT INTO tbl_category SET
                    title='$title',
                    featured='$featured',
                    active='$active'
                ";

                //3. Execute the Query and save in Database
                $res = mysqli_query($conn, $sql);

                //4. Check whether the query executed or not and data added or not
                if($res==true)
                {
                    //Query Executed and Category Added
                    $_SESSION['add'] = "< class='success'>Category Added Successfully.";        
                }

                else
                {
                    //Failed to Add Category
                }
            }
        ?>

    </div>
</div>
            
    

<?php include('partials/footer.php');?>