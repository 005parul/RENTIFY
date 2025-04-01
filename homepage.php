<?php

session_start();
ob_start(); 
include("connect.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">



    <link rel="stylesheet" href="hpstyles.css">

</head>

<body>
    
    <video autoplay muted loop id="bgVideo" style=" top: 0;
            left: 0;
            width:100%;
            height: 800px;
            object-fit: cover;">
        <source src="rentify-video.mp4" type="video/mp4" >
        Your browser does not support the video tag.
    </video>

    <!-- Transparent Navbar -->
    <nav class="navbar navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" style="font-size: 30px;">
                <img src="rentify-final-logo.jpg" alt="" width="100" height="100" style="border-radius: 50px;" class="d-inline-block align-text-top">
                Hello
                <?php
                if (isset($_SESSION['email'])) {
                    $email = $_SESSION['email'];
                    $query = mysqli_query($conn, "SELECT users.* FROM users WHERE users.email_id='$email'");
                    while ($row = mysqli_fetch_array($query)) {
                        echo $row['username'];
                    }
                }
                if(isset($_SESSION['user_id'])) {
                    $user = $_SESSION['user_id'];
                }
                ?>
            </a>

            <button class="geo-btn" onclick="getLocation()">📍 Get Location</button>
            <div class="location-display">
    <p id="location-text">Location: Not Fetched</p>
</div>
            <a href="logout.php"><button class="logout-btn">Logout</button></a>
        </div>
    </nav>
    
    <div class="midfont">
        <h3 id="sharefont">Share with Care</h3>
        <!-- <img src="heart.png" id="heart-img" /> -->
    </div>

    <div id="colorBar">
        <div class="container">
            <div class="row">
                <div class="col">
                    <a href="page.php"><button class="catalog" id="book" data-hover-text="BOOKS/NOVELS/STUDY MATERIAL"><img src="BOOK.png" class="catalog" /></button></a>
                </div>
                <div class="col">
                    <a href="furniture.php"><button class="catalog" id="furniture" data-hover-text="FURNITURE"><img src="FURNITURE.png" class="catalog" /></button></a>
                </div>

            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <a href="decoration.php"><button class="catalog" id="decoration" data-hover-text="PARTY DECORATION MATERIAL"><img src="DECORATION.png" class="catalog" /></button></a>
                </div>
                <div class="col">
                   <a href="sports.php"> <button class="catalog" id="sports" data-hover-text="SPORT EQUIPMENTS"><img src="SPORTS.png" class="catalog" /></button></a>
                </div>

            </div>
        </div>




    </div> <!-- Color bar added here -->

    <!-- <form id="form">
        <h1>Welcome to Rentify</h1>
    </form> -->

    <div id="content">
        <div class="container">
            <h2 class="text-center my-5">What Our Customers Say</h2>

            <div id="reviewCarousel" class="carousel slide" data-ride="carousel">
                <!-- Carousel indicators -->
                <ol class="carousel-indicators">
                    <li data-target="#reviewCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#reviewCarousel" data-slide-to="1"></li>
                    <li data-target="#reviewCarousel" data-slide-to="2"></li>
                </ol>

                <!-- Carousel items -->
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="person1.jpg" class="rounded-circle" alt="Customer 1">
                        <h5>John Doe</h5>
                        <p>"Amazing service! I'm extremely satisfied with the product and the customer support."</p>
                    </div>
                    <div class="carousel-item">
                        <img src="person2.jpg" class="rounded-circle" alt="Customer 2">
                        <h5>Jane Smith</h5>
                        <p>"The quality is top-notch. Fast delivery and a smooth shopping experience!"</p>
                    </div>
                    <div class="carousel-item">
                        <img src="person3.jpg" class="rounded-circle" alt="Customer 3">
                        <h5>Alex Johnson</h5>
                        <p>"I had some questions, and customer support was quick to assist me. Highly recommend!"</p>
                    </div>
                </div>

                <!-- Carousel controls -->
                <a class="carousel-control-prev" href="#reviewCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#reviewCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
        <footer class="footer">
        <div class="footer-container">
            <div class="back">
            <div class="footer-left">
               
                <h2>Rentify</h2>
            </div>
        </div>
        <div class="subscribe">
            <p>Subscribe now</p>
            <input type="email" placeholder="Your email">
            <button>Subscribe</button>
        </div>
        <div class="footer-container">
            <div class="footer-section">
                <h3>About Us</h3>
                <p>Rentify is your trusted platform for renting essentials.
                  We offer a seamless experience to rent items affordably.
                Our mission is to make rental services accessible to everyone.</p>
                  <p> We connect users with verified suppliers for a hassle-free experience.
                Join us and explore a new way to rent with ease.</p>
            </div>
            <div class="footer-section">
                <h3>Contact US</h3>
        
                <p>We are available 24/7 to assist you with any inquiries or support you may need.

                    For any questions, concerns, or assistance, feel free to reach out to us at any time.
                     Our team is always ready to provide prompt and reliable support.</p>
                <P>  Phone number:3245678349</P>
            </div>
            <div class="footer-section">
                <h3>Built By</h3>
                <p>Parul Bhople</p>
                <p>Manal Ulde</p>
                <p>Priya Amrolkar</p>
                <p>Shreya Mukherjee</p>
                <div class="social-icons">
                    <a href="#">&#x1F426;</a>
                    <a href="#">&#x1F517;</a>
                    <a href="#">&#x1F4F1;</a>
                </div>
            </div>
        </div>
        </div>
        
    </footer>

        <!-- Bootstrap JS & Dependencies -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="location.js"></script>
    </div>
</body>

</html>