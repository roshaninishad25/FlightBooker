<?php
require_once 'includes/config.php';
$pageTitle = 'Seat Selection';

$flightId = $_GET['flight'] ?? '';
if (empty($flightId)) {
    header('Location: search.php');
    exit;
}

$flight = getFlightById($flightId);
if (!$flight) {
    header('Location: search.php');
    exit;
}

$bookedSeats = getBookedSeatsForFlight($flightId);
$error = '';

if (isset($_POST['selected_seats'])) {
    $requestedSeats = explode(',', $_POST['selected_seats']);
    $flight = getFlightById($flightId);
    
    if (!validateSeatsAvailable($flightId, $requestedSeats)) {
        $error = 'One or more selected seats are no longer available. Please select different seats.';
    } else if (count($requestedSeats) > $flight['available']) {
        $error = 'Not enough seats available on this flight.';
    } else {
        $_SESSION['booking'] = [
            'flight_id' => $flightId,
            'seats' => $requestedSeats,
            'num_passengers' => count($requestedSeats)
        ];
        header('Location: booking.php');
        exit;
    }
}

include 'includes/header.php';
?>

<section class="seat-selection-section">
    <div class="container">
        <h1>Select Your Seats</h1>
        
        <div class="flight-summary">
            <h3><?php echo htmlspecialchars($flight['airline']); ?> - Flight <?php echo htmlspecialchars($flight['id']); ?></h3>
            <p><?php echo htmlspecialchars($flight['from']); ?> → <?php echo htmlspecialchars($flight['to']); ?></p>
            <p>📅 <?php echo date('M d, Y', strtotime($flight['date'])); ?> | ⏰ <?php echo htmlspecialchars($flight['departure']); ?></p>
        </div>

        <?php if ($error): ?>
            <div class="error-box">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="seat-map-container">
            <div class="seat-legend">
                <div class="legend-item">
                    <div class="seat-icon available"></div>
                    <span>Available</span>
                </div>
                <div class="legend-item">
                    <div class="seat-icon selected"></div>
                    <span>Selected</span>
                </div>
                <div class="legend-item">
                    <div class="seat-icon occupied"></div>
                    <span>Occupied</span>
                </div>
            </div>

            <div class="airplane-cockpit">
                <div class="cockpit-text">✈️ Cockpit</div>
            </div>

            <div class="seat-map" id="seatMap">
            </div>

            <div class="selection-summary">
                <p>Selected Seats: <span id="selectedSeatsList">None</span></p>
                <p>Total Passengers: <span id="passengerCount">0</span></p>
                <p>Total Price: <strong>$<span id="totalPrice">0.00</span></strong></p>
                
                <form method="POST" id="seatForm">
                    <input type="hidden" name="selected_seats" id="selectedSeatsInput" value="">
                    <button type="submit" class="btn btn-primary btn-large" id="continueBtn" disabled>
                        Continue to Booking
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
const seatPrice = <?php echo $flight['price']; ?>;
const totalSeats = <?php echo $flight['seats']; ?>;
const occupiedSeats = <?php echo json_encode($bookedSeats); ?>;
</script>

<?php include 'includes/footer.php'; ?>
