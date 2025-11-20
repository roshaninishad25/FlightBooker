<?php
require_once 'includes/config.php';
$pageTitle = 'Booking Confirmation';

if (!isset($_SESSION['last_booking'])) {
    header('Location: index.php');
    exit;
}

$booking = $_SESSION['last_booking'];
include 'includes/header.php';
?>

<section class="confirmation-section">
    <div class="container">
        <div class="confirmation-box">
            <div class="success-icon">✅</div>
            <h1>Booking Confirmed!</h1>
            <p class="success-message">Your flight has been successfully booked. Please save your booking reference for future reference.</p>
            
            <div class="booking-reference">
                <h2>Booking Reference</h2>
                <div class="reference-code"><?php echo htmlspecialchars($booking['reference']); ?></div>
                <p class="reference-note">Please save this reference number to manage your booking</p>
            </div>

            <div class="booking-details">
                <h3>Flight Details</h3>
                <div class="detail-row">
                    <span class="label">Airline:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['flight']['airline']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Flight ID:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['flight_id']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Route:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['flight']['from']); ?> → <?php echo htmlspecialchars($booking['flight']['to']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Date:</span>
                    <span class="value"><?php echo date('M d, Y', strtotime($booking['flight']['date'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Departure:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['flight']['departure']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Arrival:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['flight']['arrival']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Duration:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['flight']['duration']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label">Seats:</span>
                    <span class="value"><?php echo implode(', ', $booking['seats']); ?></span>
                </div>
            </div>

            <div class="passenger-details">
                <h3>Passenger Information</h3>
                <?php foreach ($booking['passengers'] as $index => $passenger): ?>
                    <div class="passenger-info">
                        <h4>Passenger <?php echo $index + 1; ?> - Seat <?php echo $booking['seats'][$index]; ?></h4>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($passenger['first_name'] . ' ' . $passenger['last_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($passenger['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($passenger['phone']); ?></p>
                        <?php if (!empty($passenger['passport'])): ?>
                            <p><strong>Passport:</strong> <?php echo htmlspecialchars($passenger['passport']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="price-summary">
                <h3>Payment Summary</h3>
                <div class="detail-row">
                    <span class="label">Number of Passengers:</span>
                    <span class="value"><?php echo count($booking['passengers']); ?></span>
                </div>
                <div class="detail-row total">
                    <span class="label">Total Amount:</span>
                    <span class="value">$<?php echo number_format($booking['total_price'], 2); ?></span>
                </div>
            </div>

            <div class="confirmation-actions">
                <a href="manage.php" class="btn btn-secondary">Manage Booking</a>
                <a href="index.php" class="btn btn-primary">Return to Home</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
