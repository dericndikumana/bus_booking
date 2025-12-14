<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bus Booking System</title>

    <!-- Bootstrap CSS -->
<link href="\bus-booking\bootstrap-5.0.2-dist\css\bootstrap.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">BusBooking</a>

        <div class="ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="../auth/login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                <a href="../auth/register.php" class="btn btn-warning btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>


