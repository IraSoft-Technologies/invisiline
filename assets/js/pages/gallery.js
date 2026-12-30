/* ==========================================
   INVISILINE PREMIUM GALLERY CONTROLLER
========================================== */

(function () {

    "use strict";

    function initializeInvisilineGallery() {

        const gallery = document.getElementById(
            "invisiline-gallery"
        );

        if (!gallery || gallery.dataset.ivgReady === "true") {
            return;
        }

        gallery.dataset.ivgReady = "true";

        const cards = Array.from(
            gallery.querySelectorAll(".ivg-card")
        );

        const filters = Array.from(
            gallery.querySelectorAll(".ivg-filter")
        );

        const filterPanel = gallery.querySelector(
            ".ivg-filters"
        );

        const photoCount = gallery.querySelector(
            "#ivg-photo-count"
        );

        const revealItems = gallery.querySelectorAll(
            ".ivg-reveal"
        );

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        let observer = null;

        /* ==========================================
           SCROLL REVEAL ANIMATION
        ========================================== */

        if (
            "IntersectionObserver" in window &&
            !reducedMotion
        ) {

            observer = new IntersectionObserver(

                function (entries) {

                    entries.forEach(function (entry) {

                        if (entry.isIntersecting) {

                            entry.target.classList.add(
                                "ivg-visible"
                            );

                            observer.unobserve(entry.target);

                        }

                    });

                },

                {
                    threshold: 0.05,
                    rootMargin: "0px 0px -5px 0px"
                }

            );

            cards.forEach(function (card, index) {

                card.style.setProperty(
                    "--ivg-delay",
                    (index % 4) * 90 + "ms"
                );

            });

            gallery.classList.add("ivg-initialized");

            revealItems.forEach(function (item) {

                observer.observe(item);

            });

        }

        /* ==========================================
           ANIMATED GALLERY IMAGE COUNT
        ========================================== */

        let countFrame = null;

        function updatePhotoCount(target) {

            if (!photoCount) return;

            if (countFrame !== null) {

                cancelAnimationFrame(countFrame);

            }

            if (reducedMotion) {

                photoCount.textContent =
                    String(target).padStart(2, "0");

                return;

            }

            const startValue =
                parseInt(photoCount.textContent, 10) || 0;

            const duration = 350;

            const startTime = performance.now();

            function animateCount(currentTime) {

                const progress = Math.min(
                    (currentTime - startTime) / duration,
                    1
                );

                const easedProgress =
                    1 - Math.pow(1 - progress, 3);

                const value = Math.round(
                    startValue +
                    (target - startValue) * easedProgress
                );

                photoCount.textContent =
                    String(value).padStart(2, "0");

                if (progress < 1) {

                    countFrame =
                        requestAnimationFrame(animateCount);

                } else {

                    countFrame = null;

                }

            }

            countFrame =
                requestAnimationFrame(animateCount);

        }

        /* ==========================================
           GALLERY CATEGORY FILTERS
        ========================================== */

        function filterGallery(category) {

            let visibleCount = 0;

            cards.forEach(function (card) {

                const cardCategory =
                    card.dataset.ivgCategory;

                const shouldShow =
                    category === "all" ||
                    cardCategory === category;

                card.hidden = !shouldShow;

                card.classList.remove("ivg-filter-enter");

                if (shouldShow) {

                    visibleCount++;

                    card.classList.add("ivg-visible");

                    card.style.setProperty(
                        "--ivg-delay",
                        "0ms"
                    );

                    if (observer) {

                        observer.unobserve(card);

                    }

                    if (!reducedMotion) {

                        void card.offsetWidth;

                        card.classList.add(
                            "ivg-filter-enter"
                        );

                    }

                }

            });

            updatePhotoCount(visibleCount);

        }

        if (filterPanel && filters.length) {

            filterPanel.hidden = false;

            filters.forEach(function (filter) {

                filter.addEventListener("click", function () {

                    const category =
                        filter.dataset.ivgFilter;

                    filters.forEach(function (button) {

                        button.classList.remove("ivg-active");

                        button.setAttribute(
                            "aria-pressed",
                            "false"
                        );

                    });

                    filter.classList.add("ivg-active");

                    filter.setAttribute(
                        "aria-pressed",
                        "true"
                    );

                    filterGallery(category);

                });

            });

        }

        /* ==========================================
           GALLERY LIGHTBOX ELEMENTS
        ========================================== */

        const viewer = gallery.querySelector(
            "#ivg-photo-viewer"
        );

        if (
            !viewer ||
            typeof viewer.showModal !== "function"
        ) {
            return;
        }

        const viewerImage = viewer.querySelector(
            "#ivg-viewer-image"
        );

        const viewerTitle = viewer.querySelector(
            "#ivg-viewer-title"
        );

        const viewerCount = viewer.querySelector(
            "#ivg-viewer-count"
        );

        const thumbnailContainer = viewer.querySelector(
            "#ivg-viewer-thumbnails"
        );

        const closeButton = viewer.querySelector(
            ".ivg-close-viewer"
        );

        const previousButton = viewer.querySelector(
            ".ivg-prev-photo"
        );

        const nextButton = viewer.querySelector(
            ".ivg-next-photo"
        );

        let activeCards = [];

        let activeIndex = 0;

        let previousOverflow = "";

        let previousTrigger = null;

        let touchStartX = 0;

        let touchStartY = 0;

        /* ==========================================
           CREATE IMAGE THUMBNAILS
        ========================================== */

        function createThumbnails() {

            thumbnailContainer.replaceChildren();

            activeCards.forEach(function (card, index) {

                const originalImage =
                    card.querySelector(".ivg-image > img");

                const title =
                    card.querySelector(".ivg-image-caption h3");

                const thumbnail =
                    document.createElement("button");

                thumbnail.type = "button";

                thumbnail.className = "ivg-thumbnail";

                thumbnail.setAttribute(
                    "aria-label",
                    "View " + title.textContent.trim()
                );

                thumbnail.setAttribute(
                    "aria-pressed",
                    "false"
                );

                const image =
                    document.createElement("img");

                image.src =
                    originalImage.currentSrc ||
                    originalImage.src;

                image.alt = "";

                image.loading = "lazy";

                thumbnail.appendChild(image);

                thumbnail.addEventListener(
                    "click",
                    function () {

                        activeIndex = index;

                        renderViewer();

                    }
                );

                thumbnailContainer.appendChild(
                    thumbnail
                );

            });

        }

        /* ==========================================
           RENDER SELECTED GALLERY IMAGE
        ========================================== */

        function renderViewer() {

            const currentCard =
                activeCards[activeIndex];

            if (!currentCard) return;

            const image =
                currentCard.querySelector(".ivg-image > img");

            const title =
                currentCard.querySelector(
                    ".ivg-image-caption h3"
                );

            viewerImage.src =
                image.currentSrc || image.src;

            viewerImage.alt = image.alt;

            viewerTitle.textContent =
                title.textContent.trim();

            viewerCount.textContent =
                String(activeIndex + 1).padStart(2, "0") +
                " / " +
                String(activeCards.length).padStart(2, "0");

            viewerImage.classList.remove(
                "ivg-image-enter"
            );

            if (!reducedMotion) {

                void viewerImage.offsetWidth;

                viewerImage.classList.add(
                    "ivg-image-enter"
                );

            }

            /* Highlight Active Thumbnail */

            const thumbnails =
                thumbnailContainer.querySelectorAll(
                    ".ivg-thumbnail"
                );

            thumbnails.forEach(function (thumbnail, index) {

                const isActive =
                    index === activeIndex;

                thumbnail.classList.toggle(
                    "ivg-current",
                    isActive
                );

                thumbnail.setAttribute(
                    "aria-pressed",
                    String(isActive)
                );

                if (isActive) {

                    const scrollPosition =
                        thumbnail.offsetLeft -
                        thumbnailContainer.offsetLeft -
                        (
                            thumbnailContainer.clientWidth -
                            thumbnail.clientWidth
                        ) / 2;

                    thumbnailContainer.scrollTo({

                        left: Math.max(0, scrollPosition),

                        behavior:
                            reducedMotion ? "auto" : "smooth"

                    });

                }

            });

            previousButton.disabled =
                activeCards.length <= 1;

            nextButton.disabled =
                activeCards.length <= 1;

        }

        /* ==========================================
           OPEN GALLERY LIGHTBOX
        ========================================== */

        function openViewer(card, trigger) {

            activeCards = cards.filter(function (item) {

                return !item.hidden;

            });

            activeIndex =
                activeCards.indexOf(card);

            if (activeIndex < 0) return;

            previousTrigger = trigger;

            previousOverflow =
                document.body.style.overflow;

            createThumbnails();

            viewer.showModal();

            document.body.style.overflow = "hidden";

            renderViewer();

            closeButton.focus();

        }

        /* ==========================================
           CLOSE GALLERY LIGHTBOX
        ========================================== */

        function closeViewer() {

            if (viewer.open) {

                viewer.close();

            }

        }

        viewer.addEventListener("close", function () {

            document.body.style.overflow =
                previousOverflow;

            viewerImage.removeAttribute("src");

            thumbnailContainer.replaceChildren();

            if (previousTrigger) {

                previousTrigger.focus();

            }

        });

        /* ==========================================
           PREVIOUS / NEXT IMAGE NAVIGATION
        ========================================== */

        function changeImage(direction) {

            if (activeCards.length <= 1) return;

            activeIndex =
                (
                    activeIndex +
                    direction +
                    activeCards.length
                ) % activeCards.length;

            renderViewer();

        }

        /* ==========================================
           ENABLE GALLERY ZOOM BUTTONS
        ========================================== */

        cards.forEach(function (card) {

            const zoomButton =
                card.querySelector(".ivg-zoom");

            if (!zoomButton) return;

            zoomButton.hidden = false;

            zoomButton.addEventListener(
                "click",
                function () {

                    openViewer(card, zoomButton);

                }
            );

        });

        /* ==========================================
           LIGHTBOX CONTROL EVENTS
        ========================================== */

        closeButton.addEventListener(
            "click",
            closeViewer
        );

        previousButton.addEventListener(
            "click",
            function () {

                changeImage(-1);

            }
        );

        nextButton.addEventListener(
            "click",
            function () {

                changeImage(1);

            }
        );

        /* Close Viewer on Background Click */

        viewer.addEventListener("click", function (event) {

            if (event.target === viewer) {

                closeViewer();

            }

        });

        /* ==========================================
           KEYBOARD NAVIGATION
        ========================================== */

        viewer.addEventListener("keydown", function (event) {

            if (event.key === "ArrowLeft") {

                event.preventDefault();

                changeImage(-1);

            }

            if (event.key === "ArrowRight") {

                event.preventDefault();

                changeImage(1);

            }

            if (event.key === "Home") {

                event.preventDefault();

                activeIndex = 0;

                renderViewer();

            }

            if (event.key === "End") {

                event.preventDefault();

                activeIndex = activeCards.length - 1;

                renderViewer();

            }

        });

        /* ==========================================
           MOBILE SWIPE NAVIGATION
        ========================================== */

        viewerImage.addEventListener(

            "touchstart",

            function (event) {

                touchStartX =
                    event.changedTouches[0].screenX;

                touchStartY =
                    event.changedTouches[0].screenY;

            },

            { passive: true }

        );

        viewerImage.addEventListener(

            "touchend",

            function (event) {

                const touchEndX =
                    event.changedTouches[0].screenX;

                const touchEndY =
                    event.changedTouches[0].screenY;

                const horizontalDifference =
                    touchStartX - touchEndX;

                const verticalDifference =
                    touchStartY - touchEndY;

                if (
                    Math.abs(horizontalDifference) <
                    Math.abs(verticalDifference)
                ) {
                    return;
                }

                if (horizontalDifference > 60) {

                    changeImage(1);

                } else if (horizontalDifference < -60) {

                    changeImage(-1);

                }

            },

            { passive: true }

        );

    }

    /* ==========================================
       INITIALIZE GALLERY
    ========================================== */

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initializeInvisilineGallery
        );

    } else {

        initializeInvisilineGallery();

    }

})();
