<?php
require_once 'includes/config.php';
$pageTitle = 'Passenger Details';

if (!isset($_SESSION['booking'])) {
    header('Location: search.php');
    exit;
}

$booking = $_SESSION['booking'];
$flight = getFlightById($booking['flight_id']);

if (!$flight) {
    header('Location: search.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $passengers = [];
    $numPassengers = $booking['num_passengers'];
    
    for ($i = 0; $i < $numPassengers; $i++) {
        $passenger = [
            'first_name' => trim($_POST["first_name_$i"] ?? ''),
            'last_name' => trim($_POST["last_name_$i"] ?? ''),
            'email' => trim($_POST["email_$i"] ?? ''),
            'phone' => trim($_POST["phone_$i"] ?? ''),
            'passport' => trim($_POST["passport_$i"] ?? '')
        ];
        
        if (empty($passenger['first_name'])) {
            $errors[] = "First name is required for passenger " . ($i + 1);
        }
        if (empty($passenger['last_name'])) {
            $errors[] = "Last name is required for passenger " . ($i + 1);
        }
        if (empty($passenger['email']) || !filter_var($passenger['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid email is required for passenger " . ($i + 1);
        }
        if (empty($passenger['phone'])) {
            $errors[] = "Phone number is required for passenger " . ($i + 1);
        }
        
        $passengers[] = $passenger;
    }
    
    if (empty($errors)) {
        $flight = getFlightById($booking['flight_id']);
        
        if (!validateSeatsAvailable($booking['flight_id'], $booking['seats'])) {
            $errors[] = 'One or more of your selected seats are no longer available. Please go back and select different seats.';
        } else if (count($booking['seats']) > $flight['available']) {
            $errors[] = 'Not enough seats available on this flight. Please go back and select fewer seats.';
        } else {
            $reference = generateBookingReference();
            $totalPrice = $flight['price'] * $numPassengers;
            
            $bookingData = [
                'reference' => $reference,
                'flight_id' => $flight['id'],
                'flight' => [
                    'airline' => $flight['airline'],
                    'from' => $flight['from'],
                    'to' => $flight['to'],
                    'departure' => $flight['departure'],
                    'arrival' => $flight['arrival'],
                    'date' => $flight['date'],
                    'duration' => $flight['duration']
                ],
                'seats' => $booking['seats'],
                'passengers' => $passengers,
                'total_price' => $totalPrice,
                'booking_date' => date('Y-m-d H:i:s'),
                'status' => 'Confirmed'
            ];
            
            if (isLoggedIn()) {
                $bookingData['user_id'] = $_SESSION['user_id'];
            }
            
            if (!updateFlightAvailability($flight['id'], $numPassengers)) {
                $errors[] = 'Unable to complete booking: not enough seats available. Please try again.';
            } else {
                saveBooking($bookingData);
                
                $_SESSION['last_booking'] = $bookingData;
                unset($_SESSION['booking']);
                
                header('Location: confirmation.php');
                exit;
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="booking-section">
    <div class="container">
        <h1>Passenger Details</h1>
        
        <div class="booking-summary-box">
            <h3>Flight Details</h3>
            <p><strong><?php echo htmlspecialchars($flight['airline']); ?></strong> - Flight <?php echo htmlspecialchars($flight['id']); ?></p>
            <p><?php echo htmlspecialchars($flight['from']); ?> → <?php echo htmlspecialchars($flight['to']); ?></p>
            <p>📅 <?php echo date('M d, Y', strtotime($flight['date'])); ?> | ⏰ <?php echo htmlspecialchars($flight['departure']); ?></p>
            <p>💺 Seats: <?php echo implode(', ', $booking['seats']); ?></p>
            <p><strong>Total: $<?php echo number_format($flight['price'] * $booking['num_passengers'], 2); ?></strong></p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <h4>Please correct the following errors:</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="booking-form">
            <?php for ($i = 0; $i < $booking['num_passengers']; $i++): ?>
                <div class="passenger-form">
                    <h3>Passenger <?php echo $i + 1; ?> - Seat <?php echo $booking['seats'][$i]; ?></h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name_<?php echo $i; ?>">First Name *</label>
                            <input type="text" name="first_name_<?php echo $i; ?>" 
                                   id="first_name_<?php echo $i; ?>" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST["first_name_$i"] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="last_name_<?php echo $i; ?>">Last Name *</label>
                            <input type="text" name="last_name_<?php echo $i; ?>" 
                                   id="last_name_<?php echo $i; ?>" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST["last_name_$i"] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email_<?php echo $i; ?>">Email *</label>
                            <input type="email" name="email_<?php echo $i; ?>" 
                                   id="email_<?php echo $i; ?>" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST["email_$i"] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone_<?php echo $i; ?>">Phone Number *</label>
                            <input type="tel" name="phone_<?php echo $i; ?>" 
                                   id="phone_<?php echo $i; ?>" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST["phone_$i"] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="passport_<?php echo $i; ?>">Passport Number (Optional)</label>
                            <input type="text" name="passport_<?php echo $i; ?>" 
                                   id="passport_<?php echo $i; ?>" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($_POST["passport_$i"] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
            
            <div class="form-actions">
                <a href="seat-selection.php?flight=<?php echo urlencode($flight['id']); ?>" class="btn btn-secondary">Back to Seats</a>
                <button type="submit" class="btn btn-primary btn-large">Confirm Booking</button>
            </div>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
