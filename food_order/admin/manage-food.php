<?php include ('partials/menu.php'); ?>
<link rel="stylesheet" href="../css/admin.css">

<div class="main-content">
    <div class="wrapper">
        <h1>Manage Foods</h1>

        <br><br>

        <a href="add-food.php" class="btn-primary">Add Food</a>

        <br><br>

        <?php 
        if (isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }
        ?>

        <?php 
        if (isset($_SESSION['delete'])) {
            echo $_SESSION['delete'];
            unset($_SESSION['delete']);
        }
        ?>

        <?php 
        if (isset($_SESSION['update'])) {
            echo $_SESSION['update'];
            unset($_SESSION['update']);
        }
        ?>

        <div class="tbl-full">
            <table class="tbl-full">
                <tr>
                    <th>SN</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>

                <?php 
                $sql = "SELECT * FROM tbl_food";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn = 1;

                if ($count > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['sid'];
                        $title = $row['title'];
                        $description = $row['description'];
                        $price = $row['price'];
                        $img_name = $row['img_name'];
                        $category_sid = $row['category_sid'];
                        $featured = $row['featured'];
                        $active = $row['active'];
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo $title; ?></td>
                            <td><?php echo $description; ?></td>
                            <td><?php echo $price; ?></td>
                            <td>
                                <?php if ($img_name != "") { ?>
                                    <img src="<?php echo SITEURL; ?>images/food/<?php echo $img_name; ?>" width="100px">
                                <?php } else { ?>
                                    <div class='error'>Image Not Available</div>
                                <?php } ?>
                            </td>
                            <td><?php echo $category_sid; ?></td>
                            <td><?php echo $featured; ?></td>
                            <td><?php echo $active; ?></td>
                            <td>
                                <a href="update-food.php?id=<?php echo $id; ?>" class="btn-secondary">Update Food</a>
                                <a href="delete-food.php?id=<?php echo $id; ?>&image_name=<?php echo $img_name; ?>" class="btn-danger">Delete Food</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="9"><div class='error'>No Food Added Yet.</div></td>
                    </tr>
                    <?php
                }
                ?>
            </table>
        </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>