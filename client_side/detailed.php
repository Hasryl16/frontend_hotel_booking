<?php
// Enable error logging for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in production
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php_errors.log');

// Session configuration
session_save_path('/var/lib/php/sessions');
ini_set('session.gc_probability', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../connection.php';

// Get hotel ID from URL parameter
$hotel_id = isset($_GET['hotel_id']) ? $_GET['hotel_id'] : 'H0001';

// Validate hotel_id format
if (!preg_match('/^H\d{4}$/', $hotel_id)) {
    header("Location: index.php");
    exit();
}

// Function to process booking via API
function processBooking($hotel_id, $rooms) {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'Please log in to make a booking.'
        ]);
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $room_id = $_POST['room_type'] ?? '';
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    $special_request = $_POST['special_request'] ?? null;

    // Validate all required inputs
    if (empty($room_id) || empty($check_in) || empty($check_out) || empty($payment_method)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'All fields are required.'
        ]);
        exit();
    }

    // Validate dates
    try {
        $check_in_date = new DateTime($check_in);
        $check_out_date = new DateTime($check_out);
        $today = new DateTime('today');

        if ($check_in_date < $today) {
            throw new Exception('Check-in date cannot be in the past.');
        }

        if ($check_out_date <= $check_in_date) {
            throw new Exception('Check-out date must be after check-in date.');
        }
    } catch (Exception $e) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
        exit();
    }

    // Calculate nights and find room price
    $nights = $check_in_date->diff($check_out_date)->days;
    $room_price = 0;
    $room_found = false;

    foreach ($rooms as $room) {
        if ($room['roomId'] === $room_id) {
            $room_price = floatval($room['price']);
            $room_found = true;
            break;
        }
    }

    if (!$room_found || $room_price <= 0) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'Invalid room selected.'
        ]);
        exit();
    }

    $total_price = $nights * $room_price;

    // Prepare booking data for API
    $bookingData = [
        'hotelId' => $hotel_id,
        'roomId' => $room_id,
        'checkIn' => $check_in,
        'checkOut' => $check_out,
        'paymentMethod' => $payment_method,
        'specialRequest' => $special_request,
        'totalPrice' => $total_price
    ];

    // Make API call to create booking
    $result = apiCall('/api/bookings', 'POST', $bookingData);

    if ($result && isset($result['success']) && $result['success']) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'bookingId' => $result['bookingId'] ?? '',
            'paymentId' => $result['paymentId'] ?? '',
            'totalPrice' => $total_price,
            'message' => 'Booking confirmed successfully!'
        ]);
        exit();
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $result['error'] ?? 'Booking failed. Please try again later.'
        ]);
        exit();
    }
}

// Handle POST request for booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

    // Handle JSON request
    if (strpos($contentType, 'application/json') !== false) {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        if ($data && isset($data['confirm_payment'])) {
            $_POST = $data;
        }
    }

    // Process booking if confirmed
    if (isset($_POST['confirm_payment'])) {
        // Get rooms data first via API
        $rooms = apiCall('/api/rooms?hotelId=' . urlencode($hotel_id));
        if ($rooms === null) {
            $rooms = [];
        }
        processBooking($hotel_id, $rooms);
    }
}

// Function to make API calls
function apiCall($endpoint, $method = 'GET', $data = null) {
    $url = 'http://localhost:8080' . $endpoint;
    $ch = curl_init($url);

    $headers = ['Content-Type: application/json'];

    // Add JWT token if available
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($method === 'POST' || $method === 'PUT') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        return json_decode($response, true);
    } else {
        return null; // Handle error appropriately
    }
}

// Fetch hotel details
try {
    // Get hotel details via API
    $hotel = apiCall('/api/hotels/' . urlencode($hotel_id));

    // Redirect if hotel not found
    if (!$hotel) {
        header("Location: index.php");
        exit();
    }

    // Get available rooms for this hotel via API
    $rooms = apiCall('/api/rooms?hotelId=' . urlencode($hotel_id));
    if ($rooms === null) {
        $rooms = [];
    }

    // Get reviews for this hotel via API
    $reviews = apiCall('/api/reviews?hotelId=' . urlencode($hotel_id));
    if ($reviews === null) {
        $reviews = [];
    }

    // Calculate minimum price
    $min_price = !empty($rooms) ? min(array_column($rooms, 'price')) : 0;

} catch (Exception $e) {
    error_log("Error fetching hotel data: " . $e->getMessage());
    die("Error loading hotel information. Please try again later.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($hotel['hotelName']); ?> - Sunrise Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .rating {
            color: gold;
        }
        .room-card {
            transition: transform 0.2s;
        }
        .room-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hotel Details Section -->
    <section id="hotel-details" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <img src="<?php echo htmlspecialchars($hotel['imageUrl']); ?>" class="card-img-top" alt="Hotel Image" style="height: 400px; object-fit: cover;">
                        <div class="card-body">
                            <h1 class="card-title"><?php echo htmlspecialchars($hotel['hotelName']); ?></h1>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($hotel['address']); ?></p>
                            <div class="mb-3">
                                <?php
                                $rating = $hotel['starRating'];
                                $full_stars = floor($rating);
                                $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
                                $empty_stars = 5 - $full_stars - $half_star;
                                echo str_repeat('★', $full_stars);
                                if ($half_star) echo '☆';
                                echo str_repeat('☆', $empty_stars);
                                echo ' ' . $rating;
                                ?>
                            </div>
                            <p class="card-text"><?php echo htmlspecialchars($hotel['addOn'] ?? ''); ?></p>
                        </div>
                    </div>

                    <!-- Rooms Section -->
                    <h3 class="mb-4">Available Rooms</h3>
                    <div class="row g-4">
                        <?php foreach($rooms as $room): ?>
                            <div class="col-md-6">
                                <div class="card room-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($room['roomType']); ?></h5>
                                        <p class="card-text">Price: Rp <?php echo number_format($room['price'], 0, ',', '.'); ?>/night</p>
                                        <p class="card-text">Available: <?php echo $room['availableCount']; ?> rooms</p>
                                        <button class="btn btn-primary" onclick="selectRoom('<?php echo htmlspecialchars($room['roomId']); ?>', '<?php echo htmlspecialchars($room['roomType']); ?>', <?php echo $room['price']; ?>)">Select Room</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Reviews Section -->
                    <h3 class="mt-5 mb-4">Reviews</h3>
                    <div class="reviews">
                        <?php if (!empty($reviews)): ?>
                            <?php foreach($reviews as $review): ?>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo htmlspecialchars($review['userName']); ?></h6>
                                        <div class="rating mb-2">
                                            <?php
                                            $rating = $review['rating'];
                                            echo str_repeat('★', $rating);
                                            echo str_repeat('☆', 5 - $rating);
                                            ?>
                                        </div>
                                        <p class="card-text"><?php echo htmlspecialchars($review['comment']); ?></p>
                                        <small class="text-muted"><?php echo htmlspecialchars($review['date']); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No reviews yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-header">
                            <h5>Book Your Stay</h5>
                        </div>
                        <div class="card-body">
                            <form id="bookingForm">
                                <div class="mb-3">
                                    <label for="check_in" class="form-label">Check-in Date</label>
                                    <input type="date" class="form-control" id="check_in" name="check_in" required>
                                </div>
                                <div class="mb-3">
                                    <label for="check_out" class="form-label">Check-out Date</label>
                                    <input type="date" class="form-control" id="check_out" name="check_out" required>
                                </div>
                                <div class="mb-3">
                                    <label for="room_type" class="form-label">Room Type</label>
                                    <select class="form-control" id="room_type" name="room_type" required>
                                        <option value="">Select Room</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Payment Method</label>
                                    <select class="form-control" id="payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="credit_card">Credit Card</option>
                                        <option value="debit_card">Debit Card</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                        <option value="cash">Cash</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="special_request" class="form-label">Special Request</label>
                                    <textarea class="form-control" id="special_request" name="special_request" rows="3"></textarea>
                                </div>
                                <div id="priceSummary" class="mb-3" style="display: none;">
                                    <h6>Total Price: <span id="totalPrice">Rp 0</span></h6>
                                </div>
                                <button type="button" class="btn btn-success w-100" onclick="confirmBooking()">Confirm Booking</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedRoom = null;
        let roomPrice = 0;

        function selectRoom(roomId, roomType, price) {
            selectedRoom = roomId;
            roomPrice = price;
            document.getElementById('room_type').value = roomId;
            updatePrice();
        }

        function updatePrice() {
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;
            if (checkIn && checkOut && selectedRoom) {
                const checkInDate = new Date(checkIn);
                const checkOutDate = new Date(checkOut);
                const nights = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                const total = nights * roomPrice;
                document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
                document.getElementById('priceSummary').style.display = 'block';
            }
        }

        document.getElementById('check_in').addEventListener('change', updatePrice);
        document.getElementById('check_out').addEventListener('change', updatePrice);

        function confirmBooking() {
            const form = document.getElementById('bookingForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);
            formData.append('confirm_payment', '1');

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = 'booking-history.php';
                } else {
                    alert(data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    </script>
</body>
</html>
