<?php
require_once "../config/db.php";
session_start();

// Only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Get vehicle ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$vehicle_id = $_GET['id'];
$error = '';
$success = '';

// Fetch current vehicle data
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = :id");
$stmt->bindParam(":id", $vehicle_id);
$stmt->execute();
$vehicle = $stmt->fetch();

if (!$vehicle) {
    header("Location: dashboard.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_name = trim($_POST['vehicle_name']);
    $vehicle_type = $_POST['vehicle_type'];
    $seats = $_POST['seats'];
    $price = $_POST['price'];

    if (empty($vehicle_name) || empty($vehicle_type) || empty($seats) || empty($price)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($seats) || !is_numeric($price)) {
        $error = "Seats and price must be numeric.";
    } else {
        $stmt = $pdo->prepare("UPDATE vehicles SET vehicle_name = :name, vehicle_type = :type, seats = :seats, price = :price WHERE id = :id");
        $stmt->bindParam(":name", $vehicle_name);
        $stmt->bindParam(":type", $vehicle_type);
        $stmt->bindParam(":seats", $seats);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":id", $vehicle_id);

        try {
            $stmt->execute();
            $success = "Vehicle updated successfully.";
            // Refresh vehicle data
            $vehicle['vehicle_name'] = $vehicle_name;
            $vehicle['vehicle_type'] = $vehicle_type;
            $vehicle['seats'] = $seats;
            $vehicle['price'] = $price;
        } catch (PDOException $e) {
            $error = "Error updating vehicle.";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h2>Edit Vehicle</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form action="" method="post" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Vehicle Name</label>
        <input type="text" name="vehicle_name" class="form-control" value="<?= htmlspecialchars($vehicle['vehicle_name']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Vehicle Type</label>
        <select name="vehicle_type" class="form-select" required>
            <option value="Bus" <?= $vehicle['vehicle_type'] === 'Bus' ? 'selected' : '' ?>>Bus</option>
            <option value="Taxi" <?= $vehicle['vehicle_type'] === 'Taxi' ? 'selected' : '' ?>>Taxi</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Seats</label>
        <input type="number" name="seats" class="form-control" value="<?= $vehicle['seats'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $vehicle['price'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Vehicle</button>
</form>

<?php include "../includes/footer.php"; ?>
