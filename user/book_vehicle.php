<?php
require_once "../config/db.php";
session_start();

// Only user access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$error = '';
$success = '';

// Fetch all vehicles
$vehicle_stmt = $pdo->query("SELECT * FROM vehicles ORDER BY vehicle_name ASC");
$vehicles = $vehicle_stmt->fetchAll();

// Handle booking form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_id = $_POST['vehicle_id'];
    $travel_date = $_POST['travel_date'];

    if (empty($vehicle_id) || empty($travel_date)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, vehicle_id, travel_date) VALUES (:user_id, :vehicle_id, :travel_date)");
        $stmt->bindParam(":user_id", $_SESSION['user_id']);
        $stmt->bindParam(":vehicle_id", $vehicle_id);
        $stmt->bindParam(":travel_date", $travel_date);

        try {
            $stmt->execute();
            $success = "Booking successful! Waiting for admin approval.";
        } catch (PDOException $e) {
            $error = "Error creating booking.";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h2>Book a Vehicle</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form action="" method="post" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Select Vehicle</label>
        <select name="vehicle_id" class="form-select" required>
            <option value="">--Choose Vehicle--</option>
            <?php foreach ($vehicles as $v): ?>
                <option value="<?= $v['id'] ?>">
                    <?= htmlspecialchars($v['vehicle_name']) ?> (<?= $v['vehicle_type'] ?>) - Seats: <?= $v['seats'] ?> - Price: $<?= $v['price'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Travel Date</label>
        <input type="date" name="travel_date" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Book Now</button>
</form>

<?php include "../includes/footer.php"; ?>
