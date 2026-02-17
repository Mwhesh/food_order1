<?php  include ("config/constants.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <style>
        .thank-you {
            padding: 80px 0;
            background: linear-gradient(to bottom, #ff9a9e, #fad0c4);
            color: #333;
            font-family: 'Arial', sans-serif;
        }
        .thank-you h2 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #222;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        .thank-you p {
            font-size: 20px;
            margin-bottom: 40px;
            color: #555;
        }
        .thank-you .btn {
            display: inline-block;
            padding: 12px 30px;
            font-size: 18px;
            color: #fff;
            background: #ff6f61;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background 0.3s ease;
        }
        .thank-you .btn:hover {
            background: #e55d50;
        }
    </style>
    <!-- Navbar Section Starts Here -->
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="#" title="Logo">
                    <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>

            <div class="menu text-right">
                <ul>
                    <li>
                        <a href="<?php echo SITEURL; ?>admin/login.php">Admin</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL; ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL; ?>categories.php">Categories</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL; ?>foods.php">Foods</a>
                    </li>
                    <li>
                        <a href="#">Contact</a>
                    </li>
                </ul>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>


<section class="thank-you">
    <div class="container text-center">
        <h2>Thank You for Ordering!</h2>
        <p>Your order has been placed successfully. We will deliver your food shortly.</p>
        <a href="index.php" class="btn btn-primary">Go Back to Home</a>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>