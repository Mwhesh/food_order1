<?php include ('partials/menu.php'); ?>


<div class="main-content">
    <div class="wrapper">
        <h1> Add Admin  </h1>



        <br><br>

        <?php 
        if (isset($_SESSION['add'])) 
        {
            echo $_SESSION['add'];  // displaying session message
            unset($_SESSION['add']); // removing session message
        }
        ?>



        <form action="" method="post">
            <table class ="tbl-30">
                <tr>
                    <td>
                        Full Name:
                    </td>
                    <td>
                        <input type="text" name="full_name" placeholder="Enter Your  Full-Name">
                    </td>

                </tr>
                <tr>
                    <td>
                        username:
                    </td>
                    <td>
                        <input type="text" name="username" placeholder="Your Username">
                    </td>
                </tr>
                <tr>
                    <td>
                        Password:
                    </td>
                    <td>
                        <input type="password" name="password" placeholder="Enter Your Password">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>
        
            </table>
        </form>
    </div>
</div>






<?php include('partials/footer.php'); ?>
<?php
// Handle form submission
if (isset($_POST['submit'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5(mysqli_real_escape_string($conn, $_POST['password'])); // Encrypt password

    $sql = "INSERT INTO tbl_admin (full_name, username, password) VALUES ('$full_name', '$username', '$password')";
    $res = mysqli_query($conn, $sql);

    if ($res == true) {
        $_SESSION['add'] = "<div class='success'>Admin Added Successfully</div>";
    } else {
        $_SESSION['add'] = "<div class='error'>Failed to Add Admin</div>";
    }

    header('location:' . SITEURL . 'admin/manage-admin.php');
}
?>

