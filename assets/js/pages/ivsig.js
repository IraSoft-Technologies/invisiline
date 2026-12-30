/* =================================================
   INVISILINE — SIGNATURE INTERACTION ENGINE
================================================= */

(function () {

    "use strict";

    function initializeSignature() {

        const sections = document.querySelectorAll(".ivsig-section");

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        sections.forEach(function (section) {

            if (section.dataset.ivsigInitialized === "true") {
                return;
            }

            section.dataset.ivsigInitialized = "true";

            /* =========================================
               SCROLL REVEAL ANIMATIONS
            ========================================= */

            const revealElements = section.querySelectorAll(
                ".ivsig-reveal"
            );

            if (
                "IntersectionObserver" in window &&
                !reducedMotion
            ) {

                const observer = new IntersectionObserver(

                    function (entries, currentObserver) {

                        entries.forEach(function (entry) {

                            if (entry.isIntersecting) {

                                entry.target.classList.add(
                                    "ivsig-visible"
                                );

                                currentObserver.unobserve(
                                    entry.target
                                );

                            }

                        });

                    },

                    {
                        threshold: 0.06,
                        rootMargin: "0px 0px -10px 0px"
                    }

                );

                section.classList.add("ivsig-motion");

                revealElements.forEach(function (element) {

                    const siblings = Array.from(
                        element.parentElement.children
                    ).filter(function (child) {

                        return child.classList.contains(
                            "ivsig-reveal"
                        );

                    });

                    const index = siblings.indexOf(element);

                    const delay = Math.min(index * 85, 255);

                    element.style.setProperty(
                        "--ivsig-delay",
                        delay + "ms"
                    );

                    observer.observe(element);

                });

            }

            /* =========================================
               PROFESSIONAL FAQ KNOWLEDGE CENTRE
            ========================================= */

            const faqMain = section.querySelector(".ivsig-faq-main");

            if (faqMain) {

                const searchInput = faqMain.querySelector(
                    ".ivsig-search-input"
                );

                const filters = Array.from(
                    faqMain.querySelectorAll(".ivsig-filter")
                );

                const faqItems = Array.from(
                    faqMain.querySelectorAll(".ivsig-faq-item")
                );

                const resultText = faqMain.querySelector(
                    ".ivsig-faq-result"
                );

                const emptyState = faqMain.querySelector(
                    ".ivsig-faq-empty"
                );

                const resetButton = faqMain.querySelector(
                    ".ivsig-faq-reset"
                );

                let activeCategory = "all";

                /* =====================================
                   NORMALIZE SEARCH TEXT
                ===================================== */

                function normalizeText(value) {

                    return String(value || "")
                        .toLowerCase()
                        .replace(/\s+/g, " ")
                        .trim();

                }

                /* =====================================
                   FILTER QUESTIONS
                ===================================== */

                function updateQuestions() {

                    const query = normalizeText(
                        searchInput ? searchInput.value : ""
                    );

                    const searchTerms = query
                        .split(" ")
                        .filter(Boolean);

                    let visibleCount = 0;

                    faqItems.forEach(function (item) {

                        const itemCategory = item.dataset.category;

                        const searchableText = normalizeText(
                            item.textContent
                        );

                        const categoryMatch =
                            activeCategory === "all" ||
                            itemCategory === activeCategory;

                        const searchMatch = searchTerms.every(
                            function (term) {

                                return searchableText.includes(term);

                            }
                        );

                        const isVisible =
                            categoryMatch && searchMatch;

                        item.hidden = !isVisible;

                        if (isVisible) {

                            visibleCount++;

                        } else {

                            item.open = false;

                        }

                    });

                    if (resultText) {

                        resultText.textContent =
                            "Showing " +
                            visibleCount +
                            (visibleCount === 1
                                ? " question"
                                : " questions");

                    }

                    if (emptyState) {

                        emptyState.hidden = visibleCount !== 0;

                    }

                }

                /* =====================================
                   CATEGORY FILTER BUTTONS
                ===================================== */

                function selectCategory(category) {

                    activeCategory = category;

                    filters.forEach(function (button) {

                        const isActive =
                            button.dataset.category === category;

                        button.classList.toggle(
                            "ivsig-filter-active",
                            isActive
                        );

                        button.setAttribute(
                            "aria-pressed",
                            String(isActive)
                        );

                    });

                    updateQuestions();

                }

                filters.forEach(function (button) {

                    button.addEventListener("click", function () {

                        selectCategory(
                            button.dataset.category || "all"
                        );

                    });

                });

                /* =====================================
                   LIVE FAQ SEARCH
                ===================================== */

                if (searchInput) {

                    searchInput.addEventListener(
                        "input",
                        updateQuestions
                    );

                }

                /* =====================================
                   SINGLE OPEN ACCORDION
                ===================================== */

                faqItems.forEach(function (item) {

                    item.addEventListener("toggle", function () {

                        if (!item.open || item.hidden) {
                            return;
                        }

                        faqItems.forEach(function (otherItem) {

                            if (
                                otherItem !== item &&
                                otherItem.open
                            ) {

                                otherItem.open = false;

                            }

                        });

                    });

                });

                /* =====================================
                   RESET SEARCH & FILTERS
                ===================================== */

                if (resetButton) {

                    resetButton.addEventListener("click", function () {

                        if (searchInput) {
                            searchInput.value = "";
                        }

                        selectCategory("all");

                        if (searchInput) {
                            searchInput.focus();
                        }

                    });

                }

                updateQuestions();

            }

            /* =========================================
               SMOOTH INTERNAL NAVIGATION
            ========================================= */

            const internalLinks = section.querySelectorAll(
                'a[href^="#"]'
            );

            internalLinks.forEach(function (link) {

                link.addEventListener("click", function (event) {

                    const targetId = link.getAttribute("href");

                    if (!targetId || targetId === "#") {
                        return;
                    }

                    const target = document.getElementById(
                        targetId.substring(1)
                    );

                    if (!target) {
                        return;
                    }

                    event.preventDefault();

                    target.scrollIntoView({

                        behavior: reducedMotion ? "auto" : "smooth",

                        block: "start"

                    });

                    if (!target.hasAttribute("tabindex")) {

                        target.setAttribute("tabindex", "-1");

                    }

                    target.focus({
                        preventScroll: true
                    });

                });

            });

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initializeSignature
        );

    } else {

        initializeSignature();

    }

})();
