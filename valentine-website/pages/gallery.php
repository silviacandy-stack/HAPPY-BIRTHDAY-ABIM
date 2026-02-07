<?php 
$pageTitle = "Gallery";
include '../includes/header.php'; 
?>

<!-- Gallery Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title">Our Moments 📷</h1>
        <p class="page-subtitle">frozen in time, just like my love for you</p>
    </div>
</section>

<!-- Polaroid Gallery Section -->
<section class="polaroid-gallery">
    <div class="container">
        <div class="polaroid-grid">
            <!-- Polaroid 1 -->
            <div class="polaroid" data-rotation="-3">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>that day we got lost but found each other</p>
                    </div>
                </div>
            </div>
            
            <!-- Polaroid 2 -->
            <div class="polaroid" data-rotation="2">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>your smile that makes everything better</p>
                    </div>
                </div>
            </div>
            
            <!-- Polaroid 3 -->
            <div class="polaroid" data-rotation="-4">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>our favorite spot in the whole world</p>
                    </div>
                </div>
            </div>
            
            <!-- Polaroid 4 -->
            <div class="polaroid" data-rotation="3">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>when we stayed up until sunrise</p>
                    </div>
                </div>
            </div>
            
            <!-- Polaroid 5 -->
            <div class="polaroid" data-rotation="-2">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>dancing in the kitchen at 2am</p>
                    </div>
                </div>
            </div>
            
            <!-- Polaroid 6 -->
            <div class="polaroid" data-rotation="4">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>just another perfect day with you</p>
                    </div>
                </div>
            </div>

            <!-- Polaroid 7 -->
            <div class="polaroid" data-rotation="-1">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>laughing until our stomachs hurt</p>
                    </div>
                </div>
            </div>

            <!-- Polaroid 8 -->
            <div class="polaroid" data-rotation="3">
                <div class="polaroid-inner">
                    <div class="polaroid-image">
                        <div class="placeholder-image">
                            <span>📷</span>
                            <p>Add your<br>photo here</p>
                        </div>
                    </div>
                    <div class="polaroid-caption">
                        <p>you make ordinary moments extraordinary</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="gallery-note">
            <p>💡 <strong>Tip:</strong> Ganti placeholder dengan foto-foto asli kalian! Simpan foto di folder <code>assets/img/</code> dan edit kode di file ini.</p>
        </div>
    </div>
</section>

<!-- Navigation to next page -->
<section class="page-navigation">
    <div class="container">
        <a href="<?php echo $baseURL; ?>/pages/letter.php" class="next-page-btn">
            Lanjut ke Love Letter 💌 →
        </a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
