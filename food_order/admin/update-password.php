<?php include ('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
          <h1> Change Password</h1>
            <br><br>
        <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM tbl_admin WHERE sid=$id";
        $res = mysqli_query($conn, $sql);
        if ($res == true) {
            $count = mysqli_num_rows($res);
            if ($count == 1) {
                $row = mysqli_fetch_assoc($res);
                $current_password = $row['password'];
            } else {
                $_SESSION['user-not-found'] = "<div class='error'>User Not Found</div>";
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
                        <input type="text" name="full_name" value="<?php echo $full_name; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        Username:
                    </td>
                    <td>
                        <input type="text" name="username" value="<?php echo $username; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        New Password:
                    </td>
                    <td>
                        <input type="password" name="new_password" placeholder="New Password">
                    </td>
                </tr>
                <tr>
                    <td>
                        Confirm Password:
                    </td>
                    <td>
                        <input type="password" name="confirm_password" placeholder="Confirm Password">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Change Password" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>



<?php include ('partials/footer.php'); ?>

<?php
if(isset($_POST['submit']))
{
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password==$confirm_password)
    {
        $sql = "UPDATE tbl_admin SET
            full_name='$full_name',
            username='$username',
            password='$new_password'
            WHERE sid=$id
        ";
        $res = mysqli_query($conn, $sql);
        if($res==true)
        {
            $_SESSION['change-pwd'] = "<div class='success'>Password Changed Successfully.</div>";
            header('location:'.SITEURL.'admin/manage-admin.php');
        }
        else
        {
            $_SESSION['change-pwd'] = "<div class='error'>Failed to Change Password.</div>";
            header('location:'.SITEURL.'admin/manage-admin.php');
        }
    }
    else
    {
        $_SESSION['pwd-not-match'] = "<div class='error'>Password Did Not Match.</div>";
        header('location:'.SITEURL.'admin/manage-admin.php');
    }
}
?>