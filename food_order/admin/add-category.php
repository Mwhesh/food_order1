<?php include ('partials/menu.php'); ?>
<link rel="stylesheet" href="../css/admin.css">

<div class="main-content">
    <div class="wrapper">
        <h1> Add Category</h1>

        <br><br>    

        <!-- Add Category Form Starts Here -->
        <form action="" method="post" enctype="multipart/form-data">
            <table class ="tbl-30">
                <tr>
                    <td>
                        Title:
                    </td>
                    <td>
                        <input type="text" name="title" placeholder="Category Title">
                    </td>
                </tr>
                <tr>
                    <td>
                        Image:
                    </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>
                <tr>
                    <td>
                        Featured:
                    </td>
                    <td>
                        <input type="radio" name="featured" value="Yes"> Yes
                        <input type="radio" name="featured" value="No"> No
                    </td>
                    </tr>
                <tr>
                    <td>
                        Active:
                    </td>
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes
                        <input type="radio" name="active" value="No"> No
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <!-- Add Category Form Ends Here -->

        <?php 
        // Handle form submission
        if (isset($_POST['submit'])) {
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $featured = isset($_POST['featured']) ? $_POST['featured'] : 'No';
            $active = isset($_POST['active']) ? $_POST['active'] : 'No';

            // Handle image upload
            $img_name = "";
            if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                $img_name = $_FILES['image']['name'];
                $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array(strtolower($ext), $allowed_extensions)) {
                    $source_path = $_FILES['image']['tmp_name'];
                    $destination_path = "../images/category/" . $img_name;

                    if (!move_uploaded_file($source_path, $destination_path)) {
                        $_SESSION['add'] = "<div class='error'>Failed to Upload Image</div>";
                        header('location:' . SITEURL . 'admin/manage-category.php');
                        exit();
                    }
                } else {
                    $_SESSION['add'] = "<div class='error'>Invalid Image Format. Allowed: jpg, jpeg, png, gif</div>";
                    header('location:' . SITEURL . 'admin/manage-category.php');
                    exit();
                }
            }

            $sql = "INSERT INTO tbl_category (title, img_name, featured, active) VALUES ('$title', '$img_name', '$featured', '$active')";
            $res = mysqli_query($conn, $sql);

            if ($res == true) {
                $_SESSION['add'] = "<div class='success'>Category Added Successfully</div>";
            } else {
                $_SESSION['add'] = "<div class='error'>Failed to Add Category</div>";
            }

            header('location:' . SITEURL . 'admin/manage-category.php');
        }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>