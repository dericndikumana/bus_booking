<?php
require_once "../config/db.php";
session_start();

// Only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_name = trim($_POST['vehicle_name']);
    $vehicle_type = $_POST['vehicle_type'];
    $seats = $_POST['seats'];
    $price = $_POST['price'];

    // Validation
    if (empty($vehicle_name) || empty($vehicle_type) || empty($seats) || empty($price)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($seats) || !is_numeric($price)) {
        $error = "Seats and price must be numeric.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO vehicles (vehicle_name, vehicle_type, seats, price) VALUES (:name, :type, :seats, :price)");
        $stmt->bindParam(":name", $vehicle_name);
        $stmt->bindParam(":type", $vehicle_type);
        $stmt->bindParam(":seats", $seats);
        $stmt->bindParam(":price", $price);

        try {
            $stmt->execute();
            $success = "Vehicle added successfully.";
        } catch (PDOException $e) {
            $error = "Error adding vehicle.";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h2>Add New Vehicle</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form action="" method="post" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Vehicle Name</label>
        <input type="text" name="vehicle_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Vehicle Type</label>
        <select name="vehicle_type" class="form-select" required>
            <option value="">--Select Type--</option>
            <option value="Bus">Bus</option>
            <option value="Taxi">Taxi</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Seats</label>
        <input type="number" name="seats" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Add Vehicle</button>
</form>

<?php include "../includes/footer.php"; ?>
