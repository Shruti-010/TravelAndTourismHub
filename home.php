<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- header section start -->
    <section class="header">
        <a href="home.php" class="logo">TRAVEL</a>

        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="package.php">package</a>
            <a href="Book.php">Book</a>
        </nav>

        <div id="menu-btn" class="fas fa-bars"></div>

    </section>
    <!-- header section end -->

    <!-- home section starts -->

    <section class="home">
        <div class="swiper home-slider">
            <div class="swiper-wrapper">

                <!-- <div class="swiper-slide slide" style="background: url(assets/video1.mp4) no-repeat">
                    <div class="content">
                        <span>explore, discover, travel</span>
                        <h3>travel around the world</h3>
                        <a href="package.php" class="btn">Discover more</a>
                    </div>
                </div>
                -->

                <div class="swiper-slide slide">
                    <div class="video-container">
                        <video autoplay muted loop>
                            <source src="assets/video1.mp4" type="video/mp4">
                        </video>
                        <div class="content">
                            <span>explore, discover, travel</span>
                            <h3>travel around the world</h3>
                            <a href="package.php" class="btn">Discover more</a>
                        </div>
                    </div>
                </div>


                <div class="swiper-slide slide" style="background: url(assets/about2.jpg) no-repeat">
                    <div class="content">
                        <span>explore, discover, travel</span>
                        <h3>discover the new places</h3>
                        <a href="package.php" class="btn">Discover more</a>
                    </div>
                </div>

                <div class="swiper-slide slide" style="background: url(assets/about1.jpg) no-repeat">
                    <div class="content">
                        <span>explore, discover, travel</span>
                        <h3>make your tour worthwhile</h3>
                        <a href="package.php" class="btn">Discover more</a>
                    </div>
                </div>

            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

        </div>

    </section>

    <!-- home section end -->

    <!-- service section start -->

    <section class="services">

        <h1 class="head-title"> Our services </h1>

        <div class="box-container">
            <div class="box">
                <img src="assets/a1.png" alt="adventure">
                <h3>adventure</h3>
            </div>

            <div class="box">
                <img src="assets/trekking.png" alt="trekking">
                <h3>trekking</h3>
            </div>

            <div class="box">
                <img src="assets/tour_guide.png" alt="tour guide">
                <h3>tour guide</h3>
            </div>

            <div class="box">
                <img src="assets/camp_fire.png" alt="Camp fire">
                <h3>Camp fire</h3>
            </div>

            <div class="box">
                <img src="assets/off_road.png" alt="off road">
                <h3>off road</h3>
            </div>

            <div class="box">
                <img src="assets/camp.png" alt="camping">
                <h3>camping</h3>
            </div>
        </div>

    </section>
    <!-- service section end -->


    <!-- home about section start-->

    <section class="home-about">
        <div class="image">
            <img src="assets/sunset.jpg" alt="">
        </div>

        <div class="content">
            <h3>About us</h3>
            <p>Welcome to our Travel and Tourism Management System!
                We are passionate about making your travel dreams come true by offering exciting adventures, trekking
                experiences, campfire nights, and professional tour guides. Our mission is to provide safe, affordable,
                and unforgettable travel experiences for everyone. We believe in connecting people with nature, culture,
                and new destinations through well-planned and enjoyable trips. Join us and create memories that will last a lifetime!</p>
            <a href="about.php" class="btn"> read more</a>
        </div>
    </section>

    <!-- home about section end -->



    <!--home package section start-->

    <section class="home-packages">

        <h1 class="head-title"> Our Packages </h1>

        <div class="box-container">

            <div class="box">
                <div class="image">
                    <img src="assets/goa1.jpg" alt="Goa Beach">
                </div>
                <div class="content">
                    <h3>Goa Beach Package – 4D/3N</h3>
                    <p>Enjoy sun-kissed beaches with our affordable Goa getaway! Includes comfortable hotel stay, daily breakfast, and guided sightseeing tours of North & South Goa. Perfect for beach lovers and partygoers!</p>
                    <p><strong>Price:</strong> ₹30,000</p>
                    <a href="book.php" class="btn">Book now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="assets/manali.jpg" alt="Manali Honeymoon">
                </div>
                <div class="content">
                    <h3>Manali Package – 5D/4N</h3>
                    <p>Celebrate love in the snowy mountains of Manali. This romantic package includes Volvo bus transport, deluxe hotel stay, snow activities, and a visit to the breathtaking Rohtang Pass.</p>
                    <p><strong>Price:</strong> ₹24,500</p>
                    <a href="book.php" class="btn">Book now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="assets/rajasthan.jpg" alt="Rajasthan Tour">
                </div>
                <div class="content">
                    <h3>Rajasthan Heritage Tour – 6D/5N</h3>
                    <p>Step into a royal past with visits to Jaipur, Jodhpur, and Udaipur. Explore majestic forts, vibrant bazaars, and cultural performances in this colorful Rajasthani adventure.</p>
                    <p><strong>Price:</strong> ₹55,000</p>
                    <a href="book.php" class="btn">Book now</a>
                </div>
            </div>
        </div>

        <div class="load-more"> <a href="package.php" class="btn"> Load More </a></div>
    </section>

    <!--home package section end-->


    <!-- home offer section start -->

    <section class="home-offer">
        <div class="content">
            <h3>upto 50% off</h3>
            <p>Get up to 50% off on selected travel packages! Book now and enjoy exclusive discounts on your next adventure. Limited time offer, don't miss out!</p>
            <p>seats are filling fast—plan your dream vacation today!</p>
            <a href="book.php" class="btn">Book Now</a>
        </div>
    </section>

    <!-- home offer section end -->


    <!-- footer section starts-->
    <section class="footer">

        <div class="box-container">

            <div class="box">
                <h3>quick links</h3>
                <a href="home.php"><i class="fas fa-angle-right"></i> Home </a>
                <a href="about.php"><i class="fas fa-angle-right"></i> About </a>
                <a href="package.php"><i class="fas fa-angle-right"></i> package </a>
                <a href="Book.php"><i class="fas fa-angle-right"></i> Book </a>
            </div>

            <div class="box">
                <h3>extra links</h3>
                <a href="#"><i class="fas fa-angle-right"></i> Ask questions </a>
                <a href="#"><i class="fas fa-angle-right"></i> about us </a>
                <a href="#"><i class="fas fa-angle-right"></i> privacy policy </a>
                <a href="#"><i class="fas fa-angle-right"></i> terms of use </a>
            </div>

            <div class="box">
                <h3>contact links</h3>
                <a href="#"><i class="fas fa-phone"></i> +123-456-7890 </a>
                <a href="#"><i class="fas fa-phone"></i> +111-222-3333 </a>
                <a href="#"><i class="fas fa-envelope"></i> shrutinikaju@gmail.com </a>
                <a href="#"><i class="fas fa-map"></i> nagpur, India - 400024 </a>
            </div>

            <div class="box box1">
                <h3>follow us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i> facebook </a>
                <a href="#"><i class="fab fa-twitter"></i> X </a>
                <a href="#"><i class="fab fa-instagram"></i> Instagram </a>
                <a href="#"><i class="fab fa-linkedin"></i> Linkedin </a>
            </div>

        </div>

        <div class="credit"> Created by <span>S & S Production</span> | all rights reserved! </div>

    </section>

    <!-- footer section ends -->


    <!-- swiper js link -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- custom js link -->
    <script src="script.js"></script>

</body>

</html>