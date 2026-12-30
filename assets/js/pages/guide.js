/* ==========================================
   INVISILINE SAFE INSTALLATION ANIMATIONS
=========================================== */

        (function () {

            "use strict";

            function initializeSafeInstallation() {

                const section = document.getElementById(
                    "invisiline-safe-installation"
                );

                if (!section || section.dataset.ivsecureReady === "true") {
                    return;
                }

                section.dataset.ivsecureReady = "true";

                const reducedMotion = window.matchMedia(
                    "(prefers-reduced-motion: reduce)"
                ).matches;

                const revealElements = section.querySelectorAll(
                    ".ivsecure-reveal"
                );

                /* ==========================================
                   SCROLL REVEAL
                =========================================== */

                if ("IntersectionObserver" in window && !reducedMotion) {

                    const observer = new IntersectionObserver(

                        function (entries) {

                            entries.forEach(function (entry) {

                                if (entry.isIntersecting) {

                                    entry.target.classList.add(
                                        "ivsecure-visible"
                                    );

                                    observer.unobserve(entry.target);

                                }

                            });

                        },

                        {
                            threshold: 0.05,
                            rootMargin: "0px 0px -10px 0px"
                        }

                    );

                    /* Staggered Card Animation */

                    const animationGroups = section.querySelectorAll(
                        ".ivsecure-protection-grid, " +
                        ".ivsecure-precaution-grid"
                    );

                    animationGroups.forEach(function (group) {

                        Array.from(group.children).forEach(
                            function (card, index) {

                                card.style.setProperty(
                                    "--ivsecure-delay",
                                    (index % 3) * 90 + "ms"
                                );

                            }
                        );

                    });

                    section.classList.add("ivsecure-ready");

                    revealElements.forEach(function (element) {

                        observer.observe(element);

                    });

                }

                /* ==========================================
                   SMOOTH INSTALLATION JOURNEY SCROLL
                =========================================== */

                const scrollLinks = section.querySelectorAll(
                    'a[href^="#ivsecure-"]'
                );

                scrollLinks.forEach(function (link) {

                    link.addEventListener("click", function (event) {

                        const targetId = link.getAttribute("href").slice(1);

                        const target = document.getElementById(targetId);

                        if (!target) return;

                        event.preventDefault();

                        target.scrollIntoView({

                            behavior: reducedMotion ? "auto" : "smooth",

                            block: "start"

                        });

                    });

                });

                /* ==========================================
                   KEYBOARD ACCESSIBILITY
                =========================================== */

                section.querySelectorAll("a").forEach(function (link) {

                    link.addEventListener("focus", function () {

                        const parent = link.closest(".ivsecure-reveal");

                        if (parent) {

                            parent.classList.add("ivsecure-visible");

                        }

                    });

                });

            }

            if (document.readyState === "loading") {

                document.addEventListener(
                    "DOMContentLoaded",
                    initializeSafeInstallation
                );

            } else {

                initializeSafeInstallation();

            }

        })();
