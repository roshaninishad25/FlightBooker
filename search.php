<?php
require_once 'includes/config.php';
$pageTitle = 'Search Flights';
include 'includes/header.php';

$flights = getFlights();
$filteredFlights = $flights;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from = $_POST['from'] ?? '';
    $to = $_POST['to'] ?? '';
    $date = $_POST['date'] ?? '';
    
    if ($from || $to || $date) {
        $filteredFlights = array_filter($flights, function($flight) use ($from, $to, $date) {
            $matchFrom = empty($from) || stripos($flight['from'], $from) !== false;
            $matchTo = empty($to) || stripos($flight['to'], $to) !== false;
            $matchDate = empty($date) || $flight['date'] === $date;
            return $matchFrom && $matchTo && $matchDate;
        });
    }
}

$cities = [];
foreach ($flights as $flight) {
    if (!in_array($flight['from'], $cities)) $cities[] = $flight['from'];
    if (!in_array($flight['to'], $cities)) $cities[] = $flight['to'];
}
sort($cities);
?>

<section class="search-section">
    <div class="container">
        <h1>Search Flights</h1>
        <div class="search-box">
            <form method="POST" action="search.php" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="from">From</label>
                        <select name="from" id="from" class="form-control">
                            <option value="">All Destinations</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?php echo htmlspecialchars($city); ?>" 
                                    <?php echo (isset($_POST['from']) && $_POST['from'] === $city) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($city); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="to">To</label>
                        <select name="to" id="to" class="form-control">
                            <option value="">All Destinations</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?php echo htmlspecialchars($city); ?>"
                                    <?php echo (isset($_POST['to']) && $_POST['to'] === $city) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($city); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" name="date" id="date" class="form-control" 
                               value="<?php echo $_POST['date'] ?? ''; ?>" 
                               min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Search Flights</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="flights-results">
            <h2>Available Flights (<?php echo count($filteredFlights); ?>)</h2>
            <?php if (empty($filteredFlights)): ?>
                <p class="no-results">No flights found matching your criteria.</p>
            <?php else: ?>
                <?php foreach ($filteredFlights as $flight): ?>
                    <div class="flight-card">
                        <div class="flight-info">
                            <div class="flight-header">
                                <h3><?php echo htmlspecialchars($flight['airline']); ?></h3>
                                <span class="flight-id"><?php echo htmlspecialchars($flight['id']); ?></span>
                            </div>
                            <div class="flight-route">
                                <div class="route-point">
                                    <div class="time"><?php echo htmlspecialchars($flight['departure']); ?></div>
                                    <div class="location"><?php echo htmlspecialchars($flight['from']); ?></div>
                                </div>
                                <div class="route-line">
                                    <div class="duration"><?php echo htmlspecialchars($flight['duration']); ?></div>
                                    <div class="arrow">✈️</div>
                                </div>
                                <div class="route-point">
                                    <div class="time"><?php echo htmlspecialchars($flight['arrival']); ?></div>
                                    <div class="location"><?php echo htmlspecialchars($flight['to']); ?></div>
                                </div>
                            </div>
                            <div class="flight-details">
                                <span class="detail-item">📅 <?php echo date('M d, Y', strtotime($flight['date'])); ?></span>
                                <span class="detail-item">💺 <?php echo $flight['available']; ?> seats available</span>
                                <span class="detail-item">🎫 <?php echo htmlspecialchars($flight['class']); ?></span>
                            </div>
                        </div>
                        <div class="flight-price">
                            <div class="price-amount">$<?php echo number_format($flight['price'], 2); ?></div>
                            <div class="price-label">per person</div>
                            <?php if ($flight['available'] > 0): ?>
                                <a href="seat-selection.php?flight=<?php echo urlencode($flight['id']); ?>" 
                                   class="btn btn-primary">Select Seats</a>
                            <?php else: ?>
                                <button class="btn btn-disabled" disabled>Sold Out</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
