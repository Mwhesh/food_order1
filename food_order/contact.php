<?php include ('partials-front/menu.php'); ?>


<html>
<head>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Mahesh's Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/contact.css">
</head>
<body>

            <section class="contact-section">
                <div class="container">
                    <h2>Contact Me</h2>
                    <form action="" method="POST">
                        <input type="text" name="name" placeholder="Your Name" required>
                        <input type="email" name="email" placeholder="Your Email" required>
                        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                        <button type="submit">Send Message</button>
                    </form>
                </div>
            </section>

            <section class="portfolio-section">
                <div class="container">
                    <h2>My Portfolio</h2>
                    <div class="portfolio-grid">
                        <div class="portfolio-item">
                            <img src="images/logo.png" alt="Project 1">
                            <h3>wow food</h3>
                            <p>Full functional website.</p>
                        </div>
                        <div class="portfolio-item">
                            <img src="images/logo2.jpg" alt="Project 2">
                            <h3>Growing.</h3>
                            <p></p>
                        </div>
                        <div class="portfolio-item">
                            <img src="images/urban.png" alt="Project 3">
                            <h3>E-commerce website</h3>
                            <p>for clothing Brand </p>
                        </div>
                    </div>
                </div>
            </section>

            <style>
                .contact-section, .portfolio-section {
                    padding: 50px 0;
                    background: #f9f9f9;
                }
                .contact-section h2, .portfolio-section h2 {
                    text-align: center;
                    margin-bottom: 30px;
                    font-size: 36px;
                    color: #333;
                }
                .contact-section form, .portfolio-grid {
                    max-width: 800px;
                    margin: 0 auto;
                }
                .contact-section input, .contact-section textarea {
                    width: 100%;
                    padding: 10px;
                    margin-bottom: 15px;
                    border: 1px solid #ccc;
                    border-radius: 4px;
                }
                .contact-section button {
                    display: block;
                    width: 100%;
                    padding: 10px;
                    background: #007BFF;
                    color: #fff;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 16px;
                }
                .contact-section button:hover {
                    background: #0056b3;
                }
                .portfolio-grid {
                    display: flex;
                    gap: 20px;
                    justify-content: center;
                }
                .portfolio-item {
                    background: #fff;
                    padding: 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                    text-align: center;
                    width: 300px;
                }
                .portfolio-item img {
                    max-width: 100%;
                    border-radius: 8px;
                    margin-bottom: 15px;
                }
                .portfolio-item h3 {
                    font-size: 20px;
                    margin-bottom: 10px;
                }
                .portfolio-item p {
                    font-size: 14px;
                    color: #666;
                }
            </style>
        </main>
    </div>

    <script>
        // Mobile menu toggle
        document.querySelector('.hamburger').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
            this.classList.toggle('active');
        });
    </script>
</body>
</html>
</head>
</html>
<?php include ('partials-front/footer.php'); ?>