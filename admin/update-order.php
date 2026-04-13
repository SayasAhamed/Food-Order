<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Order</h1>
        <br><br>

        <?php
        
            //Check whether id is set or Not
            if(isset($_GET['id']))
            {
                //Get the order Details
                $id = mysqli_real_escape_string($conn, $_GET['id']);

                //Get all other details based on this id
                //SQL Query to get the order details
                $sql = "SELECT * FROM tbl_order WHERE id=$id";
                //Execute Query
                $res = mysqli_query($conn, $sql);
                //Count Rows
                $count = mysqli_num_rows($res);

                if($count==1)
                {
                    //Details Available
                    $row=mysqli_fetch_assoc($res);

                    $food = mysqli_real_escape_string($conn, $row['food']);
                    $price = mysqli_real_escape_string($conn, $row['price']);
                    $qty = mysqli_real_escape_string($conn, $row['qty']);
                    $status = mysqli_real_escape_string($conn, $row['status']);
                    $customer_name = mysqli_real_escape_string($conn, $row['customer_name']);
                    $customer_contact = mysqli_real_escape_string($conn, $row['customer_contact']);
                    $customer_email = mysqli_real_escape_string($conn, $row['customer_email']);
                    $customer_address = mysqli_real_escape_string($conn, $row['customer_address']);

                }
                else
                {
                    //Details not Available
                    //Redirect to Manage order
                    header('location:'.SITEURL.'admin/manage-order.php');
                }

            }
            else
            {
                //Redirect to Manage Order Page
                header('location:'.SITEURL.'admin/manage-order.php');
            }

        ?>

        <form action="" method="POST">

            <table class="tbl-30">
                <tr>
                    <td>Food Name: </td>
                    <td><b><?php echo $food; ?></b></td>
                </tr>

                <tr>
                    <td>price: </td>
                    <td><b>Rs. <?php echo $price; ?></b></td>
                </tr>

                <tr>
                    <td>Qty: </td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Status: </td>
                    <td>
                        <select name="status">
                            <option <?php if($status=="Ordered"){echo "selected";} ?> value="Ordered">Ordered</option>
                            <option <?php if($status=="Preparing"){echo "selected";} ?> value="Preparing">Preparing</option>
                            <option <?php if($status=="Served"){echo "selected";} ?> value="Served">Served</option>
                            <option <?php if($status=="Cancelled"){echo "selected";} ?> value="Cancelled">Cancelled</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Customer Name: </td>
                    <td>
                        <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Contact: </td>
                    <td>
                        <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Email: </td>
                    <td>
                        <input type="text" name="customer_email" value="<?php echo $customer_email; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Address: </td>
                    <td>
                        <textarea name="customer_address" cols="30" rows="5"><?php echo $customer_address; ?></textarea>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="price" value="<?php echo $price; ?>">

                        <input type="submit" name="submit" value="Update Order" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

        <?php
            //Check whether Update Button is Clicked or not
            if(isset($_POST['submit']))
            {
                //echo "Clicked";
                //Get all the values from form
                $id = mysqli_real_escape_string($conn, $_POST['id']);
                $price = mysqli_real_escape_string($conn, $_POST['price']);
                $qty = mysqli_real_escape_string($conn, $_POST['qty']);
                
                $total = $price * $qty;

                $status = mysqli_real_escape_string($conn, $_POST['status']);

                $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
                $customer_contact = mysqli_real_escape_string($conn, $_POST['customer_contact']);
                $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
                $customer_address = mysqli_real_escape_string($conn, $_POST['customer_address']);


                //Update the values
                $sql2 = "UPDATE tbl_order SET
                    qty = $qty,
                    total = $total,
                    status = '$status',
                    customer_name = '$customer_name',
                    customer_contact = '$customer_contact',
                    customer_email = '$customer_email',
                    customer_address = '$customer_address'
                    WHERE id=$id
                ";

                //Execute the query
                $res2 = mysqli_query($conn, $sql2);

                //Check whether update or not
                //And Redirect to Manage Order with Message
                if($res2==true)
                {
                    //Update
                    $_SESSION['update'] = "<div class='success'>Order Updated Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-order.php');
                }
                else
                {
                    //Failed to Update
                    $_SESSION['update'] = "<div class='error'>Failed to Update Order.</div>";
                    header('location:'.SITEURL.'admin/manage-order.php');
                }
            }
        ?>


    </div>
    
</div>

<?php include('partials/footer.php'); ?>