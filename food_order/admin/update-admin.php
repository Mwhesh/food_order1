<?php include ('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1> Update Admin  </h1>

        <br><br>
        <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM tbl_admin WHERE sid=$id";
        $res = mysqli_query($conn, $sql);
        if ($res == true) {
            $count = mysqli_num_rows($res);
            if ($count == 1) {
                $row = mysqli_fetch_assoc($res);
                $full_name = $row['full_name'];
                $username = $row['username'];
            } else {
                header('location:' . SITEURL . 'admin/manage-admin.php');
            }
        }

        ?>

        <form action="" method="post">
            <table class ="tbl-30">
                <tr>
                    <td>
                        Full Name:
                    </td>
                    <td>
                        <input type="text" name="full_name" value=" <?php echo $row [ 'full_name']; ?>">
                    </td>

                </tr>
                <tr>
                    <td>
                        username:
                    </td>
                    <td>
                        <input type="text" name="username" value=" <?php echo $row [ 'username']; ?>">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Update Admin" class="btn-secondary">
                    </td>
                </tr>
        
            </table>
        </form>

    </div>
</div>




<?php include ('partials/footer.php'); ?>

<?php
if(isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];

    $sql = "UPDATE tbl_admin SET
        full_name='$full_name',
        username='$username'
        WHERE sid=$id
    ";

    $res = mysqli_query($conn, $sql);

    if($res==true) {
        $_SESSION['update'] = "<div class='success'>Admin Updated Successfully.</div>";
    } else {
        $_SESSION['update'] = "<div class='error'>Failed to Update Admin. Try Again Later.</div>";
    }

    // Redirect to avoid form resubmission
    header('location:'.SITEURL.'admin/manage-admin.php');
    exit();
}


