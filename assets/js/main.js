/**
 * Invisiline Invisible Grills & Safety Nets — Lightweight Vanilla Interactive & Animation Script
 * Handles: Mobile navigation, Smart Quote Area Estimator, WhatsApp Quote Composer,
 * Projects Gallery filtering, Scroll Reveal animations, Hero Counters & Video Control.
 */
document.addEventListener('DOMContentLoaded', function() {
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Sticky Header Scroll Elevation
    var header = document.getElementById('site-header');
    if (header) {
        var onScroll = function() {
            if (window.scrollY > 18) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        };
        window.addEventListener('scroll', onScroll, {
            passive: true
        });
        onScroll();
    }

    // 2. Hero Awareness Video Controls & Accessibility
    var heroVideo = document.getElementById('hero-awareness-video');
    var videoToggle = document.getElementById('hero-video-toggle');
    if (heroVideo && videoToggle) {
        var labelEl = videoToggle.querySelector('.vt-label');
        var syncBtn = function(paused) {
            videoToggle.classList.toggle('is-paused', paused);
            videoToggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
            videoToggle.setAttribute('aria-label', paused ? 'Play awareness video' : 'Pause awareness video');
            if (labelEl) labelEl.textContent = paused ? 'Play' : 'Pause';
        };

        if (prefersReduced) {
            heroVideo.pause();
            syncBtn(true);
        } else {
            heroVideo.defaultMuted = true;
            heroVideo.muted = true;
            if (heroVideo.paused) {
                var autoPlayPromise = heroVideo.play();
                if (autoPlayPromise && typeof autoPlayPromise.catch === 'function') {
                    autoPlayPromise.catch(function() {
                        syncBtn(true);
                    });
                }
            }
            syncBtn(heroVideo.paused);
        }

        videoToggle.addEventListener('click', function() {
            if (heroVideo.paused) {
                var playPromise = heroVideo.play();
                if (playPromise && typeof playPromise.catch === 'function') {
                    playPromise.catch(function() {});
                }
                syncBtn(false);
            } else {
                heroVideo.pause();
                syncBtn(true);
            }
        });

        heroVideo.addEventListener('play', function() {
            syncBtn(false);
        });
        heroVideo.addEventListener('pause', function() {
            syncBtn(true);
        });
    }

    // 3. Animated Hero Metric Counters
    var counterEls = document.querySelectorAll('[data-counter]');
    if (counterEls.length) {
        counterEls.forEach(function(el) {
            var target = parseInt(el.getAttribute('data-counter') || '0', 10);
            var suffix = el.getAttribute('data-suffix') || '';
            if (prefersReduced || !target) {
                el.textContent = target + suffix;
                return;
            }
            var startTs = null;
            var dur = 950;
            var tick = function(ts) {
                if (!startTs) startTs = ts;
                var p = Math.min(1, (ts - startTs) / dur);
                var eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.max(1, Math.round(eased * target)) + suffix;
                if (p < 1) {
                    window.requestAnimationFrame(tick);
                } else {
                    el.textContent = target + suffix;
                }
            };
            window.requestAnimationFrame(tick);
        });
    }

    // 4. Scroll-Triggered Reveal Animations
    var revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length) {
        if (prefersReduced || !('IntersectionObserver' in window)) {
            revealEls.forEach(function(el) {
                el.classList.add('is-visible');
            });
        } else {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -36px 0px'
            });

            revealEls.forEach(function(el) {
                observer.observe(el);
            });
        }
    }

    // 5. Accessible Mobile & Tablet Navigation Drawer
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.getElementById('primary-nav');
    var dropdownWrap = nav ? nav.querySelector('.nav-dropdown') : null;
    var submenuToggle = nav ? nav.querySelector('.nav-submenu-toggle') : null;
    var siteHeader = document.getElementById('site-header');

    function setMenuOpen(open) {
        if (!toggle || !nav) return;
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('nav-drawer-open', open);
        if (!open && dropdownWrap && submenuToggle && window.innerWidth <= 1024) {
            dropdownWrap.classList.remove('is-open');
            submenuToggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (toggle && nav) {
        toggle.addEventListener('click', function() {
            setMenuOpen(!nav.classList.contains('is-open'));
        });

        if (submenuToggle && dropdownWrap) {
            submenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var subOpen = dropdownWrap.classList.toggle('is-open');
                submenuToggle.setAttribute('aria-expanded', subOpen ? 'true' : 'false');
            });
        }

        nav.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 1024) {
                    setMenuOpen(false);
                }
            });
        });

        document.addEventListener('click', function(e) {
            if (nav.classList.contains('is-open') && siteHeader && !siteHeader.contains(e.target)) {
                setMenuOpen(false);
            }
            if (window.innerWidth > 1024 && dropdownWrap && dropdownWrap.classList.contains('is-open') && !dropdownWrap.contains(e.target)) {
                dropdownWrap.classList.remove('is-open');
                if (submenuToggle) submenuToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (nav.classList.contains('is-open')) {
                    setMenuOpen(false);
                    toggle.focus();
                } else if (dropdownWrap && dropdownWrap.classList.contains('is-open')) {
                    dropdownWrap.classList.remove('is-open');
                    if (submenuToggle) {
                        submenuToggle.setAttribute('aria-expanded', 'false');
                        submenuToggle.focus();
                    }
                }
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024 && nav.classList.contains('is-open')) {
                setMenuOpen(false);
            }
        });
    }

    // 6. Smart Quote & Area Estimator + Dynamic Sub-services + WhatsApp Composer
    var quoteCard = document.getElementById('quote-estimator');
    if (quoteCard) {
        var subServiceData = {};
        try {
            subServiceData = JSON.parse(quoteCard.getAttribute('data-subservices') || '{}');
        } catch (e) {
            subServiceData = {};
        }

        var serviceSel = document.getElementById('q_service');
        var subSel = document.getElementById('q_sub_service');
        var widthInput = document.getElementById('q_width');
        var heightInput = document.getElementById('q_height');
        var areaDisplay = document.getElementById('q_area_display');
        var waBtn = document.getElementById('q_whatsapp_btn');

        function populateSubServices() {
            if (!serviceSel || !subSel) return;
            var selectedSvc = serviceSel.value;
            var initialSub = subSel.getAttribute('data-initial') || '';
            var options = subServiceData[selectedSvc] || [];

            subSel.innerHTML = '';
            var defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = options.length ? 'All / Recommend best option' : 'General / Not sure yet';
            subSel.appendChild(defaultOpt);

            options.forEach(function(item) {
                var opt = document.createElement('option');
                opt.value = item;
                opt.textContent = item;
                if (initialSub && initialSub === item) {
                    opt.selected = true;
                }
                subSel.appendChild(opt);
            });
            subSel.setAttribute('data-initial', '');
        }

        function updateAreaAndWhatsApp() {
            var w = parseFloat(widthInput && widthInput.value ? widthInput.value : '0');
            var h = parseFloat(heightInput && heightInput.value ? heightInput.value : '0');
            var areaText = '-- sq. ft.';

            if (w > 0 && h > 0) {
                var sqft = Math.round(w * h * 10) / 10;
                areaText = sqft + ' sq. ft.';
            }
            if (areaDisplay) {
                areaDisplay.textContent = areaText;
            }

            if (waBtn) {
                var baseWa = waBtn.getAttribute('data-base-wa') || 'https://wa.me/918374718353';
                var brandName = waBtn.getAttribute('data-brand-name') || 'Invisiline Invisible Grills & Safety Nets';
                var name = (document.getElementById('q_name') || {}).value || '';
                var phone = (document.getElementById('q_phone') || {}).value || '';
                var svc = (serviceSel || {}).value || 'Safety Nets / Invisible Grills';
                var sub = (subSel || {}).value || '';
                var mode = (document.getElementById('q_work_mode') || {}).value || '';
                var prop = (document.getElementById('q_property') || {}).value || '';
                var city = (document.getElementById('q_city') || {}).value || '';
                var details = (document.getElementById('q_details') || {}).value || '';

                var lines = [
                    'Hello ' + brandName + ', I would like a free quote:',
                    'Service: ' + svc + (sub ? ' (' + sub + ')' : ''),
                    'Requirement: ' + mode,
                    'Property: ' + prop
                ];
                if (city) lines.push('City: ' + city);
                if (w > 0 && h > 0) lines.push('Approx Dimensions: ' + w + ' ft x ' + h + ' ft (' + areaText + ')');
                if (name) lines.push('Name: ' + name);
                if (phone) lines.push('Phone: ' + phone);
                if (details) lines.push('Notes: ' + details);

                waBtn.href = baseWa + '?text=' + encodeURIComponent(lines.join('\n'));
            }
        }

        if (serviceSel) {
            serviceSel.addEventListener('change', function() {
                populateSubServices();
                updateAreaAndWhatsApp();
            });
        }

        ['q_name', 'q_phone', 'q_sub_service', 'q_work_mode', 'q_property', 'q_city', 'q_width', 'q_height', 'q_details'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updateAreaAndWhatsApp);
                el.addEventListener('change', updateAreaAndWhatsApp);
            }
        });

        populateSubServices();
        updateAreaAndWhatsApp();
    }

    // 7. Projects Gallery Category Filter
    var filterButtons = document.querySelectorAll('.filter-btn');
    var galleryCards = document.querySelectorAll('[data-gallery-grid] .gallery-card');

    if (filterButtons.length && galleryCards.length) {
        filterButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var filter = btn.getAttribute('data-filter');
                filterButtons.forEach(function(b) {
                    b.classList.remove('is-active');
                });
                btn.classList.add('is-active');

                galleryCards.forEach(function(card) {
                    var cat = card.getAttribute('data-category');
                    if (filter === 'all' || cat === filter) {
                        card.classList.remove('is-hidden');
                        card.classList.add('is-visible');
                    } else {
                        card.classList.add('is-hidden');
                    }
                });
            });
        });
    }

    // 7B. Media Gallery Dual Filter (Service Category + Photos/Videos) & Lightbox
    var galleryRoot = document.querySelector('[data-gallery-categories]') || document.querySelector('[data-media-gallery-grid]');
    var galleryToolbar = document.querySelector('[data-gallery-toolbar]');
    if (galleryRoot && galleryToolbar) {
        var activeMediaKind = 'all';
        var activeCategory = 'all';
        var mediaBtns = galleryToolbar.querySelectorAll('[data-media-filter]');
        var catBtns = galleryToolbar.querySelectorAll('[data-cat-filter]');
        var catSections = document.querySelectorAll('[data-category-section]');
        var mediaCards = galleryRoot.querySelectorAll('.gallery-card');
        var emptyNotice = document.getElementById('gallery-empty-state');

        function applyGalleryFilters() {
            var visibleCount = 0;
            if (catSections.length > 0) {
                catSections.forEach(function(section) {
                    var secSlug = section.getAttribute('data-category-section') || '';
                    var matchSecCat = (activeCategory === 'all' || secSlug === activeCategory);
                    var secCards = section.querySelectorAll('.gallery-card');
                    var secVisible = 0;

                    secCards.forEach(function(card) {
                        var mk = card.getAttribute('data-media-kind') || '';
                        var matchMedia = (activeMediaKind === 'all' || mk === activeMediaKind);
                        if (matchSecCat && matchMedia) {
                            card.classList.remove('is-hidden');
                            card.classList.add('is-visible');
                            secVisible += 1;
                            visibleCount += 1;
                        } else {
                            card.classList.add('is-hidden');
                        }
                    });

                    var countBadge = section.querySelector('[data-cat-count]');
                    if (countBadge) {
                        countBadge.textContent = String(secVisible);
                    }
                    section.classList.toggle('is-hidden', secVisible === 0);
                });
            } else {
                mediaCards.forEach(function(card) {
                    var mk = card.getAttribute('data-media-kind') || '';
                    var cat = card.getAttribute('data-category') || '';
                    var matchMedia = (activeMediaKind === 'all' || mk === activeMediaKind);
                    var matchCat = (activeCategory === 'all' || cat === activeCategory);
                    if (matchMedia && matchCat) {
                        card.classList.remove('is-hidden');
                        card.classList.add('is-visible');
                        visibleCount += 1;
                    } else {
                        card.classList.add('is-hidden');
                    }
                });
            }
            if (emptyNotice) {
                emptyNotice.classList.toggle('is-hidden', visibleCount > 0);
            }
        }

        mediaBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                activeMediaKind = btn.getAttribute('data-media-filter') || 'all';
                mediaBtns.forEach(function(b) {
                    b.classList.remove('is-active');
                });
                btn.classList.add('is-active');
                applyGalleryFilters();
            });
        });

        catBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                activeCategory = btn.getAttribute('data-cat-filter') || 'all';
                catBtns.forEach(function(b) {
                    b.classList.remove('is-active');
                });
                btn.classList.add('is-active');
                applyGalleryFilters();
            });
        });
    }

    var lightbox = document.getElementById('gallery-lightbox');
    if (lightbox) {
        var lbImg = document.getElementById('lightbox-img');
        var lbTitle = document.getElementById('lightbox-title');
        var lbDesc = document.getElementById('lightbox-desc');
        var lbWa = document.getElementById('lightbox-wa-btn');
        var lbClose = document.getElementById('lightbox-close-btn');
        var lastTrigger = null;

        function closeLightbox() {
            lightbox.setAttribute('hidden', '');
            document.body.classList.remove('nav-drawer-open');
            if (lbImg) lbImg.src = '';
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
        }

        document.querySelectorAll('[data-lightbox-src]').forEach(function(trigger) {
            trigger.addEventListener('click', function() {
                lastTrigger = trigger;
                if (lbImg) {
                    lbImg.src = trigger.getAttribute('data-lightbox-src') || '';
                    lbImg.alt = trigger.getAttribute('data-lightbox-title') || '';
                }
                if (lbTitle) lbTitle.textContent = trigger.getAttribute('data-lightbox-title') || '';
                if (lbDesc) lbDesc.textContent = trigger.getAttribute('data-lightbox-caption') || '';
                if (lbWa) {
                    var waUrl = trigger.getAttribute('data-lightbox-wa');
                    if (waUrl) lbWa.href = waUrl;
                }
                lightbox.removeAttribute('hidden');
                document.body.classList.add('nav-drawer-open');
                if (lbClose) lbClose.focus();
            });
        });

        lightbox.querySelectorAll('[data-lightbox-close]').forEach(function(el) {
            el.addEventListener('click', closeLightbox);
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !lightbox.hasAttribute('hidden')) {
                closeLightbox();
            }
        });
    }

    // 8. Privacy-Safe GA4 Analytics & Conversion Event Tracking (Zero PII)
    function nivasTrack(eventName, params) {
        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, params || {});
        }
    }

    var pageEventEl = document.querySelector('[data-page-event]');
    if (pageEventEl) {
        var evtName = pageEventEl.getAttribute('data-page-event');
        if (evtName === 'view_service') {
            nivasTrack('view_service', {
                service_slug: pageEventEl.getAttribute('data-service-slug') || ''
            });
        } else if (evtName === 'view_location') {
            nivasTrack('view_location', {
                location_slug: pageEventEl.getAttribute('data-location-slug') || ''
            });
        }
    }

    var leadBanner = document.querySelector('[data-lead-success="1"]');
    if (leadBanner) {
        nivasTrack('generate_lead', {
            currency: 'INR',
            value: 0,
            lead_source: 'website',
            service_type: leadBanner.getAttribute('data-lead-service') || 'general',
            work_mode: leadBanner.getAttribute('data-lead-mode') || ''
        });
    }

    var quoteFormEl = document.querySelector('#quote-estimator form');
    if (quoteFormEl) {
        var formStarted = false;
        quoteFormEl.addEventListener('focusin', function() {
            if (!formStarted) {
                formStarted = true;
                nivasTrack('form_start', {
                    form_id: 'quote_estimator'
                });
            }
        });
        quoteFormEl.addEventListener('submit', function() {
            var svcField = document.getElementById('q_service');
            nivasTrack('form_submit', {
                form_id: 'quote_estimator',
                service_type: svcField && svcField.value ? svcField.value : 'unspecified'
            });
        });
    }

    var photoInput = document.getElementById('q_photo');
    if (photoInput) {
        photoInput.addEventListener('change', function() {
            if (photoInput.files && photoInput.files.length > 0) {
                nivasTrack('upload_project_photo', {
                    page_location: window.location.pathname
                });
            }
        });
    }

    document.addEventListener('click', function(e) {
        var anchor = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!anchor) return;
        var href = anchor.getAttribute('href') || '';
        if (href.indexOf('https://wa.me/') === 0) {
            nivasTrack('click_whatsapp', {
                page_location: window.location.pathname
            });
        } else if (href.indexOf('tel:') === 0) {
            nivasTrack('click_call', {
                page_location: window.location.pathname
            });
        } else if (href.indexOf('mailto:') === 0) {
            nivasTrack('click_email', {
                page_location: window.location.pathname
            });
        }
    });
});