<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

//process the value from form and save it in database
 
  define('SITEURL', 'http://localhost/food_order/');
  define('DB_USERNAME', 'root');
  define('DB_PASSWORD', '');

$conn = mysqli_connect('localhost', 'root', '', 'food_order');
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }

    $db_select = mysqli_select_db($conn, 'food_order');
    if (!$db_select) 
      {
        die('Database selection failed: ' . mysqli_error($conn));
    }


    



?>