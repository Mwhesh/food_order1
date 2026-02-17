<?php
//config/constants.php file included here
include('../config/constants.php');

// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // SQL query to delete admin
    $sql = "DELETE FROM tbl_admin WHERE sid=$id";

    // Execute the query
    $res = mysqli_query($conn, $sql);

    // Check whether the query executed successfully
    if ($res == true) {
        // Admin deleted successfully
        $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.</div>";
    } else {
        // Failed to delete admin
        $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin. Try Again Later.</div>";
    }
} else {
    // Redirect if 'id' is not set
    $_SESSION['delete'] = "<div class='error'>Unauthorized Access.</div>";
}

// Redirect to manage-admin.php
header('location:'.SITEURL.'admin/manage-admin.php');
?>