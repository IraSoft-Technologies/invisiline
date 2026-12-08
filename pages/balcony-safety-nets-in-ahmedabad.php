
<?php
require_once __DIR__ . '/../includes/quote_widget.php';

$areas = [
    'SG Highway', 'Bopal', 'South Bopal', 'Prahlad Nagar',
    'Satellite', 'Bodakdev', 'Vastrapur', 'Gota', 'Chandkheda'
];

$faqs = [
    [
        'q' => 'Where can I enquire about balcony safety nets in Ahmedabad?',
        'a' => 'You can submit an enquiry from SG Highway, Bopal, South Bopal, Prahlad Nagar, Satellite, Bodakdev, Vastrapur, Gota and Chandkheda. Material supply and installation feasibility are confirmed individually.'
    ],
    [
        'q' => 'Which safety net material is suitable for balconies?',
        'a' => 'UV-stabilized HDPE and suitable knotted nylon net options can be considered. Material selection depends on sunlight exposure, opening dimensions and intended application.'
    ],
    [
        'q' => 'Are children safety nets available in Ahmedabad?',
        'a' => 'You can enquire about children safety net options for apartments and residential balconies. Mesh size, twine thickness and anchoring requirements should be checked for each property.'
    ],
    [
        'q' => 'Do you have an office in Ahmedabad?',
        'a' => 'Our verified office is in Yeshwanthpur, Bengaluru. Ahmedabad enquiries are handled on an enquiry basis. Material supply and any on-site installation are subject to individual confirmation.'
    ],
    [
        'q' => 'What is the balcony safety net price in Ahmedabad?',
        'a' => 'Pricing depends on the opening dimensions, net material, mesh size, twine thickness, floor height and anchoring requirements. Share your measurements to request a quotation.'
    ],
    [
        'q' => 'How can I request a balcony net quotation?',
        'a' => 'Share your Ahmedabad locality, balcony photographs and approximate dimensions through the enquiry form or WhatsApp. Our team can review your requirement and confirm availability.'
    ],
];

$whatsappMessage = 'Hello ' . SITE_NAME .
    ', I would like to enquire about Balcony Safety Nets in Ahmedabad.';
?>

<style>
/* =========================================
   AHMEDABAD BALCONY NET PAGE - PAGE CSS
========================================= */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap');
.ah-page {
    --ah-green: #174d3a;
    --ah-dark: #102f25;
    --ah-gold: #d6a52a;
    --ah-light: #f4f7f4;
    --ah-text: #25352e;
    --ah-muted: #68776f;
    color: var(--ah-text);
    overflow: hidden;
}

.ah-page * {
    box-sizing: border-box;
}

.ah-container {
    width: min(1160px, calc(100% - 40px));
    margin: auto;
}

.ah-section {
    padding: 76px 0;
}

.ah-section-soft {
    background: var(--ah-light);
}

.ah-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--ah-green);
    background: #e7f0e9;
    border-radius: 30px;
    padding: 9px 15px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .3px;
}

.ah-heading {
    max-width: 760px;
    margin: 0 auto 38px;
    text-align: center;
}

.ah-heading h2 {
    color: var(--ah-dark);
    font-size: clamp(27px, 4vw, 39px);
    line-height: 1.2;
    margin: 15px 0;
}

.ah-heading p {
    color: var(--ah-muted);
    line-height: 1.8;
    margin: 0;
}

.ah-page h3 {
    color: var(--ah-dark);
}

.ah-hero {
    position: relative;
    padding: 35px 0 70px;
    background:
        radial-gradient(circle at 85% 20%, rgba(214,165,42,.15), transparent 30%),
        linear-gradient(135deg, #f4f8f4, #e8f0e9);
}

.ah-hero .ah-breadcrumb {
    margin-bottom: 35px;
    font-size: 13px;
}

.ah-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 55px;
    align-items: center;
}

.ah-hero-copy h1 {
    color: var(--ah-dark);
    font-size: clamp(36px, 5vw, 58px);
    line-height: 1.08;
    letter-spacing: -1.5px;
    margin: 20px 0;
}

.ah-hero-copy h1 span {
    color: var(--ah-green);
}

.ah-hero-copy > p {
    font-size: 16px;
    line-height: 1.9;
    color: #52635a;
    max-width: 570px;
}

.ah-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 27px;
}

.ah-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    padding: 14px 21px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: 700;
    transition: .25s ease;
}

.ah-btn:hover {
    transform: translateY(-3px);
}

.ah-btn-primary {
    background: var(--ah-green);
    color: #fff;
}

.ah-btn-primary:hover {
    background: var(--ah-dark);
    color: #fff;
}

.ah-btn-gold {
    background: var(--ah-gold);
    color: #18261f;
}

.ah-btn-light {
    border: 1px solid var(--ah-green);
    color: var(--ah-green);
}

.ah-hero-image {
    position: relative;
}

.ah-hero-image img {
    width: 100%;
    display: block;
    aspect-ratio: 1.2 / 1;
    object-fit: cover;
    border-radius: 18px;
    box-shadow: 0 22px 55px rgba(16,47,37,.17);
}

.ah-image-note {
    position: absolute;
    bottom: 18px;
    left: 18px;
    right: 18px;
    background: rgba(16,47,37,.91);
    color: #fff;
    border-radius: 9px;
    padding: 15px 18px;
    font-size: 14px;
    line-height: 1.6;
}

.ah-info-strip {
    position: relative;
    z-index: 2;
    margin-top: -28px;
}

.ah-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 12px 40px rgba(0,0,0,.07);
    padding: 23px;
    gap: 20px;
}

.ah-info-item {
    display: flex;
    gap: 13px;
    align-items: center;
    padding: 8px 15px;
}

.ah-info-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #eaf2eb;
    color: var(--ah-green);
    font-size: 21px;
}

.ah-info-item strong {
    display: block;
    color: var(--ah-dark);
    font-size: 14px;
    margin-bottom: 4px;
}

.ah-info-item small {
    color: var(--ah-muted);
    line-height: 1.5;
}

.ah-intro-grid {
    display: grid;
    grid-template-columns: .85fr 1.15fr;
    gap: 50px;
    align-items: center;
}

.ah-intro-visual {
    background: #e7eee8;
    border-radius: 18px;
    padding: 32px;
}

.ah-intro-visual img {
    width: 100%;
    display: block;
    max-height: 340px;
    object-fit: contain;
}

.ah-intro-copy h2 {
    color: var(--ah-dark);
    font-size: clamp(27px, 3.5vw, 38px);
    line-height: 1.2;
    margin: 15px 0;
}

.ah-intro-copy p {
    line-height: 1.9;
    color: var(--ah-muted);
}

.ah-check-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 13px;
    list-style: none;
    padding: 0;
    margin: 24px 0 0;
}

.ah-check-list li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 14px;
    line-height: 1.6;
}

.ah-check-list li span:first-child {
    color: var(--ah-green);
    font-weight: 800;
}

.ah-service-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 19px;
}

.ah-service-card {
    background: #fff;
    border: 1px solid #e7ece8;
    border-radius: 13px;
    overflow: hidden;
    transition: .3s ease;
}

.ah-service-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 35px rgba(0,0,0,.08);
}

.ah-service-card img {
    width: 100%;
    height: 175px;
    padding: 18px;
    object-fit: contain;
    background: #edf3ee;
}

.ah-service-card-content {
    padding: 20px;
}

.ah-service-card h3 {
    font-size: 17px;
    margin: 0 0 10px;
}

.ah-service-card p {
    color: var(--ah-muted);
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.ah-material-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.ah-material-card {
    padding: 27px;
    border-radius: 13px;
    background: #fff;
    border: 1px solid #e5ebe6;
    border-top: 4px solid var(--ah-gold);
}

.ah-material-number {
    color: var(--ah-gold);
    font-size: 30px;
    font-weight: 800;
}

.ah-material-card h3 {
    margin: 12px 0;
    font-size: 19px;
}

.ah-material-card p {
    color: var(--ah-muted);
    font-size: 14px;
    line-height: 1.8;
}

.ah-locality-box {
    background: var(--ah-dark);
    color: #fff;
    border-radius: 18px;
    padding: 42px;
    display: grid;
    grid-template-columns: .8fr 1.2fr;
    gap: 35px;
    align-items: center;
}

.ah-locality-box h2 {
    color: #fff;
    font-size: 30px;
    line-height: 1.2;
    margin: 0 0 12px;
}

.ah-locality-box p {
    color: #d1ded5;
    line-height: 1.8;
    margin: 0;
}

.ah-locality-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.ah-locality-list span {
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    padding: 10px 15px;
    color: #fff;
    font-size: 13px;
}

.ah-process-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

.ah-process-card {
    padding: 25px 20px;
    background: #fff;
    border: 1px solid #e6ebe7;
    border-radius: 12px;
}

.ah-process-number {
    color: var(--ah-gold);
    font-size: 31px;
    font-weight: 800;
}

.ah-process-card h3 {
    font-size: 17px;
    margin: 12px 0 8px;
}

.ah-process-card p {
    color: var(--ah-muted);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
}

.ah-price-panel {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
    gap: 30px;
    padding: 38px;
    background: #f4f0e4;
    border-radius: 15px;
}

.ah-price-panel h2 {
    color: var(--ah-dark);
    margin: 0 0 12px;
    font-size: 28px;
}

.ah-price-panel p {
    color: #59665e;
    line-height: 1.8;
    margin: 0;
}

.ah-availability {
    border-left: 4px solid var(--ah-gold);
    padding: 20px 23px;
    background: #fffaf0;
    border-radius: 0 9px 9px 0;
    line-height: 1.8;
    color: #5b5546;
    margin-top: 25px;
    font-size: 14px;
}

.ah-faq-list {
    max-width: 850px;
    margin: auto;
}

.ah-faq-list details {
    background: #fff;
    border: 1px solid #e5ebe6;
    border-radius: 9px;
    margin-bottom: 12px;
    padding: 18px 21px;
}

.ah-faq-list summary {
    cursor: pointer;
    color: var(--ah-dark);
    font-weight: 700;
    line-height: 1.6;
}

.ah-faq-list details p {
    color: var(--ah-muted);
    line-height: 1.8;
    margin: 13px 0 0;
    font-size: 14px;
}

.ah-related-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
}

.ah-related-grid a {
    display: block;
    text-decoration: none;
    background: #fff;
    border: 1px solid #e5ebe6;
    padding: 17px;
    border-radius: 9px;
    color: var(--ah-green);
    font-weight: 700;
    transition: .2s;
}

.ah-related-grid a:hover {
    background: var(--ah-green);
    color: #fff;
}

.ah-quote-section {
    background: linear-gradient(135deg, #eaf1eb, #f8f5e9);
}

.ah-quote-wrap {
    max-width: 780px;
    margin: auto;
}

@media(max-width: 900px) {
    .ah-hero-grid,
    .ah-intro-grid,
    .ah-locality-box {
        grid-template-columns: 1fr;
    }

    .ah-service-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .ah-process-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .ah-related-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .ah-hero-image {
        max-width: 650px;
    }
}

@media(max-width: 600px) {
    .ah-container {
        width: min(100% - 30px, 1160px);
    }

    .ah-section {
        padding: 52px 0;
    }

    .ah-hero {
        padding: 25px 0 55px;
    }

    .ah-hero-grid {
        gap: 30px;
    }

    .ah-hero-copy h1 {
        font-size: 39px;
    }

    .ah-hero-actions {
        flex-direction: column;
    }

    .ah-btn {
        width: 100%;
    }

    .ah-info-grid,
    .ah-material-grid {
        grid-template-columns: 1fr;
    }

    .ah-info-item {
        padding: 5px;
    }

    .ah-check-list {
        grid-template-columns: 1fr;
    }

    .ah-service-grid {
        grid-template-columns: 1fr 1fr;
        gap: 11px;
    }

    .ah-service-card img {
        height: 130px;
    }

    .ah-service-card-content {
        padding: 13px;
    }

    .ah-service-card h3 {
        font-size: 15px;
    }

    .ah-locality-box {
        padding: 26px 20px;
    }

    .ah-process-grid {
        grid-template-columns: 1fr 1fr;
        gap: 11px;
    }

    .ah-process-card {
        padding: 18px 14px;
    }

    .ah-price-panel {
        grid-template-columns: 1fr;
        padding: 25px;
    }

    .ah-related-grid {
        grid-template-columns: 1fr 1fr;
    }
}




/* ==========================================
   NIVAS - PREMIUM PASTEL DESIGN UPGRADE
   Soft Sage | Cream | Lavender | Gold
========================================== */

.ah-page {
    --ah-green: #477565;
    --ah-dark: #263f36;
    --ah-gold: #c49b52;
    --ah-light: #f6f8f3;
    --ah-text: #45564d;
    --ah-muted: #78867e;

    font-family: 'DM Sans', sans-serif;
    background: #fffefa;
    color: var(--ah-text);
    scroll-behavior: smooth;
}

.ah-page h1,
.ah-page h2,
.ah-page h3,
.ah-page .ah-eyebrow {
    font-family: 'Outfit', sans-serif;
}

/* Smooth anchor navigation */
html {
    scroll-behavior: smooth;
    scroll-padding-top: 90px;
}

/* HERO */
.ah-hero {
    background:
        radial-gradient(ellipse at 5% 15%, rgba(208,226,211,.75), transparent 38%),
        radial-gradient(ellipse at 95% 10%, rgba(232,222,242,.65), transparent 35%),
        linear-gradient(135deg, #fbfcf7 0%, #f0f5ef 55%, #f8f2e9 100%);
    padding-top: 45px;
    padding-bottom: 85px;
}

.ah-hero-copy h1 {
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    letter-spacing: -2px;
    color: #263f36;
    line-height: 1.04;
}

.ah-hero-copy h1 span {
    background: linear-gradient(100deg, #477565, #8b9c76, #b28c53);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
}

.ah-eyebrow {
    background: rgba(255,255,255,.75);
    border: 1px solid rgba(71,117,101,.15);
    color: #477565;
    box-shadow: 0 5px 20px rgba(38,63,54,.04);
    backdrop-filter: blur(12px);
}

/* HERO IMAGE */
.ah-hero-image img {
    border-radius: 25px;
    border: 7px solid rgba(255,255,255,.85);
    box-shadow: 0 25px 70px rgba(49,76,62,.15);
    transition: transform .65s cubic-bezier(.2,.8,.2,1);
}

.ah-hero-image:hover img {
    transform: scale(1.025) rotate(-.5deg);
}

.ah-image-note {
    border: 1px solid rgba(255,255,255,.2);
    backdrop-filter: blur(15px);
    background: rgba(38,63,54,.83);
    border-radius: 14px;
}

/* BUTTONS */
.ah-btn {
    border-radius: 50px;
    padding: 15px 24px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 700;
    transition:
        transform .3s ease,
        box-shadow .3s ease,
        background .3s ease;
}

.ah-btn-primary {
    background: linear-gradient(120deg, #477565, #315b4b);
    box-shadow: 0 9px 22px rgba(71,117,101,.2);
}

.ah-btn-primary:hover {
    box-shadow: 0 14px 30px rgba(71,117,101,.3);
    transform: translateY(-4px);
}

.ah-btn-gold {
    background: linear-gradient(120deg, #e7c98d, #d3aa65);
    color: #354439;
}

.ah-btn-light {
    background: rgba(255,255,255,.65);
    border-color: #c6d5ca;
}

/* INFO STRIP */
.ah-info-grid {
    border: 1px solid #edf0e8;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 15px 45px rgba(48,75,58,.07);
    background: rgba(255,255,255,.9);
}

.ah-info-icon {
    border-radius: 15px;
    background: linear-gradient(145deg, #e4efe5, #f0eaf5);
    color: #477565;
}

/* SECTION HEADINGS */
.ah-heading h2,
.ah-intro-copy h2 {
    font-family: 'Outfit', sans-serif;
    font-weight: 600;
    letter-spacing: -.8px;
}

.ah-heading p,
.ah-intro-copy p {
    font-size: 15px;
    line-height: 1.95;
}

/* ALTERNATE LIGHT BACKGROUNDS */
.ah-section-soft {
    background:
        radial-gradient(circle at 10% 10%, #edf3eb, transparent 30%),
        #f8f8f3;
}

/* INTRO VISUAL */
.ah-intro-visual {
    border-radius: 25px;
    background: linear-gradient(145deg, #e7f0e8, #f2edf6);
    border: 1px solid #e6ece5;
    box-shadow: 0 18px 45px rgba(45,70,54,.07);
}

/* SERVICE CARDS */
.ah-service-card {
    border: 1px solid #e9eee7;
    border-radius: 18px;
    box-shadow: 0 7px 25px rgba(43,65,51,.035);
    transition: all .4s cubic-bezier(.2,.8,.2,1);
}

.ah-service-card img {
    background: linear-gradient(145deg, #e9f1e9, #f3edf5);
    transition: transform .5s ease;
}

.ah-service-card:hover {
    transform: translateY(-9px);
    border-color: #c9d9cb;
    box-shadow: 0 20px 45px rgba(43,65,51,.11);
}

.ah-service-card:hover img {
    transform: scale(1.06);
}

.ah-service-card-content {
    padding: 23px;
}

/* MATERIAL CARDS */
.ah-material-card {
    border: 1px solid #e9eee8;
    border-top: 3px solid #b9cbb8;
    border-radius: 18px;
    background: linear-gradient(150deg, #fff, #fafbf7);
    box-shadow: 0 8px 30px rgba(40,64,49,.04);
    transition: all .35s ease;
}

.ah-material-card:hover {
    transform: translateY(-7px);
    border-top-color: #c49b52;
    box-shadow: 0 18px 38px rgba(40,64,49,.09);
}

.ah-material-number {
    font-family: 'Outfit', sans-serif;
    color: #b9955c;
}

/* LOCALITY PANEL */
.ah-locality-box {
    border-radius: 25px;
    background:
        radial-gradient(circle at 90% 10%, rgba(211,226,210,.2), transparent 30%),
        linear-gradient(130deg, #385f50, #263f36);
    box-shadow: 0 20px 55px rgba(38,63,54,.14);
}

.ah-locality-list span {
    background: rgba(255,255,255,.08);
    border-color: rgba(255,255,255,.2);
    backdrop-filter: blur(8px);
    transition: all .3s ease;
}

.ah-locality-list span:hover {
    background: #e7d0a1;
    color: #263f36;
    transform: translateY(-3px);
}

/* PROCESS */
.ah-process-card {
    border-radius: 17px;
    border: 1px solid #e8eee7;
    background: linear-gradient(145deg, #fff, #f9faf6);
    transition: all .35s ease;
}

.ah-process-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(38,63,54,.08);
}

.ah-process-number {
    font-family: 'Outfit', sans-serif;
    color: #b99a65;
}

/* PRICE PANEL */
.ah-price-panel {
    border: 1px solid #eee6d6;
    border-radius: 22px;
    background: linear-gradient(120deg, #f8f4e9, #f3f5ed);
}

/* FAQ */
.ah-faq-list details {
    border: 1px solid #e8ede6;
    border-radius: 13px;
    background: #fffefa;
    transition: all .3s ease;
}

.ah-faq-list details[open] {
    border-color: #c3d5c5;
    box-shadow: 0 9px 25px rgba(43,65,51,.055);
}

.ah-faq-list summary {
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
}

.ah-faq-list summary::marker {
    color: #b9955c;
}

/* RELATED LINKS */
.ah-related-grid a {
    border-radius: 13px;
    background: #f7f9f4;
    border-color: #e8eee6;
    transition: all .3s ease;
}

.ah-related-grid a:hover {
    background: #477565;
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(71,117,101,.17);
}

/* QUOTE SECTION */
.ah-quote-section {
    background:
        radial-gradient(circle at 10% 20%, #e1eee2, transparent 35%),
        radial-gradient(circle at 90% 80%, #eee5f1, transparent 35%),
        #faf9f3;
}

/* ==========================================
   SMOOTH SCROLL REVEAL ANIMATIONS
========================================== */

.ah-reveal {
    opacity: 0;
    transform: translateY(28px);
    transition:
        opacity .8s ease,
        transform .8s cubic-bezier(.2,.7,.2,1);
}

.ah-reveal.ah-visible {
    opacity: 1;
    transform: translateY(0);
}

.ah-reveal-left {
    opacity: 0;
    transform: translateX(-35px);
    transition: all .85s ease;
}

.ah-reveal-left.ah-visible {
    opacity: 1;
    transform: translateX(0);
}

.ah-reveal-right {
    opacity: 0;
    transform: translateX(35px);
    transition: all .85s ease;
}

.ah-reveal-right.ah-visible {
    opacity: 1;
    transform: translateX(0);
}

/* Soft entrance for hero */
@keyframes ahHeroEnter {
    from {
        opacity: 0;
        transform: translateY(24px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.ah-hero-copy > * {
    animation: ahHeroEnter .8s ease both;
}

.ah-hero-copy > *:nth-child(1) { animation-delay: .1s; }
.ah-hero-copy > *:nth-child(2) { animation-delay: .2s; }
.ah-hero-copy > *:nth-child(3) { animation-delay: .35s; }
.ah-hero-copy > *:nth-child(4) { animation-delay: .5s; }

.ah-hero-image {
    animation: ahHeroEnter 1s .25s ease both;
}

/* Accessibility: respect reduced motion */
@media (prefers-reduced-motion: reduce) {
    .ah-page *,
    .ah-page *::before,
    .ah-page *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
    }

    .ah-reveal,
    .ah-reveal-left,
    .ah-reveal-right {
        opacity: 1;
        transform: none;
    }
}

@media(max-width: 600px) {
    .ah-hero-copy h1 {
        letter-spacing: -1.3px;
    }

    .ah-info-grid {
        border-radius: 16px;
    }

    .ah-service-card,
    .ah-material-card,
    .ah-process-card {
        border-radius: 14px;
    }
}



/* ==========================================
   NIVAS - OCEAN PREMIUM DESIGN
   Ocean Blue + Mist + Ivory + Terracotta
========================================== */

.ah-page {
    --ah-green: #24566A;
    --ah-dark: #173B4D;
    --ah-gold: #D8876A;
    --ah-light: #F0F6F7;
    --ah-text: #344C58;
    --ah-muted: #71828A;

    font-family: 'Manrope', sans-serif;
    background: #FBFAF6;
    color: var(--ah-text);
}

.ah-page h1,
.ah-page h2,
.ah-page h3,
.ah-page .ah-eyebrow {
    font-family: 'Sora', sans-serif;
}

/* HERO BACKGROUND */
.ah-hero {
    position: relative;
    background:
        radial-gradient(ellipse at 0% 10%, rgba(184,220,226,.55), transparent 38%),
        radial-gradient(ellipse at 100% 0%, rgba(244,211,194,.55), transparent 35%),
        linear-gradient(135deg, #F7FAF8 0%, #EAF3F4 55%, #F9F1E9 100%);
    padding-top: 48px;
    padding-bottom: 95px;
}

.ah-hero-copy h1 {
    font-family: 'Sora', sans-serif;
    font-size: clamp(38px, 5vw, 62px);
    line-height: 1.13;
    font-weight: 700;
    letter-spacing: -2.4px;
    color: #173B4D;
}

.ah-hero-copy h1 span {
    background: linear-gradient(100deg, #28768A, #D8876A);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
}

/* EYEBROW */
.ah-eyebrow {
    background: rgba(255,255,255,.8);
    color: #28677A;
    border: 1px solid #D8E8E9;
    border-radius: 50px;
    padding: 10px 16px;
    box-shadow: 0 5px 20px rgba(23,59,77,.04);
}

/* HERO IMAGE */
.ah-hero-image img {
    border-radius: 28px;
    border: 6px solid #fff;
    box-shadow: 0 25px 65px rgba(23,59,77,.16);
    transition: transform .65s ease, box-shadow .65s ease;
}

.ah-hero-image:hover img {
    transform: translateY(-6px) scale(1.015);
    box-shadow: 0 32px 75px rgba(23,59,77,.2);
}

.ah-image-note {
    background: rgba(23,59,77,.88);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 15px;
}

/* BUTTONS */
.ah-btn {
    font-family: 'Manrope', sans-serif;
    border-radius: 12px;
    padding: 15px 23px;
    font-weight: 800;
    letter-spacing: -.2px;
    transition: all .3s ease;
}

.ah-btn-primary {
    background: linear-gradient(120deg, #245F73, #173B4D);
    color: white;
    box-shadow: 0 10px 24px rgba(36,86,106,.19);
}

.ah-btn-primary:hover {
    background: #102F40;
    color: white;
    transform: translateY(-4px);
    box-shadow: 0 15px 30px rgba(36,86,106,.25);
}

.ah-btn-gold {
    background: linear-gradient(120deg, #E8A087, #D8876A);
    color: #382D29;
    box-shadow: 0 8px 20px rgba(216,135,106,.15);
}

.ah-btn-gold:hover {
    background: #D27C60;
    color: #fff;
}

.ah-btn-light {
    background: rgba(255,255,255,.85);
    border: 1px solid #C9DDE0;
    color: #24566A;
}

/* INFO STRIP */
.ah-info-grid {
    border: 1px solid #E3EBE9;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 16px 40px rgba(23,59,77,.07);
}

.ah-info-icon {
    background: linear-gradient(145deg, #DCEEF0, #F9E8DF);
    color: #24566A;
    border-radius: 14px;
}

/* SECTION HEADINGS */
.ah-heading h2,
.ah-intro-copy h2 {
    font-family: 'Sora', sans-serif;
    font-weight: 600;
    color: #173B4D;
    letter-spacing: -1.2px;
}

.ah-heading p,
.ah-intro-copy p {
    color: #71828A;
    line-height: 1.95;
}

/* SECTION BACKGROUNDS */
.ah-section-soft {
    background:
        radial-gradient(circle at 90% 10%, rgba(244,221,207,.4), transparent 28%),
        #F0F6F7;
}

/* INTRO IMAGE */
.ah-intro-visual {
    background: linear-gradient(145deg, #DDECEF, #F7E9E1);
    border: 1px solid #E0E9E8;
    border-radius: 25px;
    box-shadow: 0 15px 40px rgba(23,59,77,.07);
}

/* SERVICE CARDS */
.ah-service-card {
    background: #fff;
    border: 1px solid #E5ECEB;
    border-radius: 18px;
    overflow: hidden;
    transition: all .4s cubic-bezier(.2,.8,.2,1);
}

.ah-service-card img {
    background: linear-gradient(145deg, #E4F0F1, #F9EAE2);
}

.ah-service-card h3 {
    font-family: 'Sora', sans-serif;
    font-size: 16px;
    color: #173B4D;
}

.ah-service-card:hover {
    transform: translateY(-9px);
    border-color: #B9D5D9;
    box-shadow: 0 20px 45px rgba(23,59,77,.11);
}

/* MATERIAL CARDS */
.ah-material-card {
    background: linear-gradient(145deg, #fff, #F5F9F8);
    border: 1px solid #E2EBE9;
    border-top: 4px solid #D8876A;
    border-radius: 17px;
    transition: all .35s ease;
}

.ah-material-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 17px 35px rgba(23,59,77,.09);
}

.ah-material-number {
    color: #D8876A;
    font-family: 'Sora', sans-serif;
}

/* LOCALITY SECTION */
.ah-locality-box {
    background:
        radial-gradient(circle at 90% 0%, rgba(116,171,185,.22), transparent 32%),
        linear-gradient(130deg, #24566A, #173B4D);
    border-radius: 25px;
    box-shadow: 0 20px 50px rgba(23,59,77,.16);
}

.ah-locality-list span {
    border: 1px solid rgba(255,255,255,.22);
    background: rgba(255,255,255,.08);
    border-radius: 9px;
    transition: all .3s ease;
}

.ah-locality-list span:hover {
    background: #F0C4AE;
    color: #173B4D;
    transform: translateY(-3px);
}

/* PROCESS CARDS */
.ah-process-card {
    border: 1px solid #E3ECEB;
    border-radius: 17px;
    background: #fff;
    transition: all .35s ease;
}

.ah-process-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 16px 35px rgba(23,59,77,.09);
}

.ah-process-number {
    color: #D8876A;
    font-family: 'Sora', sans-serif;
}

/* PRICE PANEL */
.ah-price-panel {
    background: linear-gradient(120deg, #F7EAE1, #E9F2F2);
    border: 1px solid #E9DFD5;
    border-radius: 20px;
}

/* AVAILABILITY NOTE */
.ah-availability {
    background: #FFF7F0;
    border-left: 4px solid #D8876A;
    color: #66564E;
    border-radius: 0 12px 12px 0;
}

/* FAQ */
.ah-faq-list details {
    border: 1px solid #E3ECEB;
    background: #fff;
    border-radius: 12px;
    transition: all .3s ease;
}

.ah-faq-list details[open] {
    border-color: #B7D3D8;
    box-shadow: 0 10px 25px rgba(23,59,77,.06);
}

.ah-faq-list summary {
    font-family: 'Sora', sans-serif;
    font-size: 15px;
    color: #173B4D;
}

/* RELATED LINKS */
.ah-related-grid a {
    background: #F0F6F7;
    border: 1px solid #E1EBEB;
    color: #24566A;
    border-radius: 12px;
    transition: all .3s ease;
}

.ah-related-grid a:hover {
    background: #24566A;
    color: #fff;
    transform: translateY(-4px);
}

/* QUOTE BACKGROUND */
.ah-quote-section {
    background:
        radial-gradient(circle at 10% 10%, #DDEDEF, transparent 35%),
        radial-gradient(circle at 90% 90%, #F7E5DA, transparent 35%),
        #FAFAF6;
}

/* TEXT SELECTION */
.ah-page ::selection {
    background: #B9DDE1;
    color: #173B4D;
}

/* MOBILE */
@media(max-width: 600px) {
    .ah-hero-copy h1 {
        font-size: 39px;
        letter-spacing: -1.5px;
    }

    .ah-btn {
        border-radius: 10px;
    }

    .ah-locality-box {
        border-radius: 19px;
    }
}

</style>

<div class="ah-page">

    <!-- HERO -->
    <section class="ah-hero">
        <div class="ah-container">

            

            <div class="ah-hero-grid">

                <div class="ah-hero-copy">

                    <span class="ah-eyebrow">
                        <?= e(SITE_NAME) ?> · Ahmedabad, Gujarat
                    </span>

                    <h1>
                        Balcony Safety Nets
                        <span>in Ahmedabad</span>
                    </h1>

                    <p>
                        Explore balcony safety net options in Ahmedabad
                        for apartments, children, pets, windows and
                        residential spaces. Enquire about UV-stabilized
                        HDPE and nylon net materials, custom measurements
                        and project availability.
                    </p>

                    <div class="ah-hero-actions">
                        <a href="#ahmedabad-quote" class="ah-btn ah-btn-primary">
                            Get a Free Quote →
                        </a>

                        <a href="<?= e(nivas_tel_link()) ?>" class="ah-btn ah-btn-light">
                            <?= nivas_icon('phone', 'icon-sm') ?>
                            Call Now
                        </a>

                        <a href="<?= e(nivas_whatsapp_link($whatsappMessage)) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="ah-btn ah-btn-gold">
                            <?= nivas_icon('whatsapp', 'icon-sm') ?>
                            WhatsApp
                        </a>
                    </div>

                </div>

                <div class="ah-hero-image">
                    <img
                        src="<?= e(nivas_asset('assets/images/service-safety-nets.jpg')) ?>"
                        alt="Balcony safety net solutions for residential apartments in Ahmedabad"
                        width="800"
                        height="597"
                        fetchpriority="high"
                    >

                    <div class="ah-image-note">
                        Balcony, window and residential safety net options
                        — enquire for Ahmedabad availability.
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- QUICK INFORMATION -->
    <section class="ah-info-strip">
        <div class="ah-container">
            <div class="ah-info-grid">

                <div class="ah-info-item">
                    <div class="ah-info-icon">⌂</div>
                    <div>
                        <strong>Residential Applications</strong>
                        <small>Balconies, windows and terraces</small>
                    </div>
                </div>

                <div class="ah-info-item">
                    <div class="ah-info-icon">◇</div>
                    <div>
                        <strong>Material Options</strong>
                        <small>HDPE and nylon net varieties</small>
                    </div>
                </div>

                <div class="ah-info-item">
                    <div class="ah-info-icon">✓</div>
                    <div>
                        <strong>Custom Requirements</strong>
                        <small>Measurements reviewed individually</small>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- INTRODUCTION -->
    <section class="ah-section">
        <div class="ah-container">

            <div class="ah-intro-grid">

                <div class="ah-intro-visual">
                    <img
                        src="<?= e(nivas_asset('assets/images/sub-safety-balcony.svg')) ?>"
                        alt="Balcony safety net application"
                        width="800"
                        height="600"
                        loading="lazy"
                    >
                </div>

                <div class="ah-intro-copy">

                    <span class="ah-eyebrow">Residential Protection</span>

                    <h2>
                        A Practical Balcony Safety Net Solution for Ahmedabad Homes
                    </h2>

                    <p>
                        Open balconies and elevated windows are common in
                        modern apartment buildings. A suitably selected
                        balcony safety net can help restrict accidental
                        access through exposed openings.
                    </p>

                    <p>
                        <?= e(SITE_NAME) ?> accepts enquiries for balcony
                        safety nets in Ahmedabad. Depending on your property
                        and application, you can discuss HDPE and knotted
                        nylon net options with our team.
                    </p>

                    <ul class="ah-check-list">
                        <li><span>✓</span><span>Apartment balcony net options</span></li>
                        <li><span>✓</span><span>Children safety net enquiries</span></li>
                        <li><span>✓</span><span>Pet protection net options</span></li>
                        <li><span>✓</span><span>Window and staircase applications</span></li>
                        <li><span>✓</span><span>UV-stabilized material options</span></li>
                        <li><span>✓</span><span>Custom opening measurements</span></li>
                    </ul>

                </div>
            </div>
        </div>
    </section>

    <!-- APPLICATIONS -->
    <section class="ah-section ah-section-soft">
        <div class="ah-container">

            <div class="ah-heading">
                <span class="ah-eyebrow">Our Net Applications</span>
                <h2>Types of Safety Nets for Homes in Ahmedabad</h2>
                <p>
                    Explore different residential safety net applications
                    and enquire about the suitable option for your property.
                </p>
            </div>

            <div class="ah-service-grid">

                <div class="ah-service-card">
                    <img
                        src="<?= e(nivas_asset('assets/images/sub-safety-balcony.svg')) ?>"
                        alt="Balcony safety nets"
                        loading="lazy"
                        width="800"
                        height="600"
                    >
                    <div class="ah-service-card-content">
                        <h3>Balcony Safety Nets</h3>
                        <p>
                            Netting options for apartment balconies,
                            open sit-outs and elevated residential spaces.
                        </p>
                    </div>
                </div>

                <div class="ah-service-card">
                    <img
                        src="<?= e(nivas_asset('assets/images/sub-safety-children.svg')) ?>"
                        alt="Children safety nets"
                        loading="lazy"
                        width="800"
                        height="600"
                    >
                    <div class="ah-service-card-content">
                        <h3>Children Safety Nets</h3>
                        <p>
                            Residential netting options to help restrict
                            access through open balcony areas.
                        </p>
                    </div>
                </div>

                <div class="ah-service-card">
                    <img
                        src="<?= e(nivas_asset('assets/images/sub-safety-window-staircase.svg')) ?>"
                        alt="Window and staircase safety nets"
                        loading="lazy"
                        width="800"
                        height="600"
                    >
                    <div class="ah-service-card-content">
                        <h3>Window & Staircase Nets</h3>
                        <p>
                            Netting options for selected windows,
                            staircases and residential openings.
                        </p>
                    </div>
                </div>

                <div class="ah-service-card">
                    <img
                        src="<?= e(nivas_asset('assets/images/sub-safety-terrace-parapet.svg')) ?>"
                        alt="Terrace safety nets"
                        loading="lazy"
                        width="800"
                        height="600"
                    >
                    <div class="ah-service-card-content">
                        <h3>Terrace Safety Nets</h3>
                        <p>
                            Protective netting options for selected
                            terrace openings and exposed areas.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- MATERIALS -->
    <section class="ah-section">
        <div class="ah-container">

            <div class="ah-heading">
                <span class="ah-eyebrow">Material Guide</span>
                <h2>Balcony Safety Net Materials & Options</h2>
                <p>
                    The right safety net material depends on exposure,
                    opening size, application and required specifications.
                </p>
            </div>

            <div class="ah-material-grid">

                <div class="ah-material-card">
                    <div class="ah-material-number">01</div>
                    <h3>UV-Stabilized HDPE Net</h3>
                    <p>
                        UV-treated synthetic netting options for exposed
                        applications, including sun-facing balconies
                        and selected terrace openings.
                    </p>
                </div>

                <div class="ah-material-card">
                    <div class="ah-material-number">02</div>
                    <h3>Knotted Nylon Safety Net</h3>
                    <p>
                        High-tenacity knotted twine options in different
                        thicknesses for selected balcony, children and
                        staircase applications.
                    </p>
                </div>

                <div class="ah-material-card">
                    <div class="ah-material-number">03</div>
                    <h3>Braided HDPE Net</h3>
                    <p>
                        UV-treated braided cord options with suitable
                        perimeter support for selected residential
                        and terrace applications.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- LOCALITIES -->
    <section class="ah-section">
        <div class="ah-container">

            <div class="ah-locality-box">

                <div>
                    <span class="ah-eyebrow">Ahmedabad, Gujarat</span>
                    <h2>Balcony Safety Net Enquiries Across Ahmedabad</h2>
                    <p>
                        Have a requirement in your apartment or residential
                        property? Share your locality to check material
                        supply and installation feasibility.
                    </p>
                </div>

                <div class="ah-locality-list">
                    <?php foreach ($areas as $area): ?>
                        <span><?= e($area) ?></span>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="ah-section ah-section-soft">
        <div class="ah-container">

            <div class="ah-heading">
                <span class="ah-eyebrow">Simple Enquiry Process</span>
                <h2>How to Get a Balcony Safety Net Quote in Ahmedabad</h2>
                <p>
                    Share your requirement and let our team review
                    the project details and availability.
                </p>
            </div>

            <div class="ah-process-grid">

                <div class="ah-process-card">
                    <div class="ah-process-number">01</div>
                    <h3>Share Your Details</h3>
                    <p>
                        Provide your Ahmedabad locality, balcony
                        photographs and approximate dimensions.
                    </p>
                </div>

                <div class="ah-process-card">
                    <div class="ah-process-number">02</div>
                    <h3>Discuss Net Materials</h3>
                    <p>
                        Discuss suitable HDPE or nylon net options,
                        mesh size and material specifications.
                    </p>
                </div>

                <div class="ah-process-card">
                    <div class="ah-process-number">03</div>
                    <h3>Check Availability</h3>
                    <p>
                        Our Bengaluru team reviews the requirement,
                        logistics and installation feasibility.
                    </p>
                </div>

                <div class="ah-process-card">
                    <div class="ah-process-number">04</div>
                    <h3>Request Your Quote</h3>
                    <p>
                        Receive the applicable quotation and
                        confirmation of available service options.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- PRICE -->
    <section class="ah-section">
        <div class="ah-container">

            <div class="ah-price-panel">

                <div>
                    <span class="ah-eyebrow">Quotation Information</span>
                    <h2>Balcony Safety Net Price in Ahmedabad</h2>
                    <p>
                        The price of balcony safety nets depends on
                        opening area, net material, mesh size, twine
                        thickness, floor elevation and anchoring
                        requirements. Share your measurements and
                        photographs to request a quotation based
                        on your project.
                    </p>
                </div>

                <a href="#ahmedabad-quote" class="ah-btn ah-btn-primary">
                    Request Price →
                </a>

            </div>

            <div class="ah-availability">
                <strong>Important – Ahmedabad Availability:</strong>
                <?= e(SITE_NAME) ?> operates from its verified office
                in Yeshwanthpur, Bengaluru. Ahmedabad enquiries are
                handled on an enquiry basis. Material supply and any
                on-site installation are subject to individual
                confirmation based on order scope, logistics,
                location and scheduling.
            </div>

        </div>
    </section>

    <!-- FAQ -->
    <section class="ah-section ah-section-soft">
        <div class="ah-container">

            <div class="ah-heading">
                <span class="ah-eyebrow">Help & Information</span>
                <h2>Frequently Asked Questions</h2>
                <p>
                    Common questions about balcony safety nets,
                    materials, pricing and availability in Ahmedabad.
                </p>
            </div>

            <div class="ah-faq-list">
                <?php foreach ($faqs as $index => $faq): ?>
                    <details <?= $index === 0 ? 'open' : '' ?>>
                        <summary><?= e($faq['q']) ?></summary>
                        <p><?= e($faq['a']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- RELATED SERVICES -->
    <section class="ah-section">
        <div class="ah-container">

            <div class="ah-heading">
                <span class="ah-eyebrow">Explore More</span>
                <h2>More Safety & Protection Solutions</h2>
                <p>
                    Explore other protection solutions available
                    in our service catalogue.
                </p>
            </div>

            <div class="ah-related-grid">

                <a href="<?= e(nivas_url('/services/safety-nets')) ?>">
                    Safety Nets →
                </a>

                <a href="<?= e(nivas_url('/services/pigeon-nets')) ?>">
                    Pigeon Protection Nets →
                </a>

                <a href="<?= e(nivas_url('/services/invisible-grills')) ?>">
                    Invisible Grills →
                </a>

                <a href="<?= e(nivas_url('/services/ac-duct-protection')) ?>">
                    Duct Protection Nets →
                </a>

                <a href="<?= e(nivas_url('/services/sports-nets')) ?>">
                    Sports Nets →
                </a>

            </div>
        </div>
    </section>

    <!-- QUOTE FORM -->
    <section class="ah-section ah-quote-section" id="ahmedabad-quote">
        <div class="ah-container">

            <div class="ah-heading">
                <span class="ah-eyebrow">Start Your Enquiry</span>
                <h2>Get a Balcony Safety Net Quote in Ahmedabad</h2>
                <p>
                    Tell us your locality, balcony dimensions and
                    preferred net material. Our team will review
                    availability and quotation requirements.
                </p>
            </div>

            <div class="ah-quote-wrap">
                <?php
                nivas_render_quote_widget(
                    $enquiryResult,
                    'Safety Nets',
                    'Ahmedabad',
                    [
                        'heading' => 'Request Your Ahmedabad Quote',
                        'intro' => 'Share your contact details and project requirements. Our team will review your enquiry.',
                        'submit_label' => 'Request Ahmedabad Quote',
                    ]
                );
                ?>
            </div>

        </div>
    </section>

</div>


<script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.ah-page');
    if (!page) return;

    const groups = [
        '.ah-heading',
        '.ah-intro-visual',
        '.ah-intro-copy',
        '.ah-info-item',
        '.ah-service-card',
        '.ah-material-card',
        '.ah-process-card',
        '.ah-locality-box',
        '.ah-price-panel',
        '.ah-faq-list',
        '.ah-related-grid',
        '.ah-quote-wrap'
    ];

    const elements = page.querySelectorAll(groups.join(','));

    elements.forEach(function (element, index) {
        element.classList.add('ah-reveal');
        element.style.transitionDelay = (index % 4) * 100 + 'ms';
    });

    if (!('IntersectionObserver' in window)) {
        elements.forEach(el => el.classList.add('ah-visible'));
        return;
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('ah-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -35px 0px'
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.ah-page');
    if (!page) return;

    const groups = [
        '.ah-heading',
        '.ah-intro-visual',
        '.ah-intro-copy',
        '.ah-info-item',
        '.ah-service-card',
        '.ah-material-card',
        '.ah-process-card',
        '.ah-locality-box',
        '.ah-price-panel',
        '.ah-faq-list',
        '.ah-related-grid',
        '.ah-quote-wrap'
    ];

    const elements = page.querySelectorAll(groups.join(','));

    elements.forEach(function (element, index) {
        element.classList.add('ah-reveal');
        element.style.transitionDelay = (index % 4) * 100 + 'ms';
    });

    if (!('IntersectionObserver' in window)) {
        elements.forEach(el => el.classList.add('ah-visible'));
        return;
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('ah-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -35px 0px'
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });

});
</script>
