<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute Navigator</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body>
    <header>
        <nav>
            <div class="logo">PU NAVIGATOR</div>
            <ul class="nav-links">
                <li><a href="">Home</a></li>
                <li><a href="map.php">Map</a></li>
                <li><a href="buildings.php">Buildings</a></li>
                <li><a href="about.php">About</a></li>
            </ul>

               <div class="nav-auth">

<?php
if(isset($_SESSION['user'])){
    echo "<span class='welcome'>Welcome ".$_SESSION['user']."</span>";
    echo '<a href="profile.php" class="profile-btn">Profile</a>';
    echo '<a href="logout.php" class="logout-btn">Logout</a>';
}else{
    echo '<a href="login.php" class="login-btn">Login</a>';
    echo '<a href="signup.php" class="signup-btn">Sign Up</a>';
}
?>

</div>


            </div>


            <!-- 
            <div class="nav-actions">
                <input type="text" placeholder="Search">
                <button>Start Navigation</button>
            </div> -->
        </nav>
    </header>


<section class="hero">

<div class="hero-slider">

<img src="images/pu1.jpg" class="slide active">
<img src="images/pu2.jpg" class="slide">
<img src="images/pu3.jpg" class="slide">

</div>

<div class="hero-content">

<h1>Panjab University Campus Navigator</h1>

<p>
Explore Panjab University easily. Find departments, buildings,
and campus facilities with our smart navigation system.
</p>

<div class="hero-buttons">

<a href="map.php" class="hero-btn primary-btn">Explore Campus Map</a>
<a href="buildings.php" class="hero-btn secondary-btn">Browse Buildings</a>

</div>

</div>

</section>



  <section class="features">

<h2 class="section-title">Main Features</h2>

<div class="feature-container">

<!-- MAP CARD -->

<a href="map.php" class="feature-card">

<img src="https://media.istockphoto.com/id/1696781145/photo/modern-building-in-the-city-with-blue-sky.jpg?s=612x612&w=0&k=20&c=POfayTyDe06tGX4CeJgS8-fb896MUC46dl3ZbHXBqN4=" alt="Campus Map">

<div class="feature-content">

<h3>Campus Map</h3>

<p>Explore Punjab University campus using an interactive navigation map.</p>

<span class="feature-btn">Open Map</span>

</div>

</a>


<!-- BUILDINGS CARD -->

<a href="buildings.php" class="feature-card">

<img src="https://media.istockphoto.com/id/1696781145/photo/modern-building-in-the-city-with-blue-sky.jpg?s=612x612&w=0&k=20&c=POfayTyDe06tGX4CeJgS8-fb896MUC46dl3ZbHXBqN4=" alt="Buildings Directory">

<div class="feature-content">

<h3>Buildings Directory</h3>

<p>Browse all campus buildings, departments and facilities.</p>

<span class="feature-btn">View Buildings</span>

</div>

</a>

</div>

</section>


    <section class="map-section">

        <h2 class="map-title">Campus Map</h2>
        <p class="map-text">Locate buildings and explore the campus easily.</p>

        <div class="map-container" id="map"></div>

    </section>

    <footer class="footer">

        <div class="footer-container">

            <div class="footer-about">
                <h3>Campus Navigator</h3>
                <p>
                    A web based navigation system designed to help students and visitors
                    easily locate buildings, departments and facilities inside the campus.
                </p>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="map.php">Map</a></li>
                    <li><a href="builtings.php">Buildings</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </div>

            <div class="footer-project">
                <h4>Project Details</h4>
                <p>BCA 3rd Year Project (2026)</p>
                <p>Dayanand Anglo Vedic College</p>
                <p>Sector 10, Chandigarh</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                Developed by Daljeet Singh (8121) & Ibran Khan (8029)
            </p>
        </div>

    </footer>

    <script>

let slides = document.querySelectorAll(".slide");
let index = 0;

function changeSlide(){

slides[index].classList.remove("active");

index = (index + 1) % slides.length;

slides[index].classList.add("active");

}

setInterval(changeSlide, 4000);



      var map = L.map('map').setView([30.7612, 76.7664], 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
 attribution: '© OpenStreetMap contributors'
}).addTo(map);

L.marker([30.7612, 76.7664])
.addTo(map)
.bindPopup("Punjab University Library");

L.marker([30.7605, 76.7680])
.addTo(map)
.bindPopup("Computer Science Department");



    </script>

</body>

</html>