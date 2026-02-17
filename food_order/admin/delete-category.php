<?php
include ('../config/constants.php');

// Check if the id is set
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['delete'] = "<div class='error'>Invalid Category ID.</div>";
    header('location:' . SITEURL . 'admin/manage-category.php');
    exit();
}

// Get the id of category to be deleted
$id = $_GET['id'];

// Fetch the current image name
$sql_image = "SELECT img_name FROM tbl_category WHERE sid=$id";
$res_image = mysqli_query($conn, $sql_image);
if ($res_image == true && mysqli_num_rows($res_image) == 1) {
    $row = mysqli_fetch_assoc($res_image);
    $image_name = $row['image_name'];

    // Delete the image file if it exists
    if (!empty($image_name) && file_exists("../images/category/" . $image_name)) {
        unlink("../images/category/" . $image_name);
    }
}

// Create SQL query to delete category
$sql = "DELETE FROM tbl_category WHERE sid=$id";

// Execute the query
$res = mysqli_query($conn, $sql);

// Check whether the query executed or not
if ($res == true) {
    // Query executed and category deleted
    $_SESSION['delete'] = "<div class='success'>Category Deleted Successfully.</div>";
} else {
    // Failed to delete category
    $_SESSION['delete'] = "<div class='error'>Failed to Delete Category. Try Again Later.</div>";
}

// Redirect to manage category page
header('location:' . SITEURL . 'admin/manage-category.php');
?>