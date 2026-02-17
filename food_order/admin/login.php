<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login- Food Ordering System</title>
    <link rel="stylesheet" href="../css/login.css">
</head>




<body>

<?php 
include('../config/constants.php');

?>
    <div class="form-container">
        <h1>Login Page</h1>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Login" name="submit">
        </form>
    </div>
</body>
</html>


<?php
//process the value from form and save it in database
if(isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    if($count == 1) {
        $_SESSION['login'] = "<div class='success'>Login Successfully.</div>";
        $_SESSION['username'] = $username; // Set session username
        header('location:'.SITEURL.'admin/index.php');
    } else {
        $_SESSION['login'] = "<div class='error'>Username or Password did not Match.</div>";
        header('location:'.SITEURL.'admin/login.php');
    }
}
?>
