
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TanzaniaStay - Find Your Stay</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>


<!-- Navigation Bar -->
<nav>
    <div class="top-bar">
        <div class="logo">
            Tanzania<span>Stay</span>
        </div>

        <div class="auth">
            <a href="#">Login</a>
            <a href="#">Register</a>
        </div>
    </div>

    <!-- service Menu -->
    <div class="service-menu">
        <a href="#">Hotels</a>
        <a href="#">Guesthouses</a>
        <a href="#">Lodges</a>
        <a href="#">Food Points</a>
    </div>

    <!-- Extra Navigation -->
    <div class="navigation">
        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <div class="dropdown-menu" id="dropdownMenu">
            <a href="#">Home</a>
            <a href="#">About Us</a>
            <a href="#">Contact Us</a>
            <a href="#">Settings</a>
            <a href="#">Help & Support</a>
        </div>
    </div>
</nav>


<!-- Hero Section -->
<section class="hero">

    <div class="slide active">
        <img src="{{ asset('images/hotel1.jpg') }}" alt="Hotel">
        <div class="hero-text">
            <h1>Welcome to TanzaniaStay</h1>
            <p>Find the best hotels, lodges and guesthouses in Tanzania.</p>
            <a href="/lodges" class="hero-btn">Explore Now</a>
        </div>
    </div>

    <div class="slide">
        <img src="{{ asset('images/hotel2.jpg') }}" alt="Luxury Hotel">
        <div class="hero-text">
            <h1>Discover Beautiful Places</h1>
            <p>Enjoy comfort and unforgettable experiences.</p>
            <a href="/lodges" class="hero-btn">Find Accommodation</a>
        </div>
    </div>

    <div class="slide">
        <img src="{{ asset('images/hotel3.jpg') }}" alt="Beach Resort">
        <div class="hero-text">
            <h1>Your Perfect Stay Awaits</h1>
            <p>Book your next stay with TanzaniaStay.</p>
            <a href="/lodges" class="hero-btn">Get Started</a>
        </div>
    </div>

</section>



<script src="{{ asset('js/welcome.js') }}"></script></body>
</html>
