<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotels - Sunrise Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .badge {
            font-size: 0.75rem;
        }
        .rating {
            color: gold;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hotels Section -->
    <section id="hotels" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Explore Best Hotel</h2>
            <?php
            // Function to make API calls
            function apiCall($endpoint, $method = 'GET', $data = null) {
                $url = 'http://localhost:8080' . $endpoint;
                $ch = curl_init($url);

                $headers = ['Content-Type: application/json'];

                // Add JWT token if user is logged in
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

            // Fetch hotels from API
            $hotels = apiCall('/api/hotels');

            // If API call fails, show error message
            if ($hotels === null) {
                echo '<div class="alert alert-danger text-center">Unable to load hotels. Please try again later.</div>';
                $hotels = [];
            }
            ?>
            <div class="row g-4">
                <?php foreach($hotels as $index => $hotel): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-img-top position-relative">
                                <img src="<?php echo htmlspecialchars($hotel['imageUrl']); ?>" alt="Hotel Image" style="height: 200px; width: 100%; object-fit: cover;">
                                <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2">
                                <?php echo htmlspecialchars(trim(explode(',', $hotel['address'])[count(explode(',', $hotel['address']))-1])); ?></span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($hotel['hotelName']); ?></h5>
                                <p class="card-text text-muted"><?php echo htmlspecialchars($hotel['address']); ?></p>
                                <div class="mb-2">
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
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <span class="h5 text-dark fw-bold"><?php echo isset($hotel['minPrice']) && $hotel['minPrice'] !== null ? 'Rp ' . number_format($hotel['minPrice'], 0, ',', '.') . '/night' : 'Price not available'; ?></span>
                                    <a href="detailed.php?hotel_id=<?php echo htmlspecialchars($hotel['hotelId']); ?>" class="btn btn-dark rounded-pill">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
