<?php
session_save_path('/var/lib/php/sessions');
session_start();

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

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];

    // Make API call to cancel booking
    $result = apiCall('/api/bookings/' . urlencode($booking_id) . '/cancel', 'PUT');

    if ($result && isset($result['success']) && $result['success']) {
        header("Location: booking_history.php?message=cancelled");
        exit();
    } else {
        $error = $result['error'] ?? 'cancel_failed';
        header("Location: booking_history.php?error=" . urlencode($error));
        exit();
    }
} else {
    header("Location: booking_history.php");
    exit();
}
?>
