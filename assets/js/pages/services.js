/* ==========================================
   INVISILINE SERVICES INTERACTIONS
========================================== */

(function () {

    "use strict";

    function initInvisilineServices() {

        const sections = document.querySelectorAll(".ivs-showcase");

        if (!sections.length) return;

        sections.forEach(function (section) {

            if (section.dataset.ivsInitialized === "true") {
                return;
            }

            section.dataset.ivsInitialized = "true";

            const filterContainer = section.querySelector(".ivs-filters");

            const filters = section.querySelectorAll(".ivs-filter");

            const products = section.querySelectorAll(".ivs-product");

            const revealElements = section.querySelectorAll(".ivs-reveal");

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
                                    "ivs-visible"
                                );

                                observer.unobserve(entry.target);

                            }

                        });

                    },

                    {
                        threshold: 0.06,
                        rootMargin: "0px 0px -10px 0px"
                    }

                );

                products.forEach(function (product, index) {

                    product.style.setProperty(
                        "--ivs-delay",
                        (index % 4) * 85 + "ms"
                    );

                });

                section.classList.add("ivs-ready");

                revealElements.forEach(function (element) {

                    observer.observe(element);

                });

            }

            /* ==========================================
               SERVICE CATEGORY FILTERS
            ========================================== */

            if (filterContainer && filters.length) {

                filterContainer.hidden = false;

                filters.forEach(function (filter) {

                    filter.addEventListener("click", function () {

                        const selectedCategory =
                            filter.dataset.ivsFilter;

                        /* Active Filter State */

                        filters.forEach(function (button) {

                            button.classList.remove("ivs-active");

                            button.setAttribute(
                                "aria-pressed",
                                "false"
                            );

                        });

                        filter.classList.add("ivs-active");

                        filter.setAttribute(
                            "aria-pressed",
                            "true"
                        );

                        /* Filter Service Cards */

                        products.forEach(function (product) {

                            const productCategory =
                                product.dataset.ivsCategory;

                            const shouldShow =
                                selectedCategory === "all" ||
                                selectedCategory === productCategory;

                            product.hidden = !shouldShow;

                            product.classList.remove(
                                "ivs-filter-enter"
                            );

                            if (shouldShow) {

                                product.classList.add(
                                    "ivs-visible"
                                );

                                if (observer) {
                                    observer.unobserve(product);
                                }

                                product.style.setProperty(
                                    "--ivs-delay",
                                    "0ms"
                                );

                                if (!reducedMotion) {

                                    void product.offsetWidth;

                                    product.classList.add(
                                        "ivs-filter-enter"
                                    );

                                }

                            }

                        });

                    });

                });

            }

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initInvisilineServices
        );

    } else {

        initInvisilineServices();

    }

})();
