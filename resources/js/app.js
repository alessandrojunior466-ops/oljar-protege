function initCarousel() {
    const slides = document.querySelectorAll(".carousel-slide");
    const dots = document.querySelectorAll(".dot");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const progressBar = document.getElementById("carouselProgress");
    const carouselContainer = document.getElementById("mainCarousel");

    if (!slides.length || !carouselContainer) return;
    if (carouselContainer.dataset.carouselInitialized === "true") return;
    carouselContainer.dataset.carouselInitialized = "true";

    let currentIndex = 0;
    const intervalTime = 5000; // 5 segundos
    let slideTimer = null;

    function showSlide(index) {
        const parsed = Number.isInteger(index) ? index : 0;

        if (parsed >= slides.length) {
            currentIndex = 0;
        } else if (parsed < 0) {
            currentIndex = slides.length - 1;
        } else {
            currentIndex = parsed;
        }

        slides.forEach((slide, i) => {
            const isActive = i === currentIndex;
            slide.classList.toggle("active", isActive);
            slide.setAttribute("aria-hidden", String(!isActive));
        });

        dots.forEach((dot, i) => {
            const isActive = i === currentIndex;
            dot.classList.toggle("active", isActive);
            dot.setAttribute("aria-selected", String(isActive));
        });

        resetProgressBar();
    }

    function resetProgressBar() {
        if (!progressBar) return;
        progressBar.style.transition = "none";
        progressBar.style.width = "0%";

        // Força reflow no DOM para reiniciar CSS transition
        void progressBar.offsetWidth;

        progressBar.style.transition = `width ${intervalTime}ms linear`;
        progressBar.style.width = "100%";
    }

    function nextSlide() {
        showSlide(currentIndex + 1);
    }

    function prevSlide() {
        showSlide(currentIndex - 1);
    }

    function startAutoplay() {
        stopAutoplay();
        if (slides.length <= 1) return;
        resetProgressBar();
        slideTimer = setInterval(nextSlide, intervalTime);
    }

    function stopAutoplay() {
        if (slideTimer) {
            clearInterval(slideTimer);
            slideTimer = null;
        }
        if (progressBar) {
            progressBar.style.transition = "none";
        }
    }

    nextBtn?.addEventListener("click", () => {
        nextSlide();
        startAutoplay();
    });

    prevBtn?.addEventListener("click", () => {
        prevSlide();
        startAutoplay();
    });

    dots.forEach((dot, idx) => {
        dot.addEventListener("click", (e) => {
            const currentDot = e.currentTarget;
            const rawAttr = currentDot.getAttribute("data-slide");
            const slideIdx = rawAttr !== null ? parseInt(rawAttr, 10) : idx;
            showSlide(Number.isNaN(slideIdx) ? idx : slideIdx);
            startAutoplay();
        });
    });

    carouselContainer.addEventListener("mouseenter", stopAutoplay);
    carouselContainer.addEventListener("mouseleave", startAutoplay);

    let touchStartX = 0;
    let touchEndX = 0;

    carouselContainer.addEventListener("touchstart", (e) => {
        if (e.changedTouches && e.changedTouches.length) {
            touchStartX = e.changedTouches[0].screenX;
        }
    }, { passive: true });

    carouselContainer.addEventListener("touchend", (e) => {
        if (e.changedTouches && e.changedTouches.length) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }
    }, { passive: true });

    function handleSwipe() {
        const threshold = 40; // distância mínima do swipe em px
        if (touchEndX < touchStartX - threshold) {
            nextSlide();
            startAutoplay();
        } else if (touchEndX > touchStartX + threshold) {
            prevSlide();
            startAutoplay();
        }
    }

    showSlide(0);
    startAutoplay();
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initCarousel);
} else {
    initCarousel();
}