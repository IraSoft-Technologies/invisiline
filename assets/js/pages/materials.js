/* ==========================================
   INVISILINE MATERIALS SCROLL ANIMATIONS
========================================== */

(function () {

    function initInvisilineMaterials() {

        const section = document.querySelector(
            "#ivmaterial-quality"
        );

        if (!section) return;

        const elements = section.querySelectorAll(
            ".ivmaterial-reveal"
        );

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        if (
            reducedMotion ||
            !("IntersectionObserver" in window)
        ) {
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            "ivmaterial-visible"
                        );

                        observer.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.08,
                rootMargin: "0px 0px -15px 0px"
            }
        );

        section.classList.add("ivmaterial-active");

        elements.forEach((element, index) => {

            element.style.setProperty(
                "--ivmaterial-delay",
                `${(index % 4) * 85}ms`
            );

            observer.observe(element);

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initInvisilineMaterials
        );

    } else {

        initInvisilineMaterials();

    }

})();
