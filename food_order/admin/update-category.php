<?php include ('partials/menu.php'); ?>
<link rel="stylesheet" href="../css/admin.css">

<div class="main-content">
    <div class="wrapper">
            <h1> Update Category</h1>
    
                         <br><br><br>

                         <?php 
                         $id = $_GET['id'];
                            $sql = "SELECT * FROM tbl_category WHERE sid=$id";
                            $res = mysqli_query($conn, $sql);
                            if ($res == true) {
                                $count = mysqli_num_rows($res);
                                if ($count == 1) {
                                    $row = mysqli_fetch_assoc($res);
                                    $title = $row['title'];
                                    $current_image = $row['img_name'];
                                    $featured = $row['featured'];
                                    $active = $row['active'];
                                } else {
                                    $_SESSION['no-category-found'] = "<div class='error'>Category Not Found</div>";
                                    header('location:' . SITEURL . 'admin/manage-category.php');
                                }
                            }
                         ?>

            <form action="" method="post" enctype="multipart/form-data">
                <table class ="tbl-30">
                    <tr>
                        <td>
                            Title:
                        </td>
                        <td>
                            <input type="text" name="title" value="<?php echo $title; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Current Image:
                        </td>
                        <td>
                            <?php if (!empty($current_image) && file_exists("../images/category/" . $current_image)) { ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $current_image; ?>" width="100px">
                            <?php } else { ?>
                                <div class='error'>Image Not Available</div>
                            <?php } ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            New Image:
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
                            <input type="radio" name="featured" value="Yes" <?php if ($featured == 'Yes') echo 'checked'; ?>> Yes
                            <input type="radio" name="featured" value="No" <?php if ($featured == 'No') echo 'checked'; ?>> No
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Active:
                        </td>
                        <td>
                            <input type="radio" name="active" value="Yes" <?php if ($active == 'Yes') echo 'checked'; ?>> Yes
                            <input type="radio" name="active" value="No" <?php if ($active == 'No') echo 'checked'; ?>> No
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                        </td>
                    </tr>
                </table>
            </form>

    </div>
</div>

<?php 

if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $image_name = $_FILES['image']['name']; 

        // Validate file type
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = function_exists('mime_content_type') ? mime_content_type($_FILES['image']['tmp_name']) : '';
        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(strtolower($ext), $allowed_extensions) || (!empty($file_type) && !in_array($file_type, $allowed_types))) {
            $_SESSION['upload'] = "<div class='error'>Invalid file type. Only JPG, PNG, and GIF are allowed.</div>";
            header('location:'.SITEURL.'admin/manage-category.php');
            die();
        }

        // Ensure the directory exists
        $destination_dir = "../images/category/";
        if (!is_dir($destination_dir)) {
            mkdir($destination_dir, 0777, true);
        }

        $destination_path = $destination_dir . $image_name;
        $upload = move_uploaded_file($_FILES['image']['tmp_name'], $destination_path);

        if ($upload == false) {
            $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
            header('location:'.SITEURL.'admin/manage-category.php');
            die();
        }
    } else {
        $image_name = $current_image;
    }

    $sql = "UPDATE tbl_category SET
        title = '$title',
        featured = '$featured',
        img_name = '$image_name',
        active = '$active'
        WHERE sid=$id
    ";
    $res = mysqli_query($conn, $sql);

    if ($res == true) {
        $_SESSION['update'] = "<div class='success'>Category Updated Successfully.</div>";
    } else {
        $_SESSION['update'] = "<div class='error'>Failed to Update Category.</div>";
    }

    // Redirect to avoid form resubmission
    header('location:'.SITEURL.'admin/manage-category.php');
    exit();
}

?>

<?php include ('partials/footer.php'); ?>