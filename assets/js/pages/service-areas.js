/* ================= INVISILINE SERVICE LOCATIONS ================= */

(function () {
    "use strict";

    function initInvisilineLocations() {

        const sections = document.querySelectorAll(".ivloc-section");

        sections.forEach((section, sectionIndex) => {

            // Prevent duplicate initialization
            if (section.dataset.ivlocInitialized === "true") return;

            section.dataset.ivlocInitialized = "true";

            /* ================= EXPAND SERVICE AREAS ================= */

            const cards = section.querySelectorAll(".ivloc-card");

            cards.forEach((card, cardIndex) => {

                const button = card.querySelector(".ivloc-expand");
                const areaList = card.querySelector(".ivloc-area-list");
                const extraAreas = card.querySelectorAll(".ivloc-extra");

                if (!button || !areaList) return;

                const buttonText = button.querySelector("span:first-child");

                const listId =
                    `ivloc-areas-${sectionIndex}-${cardIndex}`;

                areaList.id = listId;

                button.setAttribute("aria-controls", listId);

                button.addEventListener("click", function () {

                    const isExpanded =
                        button.getAttribute("aria-expanded") === "true";

                    const nextState = !isExpanded;

                    extraAreas.forEach((area, index) => {

                        area.hidden = !nextState;

                        if (nextState) {
                            area.style.animationDelay =
                                `${Math.min(index * 25, 250)}ms`;
                        } else {
                            area.style.animationDelay = "";
                        }

                    });

                    button.setAttribute(
                        "aria-expanded",
                        String(nextState)
                    );

                    if (buttonText) {

                        buttonText.textContent = nextState
                            ? "Show Less Areas"
                            : `Explore ${extraAreas.length} More Areas`;

                    }

                });

            });

            /* ================= SCROLL REVEAL ================= */

            const revealElements =
                section.querySelectorAll(".ivloc-reveal");

            const reduceMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)"
            ).matches;

            if ("IntersectionObserver" in window && !reduceMotion) {

                section.classList.add("ivloc-js");

                const observer = new IntersectionObserver(
                    (entries, currentObserver) => {

                        entries.forEach(entry => {

                            if (entry.isIntersecting) {

                                entry.target.classList.add(
                                    "ivloc-visible"
                                );

                                currentObserver.unobserve(entry.target);

                            }

                        });

                    },
                    {
                        threshold: 0.05,
                        rootMargin: "0px 0px -15px 0px"
                    }
                );

                revealElements.forEach(element => {
                    observer.observe(element);
                });

            } else {

                revealElements.forEach(element => {
                    element.classList.add("ivloc-visible");
                });

            }

            /* ================= FAQ ACCORDION ================= */

            const faqItems =
                section.querySelectorAll(".ivloc-faq-item");

            faqItems.forEach(item => {

                item.addEventListener("toggle", function () {

                    if (!item.open) return;

                    faqItems.forEach(otherItem => {

                        if (otherItem !== item && otherItem.open) {
                            otherItem.open = false;
                        }

                    });

                });

            });

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initInvisilineLocations
        );

    } else {

        initInvisilineLocations();

    }

})();
