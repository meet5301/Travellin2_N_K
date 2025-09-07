<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelScapes</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="./css/style.css">

<script>
      document.addEventListener("DOMContentLoaded", function() {
        const toggle = document.querySelector(".dropdown-toggle");
        const dropdown = document.querySelector(".dropdown-menu");

        toggle.addEventListener("click", function(event) {
            event.preventDefault();
            dropdown.classList.toggle("open");
        });

        document.addEventListener("click", function(event) {
            if (!event.target.closest(".discover")) {
                dropdown.classList.remove("open");
            }
        });
    })
    </script>
</head>
<body>
<header>
    <input type="checkbox" name="" id="toggler">
    <label for="toggler" class="fas fa-bars"></label>
    <a href="#" class="logo"><span>TravelScapes</span></a>
    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#products">Places</a>
        <div class="discover">
            <a href="#" class="dropdown-toggle">Discover Us <span class="arrow">&#9660;</span></a>
            <ul class="dropdown-menu">
                <li><a href="#destination">View Company Details</a></li>
                <li><a href="#tours">View Package</a></li>
                <li><a href="#contact">View Gallery</a></li>
                <li><a href="#faq">View Review</a></li>
            </ul>
        </div>
        <a href="#contact">Contact Us</a>

    </nav>

    <nav class="navbar1">
        <a href="./Login/login.php">Login/Signup</a>
    </nav>
</header>
<section class="home" id="home">

</section>


<section class="about" id="about">

    <h1 class="heading"> <span> about </span> us </h1>

    <div class="row">

        <div class="video-container">
            <video src="./images/Maldives Travel .webm" loop autoplay muted></video>
            <h3>Best Places</h3>
        </div>

        <div class="content">
            <h3>why choose us?</h3>
<p> What truly sets us apart is our unwavering commitment to your satisfaction. Our 24/7 customer support is always ready to assist you, and we offer competitive prices and exclusive deals to save you money while you explore the world. Choose our travel website, and you're not just a traveler; you're part of a community that values your journey and strives to make it enjoyable and hassle-free. Join us today for unforgettable adventures, where your travel needs take center stage.</p>
            <a href="./aboutus.php" class="btn">learn more</a>
        </div>

    </div>

</section> 

<section class="icons-container">

    <div class="icons">
        <img src="./images/icon-1.png" alt="">
        <div class="info">
            <h3>free booking</h3>
            <span>on all orders</span>
        </div>
    </div>

    <div class="icons">
        <img src="./images/icon-2.png" alt="">
        <div class="info">
            <h3>10 days returns</h3>
            <span>moneyback guarantee</span>
        </div>
    </div>

    <div class="icons">
        <img src="./images/icon-3.png" alt="">
        <div class="info">
            <h3>offer & gifts</h3>
            <span>on all orders</span>
        </div>
    </div>

    <div class="icons">
        <img src="./images/icon-4.png" alt="">
        <div class="info">
            <h3>secure paymens</h3>
            <span>protected by Razorpay</span>
        </div>
    </div>

</section>


<section class="products" id="products">
    
       <h1 class="heading"> Popular <span>Places</span> </h1>
       <div class="viewall">
       <a href="./places.php" class="btn">View All</a>
       </div>

    <div class="box-container">

        <div class="box">
            <div class="image">
                <img src="./images/Manali.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Manali</h3>
                <div class="price">Rs 35000</div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/Rajasthan.jpg" alt="">
                <div class="icons">
                     <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                   </div>
            </div>
            <div class="content">
                <h3>Rajasthan</h3>
                <div class="price">Rs 40000</div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/Ladakh.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Ladakh</h3>
                <div class="price">Rs 50000 </div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/Chennai.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Chennai</h3>
                <div class="price">Rs 30000 </div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/kerala.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Kerala</h3>
                <div class="price">Rs 21000</div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/goa.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Goa</h3>
                <div class="price">Rs 15000</div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/sikkim.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Sikkim</h3>
                <div class="price">Rs 55000</div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/Pune.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Pune</h3>
                <div class="price">Rs 15000</div>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="./images/Mumbai.jpg" alt="">
                <div class="icons">
                    <a href="./Login/login.php" class="cart-btn">Visit Us</a>
                </div>
            </div>
            <div class="content">
                <h3>Mumbai</h3>
                <div class="price">Rs 15000</div>
            </div>
        </div>

    </div>

</section>


<section class="review" id="review">

<h1 class="heading"> customer's <span>review</span> </h1>

<div class="box-container">

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Booking my dream trip to the serene backwaters of Kerala was a breeze with Travelscapes – seamless and stress-free! </p>
        <div class="user">
            <img src="./images/pic-1.jpg" alt="atharva pfp">
            <div class="user-info">
                <h3>Khushi</h3>
                <span>Goa</span>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </div>

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Thanks to Travelscapes, I explored the majestic beauty of Rajasthan with ease, and the deals were unbeatable!</p>
        <div class="user">
            <img src="./images/pic-2.png" alt="Yash pfp">
            <div class="user-info">
                <h3>Nidhi</h3>
                <span>Maharashtra</span>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </div>

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Made my adventure to the mesmerizing Himalayan mountains unforgettable, with expert guidance and fantastic itineraries</p>
        <div class="user">
            <img src="./images/pic-3.jpg" alt="Tejas pfp">
            <div class="user-info">
                <h3>jinal</h3>
                <span>Kerala</span>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </div>

</div>

</section>


<section class="contact" id="contact">

    <h1 class="heading"> <span> contact </span> us </h1>

    <div class="row">

        <form action="">
            <input type="text" placeholder="name" class="box">
            <input type="email" placeholder="email" class="box">
            <input type="number" placeholder="number" class="box">
            <textarea name="" class="box" placeholder="message" id="" cols="30" rows="10"></textarea>
            <input type="submit" value="send message" class="btn">
        </form>

        <div class="image">
            <img src="./images/contact-img.svg" alt="">
        </div>

    </div>

</section>


<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>quick links</h3>
            <a href="#home">Home</a>
            <a href="#about">About </a>
            <a href="#product">Places</a>
            <a href="#contact">Contact Us</a>

        </div>

        <div class="box">
            <h3>extra links</h3>
            <a href="https://www.instagram.com" target="_blank" class="social-icon">
            <i class="fab fa-instagram"></i>  Instagram</a>
            
            <a href="https://www.facebook.com" target="_blank" class="social-icon">
    <i class="fab fa-facebook-f"></i>  Facebook
  </a>
  <a href="https://www.twitter.com" target="_blank" class="social-icon">
    <i class="fab fa-twitter"></i>  Twitter
  </a>
        </div>

        
       

        
    </div>

    <div class="col-lg-12 text-center">
                    <div class="footer__copyright__text">
                        <p>Copyright ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script> 
                            This project devlope by DESAI KHUSHI, NIDHI GAJERA, JINAL RAMANI
                        </p>
                    </div>
               
                    </div>

</section>

<script src="./js/script.js"></script>

</body>
</html>
