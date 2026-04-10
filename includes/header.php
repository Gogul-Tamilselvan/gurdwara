<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?>Shri Guru Tegh Bahadur Gurdwara Glasgow</title>
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=UnifrakturMaguntia&display=swap" rel="stylesheet">
</head>
<body>

<!-- Top Banner -->
<div class="top-banner">
    <div class="banner-inner">
        <span class="waheguru-text">☬ WAHEGURU JI KA KHALSA ☬</span>
        <div class="ik-onkar">ੴ</div>
        <span class="waheguru-text">☬ WAHEGURU JI KI FATEH ☬</span>
    </div>
</div>

<!-- Site Title -->
<div class="site-title-area">
    <h1 class="site-name">Shri Guru Tegh Bahadur Gurdwara</h1>
    <h2 class="site-subtitle">S I K H &nbsp;&nbsp; T E M P L E &nbsp;&nbsp; G L A S G O W</h2>
    <p class="site-location">32 St. Andrews Drive, Glasgow G41 5SG &nbsp;|&nbsp; Est. Late 1960s</p>
</div>

<!-- Navigation -->
<nav class="main-nav">
    <ul>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" class="<?php echo $current_page === 'index' ? 'active' : ''; ?>">Home</a></li>
        <li class="has-dropdown">
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>the-gurdwara.php" class="<?php echo in_array($current_page, ['the-gurdwara','visitor-guide','langar']) ? 'active' : ''; ?>">The Gurdwara ▾</a>
            <ul class="dropdown">
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>the-gurdwara.php">About the Gurdwara</a></li>
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>visitor-guide.php">Visitor Guide</a></li>
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>langar.php">Langar &amp; Heritage</a></li>
            </ul>
        </li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>sikhism.php" class="<?php echo $current_page === 'sikhism' ? 'active' : ''; ?>">Sikhism</a></li>
        <li class="has-dropdown">
            <a href="<?php echo isset($base_path) ? $base_path : ''; ?>services.php" class="<?php echo in_array($current_page, ['services','gurpurb']) ? 'active' : ''; ?>">Daily Services ▾</a>
            <ul class="dropdown">
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>services.php">Services &amp; Ceremonies</a></li>
                <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>gurpurb.php">Gurpurb Calendar 2026</a></li>
            </ul>
        </li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>education.php" class="<?php echo $current_page === 'education' ? 'active' : ''; ?>">Education</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>donations.php" class="<?php echo $current_page === 'donations' ? 'active' : ''; ?>">Donations</a></li>
        <li><a href="<?php echo isset($base_path) ? $base_path : ''; ?>contact.php" class="<?php echo $current_page === 'contact' ? 'active' : ''; ?>">Contact Us</a></li>
    </ul>
</nav>
