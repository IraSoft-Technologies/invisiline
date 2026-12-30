/* =========================================================
   INVISILINE — ADVANCED AUTOMATIC PAGE SCHEMA

   Features:
   01. Automatic WebPage Schema
   02. Automatic Page Type Detection
   03. Automatic Service Entity Detection
   04. Automatic Breadcrumb Schema
   05. Automatic Canonical URL Detection
   06. Automatic Page Image Detection
   07. Global Organization Entity Connection
========================================================== */

(function () {

    "use strict";

    const SITE_URL = "https://www.invisiline.in";

    const COMPANY_NAME =
        "Invisiline Invisible Grills & Safety Nets";

    const DEFAULT_IMAGE =
        SITE_URL + "/assets/images/brand-logo.png";

    /* =====================================================
       SAFE URL CONVERSION
    ====================================================== */

    function absoluteURL(value, fallback) {

        try {

            const url = new URL(
                value || fallback,
                SITE_URL
            );

            if (!["http:", "https:"].includes(url.protocol)) {
                return fallback;
            }

            return url.href;

        } catch (error) {

            return fallback;

        }

    }

    /* =====================================================
       GET PAGE INFORMATION
    ====================================================== */

    const currentURL = new URL(
        window.location.pathname,
        SITE_URL
    );

    if (currentURL.pathname === "/index.html") {

        currentURL.pathname = "/";

    }

    const canonical = document.querySelector(
        'link[rel="canonical"]'
    );

    let pageURL = absoluteURL(
        canonical?.getAttribute("href"),
        currentURL.href
    );

    const normalizedURL = new URL(pageURL);

    normalizedURL.hash = "";

    if (normalizedURL.pathname === "/index.html") {

        normalizedURL.pathname = "/";

    }

    pageURL = normalizedURL.href;

    const pageTitle =
        document.title.trim() || COMPANY_NAME;

    const pageDescription =
        document.querySelector(
            'meta[name="description"]'
        )?.getAttribute("content")?.trim() || "";

    const pageImage = absoluteURL(

        document.querySelector(
            'meta[property="og:image"]'
        )?.getAttribute("content"),

        DEFAULT_IMAGE

    );

    const pageHeading =
        document.querySelector("h1")
        ?.textContent
        ?.trim();

    const pageName =
        pageHeading ||
        pageTitle.split("|")[0].trim();

    const pathname = normalizedURL.pathname
        .toLowerCase();

    const isHome =
        pathname === "/" ||
        pathname === "/index.html";

    /* =====================================================
       AUTOMATIC PAGE TYPE DETECTION
    ====================================================== */

    const pageTypes = {

        "/about.html": "AboutPage",
        "/about-us.html": "AboutPage",

        "/contact.html": "ContactPage",
        "/contact-us.html": "ContactPage",

        "/services.html": "CollectionPage",
        "/our-services.html": "CollectionPage",

        "/gallery.html": "CollectionPage",
        "/our-gallery.html": "CollectionPage",

        "/projects.html": "CollectionPage",
        "/our-projects.html": "CollectionPage",

        "/locations.html": "CollectionPage",
        "/our-locations.html": "CollectionPage",

        "/blog.html": "CollectionPage",

        "/installation-guide.html": "WebPage",
        "/guide.html": "WebPage",

        "/privacy-policy.html": "WebPage",
        "/terms-and-conditions.html": "WebPage"

    };

    const pageType =
        pageTypes[pathname] || "WebPage";

    /* =====================================================
       AUTOMATIC SERVICE ENTITY DETECTION
    ====================================================== */

    const serviceMap = [

        {
            keywords: [
                "ac-duct-protection-nets",
                "ac-duct-safety-nets",
                "ac-duct-nets",
                "duct-area-safety-nets"
            ],
            id: "#ac-duct-protection-nets",
            name: "AC Duct Protection Nets"
        },

        {
            keywords: [
                "children-safety-nets",
                "child-safety-nets"
            ],
            id: "#children-safety-nets",
            name: "Children Safety Nets"
        },

        {
            keywords: [
                "pet-safety-nets",
                "pet-protection-nets",
                "cat-protection-nets"
            ],
            id: "#pet-safety-nets",
            name: "Pet Safety Nets"
        },

        {
            keywords: [
                "balcony-safety-nets",
                "balcony-protection-nets"
            ],
            id: "#balcony-safety-nets",
            name: "Balcony Safety Nets"
        },

        {
            keywords: [
                "pigeon-safety-nets",
                "pigeon-protection-nets",
                "pigeon-nets",
                "anti-pigeon-nets"
            ],
            id: "#pigeon-nets",
            name: "Pigeon Protection Nets"
        },

        {
            keywords: [
                "anti-bird-nets",
                "bird-protection-nets",
                "bird-nets"
            ],
            id: "#bird-nets",
            name: "Bird Nets"
        },

        {
            keywords: [
                "invisible-grills",
                "invisible-grill"
            ],
            id: "#invisible-grills",
            name: "Invisible Grills"
        },

        {
            keywords: [
                "cricket-practice-nets",
                "cricket-nets"
            ],
            id: "#cricket-practice-nets",
            name: "Cricket Practice Nets"
        },

        {
            keywords: [
                "sports-safety-nets",
                "sports-nets"
            ],
            id: "#sports-nets",
            name: "Sports Nets"
        },

        {
            keywords: [
                "industrial-safety-nets",
                "industrial-nets"
            ],
            id: "#industrial-safety-nets",
            name: "Industrial Safety Nets"
        },

        {
            keywords: [
                "construction-safety-nets",
                "construction-nets"
            ],
            id: "#construction-safety-nets",
            name: "Construction Safety Nets"
        },

        {
            keywords: [
                "hdpe-shade-nets",
                "shade-nets"
            ],
            id: "#shade-nets",
            name: "HDPE Shade Nets"
        }

    ];

    const detectedService = !isHome && !pageTypes[pathname]

        ? serviceMap.find(service =>

            service.keywords.some(keyword =>

                pathname.includes(keyword)

            )

        )

        : null;

    /* =====================================================
       AUTOMATIC WEBPAGE SCHEMA
    ====================================================== */

    const webpage = {

        "@type": pageType,

        "@id": pageURL + "#webpage",

        "url": pageURL,

        "name": pageTitle,

        "isPartOf": {

            "@id": SITE_URL + "/#website"

        },

        "publisher": {

            "@id": SITE_URL + "/#organization"

        },

        "primaryImageOfPage": {

            "@type": "ImageObject",

            "url": pageImage,

            "contentUrl": pageImage

        },

        "inLanguage": "en-IN"

    };

    if (pageDescription) {

        webpage.description = pageDescription;

    }

    /* =====================================================
       CONNECT PAGE WITH GLOBAL SERVICE ENTITY
    ====================================================== */

    if (detectedService) {

        webpage.about = {

            "@id": SITE_URL + "/" + detectedService.id

        };

        webpage.mainEntity = {

            "@id": SITE_URL + "/" + detectedService.id

        };

    } else {

        webpage.about = {

            "@id": SITE_URL + "/#organization"

        };

    }

    const graph = [webpage];

    /* =====================================================
       AUTOMATIC BREADCRUMB SCHEMA
    ====================================================== */

    if (!isHome) {

        webpage.breadcrumb = {

            "@id": pageURL + "#breadcrumb"

        };

        const breadcrumbItems = [

            {
                "@type": "ListItem",
                "position": 1,
                "name": "Home",
                "item": SITE_URL + "/"
            }

        ];

        /*
         * Add Services only when a corresponding
         * visible navigation link exists.
         */

        const servicesLink = Array.from(

            document.querySelectorAll("nav a[href]")

        ).find(link => {

            const linkURL = absoluteURL(
                link.getAttribute("href"),
                SITE_URL
            );

            return new URL(linkURL).pathname
                === "/services.html";

        });

        if (detectedService && servicesLink) {

            breadcrumbItems.push({

                "@type": "ListItem",

                "position": 2,

                "name": "Services",

                "item": SITE_URL + "/services.html"

            });

        }

        breadcrumbItems.push({

            "@type": "ListItem",

            "position": breadcrumbItems.length + 1,

            "name": pageName,

            "item": pageURL

        });

        graph.push({

            "@type": "BreadcrumbList",

            "@id": pageURL + "#breadcrumb",

            "itemListElement": breadcrumbItems

        });

    }

    /* =====================================================
       CREATE STRUCTURED DATA
    ====================================================== */

    const structuredData = {

        "@context": "https://schema.org",

        "@graph": graph

    };

    let schemaScript = document.getElementById(

        "invisiline-dynamic-schema"

    );

    if (!schemaScript) {

        schemaScript = document.createElement("script");

        schemaScript.id =
            "invisiline-dynamic-schema";

        schemaScript.type =
            "application/ld+json";

        document.head.appendChild(schemaScript);

    }

    schemaScript.textContent = JSON.stringify(

        structuredData,

        null,

        2

    );

})();