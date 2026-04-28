<?php ob_start();  ?>
<?php include('partials-front/menu.php'); ?>

    <?php
        $card_name = "";
        //Check whether food id is set or not
        if(isset($_GET['food_id']))
        {
            //Get the Food ID and details of the selected food
            $food_id = mysqli_real_escape_string($conn, $_GET['food_id']);

            //Get the Details of the Selected Food
            $sql = "SELECT * FROM tbl_food WHERE id=$food_id";
            //Execute the Query
            $res = mysqli_query($conn, $sql);
            //Count Rows
            $count = mysqli_num_rows($res);
            //Check whether the data is available or not
            if($count==1)
            {
                //We have data
                //Get the Data from Database
                $row = mysqli_fetch_assoc($res);

                $title = mysqli_real_escape_string($conn, $row['title']);
                $price = mysqli_real_escape_string($conn, $row['price']);
                $image_name = mysqli_real_escape_string($conn, $row['image_name']);
                
                

            }
            else
            {
                //Food not Available
                //Redirect to Home Page
                header('location:'.SITEURL);
            }

        }
        else
        {
            //Redirect to home page
            header('location:'.SITEURL);
        }
    ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search">
        <div class="container">
            
            <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

            <form action="" method="POST" class="order">
                <fieldset>
                    <legend>Selected Food</legend>

                    <div class="food-menu-img">
                        <?php

                            //Check whether the image is available or not
                            if($image_name=="")
                            {
                                //Image not Available
                                echo "<dive class='error'>Image not Available.</div>";
                            }
                            else
                            {
                                //Image is Available
                                ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                                <?php
                            }

                        ?>
                        
                    </div>
    
                    <div class="food-menu-desc">
                        <h3><?php echo $title; ?></h3>
                        <input type="hidden" name="food" value="<?php echo $title; ?>">

                        <p class="food-price">Rs.<?php echo $price; ?></p>
                        <input type="hidden" name="price" value="<?php echo $price; ?>">

                        <div class="order-label">Quantity</div>
                        <input type="number" name="qty" class="input-responsive" value="1" required>
                        
                    </div>

                    <!--delivery or pickup-->

                    

                </fieldset>
                
                <fieldset>
                    <legend>Order Details</legend>
                    <div class="order-label">Full Name</div>
<<<<<<< HEAD
                    <input type="text" name="full-name" placeholder="E.g. SayasAhamed" class="input-responsive" required>

                    <div class="order-label">Phone Number</div>
                    <input type="tel" name="contact" placeholder="E.g. +94 xxx xxxx" class="input-responsive" required>

                    <div class="order-label">Email</div>
                    <input type="email" name="email" placeholder="E.g. sayasahamed1@gmail.com" class="input-responsive" required>
=======
                    <input type="text" name="full-name" placeholder="E.g. Amigos" class="input-responsive" required>

                    <div class="order-label">Phone Number</div>
                    <input type="tel" name="contact" placeholder="E.g. +94xxxxxxxxx" class="input-responsive" required>

                    <div class="order-label">Email</div>
                    <input type="email" name="email" placeholder="E.g. Ami***s@gmail.com" class="input-responsive" required>
>>>>>>> a58f3ac5cfde23a36021f898d88149209a9a39be

                    <div class="order-label">PickUp or Dine-in?</div>
                    <textarea name="address" rows="3" placeholder="Order for PickUp or Dine?" class="input-responsive" required></textarea>
                
                    <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
                </fieldset> 


         

            </form>

            <?php
                //Check whether submit button Clicked or not
                if(isset($_POST['submit']))
                {
                    //Get all the details from the form

                    $food = mysqli_real_escape_string($conn, $_POST['food']);
                    $price = mysqli_real_escape_string($conn, $_POST['price']);
                    $qty = mysqli_real_escape_string($conn, $_POST['qty']);
                    
                    $total = $price * $qty; //Total = price x qty

                    // Set Sri Lanka's time zone
                    date_default_timezone_set('Asia/Colombo');
                    $order_date = date("Y-m-d h:i:sa");  //year month day hour minutes seconds either am/pm

                    $status = "Ordered"; //Ordered, On Delivery, Delivered, Cancelled

                    $customer_name = mysqli_real_escape_string($conn, $_POST['full-name']);
                    $customer_contact = mysqli_real_escape_string($conn, $_POST['contact']);
                    $customer_email = mysqli_real_escape_string($conn, $_POST['email']);
                    $customer_address = mysqli_real_escape_string($conn, $_POST['address']);
                    $cnn = mysqli_real_escape_string($conn, $_POST['ccn']);
                    $cvc_input = mysqli_real_escape_string($conn, $_POST['cvc_input']);
                    $exp_date = mysqli_real_escape_string($conn, $_POST['exp_date']);


                    //Save the Order in Database
                    //Create SQL to Save data
                    $sql2 = "INSERT INTO tbl_order SET
                        food = '$food',
                        price = $price,
                        qty = $qty,
                        total = $total,
                        order_date = '$order_date',
                        status = '$status',
                        customer_name = '$customer_name',
                        customer_contact = $customer_contact,
                        customer_email = '$customer_email',
                        customer_address = '$customer_address',
                        card_name = '$card_name',
                        ccn = '$cnn',
                        cvc_input = '$cvc_input',
                        exp_date = '$exp_date'
                    ";

                    //echo $sql2; die();

                    //Execute the Query
                    $res2 = mysqli_query($conn, $sql2);

                    //Check whether query executed successfully or not
                    if($res2==true)
                    {
                        //Query Executed and Order Saved
                        $_SESSION['order'] = "<div class='success text-center'>Food Ordered Successfully.</div>";
                        header('location:'.SITEURL);
                    }
                    else
                    {
                        //Failed to Save Order
                        $_SESSION['order'] = "<div class='error text-center'>Failed to Order Food.</div>";
                        header('location:'.SITEURL);
                    }


                }
            ?>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->

    <?php include('partials-front/footer.php'); ?>
    <?php ob_end_flush(); // Add this line at the end of your file ?>