<?php include('partials/menu.php'); ?>

    <!-- Menu Section Starts Here -->

    <div class="main_content">
        <div class="wrapper">
           <h1> Dashboard</h1>

           <?php
              if (isset($_SESSION['login'])) 
                {
                  echo $_SESSION['login'];  // displaying session message
                  unset($_SESSION['login']); // removing session message
              }
              ?>

              <?php
              // Fetching data from the database
              $sql_categories = "SELECT COUNT(*) AS count FROM tbl_category";
              $res_categories = mysqli_query($conn, $sql_categories);
              $count_categories = mysqli_fetch_assoc($res_categories)['count'];

              $sql_foods = "SELECT COUNT(*) AS count FROM tbl_food";
              $res_foods = mysqli_query($conn, $sql_foods);
              $count_foods = mysqli_fetch_assoc($res_foods)['count'];

              $sql_orders = "SELECT COUNT(*) AS count FROM tbl_order";
              $res_orders = mysqli_query($conn, $sql_orders);
              $count_orders = mysqli_fetch_assoc($res_orders)['count'];

              $sql_revenue = "SELECT SUM(total) AS revenue FROM tbl_order WHERE status='ordered'";
              $res_revenue = mysqli_query($conn, $sql_revenue);
              $total_revenue = mysqli_fetch_assoc($res_revenue)['revenue'];
              $total_revenue = $total_revenue !== null ? $total_revenue : 0; // Ensure $total_revenue is not null before formatting
           ?>

            <div class="col-4 text-center">
                <h1><?php echo $count_categories; ?></h1>
                <br>
                Categories
            </div>

            <div class="col-4 text-center">
                <h1><?php echo $count_foods; ?></h1>
                <br>
                Foods
            </div>

            <div class="col-4 text-center">
                <h1><?php echo $count_orders; ?></h1>
                <br>
                Total Orders
            </div>

            <div class="col-4 text-center">
                <h1>$<?php echo number_format($total_revenue, 2); ?></h1>
                <br>
                Revenue Generated
            </div>
            <div class="clearfix">

            </div>
        </div>

    </div>

    <!-- Menu Section Ends Here -->

<?php include('partials/footer.php'); ?>
    
</body>
</html>