<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Triptastic - Kolkata Tour Planner</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;        
        }
        /* Logo Styling */
        .logo img {
            width: 140px;
            border: 4px solid #fff;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.7);
        }

        /* Navbar Options Styling */
        .navbar a {
            margin: 0 15px;
            font-weight: bold;
            text-decoration: none;
            color: #000;
            position: relative;
            transition: color 0.3s ease;
            font-size: 20px;
        }

        .navbar a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3.5px;
            display: block;
            margin-top: 5px;
            right: 0;
            background: #007BFF;
            transition: width 0.3s ease;
        }

        .navbar a:hover {
            color: #007BFF;
        }

        .navbar a:hover::after {
            width: 100%;
            left: 0;
            background: #007BFF;
        }

        /* Login Button */
        .login-btn {
            background: #007BFF;
            color: #fff;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            transition: background 0.3s ease;
            font-weight: bold;
        }

        .login-btn:hover {
            background: #7f7dd6;
        }

        /* Header Container */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            background: rgb(229, 245, 247);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 50px 50px;
            border-bottom: #7a4351;
        }

        .navbar {
            display: flex;
            align-items: center;
        }

        /* Background Video */
        .video-container {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .background-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 85%;
            object-fit: cover;
            z-index: -1;
            border: 8px solid rgb(245, 238, 213);
        }

        /* Overlay Text */
        .overlay-text {
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 20px 40px;
            border-radius: 10px;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            font-family: Arial, sans-serif;
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.8);
            animation: fadeZoom 1.5s ease-out forwards;
        }

        @keyframes fadeZoom {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.8);
            }

            60% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.1);
            }

            100% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

/* Gallery Styling */
        .bodies{
            background:url('l.jpeg') no-repeat center center fixed;
      background-size: cover;        
        }
        .gallery {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .container {
            position: relative;
        }

        .container img {
            width: 500px;
            height: 400px;
            border: 2px solid floralwhite;
            border-radius: 13px;
            box-shadow: 4px 7px 7px 0px #00000042;
            cursor: pointer;
            margin: 10px;
            transition: 400ms;
        }

        .container img:hover {
            filter: unset;
            transform: scale(1.03);
        }

        .text {
            position: absolute;
            bottom: 20px;
            left: 10px;
            right: 10px;
            color: white;
            font-size: 20px;
            font-weight: bold;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 8px;
            border-radius: 5px;
            line-height: 1.6;
        }

        .overlay {
            position: absolute;
            top: 20px;
            left: 60px;
            right: 60px;
            text-align: center;
            color: white;
        }

        .overlay h2 {
            margin: 0;
            font-size: 24px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .explore-btn {
            margin-top: 10px;
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            background-color: #ff5722;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }

        .explore-btn:hover {
            background-color: #e64a19;
        }

        .texts {
            position: absolute;
            bottom: 10px;
            left: 10px;
            right: 10px;
            max-height: 50%;
            overflow-y: auto;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 10px;
            border-radius: 8px;
            font-size: 24px;
        }

        .texts::-webkit-scrollbar {
            width: 6px;
        }

        .texts::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 3px;
        }

        .texts::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }

        /* Slider Section */
         .slider {
      position: relative;
      width: 100%;
      overflow: hidden;
      padding: 50px 0;
    }

    .slides-wrapper {
      overflow: hidden;
      width: 100%;
    }

    .slides {
      display: flex;
      transition: transform 0.5s ease-in-out;
      gap: 30px;
      padding: 0 30px;
    }

    .slide {
      flex: 0 0 60%;
      max-width: 60%;
      height: 400px;
      background-size: cover;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
      border: 8px solid white;
      color: white;
      text-shadow: 2px 2px 5px black;
      font-size: 1.8rem;
      box-sizing: border-box;
    }

    .slide-content {
      background: rgba(0, 0, 0, 0.4);
      padding: 30px 50px;
      border-radius: 15px;
      text-align: center;
      max-width: 90%;
    }

    .explore-link {
      display: inline-block;
      margin-top: 12px;
      padding: 10px 18px;
      font-size: 16px;
      color: #fff;
      background: linear-gradient(45deg, #ff6a00, #ee0979);
      border-radius: 30px;
      text-decoration: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .explore-link:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
      animation: pulse 1s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .slider-button {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(0, 0, 0, 0.5);
      color: white;
      border: none;
      font-size: 2rem;
      padding: 10px 15px;
      cursor: pointer;
      z-index: 2;
      border-radius: 50%;
    }

    .prev-btn { left: 10px; }
    .next-btn { right: 10px; }

        @keyframes slide {
            0% {
                transform: translateX(0);
            }

            33% {
                transform: translateX(-100%);
            }

            66% {
                transform: translateX(-200%);
            }

            100% {
                transform: translateX(0);
            }
        }

        .slide-content {
    background: rgba(0, 0, 0, 0.4);
    padding: 30px 50px; /* More padding for breathing space */
    border-radius: 15px;
    text-align: center;
    max-width: 90%; /* Make it take more width inside slide */
}

        /* Footer Styling */
        .footer-background {
            background: url("ftimg.jpg") no-repeat center center/cover;
            width:100%;
            height:auto;
            display:block;
            max-width:100%;
            padding: 80px 20px 40px;
            text-align: center;
            border:8px solid white
        }

        .footer-heading {
            background: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 40px;
            margin-bottom: 40px;
            font-weight: bold;
            transition: transform 0.3s ease;
            padding:20px;
    
        }

        .footer {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 40px 20px;
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-column {
            flex: 1 1 220px;
            max-width: 250px;
        }

        .footer-column h3 {
            margin-bottom: 15px;
            font-size: 20px;
        }

        .footer-column ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: white;
            text-decoration: none;
            transition: text-decoration 0.2s ease;
        }

        .footer-column ul li a:hover {
            text-decoration: underline;
        }

        .footer-column form {
            display: flex;
            flex-direction: column;
        }

        .footer-column input[type="email"] {
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 4px;
        }

        .footer-column button {
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        @media (max-width: 768px) {
            .footer {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
  <div class="header">
    <!-- Logo -->
    <div class="logo">
      <img src="logowo.png" alt="Logo">
    </div>

    <!-- Navigation -->
    <div class="navbar">
      <a href="Samhome.php">HOME</a>
      <a href="abouts6.html">ABOUT</a>
      <a href="samplan.html">TRIP PLANNING</a>
      <a href="contact.html">CONTACT US</a>
      <a href="morepage2.html">MORE</a>
    </div>

    <?php
        if (isset($_SESSION) && count($_SESSION) == 0) {
      echo "<a href='index.html' class='login-btn'>Login</a>";
    } else{ 
       echo "<a href='logout.php' class='login-btn'>Logout</a>";
    }
    ?>
   
  </div>

  <div class="video-container">
    <video autoplay muted loop class="background-video">
      <source src="home.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="overlay-text">
     <marquee> From colonial charm to cultural treasures — explore Kolkata like never before with our expert-guided tours.</marquee>
    </div>
  </div>
    <div class="bodies">
  <!-- Gallery -->
  <div class="gallery">
    <div class="container">
      <img src="p1.jpg" alt="Taxi and Clock Tower">
      <div class="text"> Who we are?<br><br>Kolkata Tour Planner Agency “Triptastic” is your trusted travel companion in the City of Joy. From historic landmarks to hidden gems, we help you experience the essence of <br>Kolkata like a true local.</div>
    </div>

    <div class="container">
      <img src="p3.jpg" alt="Bridge and Building">
      <div class="text">Why Choose Us
        <ul>
            <li>Local Expert Guides</li>
            <li>Budget-Friendly Options</li>
            <li>Customizable Itineraries</li>
            <li>24/7 Customer Support</li>
        </ul></div>
    </div>

    <div class="container">
      <img src="p4.jpg" alt="Bridge and Columns">
      <div class="overlay">
        <h2>Some Reviews of our Page</h2>
           <p> <a href="review.php" class="explore-btn">Explore More</a></p>
      </div>
      <div class="texts">
        <p>Loved the cultural experience in North Kolkata.-Tiyasa Chatterjee</p>
        <p>The tour was good but the hotel could be better.-Rahul Das</p>
        <p>Very well organized trip with helpful guides.-Aditi Sen</p>
        <p>Excellent transport facilities and timing.-Arjun Ghosh</p>
        <p>Enjoyed the food walk and historical narration.-Riya Bose</p>
        <p>very good service.-Tiyasa Chatterjee</p>
      </div>
    </div>

   <div class="slider">
    <button class="slider-button prev-btn">&#10094;</button>
    <div class="slides-wrapper">
      <div class="slides">
        <div class="slide" style="background-image: url('intro1.jpg');">
          <div class="slide-content">
            <h1>COME!!!</h1>
            <h2>Explore historical and architectural landmarks</h2>
            <p>with Triptastic. <a href="square1.html" class="explore-link">Explore now</a></p>
          </div>
        </div>
        <div class="slide" style="background-image: url('nandan.jpeg');">
          <div class="slide-content">
            <h1>Step into</h1>
            <h2>The soul of the city where art, music, poetry</h2>
            <p>breathe in every corner. <a href="square2.html" class="explore-link">Explore now</a></p>
          </div>
        </div>
        <div class="slide" style="background-image: url('eliot.jpeg');">
          <div class="slide-content">
            <h1>Come, escape</h1>
            <h2>the chaos and find joy where</h2>
            <p>nature blossoms and laughter flows. <a href="square3.html" class="explore-link">Explore now</a></p>
          </div>
        </div>
        <div class="slide" style="background-image: url('intro3.jpg');">
          <div class="slide-content">
            <h1>Feel the divine calling</h1>
            <h2>in spiritual spaces glowing</h2>
            <p>with faith and eternal peace. <a href="square4.html" class="explore-link">Explore now</a></p>
          </div>
        </div>
      </div>
    </div>
    <button class="slider-button next-btn">&#10095;</button>
  </div>

    <div class="footer-background">
        <h1 class="footer-heading">PLAN YOUR NEXT ADVENTURE</h1>
        
        <footer class="footer">
          <div class="footer-container">
            <div class="footer-column">
              <h3>About</h3>
              <ul>
                <li><a href="abouts6.html">About Us</a></li>
                <li><a href="faq.html">FAQ</a></li>
                <li><a href="policy.html">Privacy Policy</a></li>
              </ul>
            </div>
            <div class="footer-column">
              <h3>Explore</h3>
              <ul>
                                <li><a href="blog.html">Blog</a></li>
                <li><a href="inspire.html">Get Inspired</a></li>
              </ul>
            </div>
            <div class="footer-column">
              <h3>Contact</h3>
              <ul>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="customer.html">Customer Service</a></li>
                              </ul>
            </div>
            <div class="footer-column">
              <h3>Stay Updated</h3>
              <form action="#" method="post">
                <input type="email" name="email" placeholder="Your Email Address">
                <button type="submit">Subscribe</button>
              </form>
            </div>
          </div>
        </footer>
    </div>
      <script>
    const slidesContainer = document.querySelector('.slides');
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');

    let currentIndex = 0;

    function updateSlidePosition() {
      const slideWidth = slides[0].offsetWidth + 30;
      slidesContainer.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
    }

    nextBtn.addEventListener('click', () => {
      if (currentIndex < slides.length - 1) {
        currentIndex++;
        updateSlidePosition();
      }
    });

    prevBtn.addEventListener('click', () => {
      if (currentIndex > 0) {
        currentIndex--;
        updateSlidePosition();
      }
    });

    window.addEventListener('resize', updateSlidePosition);
    window.addEventListener('load', updateSlidePosition);
  </script>

</body>
</html>