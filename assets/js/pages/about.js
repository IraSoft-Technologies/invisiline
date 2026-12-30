/* =========================================
   INVISILINE ABOUT SECTION ANIMATIONS
========================================= */

(function () {

    "use strict";

    function initInvisilineAbout() {

        const sections = document.querySelectorAll(".inva-about");

        if (!sections.length) return;

        if (!("IntersectionObserver" in window)) return;

        if (
            window.matchMedia("(prefers-reduced-motion: reduce)").matches
        ) {
            return;
        }

        const observer = new IntersectionObserver(

            function (entries) {

                entries.forEach(function (entry) {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("inva-visible");

                        observer.unobserve(entry.target);

                    }

                });

            },

            {
                threshold: 0.08,
                rootMargin: "0px 0px -15px 0px"
            }

        );

        sections.forEach(function (section) {

            if (
                section.classList.contains("inva-animation-ready")
            ) {
                return;
            }

            const elements = section.querySelectorAll(".inva-reveal");

            const animatedGrids = section.querySelectorAll(
                ".inva-values, .inva-advantages, .inva-process"
            );

            /* Staggered Card Animations */

            animatedGrids.forEach(function (grid) {

                const cards = grid.querySelectorAll(".inva-reveal");

                cards.forEach(function (card, index) {

                    const delay = (index % 4) * 90;

                    card.style.setProperty(
                        "--inva-delay",
                        delay + "ms"
                    );

                });

            });

            /* Enable Animations */

            section.classList.add("inva-animation-ready");

            elements.forEach(function (element) {

                observer.observe(element);

            });

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initInvisilineAbout
        );

    } else {

        initInvisilineAbout();

    }

})();
