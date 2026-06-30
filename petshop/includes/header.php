<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paws & Co. Premium Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-nav py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 tracking-wide" href="index.php">🐾 PAWS & CO.</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link mx-2 fw-medium" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link mx-2 fw-medium" href="index.php#katalog">Browse Shop</a></li>
                <?php if(isset($_SESSION['username'])): ?>
                    <li class="nav-item"><a class="nav-link mx-2 fw-semibold text-primary" href="dashboard.php?token=<?= session_id(); ?>">Admin Panel</a></li>
                    <li class="nav-item"><a class="btn btn-outline-danger btn-sm ms-3 px-3 rounded-pill" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-cute-purple btn-sm px-4 ms-3 rounded-pill" href="login.php"><i class="fa-solid fa-lock me-2"></i>Staff Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>