<?php 
$pageTitle = "Love Letter";
include '../includes/header.php'; 
?>

<!-- Letter Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title">Love Letter 💌</h1>
        <p class="page-subtitle">words from my heart to yours</p>
    </div>
</section>

<!-- Love Letter Section -->
<section class="love-letter">
    <div class="container">
        <div class="letter-paper">
            <div class="letter-header">
                <p class="letter-date">14 Februari 2026</p>
                <p class="letter-to">Untuk <?php echo $partnerName; ?> tersayang,</p>
            </div>
            
            <div class="letter-body">
                <p>Aku sudah mencoba mencari kata-kata yang tepat untuk mengungkapkan betapa berartinya kamu bagiku, tapi sejujurnya? Kata-kata terasa terlalu kecil dibandingkan dengan apa yang aku rasakan.</p>
                
                <p>Kamu tahu bagaimana rasanya ketika sebuah lagu diputar dan tiba-tiba kamu dibawa kembali ke momen tertentu? Seperti itulah kamu dengan seluruh hidupku. Setiap hari bersamamu terasa seperti lagu favoritku yang diputar berulang kali, dan aku tidak pernah ingin itu berhenti.</p>
                
                <p>Ingat saat pertama kali kita bertemu dan aku tidak bisa berhenti membicarakan hal random yang sedang aku sukai? Kamu mendengarkan seolah itu adalah hal paling menarik di dunia. Saat itulah aku tahu kamu berbeda. Kamu melihatku—diriku yang sebenarnya—dan entah bagaimana kamu masih memilih untuk tetap tinggal.</p>
                
                <p>Aku suka bagaimana kita bisa nyaman dalam keheningan, tapi juga bisa berbicara berjam-jam tentang apa saja dan semuanya di saat yang sama. Aku suka bagaimana kamu tahu persis kapan aku membutuhkan pelukan, bahkan sebelum aku sendiri menyadarinya. Aku suka bagaimana kamu membuat hal-hal biasa menjadi terasa ajaib.</p>
                
                <p>Terima kasih sudah menjadi sahabat terbaikku, tempat amanku, rumahku. Terima kasih untuk percakapan larut malam, lelucon-lelucon kita yang hanya kita yang mengerti, petualangan random, dan semua momen tenang di antaranya.</p>
                
                <p>Ini baru permulaan dari cerita kita, dan aku tidak sabar untuk menulis setiap babnya bersamamu.</p>
            </div>
            
            <div class="letter-footer">
                <p class="letter-closing">Selamanya milikmu,</p>
                <p class="letter-signature"><?php echo $yourName; ?> 💗</p>
            </div>
            
            <div class="letter-ps">
                <p><em>P.S. Kamu masih membuat jantungku berdetak lebih cepat setiap kali aku melihatmu. Hanya ingin kamu tahu. 💕</em></p>
            </div>
        </div>
    </div>
</section>

<!-- Navigation -->
<section class="page-navigation">
    <div class="container">
        <div class="nav-buttons">
            <a href="<?php echo $baseURL; ?>/pages/gallery.php" class="prev-page-btn">
                ← Kembali ke Gallery
            </a>
            <a href="<?php echo $baseURL; ?>/pages/timeline.php" class="next-page-btn">
                Lanjut ke Our Story →
            </a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
