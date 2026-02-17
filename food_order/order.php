<?php include('partials-front/menu.php'); ?>

<!-- fOOD sEARCH Section Starts Here -->
<section class="food-search">
    <div class="container">
        
        <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

        <form action="" method="POST" class="order">
            <fieldset>
                <legend>Selected Food</legend>

                <?php
                // Fetch selected food details
                if (isset($_GET['food_id'])) {
                    $food_id = $_GET['food_id'];
                    $sql = "SELECT * FROM tbl_food WHERE sid=$food_id AND active='Yes'";
                    $res = mysqli_query($conn, $sql);
                    if ($res == true && mysqli_num_rows($res) == 1) {
                        $row = mysqli_fetch_assoc($res);
                        $title = $row['title'];
                        $price = $row['price'];
                        $image_name = $row['img_name'];
                        ?>
                        <div class="food-menu-img">
                            <?php if (!empty($image_name) && file_exists("images/food/" . $image_name)) { ?>
                                <img src="images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                            <?php } else { ?>
                                <div class='error'>Image Not Available</div>
                            <?php } ?>
                        </div>

                        <div class="food-menu-desc">
                            <h3><?php echo $title; ?></h3>
                            <p class="food-price">$<?php echo $price; ?></p>
                            <input type="hidden" name="food" value="<?php echo $title; ?>">
                            <input type="hidden" name="price" value="<?php echo $price; ?>">
                            <div class="order-label">Quantity</div>
                            <input type="number" name="qty" class="input-responsive" value="1" required>
                        </div>
                        <?php
                    } else {
                        echo "<div class='error'>Food Not Found</div>";
                    }
                } else {
                    echo "<div class='error'>Food ID Missing</div>";
                }
                ?>

            </fieldset>
            
            <fieldset>
                <legend>Delivery Details</legend>
                <div class="order-label">Full Name</div>
                <input type="text" name="full-name" placeholder="E.g. John Doe" class="input-responsive" required>

                <div class="order-label">Phone Number</div>
                <input type="tel" name="contact" placeholder="E.g. 1234567890" class="input-responsive" required>

                <div class="order-label">Email</div>
                <input type="email" name="email" placeholder="E.g. john@example.com" class="input-responsive" required>

                <div class="order-label">Address</div>
                <textarea name="address" rows="10" placeholder="E.g. Street, City, Country" class="input-responsive" required></textarea>

                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
            </fieldset>

        </form>

        <?php
        if (isset($_POST['submit'])) {
            $food = mysqli_real_escape_string($conn, $_POST['food']);
            $price = mysqli_real_escape_string($conn, $_POST['price']);
            $qty = mysqli_real_escape_string($conn, $_POST['qty']);
            $total = $price * $qty;
            $order_date = date("Y-m-d H:i:s");
            $status = "Ordered";
            $customer_name = mysqli_real_escape_string($conn, $_POST['full-name']);
            $customer_contact = mysqli_real_escape_string($conn, $_POST['contact']);
            $customer_email = mysqli_real_escape_string($conn, $_POST['email']);
            $customer_address = mysqli_real_escape_string($conn, $_POST['address']);

            $sql = "INSERT INTO tbl_order (food, price, quantity, total, order_date, status, customer_name, customer_contact, customer_email, customer_address) VALUES ('$food', '$price', '$qty', '$total', '$order_date', '$status', '$customer_name', '$customer_contact', '$customer_email', '$customer_address')";

            $res2 = mysqli_query($conn, $sql);

            if ($res2 == true) {
                $_SESSION['order'] = "<div class='success text-center'>Thank you for ordering! Your order has been placed successfully.</div>";
                header('location:thank-you.php');
                exit();
            } else {
                echo "<div class='error text-center'>Failed to place the order. Please try again.</div>";
            }
        }
        ?>

    </div>
</section>
<!-- fOOD sEARCH Section Ends Here -->

<?php include('partials-front/footer.php'); ?>