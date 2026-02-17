<?php include ('partials/menu.php'); ?><link rel="stylesheet" href="../css/admin.css">

<div class="main-content">
    <div class="wrapper">
          <h1> Manage Category</h1>

                       <br><br><br>

              <a href="add-category.php" class="btn-primary"> Add Category</a>

              <br><br><br>
              
              <div class="tbl-full">
                    <table class="tbl-full">
                <tr>
                    <th>SN</th>
                    <th>Title</th>
                    <th> Image-name </th>
                    <th>Featured</th>
                    <th> Active</th>
                    <th>Actions</th>
                </tr>

                <?php 
                $sql = "SELECT * FROM tbl_category";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn=1;
                if($count>0)
                {
                    while($row=mysqli_fetch_assoc($res))
                    {
                        $id = $row['sid'];
                        $title = $row['title'];
                        $image_name = isset($row['img_name']) ? $row['img_name'] : "";
                        $featured = $row['featured'];
                        $active = $row['active'];
                        ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $title; ?></td>
                    <td>
                        <?php if(!empty($image_name) && file_exists("../images/category/" . $image_name)) { ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" width="100px" height="100px">
                        <?php } else { ?>
                            <div class='error'>Image Not Available</div>
                        <?php } ?>
                    </td>
                    <td><?php echo $featured; ?></td>
                    <td> <?php echo $active; ?></td>
                    <td>
                        <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>" class="btn-secondary">update Category</a>
                        <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>" class="btn-danger">Delete Category</a>
                    </td>
                </tr>
                <?php
                    }
                }
                else
                {
                    echo "<tr><td colspan='6'><div class='error'>No Category Added</div></td></tr>";
                }
                ?>
              </table>
              </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>