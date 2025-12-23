<?php
session_start();

// Function to make API calls
function apiCall($endpoint, $method = 'GET', $data = null) {
    $url = 'http://localhost:8080' . $endpoint;
    $ch = curl_init($url);

    $headers = ['Content-Type: application/json'];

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

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        // Prepare registration data for API
        $registrationData = [
            'name' => $name,
            'email' => $email,
            'password' => $password
        ];

        // Make API call to register user
        $result = apiCall('/api/users/register', 'POST', $registrationData);

        if ($result && isset($result['success']) && $result['success']) {
            header("Location: login.php");
            exit();
        } else {
            $message = $result['error'] ?? "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Sunrise Hotel</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-box">
        <h2>Register</h2>
        <?php if ($message): ?>
            <p style="color: red; text-align: center;"><?php echo $message; ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="user-box">
                <input type="text" name="name" required="">
                <label>Name</label>
            </div>
            <div class="user-box">
                <input type="email" name="email" required="">
                <label>Email</label>
            </div>
            <div class="user-box">
                <input type="password" name="password" required="">
                <label>Password</label>
            </div>
            <div class="user-box">
                <input type="password" name="confirm_password" required="">
                <label>Confirm Password</label>
            </div>
            <button type="submit" style="background: none; border: none; color: #03e9f4; cursor: pointer; font-size: 16px; text-transform: uppercase; margin-top: 40px; letter-spacing: 4px;">Register</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="login.php" style="color: #03e9f4; text-decoration: none;">Back to Login</a></p>
    </div>
</body>
</html>
