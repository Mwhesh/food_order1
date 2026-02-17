<?php include('partials/menu.php'); ?>

    <!-- Menu Section Starts Here -->

    <div class="main_content">
        <div class="wrapper">
              <h1> Manage Admin</h1>

              <br><br><br>

              <?php


              if (isset($_SESSION['login'])) 
                {
                  echo $_SESSION['login'];  // displaying session message
                  unset($_SESSION['login']); // removing session message
              }

              
              if (isset($_SESSION['add'])) 
                {
                  echo $_SESSION['add'];  // displaying session message
                  unset($_SESSION['add']); // removing session message
              }

                if (isset($_SESSION['delete'])) 
                    {
                    echo $_SESSION['delete'];  // displaying session message
                    unset($_SESSION['delete']); // removing session message
                }
                
                if (isset($_SESSION['update'])) 
                    {
                    echo $_SESSION['update'];  // displaying session message
                    unset($_SESSION['update']); // removing session message
                }

                if (isset($_SESSION['user-not-found'])) 
                    {
                    echo $_SESSION['user-not-found'];  // displaying session message
                    unset($_SESSION['user-not-found']); // removing session message
                }

                if (isset($_SESSION['pwd-not-match'])) 
                    {
                    echo $_SESSION['pwd-not-match'];  // displaying session message
                    unset($_SESSION['pwd-not-match']); // removing session message
                }  
                
                
              ?>

              <br><br><br>


              <a href="add-admin.php" class="btn-primary"> Add Admin</a>


              <br><br><br>
              
              <div class="tbl-full">
                <table class ="tbl-full">
                <tr>
                    <th>SN</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>

                <?php
                $sql = "SELECT * FROM tbl_admin";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn=1;
                if($count>0)
                {
                    while($row=mysqli_fetch_assoc($res))
                    {
                        $id=$row['sid'];
                        $full_name=$row['full_name'];
                        $username=$row['username'];
                        ?>

                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo $full_name; ?></td>
                            <td><?php echo $username; ?></td>
                            <td>
                                <a href="<?php echo SITEURL; ?>admin/update-password.php?id=<?php echo $id; ?>" class="btn-thirdary">Change password</a>
                                <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>" class="btn-secondary">Update Admin</a>
                                <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-danger">Delete Admin</a>
                            </td>
                        </tr>

                        <?php
                    }
                }
                else
                {
                    //no data in database
                }
                ?>

              </table>
              </div>

        </div>

    </div>

    <!-- Menu Section Ends Here -->

    <!-- Footer Section Starts Here -->
<?php include('partials/footer.php'); ?>
    
</body>
</html>