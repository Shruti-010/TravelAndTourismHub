<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Travel Package Booking</title>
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



    <div class="form-wrapper">
        <div class="booking-container">
            <h1>Book Your Travel Package</h1>

            <!-- your form here -->
            <!-- <form id="bookingForm" action="book.php" method="post" onsubmit="return validateForm()"> -->
            <form id="bookingForm" onsubmit="return handleBooking(event)">

                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" placeholder="1234567890" required>
                </div>

                <!-- ... Inside your form -->
                <div class="form-group">
                    <label for="package">Select Package:</label>
                    <select id="package" name="package" required onchange="calculateTotal()">
                        <option value="">--Select a Package--</option>
                        <option value="goa">Goa Beach Package (₹30,000)</option>
                        <option value="manali">Manali Package (₹24,500)</option>
                        <option value="rajasthan">Rajasthan Heritage Tour (₹55,000)</option>
                        <option value="kerala">Kerala Backwater Delight (₹25,000)</option>
                        <option value="andaman">Andaman Island Escape (₹50,000)</option>
                        <option value="north_east">North East Explorer (₹60,500)</option>
                        <option value="kashmir">Kashmir Paradise (₹23,500)</option>
                        <option value="ladakh">Leh-Ladakh Adventure (₹28,000)</option>
                        <option value="ooty">Ooty & Kodaikanal Hill Tour (₹38,000)</option>
                        <option value="jaipur">Jaipur City Tour (₹29,000)</option>
                        <option value="mumbai">Mumbai City Highlights (₹32,000)</option>
                        <option value="varanasi">Varanasi Spiritual Tour (₹40,000)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="people">Number of People:</label>
                    <input type="number" id="people" name="people" min="1" value="1" onchange="calculateTotal()" required>
                </div>

                <div class="form-group">
                    <label>Total Price:</label>
                    <input type="text" id="total" name="total" readonly style="background:#eee;">
                </div>


                <div class="form-group">
                    <label for="travel_date">Travel Date:</label>
                    <input type="date" id="travel_date" name="travel_date" required>
                </div>
                <div class="form-group">
                    <label for="message">Additional Message:</label>
                    <textarea id="message" name="message" rows="4" placeholder="Any special requests"></textarea>
                </div>
                <button type="submit" class="btn" onclick="submit">Book Now</button>
            </form>

            <!-- Confirmation Message -->
            <div id="confirmation" style="display: none;">
                <h2>✅ Booking Successful!</h2>
                <button onclick="toggleDetails()">Show Details</button>
                <div id="details" style="display: none; margin-top: 1rem;"></div>
            </div>


        </div>


    </div>
   
   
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