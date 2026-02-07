<?php 
$pageTitle = "Our Story";
include '../includes/header.php'; 
?>

<!-- Timeline Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title">Our Story 📅</h1>
        <p class="page-subtitle">every moment led us here</p>
    </div>
</section>

<!-- Timeline Section -->
<section class="timeline">
    <div class="container">
        <div class="timeline-container">
            <!-- Timeline Item 1 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date"><?php echo $firstMeetDate; ?></div>
                    <h3 class="timeline-title">Pertemuan Pertama</h3>
                    <p class="timeline-description">Hari dimana mata kita bertemu dan dunia terasa bergeser. Aku tidak tahu saat itu, tapi hidupku akan berubah selamanya.</p>
                </div>
            </div>
            
            <!-- Timeline Item 2 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date"><?php echo $firstChatDate; ?></div>
                    <h3 class="timeline-title">Obrolan Pertama</h3>
                    <p class="timeline-description">Kita ngobrol sampai jam 4 pagi dan aku ingat berpikir "Aku bisa melakukan ini selamanya." Ternyata, aku benar.</p>
                </div>
            </div>
            
            <!-- Timeline Item 3 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date"><?php echo $firstDateDate; ?></div>
                    <h3 class="timeline-title">Kencan Pertama</h3>
                    <p class="timeline-description">Kupu-kupu di perut dan tawa yang tak ada habisnya. Aku pulang dan tidak bisa berhenti tersenyum seperti orang bodoh.</p>
                </div>
            </div>
            
            <!-- Timeline Item 4 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date"><?php echo $specialDate1; ?></div>
                    <h3 class="timeline-title">Malam yang Tak Terlupakan</h3>
                    <p class="timeline-description">Di bawah bintang-bintang, kamu menggenggam tanganku dan semuanya terasa sempurna. Alam semesta selaras dan aku menemukan orangku.</p>
                </div>
            </div>
            
            <!-- Timeline Item 5 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date"><?php echo $specialDate2; ?></div>
                    <h3 class="timeline-title">Natal Terbaik</h3>
                    <p class="timeline-description">Kamu memberiku hadiah paling thoughtful dan aku nangis. Kamu adalah hadiah favoritku setiap hari.</p>
                </div>
            </div>
            
            <!-- Timeline Item 6 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-date">Hari Ini & Selamanya</div>
                    <h3 class="timeline-title">Setiap Momen Bersamamu</h3>
                    <p class="timeline-description">Masih menulis cerita kita. Masih jatuh cinta padamu. Masih memilihmu, setiap hari. 💗</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add More Memories -->
<section class="add-memory-section">
    <div class="container">
        <div class="add-memory-card">
            <h3>💭 Dan masih banyak kenangan lagi...</h3>
            <p>Setiap hari bersamamu menambah halaman baru dalam buku cerita kita. Dari hal-hal kecil seperti tertawa bersama di tengah malam, hingga petualangan besar yang kita rencanakan—semuanya berharga.</p>
            <p><em>Yang terbaik? Masih banyak lagi yang akan datang. 💫</em></p>
        </div>
    </div>
</section>

<!-- Navigation -->
<section class="page-navigation">
    <div class="container">
        <div class="nav-buttons">
            <a href="<?php echo $baseURL; ?>/pages/letter.php" class="prev-page-btn">
                ← Kembali ke Love Letter
            </a>
            <a href="<?php echo $baseURL; ?>/pages/thankyou.php" class="next-page-btn">
                Lanjut ke Thank You →
            </a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
