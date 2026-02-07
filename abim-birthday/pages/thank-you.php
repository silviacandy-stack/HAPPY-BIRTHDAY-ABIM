<?php
// pages/thank-you.php - Halaman penutup
global $config;
?>
<div class="page active" id="thankyou-page">
    <div class="hearts-container">
        <!-- Hati akan di-generate oleh JavaScript -->
    </div>
    <div class="content">
        <h1 class="title animate-fade-in">Terima Kasih <span class="heart-icon">❤️</span></h1>
        <p class="subtitle animate-fade-in-delay">Semoga harimu menyenangkan!</p>

        <div class="message animate-fade-in-delay-2">
            <?php foreach ($config['thank_you_message'] as $message): ?>
                <p><?php echo $message; ?></p>
            <?php endforeach; ?>
        </div>

        <div class="signature animate-fade-in-delay-3">
            <p>Sampai jumpa lagi,</p>
            <p class="signature-name">Dengan penuh kehangatan 🤗</p>
        </div>

        <div class="cta animate-fade-in-delay-4">
            <a href="?page=home" class="btn-next">
                Salam dari Kudus
                <i class="fas fa-heart"></i>
            </a>
        </div>
    </div>
</div>
