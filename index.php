<?php
require_once 'includes/config.php';
$pageTitle = 'Home';
include 'includes/header.php';

$message = '';
if (isset($_GET['registered'])) {
    $message = 'Welcome! Your account has been created successfully.';
} else if (isset($_GET['logout'])) {
    $message = 'You have been logged out successfully.';
}
?>

<?php if ($message): ?>
    <div class="success-banner">
        <div class="container">
            <?php echo htmlspecialchars($message); ?>
        </div>
    </div>
<?php endif; ?>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Welcome to SkyWings Airlines</h1>
        <p>Your Journey Begins Here - Fly with Comfort and Style</p>
        <a href="search.php" class="btn btn-primary btn-large">Book Your Flight Now</a>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2 class="section-title">Why Choose SkyWings?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3>Worldwide Destinations</h3>
                <p>Connect to over 200 destinations across 6 continents with our extensive network.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💺</div>
                <h3>Comfortable Seating</h3>
                <p>Choose your perfect seat with our interactive seat selection system.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💳</div>
                <h3>Easy Booking</h3>
                <p>Book your flight in minutes with our user-friendly booking system.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎫</div>
                <h3>Manage Anytime</h3>
                <p>View and manage your bookings easily with your booking reference.</p>
            </div>
        </div>
    </div>
</section>

<section class="destinations">
    <div class="container">
        <h2 class="section-title">Popular Destinations</h2>
        <div class="destinations-grid">
            <div class="destination-card">
                <img src="assets/images/european_city_skylin_110f5245.jpg" alt="Paris">
                <div class="destination-overlay">
                    <h3>Paris, France</h3>
                    <p>From $720</p>
                    <a href="search.php" class="btn btn-secondary">Explore</a>
                </div>
            </div>
            <div class="destination-card">
                <img src="assets/images/tropical_beach_desti_0fd303cc.jpg" alt="Sydney">
                <div class="destination-overlay">
                    <h3>Sydney, Australia</h3>
                    <p>From $1100</p>
                    <a href="search.php" class="btn btn-secondary">Explore</a>
                </div>
            </div>
            <div class="destination-card">
                <img src="assets/images/airport_terminal_mod_620c0736.jpg" alt="Tokyo">
                <div class="destination-overlay">
                    <h3>Tokyo, Japan</h3>
                    <p>From $850</p>
                    <a href="search.php" class="btn btn-secondary">Explore</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
