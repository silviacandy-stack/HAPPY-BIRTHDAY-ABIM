<?php 
$pageTitle = "Home";
include 'includes/header.php'; 
?>

<!-- Hero Section dengan Animasi Hati Naik -->
<section class="hero-home" id="hero">
    <!-- Container untuk hati yang naik dari bawah -->
    <div class="rising-hearts" id="risingHearts"></div>
    
    <div class="hero-content">
        <h1 class="hero-title animate-fade-in">
            To My<br>
            <span class="highlight">Favorite Person</span>
        </h1>
        <p class="hero-subtitle animate-fade-in delay-1">A little collection of us 💗</p>
        
        <div class="hero-buttons animate-fade-in delay-2">
            <a href="<?php echo $baseURL; ?>/pages/gallery.php" class="btn-primary">Lihat Kenangan Kita</a>
            <a href="<?php echo $baseURL; ?>/pages/letter.php" class="btn-secondary">Baca Surat Cinta</a>
        </div>
        
        <div class="scroll-indicator animate-fade-in delay-3">
            <span>scroll down</span>
            <div class="scroll-line"></div>
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="welcome-section">
    <div class="container">
        <div class="welcome-content">
            <h2 class="section-title">Selamat Datang di Dunia Kita 💕</h2>
            <p class="welcome-text">
                Website ini adalah koleksi kecil dari momen-momen indah yang kita lalui bersama. 
                Setiap halaman menceritakan bagian berbeda dari cerita kita—dari foto-foto kenangan, 
                surat cinta yang kutulis untukmu, timeline perjalanan kita, hingga ucapan terima kasih 
                yang tulus dari hatiku.
            </p>
            <p class="welcome-text">
                Jelajahi setiap halaman dan rasakan kembali semua momen manis yang kita bagi bersama. 
                Semoga ini bisa membuat harimu sedikit lebih cerah, sama seperti kamu yang selalu 
                mencerahkan hariku. 🌟
            </p>
        </div>
    </div>
</section>

<!-- Preview Cards Section -->
<section class="preview-cards">
    <div class="container">
        <h2 class="section-title">Apa yang Menantimu? 💫</h2>
        
        <div class="cards-grid">
            <!-- Card 1: Gallery -->
            <div class="preview-card">
                <div class="card-icon">📷</div>
                <h3>Polaroid Gallery</h3>
                <p>Foto-foto kenangan kita dalam gaya polaroid yang aesthetic dan romantis</p>
                <a href="<?php echo $baseURL; ?>/pages/gallery.php" class="card-link">Lihat Gallery →</a>
            </div>
            
            <!-- Card 2: Love Letter -->
            <div class="preview-card">
                <div class="card-icon">💌</div>
                <h3>Love Letter</h3>
                <p>Surat cinta yang kutulis khusus untukmu, berisi semua yang ingin kusampaikan</p>
                <a href="<?php echo $baseURL; ?>/pages/letter.php" class="card-link">Baca Surat →</a>
            </div>
            
            <!-- Card 3: Timeline -->
            <div class="preview-card">
                <div class="card-icon">📅</div>
                <h3>Our Story</h3>
                <p>Timeline perjalanan kita dari pertama bertemu hingga saat ini</p>
                <a href="<?php echo $baseURL; ?>/pages/timeline.php" class="card-link">Lihat Timeline →</a>
            </div>
            
            <!-- Card 4: Thank You -->
            <div class="preview-card">
                <div class="card-icon">🙏</div>
                <h3>Thank You</h3>
                <p>Ucapan terima kasih atas semua yang telah kamu berikan padaku</p>
                <a href="<?php echo $baseURL; ?>/pages/thankyou.php" class="card-link">Baca Message →</a>
            </div>
            
            <!-- Card 5: Valentine Question -->
            <div class="preview-card special-card">
                <div class="card-icon">💝</div>
                <h3>Special Question</h3>
                <p>Ada pertanyaan penting yang ingin kutanyakan padamu... 💗</p>
                <a href="<?php echo $baseURL; ?>/pages/question.php" class="card-link">Lihat Pertanyaan →</a>
            </div>
        </div>
    </div>
</section>

<!-- Quote Section -->
<section class="quote-section">
    <div class="container">
        <blockquote class="love-quote">
            <p>"Dalam setiap momen bersamamu, aku menemukan alasan baru untuk jatuh cinta lagi dan lagi."</p>
            <cite>— <?php echo $yourName; ?> untuk <?php echo $partnerName; ?></cite>
        </blockquote>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
