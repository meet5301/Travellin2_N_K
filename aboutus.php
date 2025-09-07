<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - TravelScapes</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/about.css">
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
    <style>
        

        .about-us h1 {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .content-section {
            display: flex;
            align-items: center;
            margin: 2rem 0;
        }

        .content-section.reverse {
            flex-direction: row-reverse;
        }

        .content-section .image {
            flex: 1;
            text-align: center;
        }

        .content-section .image img {
            max-width: 80%;
            border-radius: 10px;
        }

        .content-section .text {
            flex: 2;
            padding: 1rem;
        }

        .team-section {
            text-align: center;
            margin-top: 2rem;
        }

        .team-section h2 {
            margin-bottom: 1rem;
        }

        .team-member {
            display: inline-block;
            margin: 1rem;
            text-align: center;
        }

        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 0.5rem;
        }

        .back-button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
        }

        .back-button:hover {
            background-color: #0056b3;
        }

       
       
    </style>
</head>
<body>
<header>
    <a href="#" class="logo"><span>TravelScapes</span></a>
    <button onclick="goBack()" class="back-button">&larr; Back</button>
</header>

<section class="about-us">
   
    <div class="container">
        <h1>About Us</h1>
        <p>Welcome to TravelScapes! We are your trusted partner for planning the perfect travel experience. Whether you’re looking for seamless travel package booking or top-notch hotel management services, we’re here to make every journey memorable and hassle-free.</p>

        <div class="content-section">
            <div class="image">
                <img src="./images/about2.png" alt="Our Vision">
            </div>
            <div class="text">
                <h2>Our Vision</h2>
                <p>At TravelScapes, we believe in making travel simple, accessible, and enriching for everyone. From exotic destinations to cozy stays, we strive to offer you unforgettable experiences and curated travel packages tailored to your needs.</p>
            </div>
        </div>

        <div class="content-section reverse">
            <div class="image">
                <img src="./images/about1.png" alt="Our Services">
            </div>
            <div class="text">
                <h2>Our Services</h2>
                <p>Our services include:
                    Booking personalized travel packages
                        Comprehensive hotel management solutions
                        24/7 customer support for a seamless experience
                     With us, your travel is in expert hands.
                </p>
            </div>
        </div>

        <div class="team-section">
            <h2>Meet Our Founders</h2>
            <div class="team-member">
                <img src="images/team-khushi.jpg" alt="Khushi Desai">
                <h3>Khushi Desai</h3>
                <p><strong>CEO & Founder</strong></p>
                <p>Khushi leads with a vision to simplify travel and create memorable journeys for everyone.</p>
            </div>
            <div class="team-member">
                <img src="images/team-jinal.jpg" alt="Jinal Ramani">
                <h3>Jinal Ramani</h3>
                <p><strong>Customer Relations Manager</strong></p>
                <p>Jinal ensures every customer receives exceptional service and personalized recommendations.</p>
            </div>
            <div class="team-member">
                <img src="images/team-nidhi.jpg" alt="Nidhi Gajera">
                <h3>Nidhi Gajera</h3>
                <p><strong>Head of Operations</strong></p>
                <p>Nidhi manages all operational aspects, ensuring every trip is planned to perfection.</p>
            </div>
        </div>
    </div>
</section>

<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>quick links</h3>
            <a href="../Login/loggedinhome.php">Home</a>
            <a href="#about">About </a>
            <a href="#products">Places</a>
            <a href="#review">Review</a>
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

</body>
</html>
