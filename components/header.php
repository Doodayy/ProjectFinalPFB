<?php $role = isset($curr_user) ? $curr_user["role"] : "guest"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="../css/Design.css">
</head>
<body>
    <header>
        <a class="LogoTitle" href="home.php">DocHelp</a>
        <div class="PageTitle">
            <a href="home.php">Home</a>
            <a href="Doctors.php">Doctors</a>
            <?php if ($role == "member"): ?>
                <a href="booking.php">Book</a>
                <a href="dashboard.php">Dashboard</a>
            <?php elseif ($role == "admin"): ?>
                <a href="specialties.php">Specialties</a>
                <a href="manage_doctors.php">Manage Doctors</a>
                <a href="manage_appointments.php">Manage Appointments</a>
                <a href="manage_payments.php">Manage Payments</a>
            <?php endif; ?>
        </div>
        <div class="navLinks">
            <?php if ($role == "guest"): ?>
                <a class="loginButton" href="Login.php">Login</a>
                <a class="registerButton" href="Register.php">Register</a>
            <?php else: ?>
                <span>Hi, <?= $curr_user["name"] ?></span>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </header>