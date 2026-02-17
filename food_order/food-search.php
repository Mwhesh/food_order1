<?php include('partials-front/menu.php'); ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <h2>Foods on Your Search <a href="#" class="text-white">"Momo"</a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->


    <?php
    // Fetch foods based on search query
    if (isset($_POST['search'])) {
        $search = mysqli_real_escape_string($conn, $_POST['search']);
        $sql = "SELECT * FROM tbl_food WHERE title LIKE '%$search%' AND active='Yes'";
        $res = mysqli_query($conn, $sql);
        if ($res == true && mysqli_num_rows($res) > 0) {
            ?>
            <section class="food-menu">
                <div class="container">
                    <h2 class="text-center">Food Menu</h2>
                    <?php
                    while ($row = mysqli_fetch_assoc($res)) {
                        $sid = $row['sid'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $description = $row['description'];
                        $img_name = $row['img_name'];
                        ?>
                        <div class="food-menu-box">
                            <div class="food-menu-img">
                                <?php if ($img_name != "") { ?>
                                    <img src="images/food/<?php echo $img_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                                <?php } else { ?>
                                    <div class="error">Image Not Available</div>
                                <?php } ?>
                            </div>
                            <div class="food-menu-desc">
                                <h4><?php echo $title; ?></h4>
                                <p class="food-price">$<?php echo $price; ?></p>
                                <p class="food-detail"><?php echo $description; ?></p>
                                <br>
                                <a href="order.php?food_id=<?php echo $sid; ?>" class="btn btn-primary">Order Now</a>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="clearfix"></div>
                </div>
            </section>
            <?php
        } else {
            echo "<div class='error'>No Foods Found</div>";
        }
    } else {
        echo "<div class='error'>Search Query Missing</div>";
    }
    ?>

<?php include ('partials-front/footer.php'); ?>