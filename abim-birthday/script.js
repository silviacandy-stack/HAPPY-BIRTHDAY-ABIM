// script.js - File JavaScript utama

// ===== GLOBAL FUNCTIONS =====

/**
 * Membuat animasi hati di latar belakang
 */
function createHearts() {
    const heartsContainer = document.querySelector('.hearts-container');
    if (!heartsContainer) return;
    
    // Bersihkan hati lama
    heartsContainer.innerHTML = '';
    
    // Jumlah hati sesuai ukuran layar
    const heartCount = Math.floor(window.innerWidth / 20);
    
    for (let i = 0; i < heartCount; i++) {
        const heart = document.createElement('div');
        heart.classList.add('heart');
        heart.innerHTML = '❤';
        
        // Posisi dan animasi acak
        const left = Math.random() * 100;
        const size = Math.random() * 20 + 10;
        const duration = Math.random() * 10 + 10;
        const delay = Math.random() * 5;
        const opacity = Math.random() * 0.5 + 0.3;
        
        // Atur properti CSS
        heart.style.left = `${left}vw`;
        heart.style.fontSize = `${size}px`;
        heart.style.animationDuration = `${duration}s`;
        heart.style.animationDelay = `${delay}s`;
        heart.style.opacity = opacity;
        
        heartsContainer.appendChild(heart);
    }
}

/**
 * Setup interaksi amplop surat cinta
 */
function setupEnvelope() {
    const envelope = document.getElementById('envelope');
    const letterText = document.getElementById('letter-text');
    
    if (!envelope || !letterText) return;
    
    let isOpen = false;
    let hasTyped = false;
    
    envelope.addEventListener('click', function() {
        if (!isOpen) {
            // Buka amplop
            envelope.classList.add('open');
            isOpen = true;
            
            // Mulai efek ketik
            if (!hasTyped) {
                startTypewriterEffect(letterText);
                hasTyped = true;
            }
        }
    });
}

/**
 * Efek ketik untuk surat cinta
 */
function startTypewriterEffect(element) {
    if (!element) return;
    
    const originalText = element.textContent;
    if (!originalText) return;
    
    element.textContent = '';
    element.classList.add('typewriter');
    
    let i = 0;
    const speed = 30; // ms per karakter
    
    function typeWriter() {
        if (i < originalText.length) {
            element.textContent += originalText.charAt(i);
            i++;
            
            // Auto scroll
            const letterContent = element.closest('.letter-content');
            if (letterContent) {
                letterContent.scrollTop = letterContent.scrollHeight;
            }
            
            setTimeout(typeWriter, speed);
        } else {
            // Hapus kursor setelah selesai
            setTimeout(() => {
                element.classList.remove('typewriter');
                element.style.borderRight = 'none';
            }, 1000);
        }
    }
    
    // Mulai efek ketik
    typeWriter();
}

/**
 * Setup page transitions
 */
function setupPageTransitions() {
    // Smooth scroll ke atas saat ganti halaman
    const links = document.querySelectorAll('a[href*="page="]');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            // Biarkan link bekerja normal jika Ctrl/Shift/Cmd ditekan
            if (e.ctrlKey || e.shiftKey || e.metaKey) {
                return;
            }
            
            e.preventDefault();
            const targetUrl = this.href;
            
            // Scroll ke atas
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            
            // Navigasi setelah delay kecil
            setTimeout(() => {
                window.location.href = targetUrl;
            }, 300);
        });
    });
}

/**
 * Setup responsive behavior
 */
function setupResponsive() {
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            createHearts(); // Regenerate hearts
        }, 250);
    });
}

/**
 * Initialize loading animation
 */
function initLoading() {
    // Hapus loading class setelah halaman siap
    window.addEventListener('load', function() {
        setTimeout(() => {
            document.body.classList.add('loaded');
        }, 500);
    });
}

/**
 * Setup smooth animations
 */
function setupSmoothAnimations() {
    // Add CSS for smooth transitions
    const style = document.createElement('style');
    style.textContent = `
        body {
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        body.loaded {
            opacity: 1;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }
        
        .heart.blink {
            animation: blink 3s ease infinite;
        }
        
        .typewriter {
            border-right: 3px solid #ff4d8d;
            animation: blink-caret 0.75s step-end infinite;
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent; }
            50% { border-color: #ff4d8d; }
        }
    `;
    document.head.appendChild(style);
}


// ===== MAIN INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('💖 Valentine Website Loaded');
    
    try {
        // Initialize semua fungsi dasar
        createHearts();
        setupPageTransitions();
        setupResponsive();
        initLoading();
        setupSmoothAnimations();
        
        // Setup halaman spesifik
        const currentUrl = window.location.href;
        
        // Setup amplop jika ada di halaman love-letter
        if (document.getElementById('envelope')) {
            setupEnvelope();
        }
        
        // Setup thank you page jika ada
        if (document.getElementById('thankyou-page')) {
            const hearts = document.querySelectorAll('#thankyou-page .heart');
            hearts.forEach((heart, index) => {
                const delay = index * 0.5;
                heart.style.animation += `, blink ${3 + Math.random() * 2}s ease ${delay}s infinite`;
            });
        }
        
        // Tandai bahwa page sudah loaded
        setTimeout(() => {
            document.body.classList.add('loaded');
        }, 100);
        
    } catch (error) {
        console.error('Error during initialization:', error);
    }
});

// ===== UTILITY FUNCTIONS =====
window.VALENTINE_APP = {
    createHearts,
    setupEnvelope,
    restartHearts: function() {
        createHearts();
    },
    
    // Fungsi untuk custom message (bisa dipanggil dari console)
    showLoveMessage: function(message) {
        const heart = document.createElement('div');
        heart.innerHTML = '❤ ' + (message || 'I Love You') + ' ❤';
        heart.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            z-index: 1000;
            font-family: 'Dancing Script', cursive;
            font-size: 1.2rem;
            color: #d63384;
            animation: fadeIn 0.5s ease;
        `;
        document.body.appendChild(heart);
        
        setTimeout(() => {
            heart.style.animation = 'fadeOut 0.5s ease forwards';
            setTimeout(() => heart.remove(), 500);
        }, 3000);
    },
    
    // Fungsi untuk debug
    debug: function() {
        console.log('=== VALENTINE APP DEBUG ===');
        console.log('Current Page:', window.location.href);
        console.log('Hearts Container:', document.querySelector('.hearts-container'));
        console.log('Envelope:', document.getElementById('envelope'));
        console.log('Polaroids:', document.querySelectorAll('.polaroid').length);
        console.log('=======================');
    }
};