<?php
require_once "../config/db.php";
session_start();

// Only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch vehicle count
$vehicle_stmt = $pdo->query("SELECT COUNT(*) as total FROM vehicles");
$vehicle_count = $vehicle_stmt->fetch()['total'];

// Fetch bookings count
$booking_stmt = $pdo->query("SELECT COUNT(*) as total FROM bookings");
$booking_count = $booking_stmt->fetch()['total'];
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h2>Welcome, Admin!</h2>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Vehicles</h5>
                <p class="card-text display-4"><?= $vehicle_count ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Bookings</h5>
                <p class="card-text display-4"><?= $booking_count ?></p>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
