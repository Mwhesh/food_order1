<?php include('partials-front/menu.php'); ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <form action="food-search.html" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Foods</h2>

            <?php
            // Fetch categories dynamically
            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
            $res = mysqli_query($conn, $sql);
            if ($res == true && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $sid = $row['sid']; // Corrected column name
                    $title = $row['title'];
                    $img_name = $row['img_name']; // Corrected column name
                    echo "<a href='category-foods.php?category_id=$sid'>";
                    echo "<div class='box-3 float-container'>";
                    if ($img_name != "") {
                        echo "<img src='images/category/$img_name' alt='$title' class='img-responsive img-curve'>";
                    }
                    echo "<h3 class='float-text text-white'>$title</h3>";
                    echo "</div></a>";
                }
            } else {
                echo "<div class='error'>No Categories Found</div>";
            }
            ?>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->

<?php include('partials-front/footer.php'); ?>