<?php
// index.php - File utama untuk routing
session_start();

// Include konfigurasi
require_once 'config.php';

// Routing berdasarkan parameter GET
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Validasi halaman yang diizinkan
$allowed_pages = ['home', 'love-letter', 'thank-you'];
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $config['site_title']; ?></title>

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>❤️</text></svg>">
</head>

<body>
    <!-- Container untuk semua halaman -->
    <div id="page-container">
        <?php
        // Load halaman berdasarkan routing
        switch ($page) {
            case 'home':
                include 'pages/home.php';
                break;
            case 'love-letter':
                include 'pages/love-letter.php';
                break;
            case 'thank-you':
                include 'pages/thank-you.php';
                break;
            default:
                include 'pages/home.php';
        }
        ?>
    </div>

    <!-- JavaScript -->
    <script src="script.js"></script>
</body>

</html>