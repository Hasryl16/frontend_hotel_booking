<?php
session_start();
//php

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['token'])) {
    header('Location: ../client_side/login.php');
    exit();
}

// Function to make API calls with JWT token
function apiCall($endpoint, $method = 'GET', $data = null) {
    $url = 'http://localhost:8080' . $endpoint;
    $ch = curl_init($url);

    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $_SESSION['token']
    ];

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




// ===== HANDLE ACTIONS =====
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action == 'delete_user') {
        $result = apiCall('/api/users/' . $_POST['user_id'], 'DELETE');
        if ($result !== null) {
            $message = 'User berhasil dihapus';
            $message_type = 'success';
        } else {
            $message = 'Gagal menghapus user';
            $message_type = 'error';
        }
    } elseif ($action == 'update_user') {
        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'role' => $_POST['role']
        ];
        $result = apiCall('/api/users/' . $_POST['user_id'], 'PUT', $data);
        if ($result !== null) {
            $message = 'User berhasil diupdate';
            $message_type = 'success';
        } else {
            $message = 'Gagal update user';
            $message_type = 'error';
        }
    } elseif ($action == 'delete_hotel') {
        $result = apiCall('/api/hotels/' . $_POST['hotel_id'], 'DELETE');
        if ($result !== null) {
            $message = 'Hotel berhasil dihapus';
            $message_type = 'success';
        } else {
            $message = 'Gagal menghapus hotel';
            $message_type = 'error';
        }
    } elseif ($action == 'delete_room') {
        $result = apiCall('/api/rooms/' . $_POST['room_id'], 'DELETE');
        if ($result !== null) {
            $message = 'Kamar berhasil dihapus';
            $message_type = 'success';
        } else {
            $message = 'Gagal menghapus kamar';
            $message_type = 'error';
        }
    } elseif ($action == 'cancel_booking') {
        $data = ['status' => 'cancelled'];
        $result = apiCall('/api/bookings/' . $_POST['booking_id'], 'PUT', $data);
        if ($result !== null) {
            $message = 'Booking berhasil dibatalkan';
            $message_type = 'success';
        } else {
            $message = 'Gagal membatalkan booking';
            $message_type = 'error';
        }
    } elseif ($action == 'add_user') {
        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'role' => $_POST['role']
        ];
        $result = apiCall('/api/users/register', 'POST', $data);
        if ($result !== null) {
            $message = 'User berhasil ditambahkan';
            $message_type = 'success';
        } else {
            $message = 'Gagal menambahkan user';
            $message_type = 'error';
        }
    } elseif ($action == 'add_hotel') {
        $data = [
            'hotelId' => $_POST['hotel_id'],
            'hotelName' => $_POST['hotel_name'],
            'address' => $_POST['address'],
            'phoneNo' => $_POST['phone_no'],
            'email' => $_POST['email'],
            'starRating' => $_POST['star_rating'],
            'addOn' => $_POST['add_on'],
            'imageUrl' => $_POST['image_url']
        ];
        $result = apiCall('/api/hotels', 'POST', $data);
        if ($result !== null) {
            $message = 'Hotel berhasil ditambahkan';
            $message_type = 'success';
        } else {
            $message = 'Gagal menambahkan hotel';
            $message_type = 'error';
        }
    } elseif ($action == 'update_hotel') {
        $data = [
            'hotelId' => $_POST['hotel_id'],
            'hotelName' => $_POST['hotel_name'],
            'address' => $_POST['address'],
            'phoneNo' => $_POST['phone_no'],
            'email' => $_POST['email'],
            'starRating' => $_POST['star_rating'],
            'addOn' => $_POST['add_on'],
            'imageUrl' => $_POST['image_url']
        ];
        $result = apiCall('/api/hotels/' . $_POST['hotel_id'], 'PUT', $data);
        if ($result !== null) {
            $message = 'Hotel berhasil diupdate';
            $message_type = 'success';
        } else {
            $message = 'Gagal update hotel';
            $message_type = 'error';
        }
    } elseif ($action == 'add_room') {
        $data = [
            'roomId' => $_POST['room_id'],
            'hotelId' => $_POST['hotel_id'],
            'roomType' => $_POST['room_type'],
            'price' => $_POST['price'],
            'availability' => isset($_POST['availability']) ? true : false,
            'description' => $_POST['description'],
            'imageUrl' => $_POST['image_url']
        ];
        $result = apiCall('/api/rooms', 'POST', $data);
        if ($result !== null) {
            $message = 'Kamar berhasil ditambahkan';
            $message_type = 'success';
        } else {
            $message = 'Gagal menambahkan kamar';
            $message_type = 'error';
        }
    } elseif ($action == 'update_room') {
        $data = [
            'roomId' => $_POST['room_id'],
            'hotelId' => $_POST['hotel_id'],
            'roomType' => $_POST['room_type'],
            'price' => $_POST['price'],
            'availability' => isset($_POST['availability']) ? true : false,
            'description' => $_POST['description'],
            'imageUrl' => $_POST['image_url']
        ];
        $result = apiCall('/api/rooms/' . $_POST['room_id'], 'PUT', $data);
        if ($result !== null) {
            $message = 'Kamar berhasil diupdate';
            $message_type = 'success';
        } else {
            $message = 'Gagal update kamar';
            $message_type = 'error';
        }
    } elseif ($action == 'update_payment_status') {
        $data = ['status' => $_POST['status']];
        $result = apiCall('/api/payments/' . $_POST['payment_id'], 'PUT', $data);
        if ($result !== null) {
            $message = 'Status pembayaran berhasil diupdate';
            $message_type = 'success';
        } else {
            $message = 'Gagal update status pembayaran';
            $message_type = 'error';
        }
    } elseif ($action == 'logout') {
        session_destroy();
        header('Location: ../client_side/login.php');
        exit();
    }
}

// Get data untuk ditampilkan
$search_keyword = isset($_GET['search']) ? $_GET['search'] : '';
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Fetch data from API
$users = apiCall('/api/users');
$hotels = apiCall('/api/hotels');
$rooms = apiCall('/api/rooms');
$bookings = apiCall('/api/bookings');
$payments = apiCall('/api/payments');

// Calculate dashboard stats from API data
$stats = [
    'total_users' => count(array_filter($users ?? [], function($user) { return $user['role'] === 'customer'; })),
    'total_hotels' => count($hotels ?? []),
    'total_rooms' => count($rooms ?? []),
    'active_bookings' => count(array_filter($bookings ?? [], function($booking) { return $booking['status'] === 'confirmed'; })),
    'total_revenue' => array_reduce($payments ?? [], function($sum, $payment) {
        return $payment['status'] === 'paid' ? $sum + $payment['amount'] : $sum;
    }, 0)
];

// Note: Search functionality would need to be implemented on the frontend or backend
// For now, we'll display all data
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Hotel Booking</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <h2>🏨 <span class="logo-text">HotelAdmin</span></h2>
            </div>
            <button class="toggle-btn" id="toggleBtn" onclick="toggleSidebar()">
                ☰
            </button>
            <nav class="nav-menu">
                <a href="?page=dashboard" class="nav-item <?php echo (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : ''; ?>">
                    <span>Dashboard</span>
                </a>
                <a href="?page=users<?php echo $search_keyword ? '&search=' . urlencode($search_keyword) : ''; ?>" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'users') ? 'active' : ''; ?>">
                    <span>Pengguna</span>
                </a>
                <a href="?page=hotels<?php echo $search_keyword ? '&search=' . urlencode($search_keyword) : ''; ?>" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'hotels') ? 'active' : ''; ?>">
                    <span>Hotel</span>
                </a>
                <a href="?page=rooms<?php echo $search_keyword ? '&search=' . urlencode($search_keyword) : ''; ?>" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'rooms') ? 'active' : ''; ?>">
                    <span>Kamar</span>
                </a>
                <a href="?page=bookings<?php echo $search_keyword ? '&search=' . urlencode($search_keyword) : ''; ?>" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'bookings') ? 'active' : ''; ?>">
                    <span>Pemesanan</span>
                </a>
                <a href="?page=payments<?php echo $search_keyword ? '&search=' . urlencode($search_keyword) : ''; ?>" class="nav-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'payments') ? 'active' : ''; ?>">
                    <span>Pembayaran</span>
                </a>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="nav-item logout" style="background: none; border: none; color: inherit; cursor: pointer; width: 100%; text-align: left; padding: 12px 15px;">
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                </div>
                <div class="header-right">
                    <form method="GET" class="search-form">
                        <input type="hidden" name="page" value="<?php echo $current_page; ?>">
                        <div class="search-box">
                            <input type="text" name="search" placeholder="Cari..." value="<?php echo htmlspecialchars($search_keyword); ?>">
                            <button type="submit">🔍</button>
                        </div>
                    </form>
                    <div class="user-profile">
                        <img src="assets/profile.jpg" alt="Admin">
                        <span><?php echo $_SESSION['name']; ?></span>
                    </div>
                </div>
            </header>

            <!-- Notification Message -->
            <?php if ($message): ?>
            <div class="notification <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <!-- Search Result Info -->
            <?php if ($search_keyword): ?>
            <div class="notification search-info">
                🔍 Hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search_keyword); ?>"</strong>
                <a href="?page=<?php echo $current_page; ?>" style="float: right; color: inherit; text-decoration: underline;">Bersihkan</a>
            </div>
            <?php endif; ?>

            <!-- Dashboard Section -->
            <?php if (!isset($_GET['page']) || $_GET['page'] == 'dashboard'): ?>
            <section class="content-section active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #3498db;">👥</div>
                        <h3>Total Pengguna</h3>
                        <p class="stat-number"><?php echo $stats['total_users']; ?></p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #2ecc71;">🏢</div>
                        <h3>Total Hotel</h3>
                        <p class="stat-number"><?php echo $stats['total_hotels']; ?></p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e74c3c;">🚪</div>
                        <h3>Total Kamar</h3>
                        <p class="stat-number"><?php echo $stats['total_rooms']; ?></p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #f39c12;">📅</div>
                        <h3>Pemesanan Aktif</h3>
                        <p class="stat-number"><?php echo $stats['active_bookings']; ?></p>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- Users Section -->
            <?php if (isset($_GET['page']) && $_GET['page'] == 'users'): ?>
            <section class="content-section active">
                <div class="section-header">
                    <h2>Kelola Pengguna</h2>
                    <button class="btn btn-primary" onclick="openModal('addUserModal')">+ Tambah Pengguna</button>
                </div>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID User</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($users && is_array($users)): ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['userId'] ?? ''; ?></td>
                                <td><?php echo $user['name'] ?? ''; ?></td>
                                <td><?php echo $user['email'] ?? ''; ?></td>
                                <td><?php echo $user['role'] ?? ''; ?></td>
                                <td class="action-buttons">
                                    <button type="button" class="btn-small btn-edit" onclick="editUser('<?php echo addslashes(str_replace(array("\n", "\r"), '', $user['userId'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $user['name'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $user['email'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $user['role'] ?? '')); ?>')">Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus user ini?');">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['userId'] ?? '', ENT_QUOTES); ?>">
                                        <button type="submit" class="btn-small btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>

            <!-- Hotels Section -->
            <?php if (isset($_GET['page']) && $_GET['page'] == 'hotels'): ?>
            <section class="content-section active">
                <div class="section-header">
                    <h2>Kelola Hotel</h2>
                    <button class="btn btn-primary" onclick="openModal('addHotelModal')">+ Tambah Hotel</button>
                </div>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Hotel</th>
                                <th>Nama Hotel</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($hotels && is_array($hotels)): ?>
                            <?php foreach ($hotels as $hotel): ?>
                            <tr>
                                <td><?php echo $hotel['hotelId'] ?? ''; ?></td>
                                <td><?php echo $hotel['hotelName'] ?? ''; ?></td>
                                <td><?php echo $hotel['address'] ?? ''; ?></td>
                                <td><?php echo $hotel['phoneNo'] ?? ''; ?></td>
                                <td><?php echo $hotel['email'] ?? ''; ?></td>
                                <td class="action-buttons">
                                    <button type="button" class="btn-small btn-edit" data-hotel="<?php echo htmlspecialchars(json_encode($hotel), ENT_QUOTES); ?>" onclick="editHotelFromData(this)">Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus hotel ini?');">
                                        <input type="hidden" name="action" value="delete_hotel">
                                        <input type="hidden" name="hotel_id" value="<?php echo $hotel['hotelId'] ?? ''; ?>">
                                        <button type="submit" class="btn-small btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>

            <!-- Rooms Section -->
            <?php if (isset($_GET['page']) && $_GET['page'] == 'rooms'): ?>
            <section class="content-section active">
                <div class="section-header">
                    <h2>Kelola Kamar</h2>
                    <button class="btn btn-primary" onclick="openModal('addRoomModal')">+ Tambah Kamar</button>
                </div>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Kamar</th>
                                <th>Hotel</th>
                                <th>Tipe Kamar</th>
                                <th>Harga</th>
                                <th>Ketersediaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rooms && is_array($rooms)): ?>
                            <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td><?php echo $room['roomId'] ?? ''; ?></td>
                                <td><?php echo $room['hotelId'] ?? ''; ?></td>
                                <td><?php echo $room['roomType'] ?? ''; ?></td>
                                <td>Rp <?php echo number_format($room['price'] ?? 0, 0, ',', '.'); ?></td>
                                <td>
                                    <?php if (($room['availability'] ?? false)): ?>
                                        <span class="badge available">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge booked">Terpesan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="action-buttons">
                                    <button type="button" class="btn-small btn-edit" onclick="editRoom('<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['roomId'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['hotelId'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['roomType'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['price'] ?? 0)); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['availability'] ?? false)); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['description'] ?? '')); ?>', '<?php echo addslashes(str_replace(array("\n", "\r"), '', $room['imageUrl'] ?? '')); ?>')">Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus kamar ini?');">
                                        <input type="hidden" name="action" value="delete_room">
                                        <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['roomId'] ?? '', ENT_QUOTES); ?>">
                                        <button type="submit" class="btn-small btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>

            <!-- Bookings Section -->
            <?php if (isset($_GET['page']) && $_GET['page'] == 'bookings'): ?>
            <section class="content-section active">
                <div class="section-header">
                    <h2>Kelola Pemesanan</h2>
                </div>
                <!-- Debug: Check API response -->
                <div style="background: #f0f0f0; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc;">
                    <strong>Debug - Bookings API Response:</strong><br>
                    <pre><?php var_dump($bookings); ?></pre>
                </div>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Booking</th>
                                <th>Pengguna</th>
                                <th>Hotel</th>
                                <th>Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($bookings && is_array($bookings)): ?>
                            <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['bookingId'] ?? ''; ?></td>
                                <td><?php echo $booking['name'] ?? ''; ?></td>
                                <td><?php echo $booking['hotelName'] ?? ''; ?></td>
                                <td><?php echo $booking['roomId'] ?? ''; ?></td>
                                <td><?php echo $booking['checkIn'] ?? ''; ?></td>
                                <td><?php echo $booking['checkOut'] ?? ''; ?></td>
                                <td>
                                    <?php
                                    $status = $booking['status'] ?? '';
                                    if ($status == 'confirmed') {
                                        echo '<span class="badge confirmed">Confirmed</span>';
                                    } elseif ($status == 'pending') {
                                        echo '<span class="badge pending">Pending</span>';
                                    } else {
                                        echo '<span class="badge delete">Cancelled</span>';
                                    }
                                    ?>
                                </td>
                                <td class="action-buttons">
                                    <button class="btn-small btn-edit" onclick="detailBooking('<?php echo $booking['bookingId'] ?? ''; ?>', '<?php echo htmlspecialchars($booking['name'] ?? ''); ?>', '<?php echo htmlspecialchars($booking['hotelName'] ?? ''); ?>', '<?php echo $booking['roomId'] ?? ''; ?>', '<?php echo $booking['checkIn'] ?? ''; ?>', '<?php echo $booking['checkOut'] ?? ''; ?>', '<?php echo $booking['status'] ?? ''; ?>', '<?php echo htmlspecialchars($booking['specialRequest'] ?? ''); ?>')">Detail</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Batalkan booking ini?');">
                                        <input type="hidden" name="action" value="cancel_booking">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['bookingId'] ?? ''; ?>">
                                        <button type="submit" class="btn-small btn-delete">Batalkan</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>

            <!-- Payments Section -->
            <?php if (isset($_GET['page']) && $_GET['page'] == 'payments'): ?>
            <section class="content-section active">
                <div class="section-header">
                    <h2>Kelola Pembayaran</h2>
                </div>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pembayaran</th>
                                <th>ID Booking</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($payments && is_array($payments)): ?>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo $payment['paymentId'] ?? ''; ?></td>
                                <td><?php echo $payment['bookingId'] ?? ''; ?></td>
                                <td>Rp <?php echo number_format($payment['amount'] ?? 0, 0, ',', '.'); ?></td>
                                <td>
                                    <?php
                                    $methods = [
                                        'credit_card' => 'Kartu Kredit',
                                        'debit_card' => 'Kartu Debit',
                                        'cash' => 'Tunai',
                                        'transfer' => 'Transfer'
                                    ];
                                    echo $methods[$payment['paymentMethod'] ?? ''] ?? ($payment['paymentMethod'] ?? '');
                                    ?>
                                </td>
                                <td><?php echo $payment['paymentDate'] ?? ''; ?></td>
                                <td>
                                    <?php
                                    $status = $payment['status'] ?? '';
                                    if ($status == 'paid') {
                                        echo '<span class="badge confirmed">Sudah Bayar</span>';
                                    } elseif ($status == 'unpaid') {
                                        echo '<span class="badge pending">Belum Bayar</span>';
                                    } else {
                                        echo '<span class="badge delete">Refund</span>';
                                    }
                                    ?>
                                </td>
                                <td class="action-buttons">
                                    <button class="btn-small btn-edit" onclick="detailPayment('<?php echo $payment['paymentId'] ?? ''; ?>', '<?php echo $payment['bookingId'] ?? ''; ?>', '<?php echo $payment['amount'] ?? 0; ?>', '<?php echo $payment['paymentMethod'] ?? ''; ?>', '<?php echo $payment['paymentDate'] ?? ''; ?>', '<?php echo $payment['status'] ?? ''; ?>')">Detail</button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="update_payment_status">
                                        <input type="hidden" name="payment_id" value="<?php echo $payment['paymentId'] ?? ''; ?>">
                                        <select name="status" onchange="this.form.submit()" class="status-select">
                                            <option value="<?php echo $payment['status'] ?? ''; ?>" selected>Ubah Status</option>
                                            <option value="paid">Bayar</option>
                                            <option value="unpaid">Belum Bayar</option>
                                            <option value="refunded">Refund</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>
        </main>
    </div>

    <!-- Modal untuk Edit User -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editUserModal')">&times;</span>
            <h2>Edit Pengguna</h2>
            <form id="editUserForm" method="POST">
                <input type="hidden" name="action" value="update_user">
                <input type="hidden" id="edit_user_id" name="user_id">
                
                <div class="form-group">
                    <label>ID User</label>
                    <input type="text" id="edit_user_id_display" disabled>
                </div>
                
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" id="edit_user_name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="edit_user_email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Role</label>
                    <select id="edit_user_role" name="role" required>
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <div class="modal-buttons">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editUserModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal untuk Detail Booking -->
    <div id="detailBookingModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('detailBookingModal')">&times;</span>
            <h2>Detail Pemesanan</h2>
            
            <div class="modal-info">
                <div class="info-row">
                    <label>ID Booking:</label>
                    <span id="detail_booking_id"></span>
                </div>
                <div class="info-row">
                    <label>Nama Pengguna:</label>
                    <span id="detail_booking_name"></span>
                </div>
                <div class="info-row">
                    <label>Hotel:</label>
                    <span id="detail_booking_hotel"></span>
                </div>
                <div class="info-row">
                    <label>Kamar:</label>
                    <span id="detail_booking_room"></span>
                </div>
                <div class="info-row">
                    <label>Check-in:</label>
                    <span id="detail_booking_checkin"></span>
                </div>
                <div class="info-row">
                    <label>Check-out:</label>
                    <span id="detail_booking_checkout"></span>
                </div>
                <div class="info-row">
                    <label>Status:</label>
                    <span id="detail_booking_status"></span>
                </div>
                <div class="info-row">
                    <label>Keterangan Khusus:</label>
                    <span id="detail_booking_notes"></span>
                </div>
            </div>
            
            <div class="modal-buttons">
                <button type="button" class="btn btn-secondary" onclick="closeModal('detailBookingModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal untuk Detail Payment -->
    <div id="detailPaymentModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('detailPaymentModal')">&times;</span>
            <h2>Detail Pembayaran</h2>
            
            <div class="modal-info">
                <div class="info-row">
                    <label>ID Pembayaran:</label>
                    <span id="detail_payment_id"></span>
                </div>
                <div class="info-row">
                    <label>ID Booking:</label>
                    <span id="detail_payment_booking_id"></span>
                </div>
                <div class="info-row">
                    <label>Jumlah:</label>
                    <span id="detail_payment_amount"></span>
                </div>
                <div class="info-row">
                    <label>Metode Pembayaran:</label>
                    <span id="detail_payment_method"></span>
                </div>
                <div class="info-row">
                    <label>Tanggal Pembayaran:</label>
                    <span id="detail_payment_date"></span>
                </div>
                <div class="info-row">
                    <label>Status:</label>
                    <span id="detail_payment_status"></span>
                </div>
            </div>
            
            <div class="modal-buttons">
                <button type="button" class="btn btn-secondary" onclick="closeModal('detailPaymentModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal untuk Tambah User -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addUserModal')">&times;</span>
            <h2>Tambah Pengguna</h2>
            <form id="addUserForm" method="POST">
                <input type="hidden" name="action" value="add_user">

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" id="add_user_name" name="name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="add_user_email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="add_user_password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select id="add_user_role" name="role" required>
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn btn-primary">Tambah Pengguna</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addUserModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal untuk Tambah Hotel -->
    <div id="addHotelModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addHotelModal')">&times;</span>
            <h2>Tambah Hotel</h2>
            <form id="addHotelForm" method="POST">
                <input type="hidden" name="action" value="add_hotel">

                <div class="form-group">
                    <label>ID Hotel</label>
                    <input type="text" id="add_hotel_id" name="hotel_id" required>
                </div>

                <div class="form-group">
                    <label>Nama Hotel</label>
                    <input type="text" id="add_hotel_name" name="hotel_name" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="add_hotel_address" name="address" required></textarea>
                </div>

                <div class="form-group">
                    <label>Telepon</label>
                    <input type="text" id="add_hotel_phone" name="phone_no">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="add_hotel_email" name="email">
                </div>

                <div class="form-group">
                    <label>Rating Bintang</label>
                    <input type="number" id="add_hotel_rating" name="star_rating" step="0.1" min="0" max="5">
                </div>

                <div class="form-group">
                    <label>Fasilitas Tambahan</label>
                    <textarea id="add_hotel_addon" name="add_on"></textarea>
                </div>

                <div class="form-group">
                    <label>URL Gambar</label>
                    <input type="url" id="add_hotel_image" name="image_url">
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn btn-primary">Tambah Hotel</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addHotelModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal untuk Edit Hotel -->
    <div id="editHotelModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editHotelModal')">&times;</span>
            <h2>Edit Hotel</h2>
            <form id="editHotelForm" method="POST">
                <input type="hidden" name="action" value="update_hotel">
                <input type="hidden" id="edit_hotel_id" name="hotel_id">

                <div class="form-group">
                    <label>ID Hotel</label>
                    <input type="text" id="edit_hotel_id_display" disabled>
                </div>

                <div class="form-group">
                    <label>Nama Hotel</label>
                    <input type="text" id="edit_hotel_name" name="hotel_name" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="edit_hotel_address" name="address" required></textarea>
                </div>

                <div class="form-group">
                    <label>Telepon</label>
                    <input type="text" id="edit_hotel_phone" name="phone_no">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="edit_hotel_email" name="email">
                </div>

                <div class="form-group">
                    <label>Rating Bintang</label>
                    <input type="number" id="edit_hotel_rating" name="star_rating" step="0.1" min="0" max="5">
                </div>

                <div class="form-group">
                    <label>Fasilitas Tambahan</label>
                    <textarea id="edit_hotel_addon" name="add_on"></textarea>
                </div>

                <div class="form-group">
                    <label>URL Gambar</label>
                    <input type="url" id="edit_hotel_image" name="image_url">
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editHotelModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal untuk Tambah Kamar -->
    <div id="addRoomModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addRoomModal')">&times;</span>
            <h2>Tambah Kamar</h2>
            <form id="addRoomForm" method="POST">
                <input type="hidden" name="action" value="add_room">

                <div class="form-group">
                    <label>ID Kamar</label>
                    <input type="text" id="add_room_id" name="room_id" required>
                </div>

                <div class="form-group">
                    <label>ID Hotel</label>
                    <input type="text" id="add_room_hotel_id" name="hotel_id" required>
                </div>

                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <input type="text" id="add_room_type" name="room_type" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" id="add_room_price" name="price" min="0" required>
                </div>

                <div class="form-group">
                    <label>Ketersediaan</label>
                    <input type="checkbox" id="add_room_availability" name="availability" checked>
                    <label for="add_room_availability">Tersedia</label>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="add_room_description" name="description"></textarea>
                </div>

                <div class="form-group">
                    <label>URL Gambar</label>
                    <input type="url" id="add_room_image" name="image_url">
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn btn-primary">Tambah Kamar</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addRoomModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal untuk Edit Kamar -->
    <div id="editRoomModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editRoomModal')">&times;</span>
            <h2>Edit Kamar</h2>
            <form id="editRoomForm" method="POST">
                <input type="hidden" name="action" value="update_room">
                <input type="hidden" id="edit_room_id" name="room_id">

                <div class="form-group">
                    <label>ID Kamar</label>
                    <input type="text" id="edit_room_id_display" disabled>
                </div>

                <div class="form-group">
                    <label>ID Hotel</label>
                    <input type="text" id="edit_room_hotel_id" name="hotel_id" required>
                </div>

                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <input type="text" id="edit_room_type" name="room_type" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" id="edit_room_price" name="price" min="0" required>
                </div>

                <div class="form-group">
                    <label>Ketersediaan</label>
                    <input type="checkbox" id="edit_room_availability" name="availability">
                    <label for="edit_room_availability">Tersedia</label>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="edit_room_description" name="description"></textarea>
                </div>

                <div class="form-group">
                    <label>URL Gambar</label>
                    <input type="url" id="edit_room_image" name="image_url">
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editRoomModal')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
