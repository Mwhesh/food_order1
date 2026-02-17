<?php include ('../config/constants.php'); ?>

<?php
// Check whether id and image_name are set
if (isset($_GET['id']) && isset($_GET['image_name'])) {
    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    // Remove the physical image file if available
    if ($image_name != "") {
        $path = "../images/food/" . $image_name;
        if (file_exists($path)) {
            $remove = unlink($path);

            if ($remove == false) {
                $_SESSION['remove'] = "<div class='error'>Failed to Remove Image File.</div>";
                header('location:' . SITEURL . 'admin/manage-food.php');
                die();
            }
        } else {
            // File does not exist, proceed with deletion
            $_SESSION['remove'] = "<div class='error'>Image File Not Found.</div>";
        }
    }

    // Delete food from database
    $sql = "DELETE FROM tbl_food WHERE sid=$id";
    $res = mysqli_query($conn, $sql);

    if ($res == true) {
        $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully.</div>";
    } else {
        $_SESSION['delete'] = "<div class='error'>Failed to Delete Food.</div>";
    }

    // Redirect to Manage Food
    header('location:' . SITEURL . 'admin/manage-food.php');
} else {
    // Redirect to Manage Food if id or image_name is not set
    $_SESSION['unauthorized'] = "<div class='error'>Unauthorized Access.</div>";
    header('location:' . SITEURL . 'admin/manage-food.php');
}
?>