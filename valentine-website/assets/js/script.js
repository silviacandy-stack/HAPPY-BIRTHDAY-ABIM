// ================================================
// VALENTINE'S DAY WEBSITE - MAIN JAVASCRIPT
// Multi-Page Version dengan Animasi Hati Naik
// ================================================

document.addEventListener('DOMContentLoaded', function() {
    
    // ================================================
    // MOBILE NAVIGATION TOGGLE
    // ================================================
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Animate hamburger
            const spans = navToggle.querySelectorAll('span');
            if (navMenu.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '1';
                spans[2].style.transform = '';
            }
        });
        
        // Close menu when clicking a link
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                const spans = navToggle.querySelectorAll('span');
                spans[0].style.transform = '';
                spans[1].style.opacity = '1';
                spans[2].style.transform = '';
            });
        });
    }
    
    // ================================================
    // MUSIC CONTROL
    // ================================================
    const musicToggle = document.getElementById('musicToggle');
    const bgMusic = document.getElementById('bgMusic');
    
    if (musicToggle && bgMusic) {
        musicToggle.addEventListener('click', function() {
            if (bgMusic.paused) {
                bgMusic.play();
                musicToggle.classList.add('playing');
            } else {
                bgMusic.pause();
                musicToggle.classList.remove('playing');
            }
        });
    }
    
    // ================================================
    // ANIMASI HATI NAIK DARI BAWAH KE ATAS
    // ================================================
    function createRisingHearts() {
        const heartsContainer = document.getElementById('risingHearts');
        if (!heartsContainer) return;
        
        const heartEmojis = ['💗', '💖', '💕', '💓', '💝', '❤️', '💞'];
        
        // Fungsi untuk membuat satu hati
        function createSingleHeart() {
            const heart = document.createElement('div');
            heart.className = 'rising-heart';
            heart.textContent = heartEmojis[Math.floor(Math.random() * heartEmojis.length)];
            
            // Random position dan properties
            const leftPosition = Math.random() * 100;
            const fontSize = Math.random() * 1.5 + 1.5; // 1.5rem - 3rem
            const duration = Math.random() * 4 + 6; // 6-10 seconds
            const drift = Math.random() * 100 - 50; // -50px to 50px horizontal drift
            
            heart.style.left = leftPosition + '%';
            heart.style.fontSize = fontSize + 'rem';
            heart.style.setProperty('--drift', drift + 'px');
            heart.style.animationDuration = duration + 's';
            
            heartsContainer.appendChild(heart);
            
            // Remove heart after animation
            setTimeout(() => {
                heart.remove();
            }, duration * 1000);
        }
        
        // Buat hati pertama secara langsung
        createSingleHeart();
        
        // Lalu buat hati baru setiap interval
        setInterval(createSingleHeart, 800); // Setiap 0.8 detik
    }
    
    // Mulai animasi hati naik hanya di halaman home
    if (document.getElementById('risingHearts')) {
        createRisingHearts();
    }
    
    // ================================================
    // POLAROID ROTATION
    // ================================================
    function applyPolaroidRotations() {
        const polaroids = document.querySelectorAll('.polaroid');
        
        polaroids.forEach(polaroid => {
            const rotation = polaroid.getAttribute('data-rotation');
            if (rotation) {
                polaroid.style.transform = `rotate(${rotation}deg)`;
            }
        });
    }
    
    applyPolaroidRotations();
    
    // ================================================
    // SCROLL ANIMATIONS
    // ================================================
    function handleScrollAnimations() {
        const elements = document.querySelectorAll('.polaroid, .timeline-item, .gratitude-card, .preview-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        elements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(element);
        });
    }
    
    handleScrollAnimations();
    
    // ================================================
    // VALENTINE QUESTION - YES BUTTON
    // ================================================
    const btnYes = document.getElementById('btnYes');
    const btnNo = document.getElementById('btnNo');
    const responseMessage = document.getElementById('responseMessage');
    const backNav = document.getElementById('backNav');
    
    if (btnYes) {
        btnYes.addEventListener('click', function() {
            // Hide buttons
            btnYes.style.display = 'none';
            btnNo.style.display = 'none';
            
            // Show response message
            responseMessage.textContent = "Aku tahu kamu pasti jawab yes! 💗✨";
            responseMessage.classList.add('show');
            
            // Show back navigation
            if (backNav) {
                setTimeout(() => {
                    backNav.style.display = 'block';
                }, 1000);
            }
            
            // Trigger confetti
            launchConfetti();
            
            // Change message after 2 seconds
            setTimeout(() => {
                responseMessage.textContent = "Kamu bikin aku jadi orang paling bahagia! 🥰";
            }, 2000);
        });
    }
    
    // ================================================
    // VALENTINE QUESTION - NO BUTTON (PLAYFUL)
    // ================================================
    let noButtonClickCount = 0;
    
    if (btnNo) {
        btnNo.addEventListener('click', function(e) {
            e.preventDefault();
            noButtonClickCount++;
            
            const container = document.querySelector('.button-container');
            const containerRect = container.getBoundingClientRect();
            const btnRect = btnNo.getBoundingClientRect();
            
            // Make the "No" button run away
            if (noButtonClickCount < 5) {
                const maxX = containerRect.width - btnRect.width;
                const maxY = 200;
                
                const randomX = Math.random() * maxX;
                const randomY = Math.random() * maxY - 100;
                
                btnNo.style.position = 'relative';
                btnNo.style.left = randomX + 'px';
                btnNo.style.top = randomY + 'px';
                btnNo.style.transition = 'all 0.3s ease';
                
                // Change button text
                const noButtonTexts = [
                    "Yakin?",
                    "Serius? 🥺",
                    "Mikir lagi deh...",
                    "Please? 💗",
                    "Kesempatan terakhir!"
                ];
                btnNo.textContent = noButtonTexts[noButtonClickCount - 1];
            } else {
                // After 5 clicks, give up
                btnNo.textContent = "Yasudah... Yes! 💗";
                btnNo.style.background = 'linear-gradient(135deg, #ff8fab, #fb6f92)';
                btnNo.style.color = 'white';
                btnNo.style.border = 'none';
                
                setTimeout(() => {
                    btnYes.style.display = 'none';
                    btnNo.style.display = 'none';
                    
                    responseMessage.textContent = "Aku tahu kamu ga bisa nolak! 💗✨";
                    responseMessage.classList.add('show');
                    
                    if (backNav) {
                        setTimeout(() => {
                            backNav.style.display = 'block';
                        }, 1000);
                    }
                    
                    launchConfetti();
                    
                    setTimeout(() => {
                        responseMessage.textContent = "Kamu bikin aku jadi orang paling bahagia! 🥰";
                    }, 2000);
                }, 500);
            }
        });
        
        // Make button harder to click on hover
        btnNo.addEventListener('mouseenter', function() {
            if (noButtonClickCount > 0 && noButtonClickCount < 5) {
                const container = document.querySelector('.button-container');
                const containerRect = container.getBoundingClientRect();
                const btnRect = btnNo.getBoundingClientRect();
                
                const maxX = containerRect.width - btnRect.width;
                const maxY = 200;
                
                const randomX = Math.random() * maxX;
                const randomY = Math.random() * maxY - 100;
                
                btnNo.style.position = 'relative';
                btnNo.style.left = randomX + 'px';
                btnNo.style.top = randomY + 'px';
                btnNo.style.transition = 'all 0.2s ease';
            }
        });
    }
    
    // ================================================
    // CONFETTI ANIMATION
    // ================================================
    function launchConfetti() {
        const canvas = document.getElementById('confettiCanvas');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        
        const confettiCount = 150;
        const confetti = [];
        const colors = ['#ffb3c1', '#ffc2d1', '#ff8fab', '#fb6f92', '#ff69b4'];
        
        for (let i = 0; i < confettiCount; i++) {
            confetti.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height - canvas.height,
                r: Math.random() * 6 + 4,
                d: Math.random() * confettiCount,
                color: colors[Math.floor(Math.random() * colors.length)],
                tilt: Math.random() * 10 - 10,
                tiltAngleIncremental: Math.random() * 0.07 + 0.05,
                tiltAngle: 0
            });
        }
        
        let animationFrame;
        
        function drawConfetti() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            confetti.forEach((c, index) => {
                ctx.beginPath();
                ctx.lineWidth = c.r / 2;
                ctx.strokeStyle = c.color;
                ctx.moveTo(c.x + c.tilt + c.r / 3, c.y);
                ctx.lineTo(c.x + c.tilt, c.y + c.tilt + c.r / 5);
                ctx.stroke();
                
                c.tiltAngle += c.tiltAngleIncremental;
                c.y += (Math.cos(c.d) + 3 + c.r / 2) / 2;
                c.x += Math.sin(c.d);
                c.tilt = Math.sin(c.tiltAngle) * 15;
                
                if (c.y > canvas.height) {
                    confetti.splice(index, 1);
                }
            });
            
            if (confetti.length > 0) {
                animationFrame = requestAnimationFrame(drawConfetti);
            } else {
                cancelAnimationFrame(animationFrame);
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
        }
        
        drawConfetti();
    }
    
    // ================================================
    // SMOOTH SCROLL
    // ================================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // ================================================
    // PARALLAX EFFECT (HOME PAGE ONLY)
    // ================================================
    if (document.querySelector('.hero-home')) {
        let ticking = false;
        
        function updateParallax() {
            const scrolled = window.pageYOffset;
            const heroContent = document.querySelector('.hero-content');
            if (heroContent) {
                const speed = 0.5;
                heroContent.style.transform = `translateY(${scrolled * speed}px)`;
            }
            ticking = false;
        }
        
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        });
    }
    
    // ================================================
    // CURSOR HEARTS (OPTIONAL CUTE EFFECT)
    // ================================================
    let lastHeartTime = 0;
    
    document.addEventListener('mousemove', function(e) {
        const now = Date.now();
        
        if (now - lastHeartTime > 800) { // Setiap 800ms
            createCursorHeart(e.clientX, e.clientY);
            lastHeartTime = now;
        }
    });
    
    function createCursorHeart(x, y) {
        const heart = document.createElement('div');
        heart.textContent = '💗';
        heart.style.cssText = `
            position: fixed;
            left: ${x}px;
            top: ${y}px;
            font-size: 1rem;
            pointer-events: none;
            z-index: 9999;
            animation: cursorHeartFloat 2s ease-out forwards;
        `;
        
        document.body.appendChild(heart);
        
        setTimeout(() => {
            heart.remove();
        }, 2000);
    }
    
    // Add cursor heart animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes cursorHeartFloat {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateY(-50px) scale(0.5);
            }
        }
    `;
    document.head.appendChild(style);
    
    // ================================================
    // RESIZE HANDLER
    // ================================================
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            const canvas = document.getElementById('confettiCanvas');
            if (canvas) {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
        }, 250);
    });
    
    // ================================================
    // CONSOLE MESSAGE
    // ================================================
    console.log('%c💗 Halo! 💗', 'font-size: 2rem; color: #fb6f92;');
    console.log('%cKamu orangnya curious ya! Keren! 🥰', 'font-size: 1rem; color: #ff8fab;');
    console.log('%cSemoga kamu suka website ini! 💕', 'font-size: 0.9rem; color: #ffb3c1;');
    
});
