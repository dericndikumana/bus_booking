<?php
session_start();

// If user is already logged in, redirect properly
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } else {
        header("Location: user/dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bus / Taxi Booking System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">BusBooking</a>

        <div>
            <a href="auth/login.php" class="btn btn-outline-light me-2">Login</a>
            <a href="auth/register.php" class="btn btn-warning">Register</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold">Book Your Bus or Taxi Easily</h1>
            <p class="text-muted">
                Simple, fast, and secure bus & taxi booking system built using
                PHP, MySQL, and Bootstrap.
            </p>

            <a href="auth/register.php" class="btn btn-primary btn-lg">
                Get Started
            </a>
        </div>

        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/2972/2972185.png"
                 class="img-fluid"
                 alt="Bus Booking">
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    © 2025 Bus Booking System | Mini Project
</footer>

</body>
</html>
    