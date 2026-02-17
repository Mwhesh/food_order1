<?php include('partials/menu.php'); ?>
<link rel="stylesheet" href="../css/admin.css">

<div class="main-content1">
    <div class="wrapper1">
        
          <h1> Manage Orders</h1>

          
              <div class="tbl-full">
                    <table class="tbl-full1">
                <tr>
                    <th>SN</th>
                    <th>Food</th>
                    <th>  Price   </th>
                    <th>Quantity</th>
                    <th>Total </th>
                    <th> Order Date     </th>
                    <th> Status </th>
                    <th> Customer Name </th>
                    <th>  Customer Contact </th>
                    <th> Customer Email</th>
                    <th> Customer Address</th>
                    <th>Actions</th>
                </tr>

                <?php
                // Fetch orders from the database
                $sql = "SELECT * FROM tbl_order ORDER BY sid DESC";
                $res = mysqli_query($conn, $sql);
                if ($res == true) {
                    $count = mysqli_num_rows($res);
                    $sn = 1; // Serial Number
                    if ($count > 0) {
                        while ($row = mysqli_fetch_assoc($res)) 
                            {
                            $sid = $row['sid'];
                            $food = $row['food'];
                            $price = $row['price'];
                            $quantity = $row['quantity'];
                            $total = $row['total'];
                            $order_date = $row['order_date'];
                            $status = $row['status'];
                            $customer_name = $row['customer_name'];
                            $customer_contact = $row['customer_contact'];
                            $customer_email = $row['customer_email'];
                            $customer_address = $row['customer_address'];

                            echo "<tr>";
                            echo "<td>$sn</td>";
                            echo "<td>$food</td>";
                            echo "<td>$$price</td>";
                            echo "<td>$quantity</td>";
                            echo "<td>$$total</td>";
                            echo "<td>$order_date</td>";
                            echo "<td>$status</td>";
                            echo "<td>$customer_name</td>";
                            echo "<td>$customer_contact</td>";
                            echo "<td>$customer_email</td>";
                            echo "<td>$customer_address</td>";
                            echo "<td>";
                            echo "<a href='update-order.php?sid=$sid' class='btn-thirdary2'>Update Order Status</a><br>";
                            echo "<a href='delete-order.php?sid=$sid' class='btn-danger2'>Delete Order</a>";
                            echo "</td>";
                            echo "</tr>";

                            $sn++;
                        }
                    } else {
                        echo "<tr><td colspan='12' class='error'>No Orders Found</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='12' class='error'>Failed to Retrieve Orders</td></tr>";
                }
                ?>
              </table>  





              </div>

        
            
        
       
              

    </div>










</div>

<?php include('partials/footer.php'); ?>