<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? 'Welcome' ?> | <?= SITE_NAME ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= URL_ROOT ?>css/style.css">
</head>
<body>

<header class="site-header">
    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?= URL_ROOT ?>" class="brand">RR Acres</a>
            <div class="nav-links">
                <a href="<?= URL_ROOT ?>" class="nav-link">Home</a>
                <a href="<?= URL_ROOT ?>listings" class="nav-link">Properties</a>
                <a href="<?= URL_ROOT ?>about" class="nav-link">About</a>
                <a href="<?= URL_ROOT ?>contact" class="nav-link">Contact</a>
                <a href="<?= URL_ROOT ?>admin" class="nav-link nav-admin">Admin Login</a>
            </div>
            <div class="hamburger">
                <span></span><span></span><span></span>
            </div>
        </div>
    </nav>
</header>
<main>
