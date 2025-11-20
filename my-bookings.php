<?php
require_once 'includes/config.php';
$pageTitle = 'My Bookings';

if (!isLoggedIn()) {
    header('Location: login.php?redirect=my-bookings.php');
    exit;
}

$user = getCurrentUser();
$userBookings = getBookingsByUserId($user['id']);

include 'includes/header.php';
?>

<section class="my-bookings-section">
    <div class="container">
        <h1>My Bookings</h1>
        <p class="section-subtitle">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</p>
        
        <?php if (empty($userBookings)): ?>
            <div class="no-bookings">
                <div class="no-bookings-icon">✈️</div>
                <h2>No Bookings Yet</h2>
                <p>You haven't made any flight bookings yet. Start planning your next adventure!</p>
                <a href="search.php" class="btn btn-primary">Search Flights</a>
            </div>
        <?php else: ?>
            <div class="bookings-list">
                <?php foreach ($userBookings as $booking): ?>
                    <div class="booking-card">
                        <div class="booking-header">
                            <div>
                                <h3><?php echo htmlspecialchars($booking['flight']['airline']); ?></h3>
                                <span class="booking-ref">Ref: <?php echo htmlspecialchars($booking['reference']); ?></span>
                            </div>
                            <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                <?php echo htmlspecialchars($booking['status']); ?>
                            </span>
                        </div>
                        
                        <div class="booking-details-grid">
                            <div class="detail-item">
                                <span class="label">Route</span>
                                <span class="value"><?php echo htmlspecialchars($booking['flight']['from']); ?> → <?php echo htmlspecialchars($booking['flight']['to']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Date</span>
                                <span class="value"><?php echo date('M d, Y', strtotime($booking['flight']['date'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Departure</span>
                                <span class="value"><?php echo htmlspecialchars($booking['flight']['departure']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Passengers</span>
                                <span class="value"><?php echo count($booking['passengers']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Seats</span>
                                <span class="value"><?php echo implode(', ', $booking['seats']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Total Paid</span>
                                <span class="value price">$<?php echo number_format($booking['total_price'], 2); ?></span>
                            </div>
                        </div>
                        
                        <div class="booking-actions">
                            <a href="manage.php?ref=<?php echo urlencode($booking['reference']); ?>" class="btn btn-secondary">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
