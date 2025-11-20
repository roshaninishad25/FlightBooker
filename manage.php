<?php
require_once 'includes/config.php';
$pageTitle = 'Manage Booking';

$booking = null;
$error = '';

if (isset($_GET['ref'])) {
    $reference = trim($_GET['ref']);
    $booking = getBookingByReference($reference);
    if (!$booking) {
        $error = 'No booking found with reference: ' . htmlspecialchars($reference);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reference = trim($_POST['reference'] ?? '');
    
    if (empty($reference)) {
        $error = 'Please enter a booking reference number.';
    } else {
        $booking = getBookingByReference($reference);
        if (!$booking) {
            $error = 'No booking found with reference: ' . htmlspecialchars($reference);
        }
    }
}

include 'includes/header.php';
?>

<section class="manage-section">
    <div class="container">
        <h1>Manage Your Booking</h1>
        
        <div class="manage-search">
            <p>Enter your booking reference to view your booking details</p>
            <form method="POST" class="manage-form">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="reference" id="reference" 
                               class="form-control" placeholder="Enter Booking Reference (e.g., BK12345678)"
                               value="<?php echo htmlspecialchars($_POST['reference'] ?? ''); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Search Booking</button>
                </div>
            </form>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
        </div>

        <?php if ($booking): ?>
            <div class="booking-details-box">
                <div class="booking-header">
                    <h2>Booking Details</h2>
                    <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                        <?php echo htmlspecialchars($booking['status']); ?>
                    </span>
                </div>

                <div class="booking-reference-display">
                    <strong>Reference:</strong> <?php echo htmlspecialchars($booking['reference']); ?>
                </div>

                <div class="flight-details-section">
                    <h3>Flight Information</h3>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="label">Airline:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight']['airline']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Flight ID:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight_id']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">From:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight']['from']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">To:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight']['to']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Date:</span>
                            <span class="value"><?php echo date('M d, Y', strtotime($booking['flight']['date'])); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Departure:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight']['departure']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Arrival:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight']['arrival']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Duration:</span>
                            <span class="value"><?php echo htmlspecialchars($booking['flight']['duration']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Seats:</span>
                            <span class="value"><?php echo implode(', ', $booking['seats']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Booked On:</span>
                            <span class="value"><?php echo date('M d, Y H:i', strtotime($booking['booking_date'])); ?></span>
                        </div>
                    </div>
                </div>

                <div class="passengers-section">
                    <h3>Passengers</h3>
                    <?php foreach ($booking['passengers'] as $index => $passenger): ?>
                        <div class="passenger-card">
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

                <div class="total-section">
                    <h3>Total Amount Paid</h3>
                    <div class="total-amount">$<?php echo number_format($booking['total_price'], 2); ?></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
