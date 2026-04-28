<?php include('partials/menu.php'); ?>

<div>
    <div class="main-content">
        <div class="wrapper">
            <h1>Add Admin</h1>

            <br><br>

            <?php
                if(isset($_SESSION['add']))     //Checking whether the Session  is set or Not    
                {
                    echo $_SESSION['add'];      // Display the Session Message if Set
                    unset($_SESSION['add']);    // Remove Session Message
                }
            ?>

            <br><br>

            <form action="" method="POST">

            <table class="tbl-30">
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="full_name" placeholder="Enter Your Name">
                    </td>
                </tr>

                <tr>
                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" placeholder="Your Username">
                    </td>
                </tr>

                <tr>
                    <td>Password: </td>
                    <td>
                        <input type="password" name="password" placeholder="Enter Password">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>

            </table>

            </form>


        </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>


<?php
    //process the value from and save it in Database
    //Check whether the submitbutton is clicked or not

    if(isset($_POST['submit']))
    {
        // Button Clicked
        // echo "Button Clicked";

        //1.Get the data from form
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);   //SQL INJECTION ATTACK
        $username = mysqli_real_escape_string($conn, $_POST['username']);      //SQL INJECTION ATTACK
        $password = mysqli_real_escape_string($conn, md5($_POST['password']));      //Password Encryption with MD5+//SQL INJECTION ATTACK

        //2.SQL Query to save the data into database
        $sql = "INSERT INTO tbl_admin SET
            full_name = '$full_name',
            username = '$username',
            password = '$password'
        ";

        //3. Executing Query and Saving Data into Database
        $res = mysqli_query($conn, $sql) or die(mysqli_error());

        //4. Check whether the  (Query is Executed) data is inserted or not and Display appropriate message
        if($res==TRUE)
        {
            //Data Inserted
            //echo "Data Inserted";
            //Create a session Variable to Display Message
            $_SESSION['add'] = "<div class='success'>Admin Added Successfully</div>";
            //Redirect Page to Manage Admin
            header("location:".SITEURL.'admin/manage-admin.php');
        }

        else
        {
            //Failed to Insert Data
            //echo "Failed to Insert Data";
            //Create a session Variable to Display Message
            $_SESSION['add'] = "<div class='error'>Failed to Add Admin</div>";
            //Redirect Page to Add Admin
            header("location:".SITEURL.'admin/add-admin.php');
        }

    }
    
?>