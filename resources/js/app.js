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

function initHeaderAndKeywords() {
    const menuToggle = document.getElementById("menuToggle");
    const mainNav = document.getElementById("mainNav");
    const menuIcon = document.getElementById("menuIcon");

    const searchToggle = document.getElementById("searchToggle");
    const searchBar = document.getElementById("searchBar");
    const searchInput = document.getElementById("searchInput");
    const searchIcon = document.getElementById("searchIcon");

    const navBackdrop = document.getElementById("navBackdrop");

    function setMenuState(isOpen) {
        if (!mainNav || !menuToggle) return;
        mainNav.classList.toggle("open", isOpen);
        menuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        menuToggle.setAttribute("aria-label", isOpen ? "Fechar menu" : "Abrir menu");
        if (menuIcon) {
            menuIcon.className = isOpen ? "fa-solid fa-xmark" : "fa-solid fa-bars";
        }
    }

    function setSearchState(isOpen) {
        if (!searchBar || !searchToggle) return;
        searchBar.classList.toggle("open", isOpen);
        searchToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        searchToggle.setAttribute("aria-label", isOpen ? "Fechar pesquisa" : "Abrir pesquisa");
        if (searchIcon) {
            searchIcon.className = isOpen ? "fa-solid fa-xmark" : "fa-solid fa-magnifying-glass";
        }
        if (isOpen && searchInput) {
            setTimeout(() => searchInput.focus(), 120);
        }
    }

    function closeAll() {
        setMenuState(false);
        setSearchState(false);
        if (navBackdrop) navBackdrop.classList.remove("active");
        document.body.classList.remove("menu-open");
    }

    function syncBackdrop() {
        const anyOpen = (mainNav && mainNav.classList.contains("open")) ||
                        (searchBar && searchBar.classList.contains("open"));
        if (navBackdrop) navBackdrop.classList.toggle("active", anyOpen);
        document.body.classList.toggle("menu-open", anyOpen);
    }

    if (menuToggle) {
        menuToggle.addEventListener("click", function (e) {
            e.stopPropagation();
            const nextState = !(mainNav && mainNav.classList.contains("open"));
            if (nextState) setSearchState(false);
            setMenuState(nextState);
            syncBackdrop();
        });
    }

    if (searchToggle) {
        searchToggle.addEventListener("click", function (e) {
            e.stopPropagation();
            const nextState = !(searchBar && searchBar.classList.contains("open"));
            if (nextState) setMenuState(false);
            setSearchState(nextState);
            syncBackdrop();
        });
    }

    if (navBackdrop) {
        navBackdrop.addEventListener("click", closeAll);
    }

    if (mainNav) {
        mainNav.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", closeAll);
        });
    }

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            closeAll();
        }
    });

    const chips = document.querySelectorAll(".home-keyword-chip");
    chips.forEach(function (chip) {
        chip.addEventListener("click", function () {
            chips.forEach(function (item) {
                item.classList.remove("active");
            });
            this.classList.add("active");
        });
    });
}

function initHomePage() {
    initCarousel();
    initHeaderAndKeywords();
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initHomePage);
} else {
    initHomePage();
}