/* ==============================================
   INVISILINE PREMIUM NAVIGATION SYSTEM
============================================== */

(function () {

    "use strict";

    function initInvisilineNavbar() {

        const header = document.getElementById("iv-header");

        const nav = document.getElementById("iv-navigation");

        const hamburger = document.getElementById("iv-hamburger");

        const closeButton = document.getElementById("iv-mobile-close");

        const overlay = document.getElementById("iv-overlay");

        if (!header || !nav || !hamburger || !overlay) {
            return;
        }

        /* PREVENT DUPLICATE INITIALIZATION */

        if (header.dataset.ivInitialized === "true") {
            return;
        }

        header.dataset.ivInitialized = "true";

        /* ==========================================
           VARIABLES
        ========================================== */

        const dropdowns = Array.from(
            nav.querySelectorAll(".iv-dropdown")
        );

        const navLinks = Array.from(
            nav.querySelectorAll("a[href]")
        );

        const mobileScreen = window.matchMedia(
            "(max-width: 1250px)"
        );

        const hoverScreen = window.matchMedia(
            "(hover: hover) and (pointer: fine)"
        );

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        );

        let mobileMenuOpen = false;

        let scrollPosition = 0;

        let originalBodyTop = "";

        let pageLocked = false;

        /* SAVE ORIGINAL NAVBAR POSITION */

        const navPlaceholder = document.createComment(
            "Invisiline original navbar position"
        );

        nav.parentNode.insertBefore(navPlaceholder, nav);

        /* ==========================================
           DROPDOWN FUNCTIONS
        ========================================== */

        function closeDropdown(dropdown) {

            dropdown.classList.remove("is-open");

            const toggle = dropdown.querySelector(".iv-toggle");

            if (toggle) {

                toggle.setAttribute(
                    "aria-expanded",
                    "false"
                );

            }

        }

        function closeAllDropdowns(except = null) {

            dropdowns.forEach(function (dropdown) {

                if (dropdown !== except) {

                    closeDropdown(dropdown);

                }

            });

        }

        function openDropdown(dropdown) {

            closeAllDropdowns(dropdown);

            dropdown.classList.add("is-open");

            const toggle = dropdown.querySelector(".iv-toggle");

            if (toggle) {

                toggle.setAttribute(
                    "aria-expanded",
                    "true"
                );

            }

        }

        /* ==========================================
           BACKGROUND SCROLL LOCK
        ========================================== */

        function lockPageScroll() {

            if (pageLocked) {
                return;
            }

            pageLocked = true;

            scrollPosition = window.scrollY;

            originalBodyTop = document.body.style.top;

            document.body.style.top = `-${scrollPosition}px`;

            document.documentElement.classList.add(
                "iv-menu-lock"
            );

            document.body.classList.add(
                "iv-menu-lock"
            );

        }

        function unlockPageScroll() {

            if (!pageLocked) {
                return;
            }

            pageLocked = false;

            document.documentElement.classList.remove(
                "iv-menu-lock"
            );

            document.body.classList.remove(
                "iv-menu-lock"
            );

            document.body.style.top = originalBodyTop;

            window.scrollTo({

                top: scrollPosition,

                left: 0,

                behavior: "instant"

            });

        }

        /* ==========================================
           OPEN MOBILE MENU
        ========================================== */

        function openMobileMenu() {

            if (!mobileScreen.matches || mobileMenuOpen) {
                return;
            }

            mobileMenuOpen = true;

            /* MOVE NAVIGATION DIRECTLY INTO BODY */

            if (nav.parentNode !== document.body) {

                document.body.appendChild(nav);

            }

            nav.inert = false;

            nav.setAttribute("aria-hidden", "false");

            nav.classList.add("is-active");

            hamburger.classList.add("is-active");

            overlay.classList.add("is-active");

            hamburger.setAttribute(
                "aria-expanded",
                "true"
            );

            hamburger.setAttribute(
                "aria-label",
                "Close navigation"
            );

            nav.scrollTop = 0;

            lockPageScroll();

            requestAnimationFrame(function () {

                if (mobileMenuOpen && closeButton) {

                    closeButton.focus({
                        preventScroll: true
                    });

                }

            });

        }

        /* ==========================================
           CLOSE MOBILE MENU
        ========================================== */

        function closeMobileMenu(restoreFocus = true) {

            const wasOpen = mobileMenuOpen;

            mobileMenuOpen = false;

            nav.classList.remove("is-active");

            hamburger.classList.remove("is-active");

            overlay.classList.remove("is-active");

            hamburger.setAttribute(
                "aria-expanded",
                "false"
            );

            hamburger.setAttribute(
                "aria-label",
                "Open navigation"
            );

            if (
                wasOpen &&
                restoreFocus &&
                mobileScreen.matches
            ) {

                hamburger.focus({
                    preventScroll: true
                });

            }

            if (mobileScreen.matches) {

                nav.inert = true;

                nav.setAttribute(
                    "aria-hidden",
                    "true"
                );

            } else {

                nav.inert = false;

                nav.removeAttribute("aria-hidden");

            }

            closeAllDropdowns();

            unlockPageScroll();

        }

        /* ==========================================
           HAMBURGER CLICK
        ========================================== */

        hamburger.addEventListener("click", function (event) {

            event.preventDefault();

            event.stopPropagation();

            if (mobileMenuOpen) {

                closeMobileMenu();

            } else {

                openMobileMenu();

            }

        });

        /* ==========================================
           MOBILE CLOSE BUTTON
        ========================================== */

        if (closeButton) {

            closeButton.addEventListener("click", function () {

                closeMobileMenu();

            });

        }

        /* ==========================================
           OVERLAY CLICK
        ========================================== */

        overlay.addEventListener("click", function () {

            closeMobileMenu();

        });

        /* ==========================================
           MOBILE DROPDOWN SCROLL POSITION
        ========================================== */

        function scrollToDropdown(dropdown) {

            if (!mobileScreen.matches || !mobileMenuOpen) {
                return;
            }

            requestAnimationFrame(function () {

                const mobileHeader = nav.querySelector(
                    ".iv-mobile-header"
                );

                const headerHeight = mobileHeader
                    ? mobileHeader.offsetHeight
                    : 0;

                const dropdownRect =
                    dropdown.getBoundingClientRect();

                const navRect =
                    nav.getBoundingClientRect();

                const targetPosition =
                    nav.scrollTop +
                    dropdownRect.top -
                    navRect.top -
                    headerHeight -
                    12;

                nav.scrollTo({

                    top: Math.max(0, targetPosition),

                    behavior: reducedMotion.matches
                        ? "auto"
                        : "smooth"

                });

            });

        }

        /* ==========================================
           DROPDOWN EVENT LISTENERS
        ========================================== */

        dropdowns.forEach(function (dropdown) {

            const toggle = dropdown.querySelector(
                ".iv-toggle"
            );

            const menu = dropdown.querySelector(
                ".iv-menu"
            );

            let hoverTimer = null;

            if (!toggle || !menu) {
                return;
            }

            /* DROPDOWN BUTTON CLICK */

            toggle.addEventListener("click", function (event) {

                event.preventDefault();

                event.stopPropagation();

                clearTimeout(hoverTimer);

                const isOpen = dropdown.classList.contains(
                    "is-open"
                );

                if (isOpen) {

                    closeDropdown(dropdown);

                } else {

                    openDropdown(dropdown);

                    if (mobileScreen.matches) {

                        scrollToDropdown(dropdown);

                    }

                }

            });

            /* DESKTOP HOVER OPEN */

            dropdown.addEventListener("mouseenter", function () {

                if (
                    mobileScreen.matches ||
                    !hoverScreen.matches
                ) {
                    return;
                }

                clearTimeout(hoverTimer);

                openDropdown(dropdown);

            });

            /* DESKTOP HOVER CLOSE */

            dropdown.addEventListener("mouseleave", function () {

                if (
                    mobileScreen.matches ||
                    !hoverScreen.matches
                ) {
                    return;
                }

                hoverTimer = setTimeout(function () {

                    if (
                        !dropdown.contains(
                            document.activeElement
                        )
                    ) {

                        closeDropdown(dropdown);

                    }

                }, 180);

            });

            /* DESKTOP KEYBOARD FOCUS */

            dropdown.addEventListener("focusout", function (event) {

                if (
                    !mobileScreen.matches &&
                    !dropdown.contains(event.relatedTarget) &&
                    !dropdown.matches(":hover")
                ) {

                    closeDropdown(dropdown);

                }

            });

        });

        /* ==========================================
           CLOSE MOBILE MENU AFTER LINK CLICK
        ========================================== */

        navLinks.forEach(function (link) {

            link.addEventListener("click", function () {

                if (
                    mobileScreen.matches &&
                    mobileMenuOpen
                ) {

                    closeMobileMenu(false);

                }

            });

        });

        /* ==========================================
           OUTSIDE CLICK
        ========================================== */

        document.addEventListener("click", function (event) {

            const clickedInsideHeader = header.contains(
                event.target
            );

            const clickedInsideNav = nav.contains(
                event.target
            );

            if (
                !clickedInsideHeader &&
                !clickedInsideNav
            ) {

                closeAllDropdowns();

                if (mobileMenuOpen) {

                    closeMobileMenu();

                }

            }

        });

        /* ==========================================
           KEYBOARD ACCESSIBILITY
        ========================================== */

        document.addEventListener("keydown", function (event) {

            /* ESCAPE KEY */

            if (event.key === "Escape") {

                const openedDropdown = nav.querySelector(
                    ".iv-dropdown.is-open"
                );

                if (openedDropdown) {

                    closeDropdown(openedDropdown);

                    const toggle = openedDropdown.querySelector(
                        ".iv-toggle"
                    );

                    if (toggle) {

                        toggle.focus({
                            preventScroll: true
                        });

                    }

                    return;

                }

                if (mobileMenuOpen) {

                    closeMobileMenu();

                    return;

                }

            }

            /* MOBILE KEYBOARD FOCUS TRAP */

            if (
                event.key === "Tab" &&
                mobileMenuOpen
            ) {

                const focusableElements = Array.from(

                    nav.querySelectorAll(
                        'a[href], button:not([disabled]), [tabindex="0"]'
                    )

                ).filter(function (element) {

                    return element.getClientRects().length > 0 &&
                        getComputedStyle(element).visibility !== "hidden";

                });

                if (!focusableElements.length) {
                    return;
                }

                const firstElement = focusableElements[0];

                const lastElement = focusableElements[
                    focusableElements.length - 1
                ];

                if (!nav.contains(document.activeElement)) {

                    event.preventDefault();

                    firstElement.focus();

                    return;

                }

                if (
                    event.shiftKey &&
                    document.activeElement === firstElement
                ) {

                    event.preventDefault();

                    lastElement.focus();

                } else if (
                    !event.shiftKey &&
                    document.activeElement === lastElement
                ) {

                    event.preventDefault();

                    firstElement.focus();

                }

            }

        });

        /* ==========================================
           AUTOMATIC ACTIVE PAGE HIGHLIGHT
        ========================================== */

        function normalizePath(path) {

            return path

                .replace(/\/index\.html$/i, "/")

                .replace(/\.html$/i, "")

                .replace(/\/+$/, "") || "/";

        }

        const currentPath = normalizePath(
            window.location.pathname
        );

        navLinks.forEach(function (link) {

            const href = link.getAttribute("href");

            if (
                !href ||
                /^(tel:|mailto:|javascript:)/i.test(href)
            ) {

                return;

            }

            const url = new URL(
                href,
                window.location.href
            );

            if (url.origin !== window.location.origin) {

                return;

            }

            const linkPath = normalizePath(
                url.pathname
            );

            if (currentPath === linkPath) {

                link.classList.add("is-active");

                if (!url.hash) {

                    link.setAttribute(
                        "aria-current",
                        "page"
                    );

                }

                const parentDropdown = link.closest(
                    ".iv-dropdown"
                );

                if (parentDropdown) {

                    const parentLink = parentDropdown.querySelector(
                        ".iv-nav-head .iv-nav-link"
                    );

                    if (parentLink) {

                        parentLink.classList.add(
                            "is-active"
                        );

                    }

                }

            }

        });

        /* ==========================================
           RESPONSIVE NAVBAR POSITION
        ========================================== */

        function handleScreenChange() {

            closeMobileMenu(false);

            if (mobileScreen.matches) {

                /* MOBILE: MOVE NAV OUTSIDE HEADER */

                if (nav.parentNode !== document.body) {

                    document.body.appendChild(nav);

                }

                nav.inert = true;

                nav.setAttribute(
                    "aria-hidden",
                    "true"
                );

            } else {

                /* DESKTOP: RESTORE ORIGINAL POSITION */

                navPlaceholder.parentNode.insertBefore(

                    nav,

                    navPlaceholder.nextSibling

                );

                nav.inert = false;

                nav.removeAttribute("aria-hidden");

            }

        }

        /* SCREEN CHANGE LISTENER */

        if (mobileScreen.addEventListener) {

            mobileScreen.addEventListener(

                "change",

                handleScreenChange

            );

        } else {

            mobileScreen.addListener(

                handleScreenChange

            );

        }

        /* INITIAL RESPONSIVE STATE */

        handleScreenChange();

        /* RESTORE MENU AFTER BROWSER BACK BUTTON */

        window.addEventListener("pageshow", function (event) {

            if (event.persisted) {

                handleScreenChange();

            }

        });

    }

    /* ==========================================
       SAFE INITIALIZATION
    ========================================== */

    if (document.readyState === "loading") {

        document.addEventListener(

            "DOMContentLoaded",

            initInvisilineNavbar

        );

    } else {

        initInvisilineNavbar();

    }

})();