/* =========================================
   INVISILINE CONTACT SCROLL ANIMATIONS
========================================= */

(function () {

    function initInvisilineContact() {

        const section = document.querySelector("#ivconnect-info");

        if (!section) return;

        const elements = section.querySelectorAll(
            ".ivconnect-reveal"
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
                            "ivconnect-visible"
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

        section.classList.add("ivconnect-js");

        elements.forEach((element, index) => {

            element.style.setProperty(
                "--ivconnect-delay",
                `${(index % 4) * 90}ms`
            );

            observer.observe(element);

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initInvisilineContact
        );

    } else {

        initInvisilineContact();

    }

})();
