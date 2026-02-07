<?php
// pages/love-letter.php - Halaman surat cinta dalam amplop
global $config;
?>
<div class="page active" id="letter-page">
    <div class="page-header">
        <h2 class="page-title">A Love Letter For You</h2>
        <p class="page-subtitle">Click the envelope to open my heart</p>
    </div>

    <div class="envelope-container">
        <div class="envelope" id="envelope">
            <div class="envelope-front">
                <div class="heart-seal">
                    <i class="fas fa-heart"></i>
                </div>
            </div>
            <div class="envelope-back"></div>
            <div class="letter" id="letter">
                <div class="letter-content">
                    <div class="letter-text" id="letter-text">
                        <?php echo nl2br(htmlspecialchars($config['love_letter'])); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-nav">
        <a href="?page=memories" class="nav-btn">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="?page=thank-you" class="nav-btn">
            Next <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>