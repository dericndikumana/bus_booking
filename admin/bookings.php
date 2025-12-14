<?php
require_once "../config/db.php";
session_start();

// Only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Optional: Approve or Cancel booking
if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $booking_id = $_GET['id'];
    if ($_GET['action'] === 'approve') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Approved' WHERE id = :id");
        $stmt->bindParam(":id", $booking_id);
        $stmt->execute();
    } elseif ($_GET['action'] === 'cancel') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = :id");
        $stmt->bindParam(":id", $booking_id);
        $stmt->execute();
    }
}

// Fetch all bookings with user and vehicle info
$stmt = $pdo->query("
    SELECT b.id, u.full_name, u.email, v.vehicle_name, v.vehicle_type, b.travel_date, b.status
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN vehicles v ON b.vehicle_id = v.id
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll();
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h2>Manage Bookings</h2>

<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Vehicle</th>
            <th>Type</th>
            <th>Travel Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['full_name']) ?></td>
                <td><?= htmlspecialchars($b['email']) ?></td>
                <td><?= htmlspecialchars($b['vehicle_name']) ?></td>
                <td><?= $b['vehicle_type'] ?></td>
                <td><?= $b['travel_date'] ?></td>
                <td><?= $b['status'] ?></td>
                <td>
                    <?php if ($b['status'] === 'Pending'): ?>
                        <a href="?action=approve&id=<?= $b['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                        <a href="?action=cancel&id=<?= $b['id'] ?>" class="btn btn-danger btn-sm">Cancel</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>
