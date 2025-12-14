<?php
// includes/sidebar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only allow logged-in users to see this
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Optional: restrict sidebar to admin only
$isAdmin = $_SESSION['role'] === 'admin';
?>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 220px; min-height: 100vh;">
        <h4 class="mb-4">Dashboard</h4>

        <?php if ($isAdmin): ?>
            <a href="dashboard.php" class="text-white d-block mb-2">Home</a>
            <a href="add_vehicle.php" class="text-white d-block mb-2">Add Vehicle</a>
            <a href="bookings.php" class="text-white d-block mb-2">Manage Bookings</a>
            <a href="../auth/logout.php" class="text-danger d-block mt-4">Logout</a>
        <?php else: ?>
            <a href="dashboard.php" class="text-white d-block mb-2">Home</a>
            <a href="book_vehicle.php" class="text-white d-block mb-2">Book Vehicle</a>
            <a href="../auth/logout.php" class="text-danger d-block mt-4">Logout</a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="p-4 w-100">
        <!-- Page content starts here -->
