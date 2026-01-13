<?php
    //admin/header.php
    session_start();

    //cek autentikasi untuk semua halaman admin (kecuali login)
    $current_page = basename ($_SERVER['PHP_SELF']);
    if ($current_page != 'login.php' && ! isset ($_SESSION['user_logged_in'])){
        header ('Location: login.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
    
    <style>
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding-top: 56px; 
            background-color: #f8f9fa;
        }

        .main-content {
            margin-left: 16.6667%; 
            padding-top: 76px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <a class="navbar-brand" href="dashboard.php">MalaCafe</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto"> 
                <?php if (isset($_SESSION['user_logged_in'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <?php if (isset($_SESSION['user_logged_in'])): ?>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-light sidebar"> 
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="menu.php">Kelola Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="ulasan.php">Kelola Ulasan</a>
                        </li>
                    </ul>
                </div>
            </nav>
            <main role="main" class="col-md-10 main-content"> 
    <?php endif; ?>