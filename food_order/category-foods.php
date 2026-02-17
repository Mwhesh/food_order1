<?php include('partials-front/menu.php'); ?>



    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <h2>Foods on <a href="#" class="text-white">"Category"</a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            <?php
            // Fetch foods based on category
            if (isset($_GET['category_id'])) {
                $category_id = $_GET['category_id'];
                $sql = "SELECT * FROM tbl_food WHERE category_sid=$category_id AND active='Yes'";
                $res = mysqli_query($conn, $sql);
                if ($res == true && mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $sid = $row['sid'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $description = $row['description'];
                        $img_name = $row['img_name'];
                        echo "<div class='food-menu-box'>";
                        echo "<div class='food-menu-img'>";
                        if ($img_name != "") {
                            echo "<img src='images/food/$img_name' alt='$title' class='img-responsive img-curve'>";
                        }
                        echo "</div>";
                        echo "<div class='food-menu-desc'>";
                        echo "<h4>$title</h4>";
                        echo "<p class='food-price'>$$price</p>";
                        echo "<p class='food-detail'>$description</p>";
                        echo "<br>";
                        echo "<a href='order.php?food_id=$sid' class='btn btn-primary'>Order Now</a>";
                        echo "</div></div>";
                    }
                } else {
                    echo "<div class='error'>No Foods Found</div>";
                }
            } else {
                echo "<div class='error'>Category Not Found</div>";
            }
            ?>

            <div class="clearfix"></div>

            

        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->
<?php include('partials-front/footer.php'); ?>

</body>
</html>