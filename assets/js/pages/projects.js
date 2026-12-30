/* ==========================================
   INVISILINE PROJECT GALLERY CONTROLLER
========================================== */

(function () {

    "use strict";

    function initInvisilineProjects() {

        const section = document.getElementById(
            "invisiline-project-gallery"
        );

        if (!section || section.dataset.ivpInitialized === "true") {
            return;
        }

        section.dataset.ivpInitialized = "true";

        const gallery = section.querySelector(".ivp-gallery");

        const projects = Array.from(
            section.querySelectorAll(".ivp-project")
        );

        const filters = section.querySelectorAll(".ivp-filter");

        const filterGroup = section.querySelector(
            ".ivp-filter-group"
        );

        const count = section.querySelector(
            "#ivp-visible-count"
        );

        const revealElements = section.querySelectorAll(
            ".ivp-reveal"
        );

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        let observer = null;

        /* ==========================================
           SCROLL REVEAL ANIMATIONS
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
                                "ivp-visible"
                            );

                            observer.unobserve(entry.target);

                        }

                    });

                },

                {
                    threshold: 0.04,
                    rootMargin: "0px 0px -5px 0px"
                }

            );

            projects.forEach(function (project, index) {

                project.style.setProperty(
                    "--ivp-delay",
                    (index % 3) * 100 + "ms"
                );

            });

            section.classList.add("ivp-ready");

            revealElements.forEach(function (element) {

                observer.observe(element);

            });

        }

        /* ==========================================
           PROJECT CATEGORY FILTERS
        ========================================== */

        if (filterGroup && filters.length) {

            filterGroup.hidden = false;

            filters.forEach(function (filter) {

                filter.addEventListener("click", function () {

                    const category = filter.dataset.ivpFilter;

                    filters.forEach(function (button) {

                        button.classList.remove("ivp-selected");

                        button.setAttribute(
                            "aria-pressed",
                            "false"
                        );

                    });

                    filter.classList.add("ivp-selected");

                    filter.setAttribute(
                        "aria-pressed",
                        "true"
                    );

                    gallery.classList.toggle(
                        "ivp-filtered",
                        category !== "all"
                    );

                    let visibleCount = 0;

                    projects.forEach(function (project) {

                        const projectCategory =
                            project.dataset.ivpCategory;

                        const shouldShow =
                            category === "all" ||
                            projectCategory === category;

                        project.hidden = !shouldShow;

                        project.classList.remove("ivp-enter");

                        if (shouldShow) {

                            visibleCount++;

                            project.classList.add(
                                "ivp-visible"
                            );

                            project.style.setProperty(
                                "--ivp-delay",
                                "0ms"
                            );

                            if (observer) {

                                observer.unobserve(project);

                            }

                            if (!reducedMotion) {

                                void project.offsetWidth;

                                project.classList.add(
                                    "ivp-enter"
                                );

                            }

                        }

                    });

                    if (count) {

                        count.textContent =
                            String(visibleCount).padStart(2, "0") +
                            (
                                visibleCount === 1
                                ? " Project Category"
                                : " Project Categories"
                            );

                    }

                });

            });

        }

        /* ==========================================
           PROJECT IMAGE LIGHTBOX
        ========================================== */

        const lightbox = section.querySelector(
            "#ivp-project-lightbox"
        );

        if (
            !lightbox ||
            typeof lightbox.showModal !== "function"
        ) {
            return;
        }

        const lightboxImage = section.querySelector(
            "#ivp-lightbox-image"
        );

        const lightboxTitle = section.querySelector(
            "#ivp-lightbox-title"
        );

        const lightboxCounter = section.querySelector(
            "#ivp-lightbox-counter"
        );

        const closeButton = lightbox.querySelector(
            ".ivp-lightbox-close"
        );

        const previousButton = lightbox.querySelector(
            ".ivp-lightbox-prev"
        );

        const nextButton = lightbox.querySelector(
            ".ivp-lightbox-next"
        );

        let activeProjects = [];

        let activeIndex = 0;

        let previousOverflow = "";

        let lastTrigger = null;

        let touchStartX = 0;

        /* Render Selected Image */

        function renderLightbox() {

            const project = activeProjects[activeIndex];

            if (!project) return;

            const image = project.querySelector("img");

            const title = project.querySelector("h3");

            lightboxImage.src =
                image.currentSrc || image.src;

            lightboxImage.alt = image.alt;

            lightboxTitle.textContent = title.textContent.trim();

            lightboxCounter.textContent =
                (activeIndex + 1) +
                " / " +
                activeProjects.length;

            previousButton.disabled =
                activeProjects.length <= 1;

            nextButton.disabled =
                activeProjects.length <= 1;

        }

        /* Open Image Gallery */

        function openLightbox(project, trigger) {

            activeProjects = projects.filter(function (item) {

                return !item.hidden;

            });

            activeIndex = activeProjects.indexOf(project);

            if (activeIndex < 0) return;

            lastTrigger = trigger;

            renderLightbox();

            previousOverflow = document.body.style.overflow;

            lightbox.showModal();

            document.body.style.overflow = "hidden";

            closeButton.focus();

        }

        /* Close Image Gallery */

        function closeLightbox() {

            if (lightbox.open) {

                lightbox.close();

            }

        }

        lightbox.addEventListener("close", function () {

            document.body.style.overflow = previousOverflow;

            lightboxImage.removeAttribute("src");

            if (lastTrigger) {

                lastTrigger.focus();

            }

        });

        /* Previous / Next Images */

        function changeImage(direction) {

            if (activeProjects.length <= 1) return;

            activeIndex =
                (
                    activeIndex +
                    direction +
                    activeProjects.length
                ) % activeProjects.length;

            renderLightbox();

        }

        /* Enable Expand Buttons */

        projects.forEach(function (project) {

            const expandButton = project.querySelector(
                ".ivp-expand"
            );

            if (!expandButton) return;

            expandButton.hidden = false;

            expandButton.addEventListener(
                "click",
                function () {

                    openLightbox(project, expandButton);

                }
            );

        });

        closeButton.addEventListener(
            "click",
            closeLightbox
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

        /* Close On Outside Click */

        lightbox.addEventListener("click", function (event) {

            if (event.target === lightbox) {

                closeLightbox();

            }

        });

        /* Keyboard Navigation */

        lightbox.addEventListener("keydown", function (event) {

            if (event.key === "ArrowLeft") {

                event.preventDefault();

                changeImage(-1);

            }

            if (event.key === "ArrowRight") {

                event.preventDefault();

                changeImage(1);

            }

        });

        /* Mobile Swipe Navigation */

        lightboxImage.addEventListener(
            "touchstart",
            function (event) {

                touchStartX = event.changedTouches[0].screenX;

            },
            { passive: true }
        );

        lightboxImage.addEventListener(
            "touchend",
            function (event) {

                const touchEndX =
                    event.changedTouches[0].screenX;

                const difference =
                    touchStartX - touchEndX;

                if (difference > 60) {

                    changeImage(1);

                } else if (difference < -60) {

                    changeImage(-1);

                }

            },
            { passive: true }
        );

    }

    /* Initialize After DOM Loading */

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initInvisilineProjects
        );

    } else {

        initInvisilineProjects();

    }

})();
