<?php
// Include config
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo $siteTitle; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Quicksand:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo $baseURL; ?>/assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💗</text></svg>">
</head>
<body>
    
    <!-- Navigation Menu -->
    <nav class="main-nav" id="mainNav">
        <div class="nav-container">
            <div class="nav-brand">💗</div>
            <button class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo $baseURL; ?>/index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>Home</a></li>
                <li><a href="<?php echo $baseURL; ?>/pages/gallery.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'class="active"' : ''; ?>>Gallery</a></li>
                <li><a href="<?php echo $baseURL; ?>/pages/letter.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'letter.php') ? 'class="active"' : ''; ?>>Love Letter</a></li>
                <li><a href="<?php echo $baseURL; ?>/pages/timeline.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'timeline.php') ? 'class="active"' : ''; ?>>Our Story</a></li>
                <li><a href="<?php echo $baseURL; ?>/pages/thankyou.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'thankyou.php') ? 'class="active"' : ''; ?>>Thank You</a></li>
                <li><a href="<?php echo $baseURL; ?>/pages/question.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'question.php') ? 'class="active"' : ''; ?>>Valentine?</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Background Music Control -->
    <div class="music-control" id="musicControl">
        <button id="musicToggle" aria-label="Toggle music">
            <span class="play-icon">🎵</span>
            <span class="pause-icon">⏸️</span>
        </button>
    </div>
    
    <!-- Audio Element -->
    <audio id="bgMusic" loop>
        <!-- <source src="<?php echo $baseURL; ?>/assets/audio/background-music.mp3" type="audio/mpeg"> -->
    </audio>
