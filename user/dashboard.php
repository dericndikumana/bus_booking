<?php
require_once "../config/db.php";
session_start();

// Only user access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch total bookings by this user
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM bookings WHERE user_id = :user_id");
$stmt->bindParam(":user_id", $_SESSION['user_id']);
$stmt->execute();
$total_bookings = $stmt->fetch()['total'];
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h2>Welcome, User!</h2>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Your Total Bookings</h5>
                <p class="card-text display-4"><?= $total_bookings ?></p>
                <a href="book_vehicle.php" class="btn btn-light">Book a Vehicle</a>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
