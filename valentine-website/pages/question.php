<?php 
$pageTitle = "Will You Be My Valentine?";
include '../includes/header.php'; 
?>

<!-- Question Section -->
<section class="valentine-question">
    <div class="container">
        <div class="question-content">
            <h2 class="question-title">So...</h2>
            <p class="question-text">Will you be my Valentine?</p>
            
            <div class="button-container">
                <button class="btn-yes" id="btnYes">Yes! 💗</button>
                <button class="btn-no" id="btnNo">No</button>
            </div>
            
            <div class="response-message" id="responseMessage"></div>
        </div>
    </div>
</section>

<!-- Back to Home -->
<section class="page-navigation" id="backNav" style="display: none;">
    <div class="container">
        <a href="<?php echo $baseURL; ?>/index.php" class="next-page-btn">
            Kembali ke Home 🏠
        </a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
