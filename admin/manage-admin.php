<?php include('partials/menu.php'); ?>

<!--Main Content Section Starts-->
<div class="main-content">
    <div class="wrapper">
        <h1>Manage Admin</h1>

        <br />
        
        <?php 
            if(isset($_SESSION['add']))
            {
                echo $_SESSION['add'];    //Displaying Session Message
                unset($_SESSION['add']);  //Removing Session Message
            }

            if(isset($_SESSION['delete']))
            {
                echo $_SESSION['delete'];
                unset($_SESSION['delete']);
            }

            if(isset($_SESSION['update']))
            {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
            }

            if(isset($_SESSION['user-not-found']))
            {
                echo $_SESSION['user-not-found'];
                unset($_SESSION['user-not-found']);
            }

            if(isset($_SESSION['pwd-not-match']))
            {
                echo $_SESSION['pwd-not-match'];
                unset($_SESSION['pwd-not-match']);
            }
            
            if(isset($_SESSION['change-pwd']))
            {
                echo $_SESSION['change-pwd'];
                unset($_SESSION['change-pwd']);
            }


        ?>
        <br><br><br>

        <!-- Button to add Admin -->
        <a href="add-admin.php" class="btn-primary">Add Admin</a>

        <br /><br /><br />

        <table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>

            <?php
                //Query to Get All admin
                $sql = "SELECT * FROM tbl_admin";
                //Execute the Query
                $res = mysqli_query($conn, $sql);

                //Check whether the query is Executed of Not
                if($res==TRUE)
                {
                    //Count Rows to check whether we have data in Database or not
                    $count = mysqli_num_rows($res);  // Function to get all the rows in database
                    
                    $sn=1;  //Create a variable and Assign the Value

                    //Check the num of rows
                    if($count>0)
                    {
                        //We have data in database
                        while ($rows = mysqli_fetch_assoc($res)) 
                        {
                            //using while loop to get all the data from database.
                            //And while loop will run as long as we have data in database

                            //Get individual Data
                            $id=mysqli_real_escape_string($conn, $rows['id']);
                            $full_name=mysqli_real_escape_string($conn, $rows['full_name']);
                            $username=mysqli_real_escape_string($conn, $rows['username']);

                            //Display the values in our Table
                            ?>

                             <tr>
                                <td><?php echo $sn++; ?> </td>  <!--instead of $id -- We Use $sn Variable and ++ increase--> 
                                <td><?php echo $full_name; ?></td>                          <!--Used to order table number-->
                                <td><?php echo $username; ?></td>
                                <td>
                                    <a href="<?php echo SITEURL;?>admin/update-password.php?id=<?php echo $id; ?>" class="btn-primary">Change Password</a>
                                    <a href="<?php echo SITEURL;?>admin/update-admin.php?id=<?php echo $id; ?>" class="btn-secondary">Update Admin</a>
                                    <a href="<?php echo SITEURL;?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-danger">Delete Admin</a>
                                </td>
                            </tr>

                            <?php
                        }
                    }
                    else
                    {

                    }
                }
            ?>
 
            

        </table>


    </div>
</div>
<!--Main Content Section Ends-->

<?php include('partials/footer.php'); ?>