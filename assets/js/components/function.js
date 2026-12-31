import Swiper from 'swiper';
import { Pagination, Navigation, Autoplay, EffectFade, Keyboard, Thumbs } from 'swiper/modules';
import { CountUp } from 'countup.js';

(function ($) {
    "use strict";

    /**
     * Search Modal interaction module
     */
    const modalSearch = () => {
        const btnSearch = document.getElementById('btn_search');
        const modal = document.getElementById('search-modal');

        if (!btnSearch || !modal) return;

        const btnClose = modal.querySelector('.search-modal__close');
        const overlay = modal.querySelector('.search-modal__overlay');
        const input = modal.querySelector('.search-modal__input');
        const clearBtn = modal.querySelector('.search-modal__clear');
        const chips = modal.querySelectorAll('.search-modal__chip');
        const form = modal.querySelector('.search-modal__form');

        const syncClearButton = () => {
            if (!clearBtn || !input) return;
            clearBtn.hidden = input.value.trim().length === 0;
        };

        let isOpen = false;
        let lastFocusedElement = null;

        // Ensure ARIA setup on trigger button
        btnSearch.setAttribute('aria-controls', 'search-modal');
        btnSearch.setAttribute('aria-haspopup', 'dialog');
        btnSearch.setAttribute('aria-expanded', 'false');

        const openModal = () => {
            if (isOpen) return;
            isOpen = true;
            lastFocusedElement = document.activeElement;

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            btnSearch.setAttribute('aria-expanded', 'true');
            document.body.classList.add('search-modal-open');
            syncClearButton();

            // Shift focus to search input after modal is visible
            setTimeout(() => {
                if (input) {
                    input.focus();
                    if (input.value) {
                        input.select();
                    }
                }
            }, 60);
        };

        const closeModal = () => {
            if (!isOpen) return;
            isOpen = false;

            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            btnSearch.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('search-modal-open');

            // Return focus to search button or previous active element
            if (btnSearch && typeof btnSearch.focus === 'function') {
                btnSearch.focus();
            } else if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        };

        // Open modal on search button click
        btnSearch.addEventListener('click', (e) => {
            e.preventDefault();
            if (isOpen) {
                closeModal();
            } else {
                openModal();
            }
        });

        // Close modal on close button click
        if (btnClose) {
            btnClose.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal();
            });
        }

        // Input clear button & popular search chips
        if (input) {
            input.addEventListener('input', syncClearButton);
        }

        if (clearBtn && input) {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                input.value = '';
                syncClearButton();
                input.focus();
            });
        }

        if (chips.length && input && form) {
            chips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    const term = (chip.getAttribute('data-search-term') || '').trim();
                    if (!term) return;
                    input.value = term;
                    syncClearButton();
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                });
            });
        }

        // Close modal on overlay backdrop click
        if (overlay) {
            overlay.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal();
            });
        }

        // Close modal on clicking outer backdrop area
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Keyboard navigation: Escape key & Focus Trap
        document.addEventListener('keydown', (e) => {
            if (!isOpen) return;

            if (e.key === 'Escape' || e.key === 'Esc') {
                e.preventDefault();
                closeModal();
                return;
            }

            // Keyboard Focus Trap within modal dialog
            if (e.key === 'Tab') {
                const focusable = modal.querySelectorAll(
                    'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                );

                if (!focusable.length) return;

                const firstEl = focusable[0];
                const lastEl = focusable[focusable.length - 1];

                if (e.shiftKey) {
                    if (document.activeElement === firstEl) {
                        lastEl.focus();
                        e.preventDefault();
                    }
                } else {
                    if (document.activeElement === lastEl) {
                        firstEl.focus();
                        e.preventDefault();
                    }
                }
            }
        });

        // Search Form submit validation
        if (form) {
            form.addEventListener('submit', (e) => {
                if (input && !input.value.trim()) {
                    e.preventDefault();
                    input.focus();
                }
            });
        }
    };

    /**
     * Hero Section Swiper Slider
     */
    const heroSlider = () => {
        const sliderElements = document.querySelectorAll('.hero-section__sliders');
        if (!sliderElements.length) return;

        // Shared 5-second autoplay delay matching Ken Burns animation (5s)
        const AUTOPLAY_DELAY = 5000;

        sliderElements.forEach((sliderEl) => {
            // Guard: ensure each slider instance is initialized only once
            if (sliderEl.swiper || sliderEl.classList.contains('swiper-initialized')) {
                return;
            }

            const slides = sliderEl.querySelectorAll('.swiper-slide');
            const slideCount = slides.length;
            if (slideCount === 0) return;

            // Scope pagination and navigation to current slider instance or immediate parent section
            const container = sliderEl.closest('.hero-section') || sliderEl;
            const paginationEl = sliderEl.querySelector('.swiper-pagination') || container.querySelector('.swiper-pagination');
            const nextEl = sliderEl.querySelector('.hero-slider-nav-btn--next') || sliderEl.querySelector('.swiper-button-next') || container.querySelector('.swiper-button-next');
            const prevEl = sliderEl.querySelector('.hero-slider-nav-btn--prev') || sliderEl.querySelector('.swiper-button-prev') || container.querySelector('.swiper-button-prev');

            // Custom hero controls bar
            const controlsEl = sliderEl.querySelector('.hero-slider-controls') || container.querySelector('.hero-slider-controls');
            const currentEl = controlsEl ? controlsEl.querySelector('.hero-slider-controls__current') : null;
            const totalEl = controlsEl ? controlsEl.querySelector('.hero-slider-controls__total') : null;
            const titleEl = controlsEl ? controlsEl.querySelector('.hero-slider-controls__title') : null;
            const progressEl = controlsEl ? controlsEl.querySelector('.hero-slider-controls__progress') : null;
            let segmentEls = controlsEl ? controlsEl.querySelectorAll('.hero-slider-progress-segment') : [];

            const hasPagination = Boolean(paginationEl);
            const hasNavigation = Boolean(nextEl && prevEl);
            const isMultipleSlides = slideCount > 1;

            // If only one slide, safely hide controls if they exist in markup
            if (!isMultipleSlides) {
                if (controlsEl) controlsEl.style.display = 'none';
                if (paginationEl) paginationEl.style.display = 'none';
                if (nextEl) nextEl.style.display = 'none';
                if (prevEl) prevEl.style.display = 'none';
            }

            // Helper to get or create fill element
            const getFillElement = (seg) => {
                let fill = seg.querySelector('.hero-slider-progress-segment__fill');
                if (!fill) {
                    fill = document.createElement('span');
                    fill.className = 'hero-slider-progress-segment__fill';
                    seg.appendChild(fill);
                }
                return fill;
            };

            // Fallback: generate segments dynamically if progress container exists but no segments rendered
            if (progressEl && segmentEls.length === 0 && isMultipleSlides) {
                for (let i = 0; i < slideCount; i++) {
                    const seg = document.createElement('button');
                    seg.type = 'button';
                    seg.className = 'hero-slider-progress-segment' + (i === 0 ? ' is-active' : '');
                    seg.setAttribute('data-index', String(i));
                    seg.setAttribute('aria-label', `Go to slide ${i + 1}`);
                    if (i === 0) {
                        seg.setAttribute('aria-current', 'true');
                    }
                    const fill = document.createElement('span');
                    fill.className = 'hero-slider-progress-segment__fill';
                    seg.appendChild(fill);
                    progressEl.appendChild(seg);
                }
                segmentEls = progressEl.querySelectorAll('.hero-slider-progress-segment');
            }

            // Real-time Autoplay Progress handler
            const handleAutoplayProgress = (swiperInstance, timeLeft, percentage) => {
                if (!segmentEls.length || !isMultipleSlides) return;

                const realIdx = typeof swiperInstance.realIndex === 'number'
                    ? swiperInstance.realIndex
                    : swiperInstance.activeIndex;

                // percentage: timeLeft / delay (starts at 1 and approaches 0)
                let p = percentage;
                if (typeof p !== 'number') {
                    const delay = (swiperInstance.params && swiperInstance.params.autoplay && swiperInstance.params.autoplay.delay) || AUTOPLAY_DELAY;
                    p = typeof timeLeft === 'number' ? timeLeft / delay : 0;
                }

                const progress = Math.max(0, Math.min(1, 1 - p));
                const percentStr = (progress * 100).toFixed(2) + '%';

                const activeSeg = segmentEls[realIdx];
                if (activeSeg) {
                    const fill = getFillElement(activeSeg);
                    fill.style.width = percentStr;
                }
            };

            // Sync controls function
            const syncHeroControls = (swiperInstance) => {
                if (!controlsEl || !isMultipleSlides) return;

                const realIdx = typeof swiperInstance.realIndex === 'number'
                    ? swiperInstance.realIndex
                    : swiperInstance.activeIndex;

                // 1. Counter "01 / 04"
                if (currentEl) {
                    currentEl.textContent = String(realIdx + 1).padStart(2, '0');
                }
                if (totalEl) {
                    totalEl.textContent = String(slideCount).padStart(2, '0');
                }

                // 2. Slide Title
                const originalSlideEl = slides[realIdx] || null;
                const activeSlideEl = swiperInstance.slides && swiperInstance.slides[swiperInstance.activeIndex]
                    ? swiperInstance.slides[swiperInstance.activeIndex]
                    : null;

                if (titleEl) {
                    const slideTitle = (originalSlideEl && originalSlideEl.getAttribute('data-title'))
                        || (activeSlideEl && activeSlideEl.getAttribute('data-title'))
                        || '';

                    titleEl.textContent = slideTitle;
                }

                // 3. Restart Ken Burns animation on active slide image to synchronize with slide start
                if (activeSlideEl) {
                    const activeImg = activeSlideEl.querySelector('.hero-slider-item__bg img');
                    if (activeImg) {
                        activeImg.style.animation = 'none';
                        void activeImg.offsetWidth; // Trigger reflow to restart animation from 0s
                        activeImg.style.animation = '';
                    }
                }

                // 4. Segmented Progress
                const isAutoplayEnabled = Boolean(
                    swiperInstance.params &&
                    swiperInstance.params.autoplay &&
                    swiperInstance.params.autoplay !== false &&
                    swiperInstance.params.autoplay.enabled !== false
                );

                if (segmentEls.length) {
                    segmentEls.forEach((seg, idx) => {
                        const fill = getFillElement(seg);
                        seg.classList.remove('is-completed', 'is-active', 'is-upcoming');

                        if (idx < realIdx) {
                            seg.classList.add('is-completed');
                            seg.removeAttribute('aria-current');
                            fill.style.width = '100%';
                        } else if (idx === realIdx) {
                            seg.classList.add('is-active');
                            seg.setAttribute('aria-current', 'true');
                            fill.style.width = isAutoplayEnabled ? '0%' : '100%';
                        } else {
                            seg.classList.add('is-upcoming');
                            seg.removeAttribute('aria-current');
                            fill.style.width = '0%';
                        }
                    });
                }
            };

            // Build Swiper options
            const swiperOptions = {
                modules: [Pagination, Navigation, Autoplay, EffectFade, Keyboard],
                slidesPerView: 1,
                spaceBetween: 0,
                speed: 1000,
                watchSlidesProgress: true,
                grabCursor: isMultipleSlides,
                allowTouchMove: isMultipleSlides,
                loop: isMultipleSlides,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true,
                },
                autoplay: isMultipleSlides ? {
                    delay: AUTOPLAY_DELAY,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                } : false,
                keyboard: isMultipleSlides ? {
                    enabled: true,
                    onlyInViewport: true,
                } : false,
                pagination: hasPagination && isMultipleSlides ? {
                    el: paginationEl,
                    clickable: true,
                } : false,
                navigation: hasNavigation && isMultipleSlides ? {
                    nextEl: nextEl,
                    prevEl: prevEl,
                } : false,
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 0,
                    },
                    768: {
                        slidesPerView: 1,
                        spaceBetween: 0,
                    },
                    1200: {
                        slidesPerView: 1,
                        spaceBetween: 0,
                    },
                },
                on: {
                    init: function (swiperInstance) {
                        syncHeroControls(swiperInstance);
                    },
                    slideChange: function (swiperInstance) {
                        syncHeroControls(swiperInstance);
                    },
                    autoplayTimeLeft: function (swiperInstance, timeLeft, percentage) {
                        handleAutoplayProgress(swiperInstance, timeLeft, percentage);
                    },
                },
            };

            try {
                const swiper = new Swiper(sliderEl, swiperOptions);

                // Initial sync check
                syncHeroControls(swiper);

                // Progress segment click navigation
                if (segmentEls.length && isMultipleSlides) {
                    segmentEls.forEach((seg) => {
                        seg.addEventListener('click', (e) => {
                            e.preventDefault();
                            const targetIdx = parseInt(seg.getAttribute('data-index'), 10);
                            if (!isNaN(targetIdx) && swiper) {
                                if (swiper.params.loop) {
                                    swiper.slideToLoop(targetIdx);
                                } else {
                                    swiper.slideTo(targetIdx);
                                }
                            }
                        });
                    });
                }
            } catch (err) {
                console.error('[Hoi An Travel] Error initializing hero slider:', err);
            }
        });
    };

    /**
     * Destination Section Interactive List & Image Preview
     */
    const destinationPreview = () => {
        const section = document.querySelector('.destination-section');
        if (!section) return;

        const list = section.querySelector('.destination-section__list') || section.querySelector('#destinations-editorial-list');
        const previewCard = section.querySelector('.destination-preview-card') || section.querySelector('#destination-preview-card');

        if (!list || !previewCard) return;

        // Prevent duplicate listener registration
        if (list.dataset.previewInitialized === 'true') return;
        list.dataset.previewInitialized = 'true';

        const rows = Array.from(list.querySelectorAll('.destination-row'));
        if (!rows.length) return;

        const previewImg = previewCard.querySelector('.destination-preview-card__image') || previewCard.querySelector('#preview-image');
        const previewTitle = previewCard.querySelector('.destination-preview-card__title') || previewCard.querySelector('#preview-title');
        const previewBadge = previewCard.querySelector('.destination-preview-card__badge-count') || previewCard.querySelector('#preview-badge');
        const previewDesc = previewCard.querySelector('.destination-preview-card__desc') || previewCard.querySelector('#preview-desc');
        const previewCta = previewCard.querySelector('.destination-preview-card__cta') || previewCard.querySelector('#preview-cta');

        // Preload valid images in background for instant, zero-flicker transitions
        rows.forEach((row) => {
            const imgUrl = row.getAttribute('data-image');
            if (imgUrl && imgUrl.trim() !== '') {
                const preload = new Image();
                preload.src = imgUrl;
            }
        });

        // Helper to update active location and preview card
        const setActiveDestination = (targetRow, shouldFocus = false) => {
            if (!targetRow) return;

            // Update row active state & roving tabindex (WAI-ARIA Tabs)
            rows.forEach((row) => {
                const isSelected = (row === targetRow);
                row.classList.toggle('active', isSelected);
                row.classList.toggle('is-active', isSelected);
                row.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                row.setAttribute('tabindex', isSelected ? '0' : '-1');
            });

            const tabId = targetRow.getAttribute('id');
            if (tabId) {
                previewCard.setAttribute('aria-labelledby', tabId);
            }

            if (shouldFocus) {
                targetRow.focus();
            }

            const imageUrl = targetRow.getAttribute('data-image');
            const title = targetRow.getAttribute('data-title');
            const badge = targetRow.getAttribute('data-badge');
            const desc = targetRow.getAttribute('data-desc');
            const ctaText = targetRow.getAttribute('data-cta');
            const link = targetRow.getAttribute('data-link');

            // Only update preview image if location has a valid image URL
            if (previewImg && imageUrl && imageUrl.trim() !== '') {
                const currentSrc = previewImg.getAttribute('src');
                if (currentSrc !== imageUrl) {
                    previewImg.classList.add('is-transitioning');
                    const temp = new Image();
                    temp.onload = () => {
                        previewImg.src = imageUrl;
                        if (title) previewImg.alt = title;
                        requestAnimationFrame(() => {
                            previewImg.classList.remove('is-transitioning');
                        });
                    };
                    temp.onerror = () => {
                        previewImg.classList.remove('is-transitioning');
                    };
                    temp.src = imageUrl;
                }
            }

            // Update title
            if (previewTitle && title) {
                previewTitle.textContent = title;
            }

            // Update badge (e.g. "15 TOURS")
            if (previewBadge && badge) {
                previewBadge.textContent = badge;
            }

            // Update description
            if (previewDesc) {
                if (desc && desc.trim() !== '') {
                    previewDesc.textContent = desc;
                    previewDesc.style.display = '';
                } else {
                    previewDesc.textContent = '';
                    previewDesc.style.display = 'none';
                }
            }

            // Update CTA link & text
            if (previewCta) {
                if (ctaText && ctaText.trim() !== '') {
                    previewCta.textContent = ctaText;
                }
                if (link && link.trim() !== '') {
                    previewCta.href = link;
                }
            }
        };

        // Attach event listeners
        rows.forEach((row, index) => {
            // Desktop hover
            row.addEventListener('mouseenter', () => {
                setActiveDestination(row);
            });

            // Click / Tap (desktop & touch devices)
            row.addEventListener('click', (e) => {
                // If user clicks a direct anchor inside row (if any), allow natural link navigation
                if (e.target.closest('a')) return;
                setActiveDestination(row);
            });

            // Keyboard accessibility (WAI-ARIA Tabs: Arrows, Home, End, Enter, Space)
            row.addEventListener('keydown', (e) => {
                let nextIndex = null;

                switch (e.key) {
                    case 'ArrowDown':
                    case 'ArrowRight':
                        nextIndex = (index + 1) % rows.length;
                        break;
                    case 'ArrowUp':
                    case 'ArrowLeft':
                        nextIndex = (index - 1 + rows.length) % rows.length;
                        break;
                    case 'Home':
                        nextIndex = 0;
                        break;
                    case 'End':
                        nextIndex = rows.length - 1;
                        break;
                    case 'Enter':
                    case ' ':
                        e.preventDefault();
                        setActiveDestination(row);
                        return;
                    default:
                        return;
                }

                if (nextIndex !== null && rows[nextIndex]) {
                    e.preventDefault();
                    setActiveDestination(rows[nextIndex], true);
                }
            });
        });

        // Initialize from first row (or row marked active)
        const initialRow = rows.find((r) => r.classList.contains('active') || r.classList.contains('is-active')) || rows[0];
        if (initialRow) {
            setActiveDestination(initialRow);
        }
    };

    /**
     * Tours Section Swiper Carousel
     */
    const tourSwiper = () => {
        const swiperElements = document.querySelectorAll('.tour-swiper');
        if (!swiperElements.length) return;

        const updateCounter = (swiper) => {
            const current = String(swiper.realIndex + 1).padStart(2, '0');
            const total = String(swiper.slides.length).padStart(2, '0');
            const container = swiper.el.closest('.tours-section') || document;
            const counterEl = container.querySelector('.tour-swiper-counter') || document.querySelector('.tour-swiper-counter');
            if (counterEl) {
                counterEl.textContent = `${current} / ${total}`;
            }
        };

        swiperElements.forEach((el) => {
            if (el.swiper || el.classList.contains('swiper-initialized')) return;

            const container = el.closest('.tours-section') || el;
            const nextEl = container.querySelector('.tour-swiper-next') || '.tour-swiper-next';
            const prevEl = container.querySelector('.tour-swiper-prev') || '.tour-swiper-prev';

            try {
                new Swiper(el, {
                    modules: [Navigation],
                    slidesPerView: 1.15,
                    spaceBetween: 16,
                    speed: 600,
                    grabCursor: true,
                    watchOverflow: true,
                    loop: true,
                    navigation: {
                        nextEl: nextEl,
                        prevEl: prevEl,
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2.1,
                            spaceBetween: 20,
                        },
                        1024: {
                            slidesPerView: 3.25, // Preserves the exact 3-full-card + 1-peek-in desktop layout
                            spaceBetween: 24,
                        },
                    },
                    on: {
                        init: function () {
                            updateCounter(this);
                        },
                        slideChange: function () {
                            updateCounter(this);
                        },
                    },
                });
            } catch (err) {
                console.error('[Hoi An Travel] Error initializing tour swiper:', err);
            }
        });
    };

    /**
     * Home Page Cars Section Mobile Carousel (< 576px)
     * Activates Swiper on mobile viewports and cleanly destroys it on tablet/desktop
     * so the CSS grid layout remains untouched above 576px.
     */
    const carsMobileSwiper = () => {
        const swiperEls = document.querySelectorAll('.cars-section__swiper');
        if (!swiperEls.length) return;

        const mobileQuery = window.matchMedia('(max-width: 575.98px)');

        const syncCarsSwiper = () => {
            swiperEls.forEach((el) => {
                if (mobileQuery.matches) {
                    if (el.swiper) return;

                    const paginationEl = el.querySelector('.cars-section__pagination');

                    try {
                        new Swiper(el, {
                            modules: [Pagination],
                            slidesPerView: 1.15,
                            spaceBetween: 16,
                            speed: 600,
                            grabCursor: true,
                            watchOverflow: true,
                            pagination: paginationEl ? {
                                el: paginationEl,
                                clickable: true,
                            } : false,
                        });
                    } catch (err) {
                        console.error('[Hoi An Travel] Error initializing cars mobile swiper:', err);
                    }
                } else if (el.swiper) {
                    el.swiper.destroy(true, true);
                }
            });
        };

        syncCarsSwiper();

        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', syncCarsSwiper);
        } else if (typeof mobileQuery.addListener === 'function') {
            mobileQuery.addListener(syncCarsSwiper);
        }
    };

    /**
     * HA Media Section & Lightbox Integration
     * Matches Single Tour Gallery Fancybox 5.0 lightbox capability across
     * `.blog-about-section__media` and `.ha-media-carousel-section__media`.
     */
    const haMediaCarousel = () => {
        if (typeof window.Fancybox === 'undefined' || typeof window.Fancybox.bind !== 'function') {
            return;
        }

        const lightboxOptions = {
            dragToClose: true,
            closeButton: 'top',
            Images: {
                zoom: true,
            },
            Toolbar: {
                display: {
                    left: ['infobar'],
                    middle: [],
                    right: ['iterateZoom', 'slideshow', 'fullscreen', 'close'],
                },
            },
            Thumbs: false,
            keyboard: {
                Escape: 'close',
                Delete: 'close',
                Backspace: 'close',
                PageUp: 'next',
                PageDown: 'prev',
                ArrowUp: 'next',
                ArrowDown: 'prev',
                ArrowRight: 'next',
                ArrowLeft: 'prev',
            },
        };

        // Bind explicit Fancybox triggers (Single-pass declarative gallery items)
        window.Fancybox.bind('[data-fancybox="ha-media-gallery"]', lightboxOptions);

        // Delegated fallback for any `.blog-about-section__media` or `.ha-media-carousel-section__media`
        // images without `[data-fancybox]` (including dynamically rendered or carousel slides)
        if (document.documentElement.dataset.haMediaLightboxBound === '1') {
            return;
        }
        document.documentElement.dataset.haMediaLightboxBound = '1';

        const resolveBestImageUrl = (img) => {
            if (!img) return '';
            const explicitUrl = img.getAttribute('data-full-src') || img.getAttribute('data-large-src') || img.getAttribute('data-src');
            if (explicitUrl) return explicitUrl;

            const parentLink = img.closest('a[href]');
            if (parentLink) {
                const href = parentLink.getAttribute('href') || '';
                if (/\.(jpe?g|png|webp|avif|gif)(\?.*)?$/i.test(href)) {
                    return href;
                }
            }

            const srcset = img.getAttribute('srcset');
            if (srcset) {
                let bestUrl = '';
                let bestWidth = 0;
                srcset.split(',').forEach((entry) => {
                    const parts = entry.trim().split(/\s+/);
                    const url = parts[0];
                    const width = parts[1] && parts[1].endsWith('w') ? parseInt(parts[1], 10) : 0;
                    if (url && width >= bestWidth) {
                        bestWidth = width;
                        bestUrl = url;
                    }
                });
                if (bestUrl) return bestUrl;
            }

            return img.currentSrc || img.getAttribute('src') || '';
        };

        const isValidLightboxImage = (img) => {
            if (!img || img.tagName !== 'IMG') return false;
            const src = img.currentSrc || img.getAttribute('src') || '';
            if (!src || src.startsWith('data:image/svg+xml')) return false;
            if (img.classList.contains('placeholder') || img.dataset.placeholder === 'true') return false;
            if (img.complete && img.naturalWidth === 0) return false;
            return true;
        };

        document.addEventListener('click', (e) => {
            const mediaContainer = e.target.closest('.blog-about-section__media, .ha-media-carousel-section__media');
            if (!mediaContainer) return;

            // Skip Swiper navigation/pagination controls or items already bound by Fancybox
            if (e.target.closest('.swiper-button-prev, .swiper-button-next, .swiper-pagination, [data-fancybox]')) {
                return;
            }

            const clickedImg = e.target.tagName === 'IMG'
                ? e.target
                : e.target.closest('a, .swiper-slide, .blog-about-collage__item')?.querySelector('img');

            if (!isValidLightboxImage(clickedImg)) return;

            const parentLink = clickedImg.closest('a');
            if (parentLink) {
                e.preventDefault();
            }

            const allImgs = Array.from(mediaContainer.querySelectorAll('img')).filter((img) => {
                return !img.closest('.swiper-slide-duplicate') && isValidLightboxImage(img);
            });

            const slides = [];
            let startIndex = 0;
            allImgs.forEach((img) => {
                const src = resolveBestImageUrl(img);
                if (!src) return;
                if (img === clickedImg) {
                    startIndex = slides.length;
                }
                slides.push({
                    src,
                    type: 'image',
                    caption: img.getAttribute('alt') || '',
                });
            });

            if (slides.length && typeof window.Fancybox.show === 'function') {
                window.Fancybox.show(slides, {
                    ...lightboxOptions,
                    startIndex,
                });
            }
        });
    };

    /**
     * FAQ Accordion Interaction Module
     * Handles accessible toggling, keyboard navigation, and smooth accordion animation
     * for all .faqs-list and .faq-item elements across the site.
     */
    const initFaqAccordion = () => {
        $(document).on('click', '.faq-item__question', function (e) {
            e.preventDefault();
            const $trigger = $(this);
            const $item = $trigger.closest('.faq-item');
            const $list = $item.closest('.faqs-list');
            const isCurrentlyActive = $item.hasClass('is-active');

            // Close sibling items in the same container for clean accordion UX
            if ($list.length) {
                $list.find('.faq-item.is-active').not($item).each(function () {
                    $(this).removeClass('is-active');
                    $(this).find('.faq-item__question').attr('aria-expanded', 'false');
                });
            }

            // Toggle current item
            if (isCurrentlyActive) {
                $item.removeClass('is-active');
                $trigger.attr('aria-expanded', 'false');
            } else {
                $item.addClass('is-active');
                $trigger.attr('aria-expanded', 'true');
            }
        });

        // Keyboard accessibility for non-button triggers (Enter and Space)
        $(document).on('keydown', '.faq-item__question[role="button"], div.faq-item__question', function (e) {
            if (e.key === 'Enter' || e.key === ' ' || e.keyCode === 13 || e.keyCode === 32) {
                e.preventDefault();
                $(this).trigger('click');
            }
        });
    };

    /**
     * Single Tour Gallery Lightbox (Fancybox 5 integration)
     * Handles keyboard navigation (Escape, arrows), swipe gestures, zoom,
     * infobar counter, and mobile CTA trigger.
     */
    const initTourGalleryLightbox = () => {
        if (typeof window.Fancybox !== 'undefined') {
            window.Fancybox.bind('[data-fancybox="tour-gallery"]', {
                dragToClose: true,
                closeButton: 'top',
                Images: {
                    zoom: true,
                },
                Toolbar: {
                    display: {
                        left: ['infobar'],
                        middle: [],
                        right: ['iterateZoom', 'slideshow', 'fullscreen', 'close'],
                    },
                },
                Thumbs: false,
                keyboard: {
                    Escape: 'close',
                    Delete: 'close',
                    Backspace: 'close',
                    PageUp: 'next',
                    PageDown: 'prev',
                    ArrowUp: 'next',
                    ArrowDown: 'prev',
                    ArrowRight: 'next',
                    ArrowLeft: 'prev',
                },
            });
        }

        // Delegate mobile CTA or other custom buttons to open gallery album
        $(document).on('click', '[data-gallery-trigger]', function (e) {
            e.preventDefault();
            const firstGalleryItem = document.querySelector('[data-fancybox="tour-gallery"]');
            if (firstGalleryItem) {
                firstGalleryItem.click();
            }
        });
    };

    /**
     * Sticky In-Page Anchor Navigation Bar (ha-anchor-nav / single-tour-nav)
     * Handles smooth scrolling with sticky header offset, active state updating (ScrollSpy),
     * and horizontal scroll centering on mobile/tablet.
     */
    const initAnchorNav = () => {
        const nav = document.getElementById('ha-anchor-nav') || document.querySelector('.single-tour-nav');
        if (!nav) return;

        const links = nav.querySelectorAll('.single-tour-nav__link');
        if (!links.length) return;

        // Collect valid section elements
        const sectionMap = [];
        links.forEach((link) => {
            const href = link.getAttribute('href');
            if (href && href.startsWith('#') && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    sectionMap.push({
                        id: href.substring(1),
                        element: target,
                        link: link,
                    });
                }
            }
        });

        if (!sectionMap.length) return;

        let isClickScrolling = false;
        let clickTimer = null;

        const setActiveLink = (activeLink) => {
            if (!activeLink) return;
            links.forEach((l) => l.classList.remove('is-active'));
            activeLink.classList.add('is-active');

            // Scroll the horizontal nav container to keep active link centered on mobile
            const parentItem = activeLink.closest('.single-tour-nav__item') || activeLink;
            const list = nav.querySelector('.single-tour-nav__list');
            if (list) {
                const itemLeft = parentItem.offsetLeft;
                const itemWidth = parentItem.offsetWidth;
                const listWidth = list.offsetWidth;
                const targetScrollLeft = itemLeft - (listWidth / 2) + (itemWidth / 2);
                list.scrollTo({ left: Math.max(0, targetScrollLeft), behavior: 'smooth' });
            }
        };

        // Click handler for smooth scroll with proper offset
        links.forEach((link) => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || !href.startsWith('#')) return;

                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    isClickScrolling = true;
                    setActiveLink(this);

                    const adminBar = document.getElementById('wpadminbar');
                    const adminBarHeight = adminBar ? adminBar.offsetHeight : 0;
                    const navHeight = nav.offsetHeight || 50;
                    const extraPadding = 15;
                    const totalOffset = adminBarHeight + navHeight + extraPadding;

                    const elementTop = target.getBoundingClientRect().top + window.pageYOffset;
                    const targetScrollTop = elementTop - totalOffset;

                    window.scrollTo({
                        top: Math.max(0, targetScrollTop),
                        behavior: 'smooth',
                    });

                    clearTimeout(clickTimer);
                    clickTimer = setTimeout(() => {
                        isClickScrolling = false;
                    }, 800);
                }
            });
        });

        // ScrollSpy observer / position checker
        const updateScrollSpy = () => {
            if (isClickScrolling) return;

            const adminBar = document.getElementById('wpadminbar');
            const adminBarHeight = adminBar ? adminBar.offsetHeight : 0;
            const navHeight = nav.offsetHeight || 50;
            const threshold = adminBarHeight + navHeight + 80;

            let currentActive = null;

            for (let i = 0; i < sectionMap.length; i++) {
                const sec = sectionMap[i];
                const rect = sec.element.getBoundingClientRect();
                // If section top has reached or passed threshold
                if (rect.top <= threshold) {
                    currentActive = sec;
                }
            }

            // Fallback to first section if scrolled near the top of the container
            if (!currentActive && sectionMap.length > 0) {
                const firstRect = sectionMap[0].element.getBoundingClientRect();
                if (firstRect.top <= window.innerHeight * 0.5) {
                    currentActive = sectionMap[0];
                }
            }

            if (currentActive) {
                setActiveLink(currentActive.link);
            }
        };

        let ticking = false;
        window.addEventListener(
            'scroll',
            () => {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        updateScrollSpy();
                        ticking = false;
                    });
                    ticking = true;
                }
            },
            { passive: true }
        );

        // Run once on initial load
        setTimeout(updateScrollSpy, 150);
    };

    const vmTableOfContent = () => {
        const tocContainer = document.getElementById('vm-table-of-content');
        if (!tocContainer) return;

        // Query inside the post content to avoid sidebars
        const contentContainer = tocContainer.closest('.main-section-left__content') ||
            tocContainer.closest('.entry-content') ||
            document.querySelector('.main-section-left__content') ||
            document.querySelector('.entry-content') ||
            document.body;

        if (!contentContainer) {
            tocContainer.style.display = 'none';
            return;
        }

        const headings = Array.from(contentContainer.querySelectorAll('h2, h3, h4')).filter((heading) => {
            if (heading.classList.contains('ha-recommended-ss__title')) return false;
            if (heading.closest('.ha-recommended-ss, .ha-cta-box')) return false;
            if (heading.hasAttribute('data-no-toc')) return false;
            return true;
        });
        if (headings.length === 0) {
            tocContainer.style.display = 'none';
            return;
        }

        // Build HTML
        let tocHTML = `
            <div class="toc-header d-flex align-items-center justify-content-between">
                <span>Contents</span>
                <button class="toc-toggle-btn d-flex align-items-center gap-2" aria-expanded="false" aria-label="Expand Table of Contents">
                    <svg class="toc-toggle-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>
            <div class="toc-body" style="display: none;">
                <ul class="toc-list">
        `;
        let currentLevel = 1; // 1 = h2, 2 = h3

        headings.forEach((heading, index) => {
            // Generate ID if missing
            if (!heading.id) {
                const text = heading.innerText || heading.textContent;
                heading.id = text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '') + '-' + index;
            }

            let level;
            if (heading.tagName.toLowerCase() === 'h2') level = 1;
            else if (heading.tagName.toLowerCase() === 'h3') level = 2;
            else return;

            const headingId = heading.id;
            const headingText = heading.innerText || heading.textContent;

            if (index > 0) {
                if (level === currentLevel) {
                    tocHTML += '</li>';
                } else if (level > currentLevel) {
                    while (currentLevel < level) {
                        tocHTML += '<ul class="toc-nested-list">';
                        currentLevel++;
                    }
                } else if (level < currentLevel) {
                    while (currentLevel > level) {
                        tocHTML += '</li></ul>';
                        currentLevel--;
                    }
                    tocHTML += '</li>';
                }
            }

            tocHTML += `<li class="toc-item toc-h${level + 1}"><a href="#${headingId}">${headingText}</a>`;
            currentLevel = level;
        });

        while (currentLevel > 1) {
            tocHTML += '</li></ul>';
            currentLevel--;
        }
        if (headings.length > 0) {
            tocHTML += '</li>';
        }
        tocHTML += '</ul></div>';

        tocContainer.innerHTML = tocHTML;
        tocContainer.style.display = 'block';

        // Toggle logic
        const tocHeader = tocContainer.querySelector('.toc-header');
        const toggleBtn = tocContainer.querySelector('.toc-toggle-btn');
        const tocBody = tocContainer.querySelector('.toc-body');
        const toggleIcon = tocContainer.querySelector('.toc-toggle-icon');

        if (tocHeader && toggleBtn && tocBody) {
            tocHeader.addEventListener('click', function () {
                const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
                if (isExpanded) {
                    // Collapse
                    $(tocBody).slideUp(300);
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    toggleIcon.style.transform = 'rotate(0deg)';
                } else {
                    // Expand
                    $(tocBody).slideDown(300);
                    toggleBtn.setAttribute('aria-expanded', 'true');
                    toggleIcon.style.transform = 'rotate(180deg)';
                }
            });
        }

        // Smooth scroll
        const tocLinks = tocContainer.querySelectorAll('a');
        tocLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetEl = document.getElementById(targetId);
                if (targetEl) {
                    // Accounting for fixed header
                    const offset = 100;
                    const bodyRect = document.body.getBoundingClientRect().top;
                    const elementRect = targetEl.getBoundingClientRect().top;
                    const elementPosition = elementRect - bodyRect;
                    const offsetPosition = elementPosition - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Intersection Observer for highlighting
        const observerOptions = {
            root: null,
            rootMargin: '-100px 0px -70% 0px',
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;
                    const activeLink = tocContainer.querySelector(`a[href="#${id}"]`);

                    if (activeLink) {
                        // Remove active class from all
                        tocLinks.forEach(link => link.classList.remove('is-active'));
                        // Add active class
                        activeLink.classList.add('is-active');
                    }
                }
            });
        }, observerOptions);

        headings.forEach(heading => observer.observe(heading));
    };

    /**
     * Operator License Modal interaction
     */
    const initLicenseModal = () => {
        const modal = document.getElementById('licenseModal');
        if (!modal) return;

        const openBtns = document.querySelectorAll('.js-open-license-modal');
        const closeBtns = modal.querySelectorAll('.js-close-license-modal');

        const openModal = (e) => {
            if (e) e.preventDefault();
            modal.classList.add('is-active');
            document.body.style.overflow = 'hidden';
        };

        const closeModal = (e) => {
            if (e) e.preventDefault();
            modal.classList.remove('is-active');
            document.body.style.overflow = '';
        };

        openBtns.forEach(btn => btn.addEventListener('click', openModal));
        closeBtns.forEach(btn => btn.addEventListener('click', closeModal));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-active')) {
                closeModal();
            }
        });
    };

    /**
     * Counter Animation using CountUp.js and IntersectionObserver
     */
    const initCounters = () => {
        const counterItems = document.querySelectorAll('.ha-counter-item__number');
        if (!counterItems.length) return;

        // Respect user's motion preferences
        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) return;

        const animateCounter = (el) => {
            const rawTarget = el.getAttribute('data-counter-target');
            if (rawTarget === null || rawTarget === '') return;

            const targetVal = parseFloat(rawTarget);
            if (isNaN(targetVal)) return;

            const decimals = parseInt(el.getAttribute('data-counter-decimal'), 10) || 0;
            const duration = 2.2;

            const countUp = new CountUp(el, targetVal, {
                startVal: 0,
                decimalPlaces: decimals,
                duration: duration,
                useEasing: true,
                useGrouping: true,
                separator: ',',
                decimal: '.'
            });

            if (!countUp.error) {
                countUp.start();
            }
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        animateCounter(target);
                        obs.unobserve(target);
                    }
                });
            }, {
                threshold: 0.25,
                rootMargin: '0px 0px -40px 0px'
            });

            counterItems.forEach(item => observer.observe(item));
        } else {
            // Fallback if IntersectionObserver is not available
            counterItems.forEach(item => animateCounter(item));
        }
    };

    const initBookingModals = () => {
        const $triggers = $('[data-ha-modal-open]');
        if (!$triggers.length) return;

        const closeModal = ($modal) => {
            if (!$modal || !$modal.length) return;
            $modal.prop('hidden', true).attr('aria-hidden', 'true');
            if (!$('.ha-booking-modal:not([hidden])').length) {
                $('body').removeClass('ha-booking-modal-open');
            }
        };

        $triggers.off('click.haBookingModal').on('click.haBookingModal', function (e) {
            e.preventDefault();
            const targetId = $(this).data('ha-modal-open');
            if (!targetId) return;
            const $modal = $('#' + targetId);
            if (!$modal.length) return;

            $modal.prop('hidden', false).attr('aria-hidden', 'false');
            $('body').addClass('ha-booking-modal-open');
        });

        $(document).off('click.haBookingModalClose').on('click.haBookingModalClose', '.ha-booking-modal [data-ha-modal-close]', function (e) {
            e.preventDefault();
            closeModal($(this).closest('.ha-booking-modal'));
        });

        $(document).off('keydown.haBookingModalEsc').on('keydown.haBookingModalEsc', function (e) {
            if (e.key === 'Escape') {
                const $openModal = $('.ha-booking-modal:not([hidden])').last();
                if ($openModal.length) {
                    closeModal($openModal);
                }
            }
        });
    };

    /**
     * Global smooth scroll for internal anchor links (<a href="#id">) without mutating the URL hash
     */
    const initGlobalAnchorSmoothScroll = () => {
        $(document).off('click.haSmoothAnchor').on('click.haSmoothAnchor', 'a[href^="#"]', function (e) {
            if (e.isDefaultPrevented()) return;

            const $link = $(this);
            if (
                $link.is('[data-bs-toggle], [data-toggle], [data-ha-modal-open], .option-item__read-more') ||
                $link.closest('#vm-table-of-content').length
            ) {
                return;
            }

            const href = (this.getAttribute('href') || '').trim();
            if (!href || href === '#' || href === '#0') return;

            let targetId = href.slice(1);
            try {
                targetId = decodeURIComponent(targetId);
            } catch (err) {
                // Keep raw targetId if URI decoding fails
            }

            const target = document.getElementById(targetId) ||
                (window.CSS && CSS.escape ? document.querySelector(`[name="${CSS.escape(targetId)}"]`) : null);
            if (!target) return;

            e.preventDefault();

            const adminBar = document.getElementById('wpadminbar');
            const adminBarHeight = adminBar ? adminBar.offsetHeight : 0;
            const siteHeader = document.querySelector('header.site-header, header#masthead, .site-header, header');
            const headerHeight = siteHeader ? siteHeader.offsetHeight : 0;
            const totalOffset = adminBarHeight + headerHeight + 16;

            const elementTop = target.getBoundingClientRect().top + window.pageYOffset;
            const targetScrollTop = Math.max(0, elementTop - totalOffset);
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.scrollTo({
                top: targetScrollTop,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    };

    /**
     * AJAX Search Type Filter Tabs & Pagination on Search Results Page
     */
    const initSearchPageTabs = () => {
        const $section = $('#search-results');
        if (!$section.length) return;

        const searchQuery = ($section.attr('data-search-query') || '').trim();
        if (!searchQuery) return;

        const $tabs = $section.find('.ha-search-tabs__item');
        if (!$tabs.length) return;

        let activeRequest = null;

        const getPagedFromUrl = (urlStr) => {
            try {
                const urlObj = new URL(urlStr, window.location.origin);
                const pagedParam = parseInt(urlObj.searchParams.get('paged') || '', 10);
                if (!isNaN(pagedParam) && pagedParam > 0) {
                    return pagedParam;
                }
                const match = urlObj.pathname.match(/\/page\/(\d+)\/?/);
                if (match && match[1]) {
                    return parseInt(match[1], 10) || 1;
                }
            } catch (err) {
                // Fallback to page 1
            }
            return 1;
        };

        const setActiveTabUI = (type) => {
            $tabs.removeClass('is-active').removeAttr('aria-current');
            $tabs.filter(`[data-search-type="${type}"]`).addClass('is-active').attr('aria-current', 'page');
            $section.attr('data-current-type', type);
        };

        const fetchSearchResults = (type, paged, targetUrl, shouldPushState) => {
            const ajaxUrl = window.php_data && window.php_data.ajax_url
                ? window.php_data.ajax_url
                : '/wp-admin/admin-ajax.php';

            if (activeRequest && typeof activeRequest.abort === 'function') {
                activeRequest.abort();
            }

            $section.addClass('is-loading');

            activeRequest = $.ajax({
                url: ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'ha_ajax_filter_search',
                    s: searchQuery,
                    type: type,
                    paged: paged,
                },
                success: (response) => {
                    if (!response || !response.success || !response.data) {
                        if (targetUrl) {
                            window.location.href = targetUrl;
                        }
                        return;
                    }

                    const data = response.data;
                    const resolvedType = data.type || type;

                    setActiveTabUI(resolvedType);

                    const $list = $section.find('.ha-results-search-section__list');
                    const $total = $section.find('.ha-results-search-section__total');
                    const $pagination = $section.find('.ha-results-search-section__pagination');
                    let $emptySlot = $section.find('.ha-search-empty-ajax');

                    if (!$emptySlot.length && $pagination.length) {
                        $emptySlot = $('<div class="ha-search-empty-ajax" hidden></div>').insertAfter($pagination);
                    }

                    if ($total.length && typeof data.summary_html === 'string') {
                        $total.html(data.summary_html);
                    }

                    if (Number(data.count) === 0 && typeof data.empty_html === 'string' && data.empty_html) {
                        if ($list.length) $list.empty().hide();
                        if ($pagination.length) $pagination.empty().hide();
                        if ($emptySlot.length) $emptySlot.html(data.empty_html).prop('hidden', false);
                    } else {
                        if ($emptySlot.length) $emptySlot.prop('hidden', true).empty();
                        if ($list.length && typeof data.html === 'string') {
                            $list.html(data.html).show();
                        }
                        if ($pagination.length && typeof data.pagination === 'string') {
                            $pagination.html(data.pagination).show();
                        }
                    }

                    if (shouldPushState && targetUrl && window.history && window.history.pushState) {
                        window.history.pushState(
                            { haSearch: true, s: searchQuery, type: resolvedType, paged: paged },
                            '',
                            targetUrl
                        );
                    }
                },
                error: (xhr, status) => {
                    if (status !== 'abort' && targetUrl) {
                        window.location.href = targetUrl;
                    }
                },
                complete: () => {
                    $section.removeClass('is-loading');
                    activeRequest = null;
                },
            });
        };

        $section.off('click.haSearchTab').on('click.haSearchTab', '.ha-search-tabs__item, .ha-search-empty-view-all', function (e) {
            e.preventDefault();
            const $tab = $(this);
            const type = $tab.attr('data-search-type') || 'all';
            const currentType = $section.attr('data-current-type') || 'all';
            if (type === currentType && getPagedFromUrl(window.location.href) === 1) {
                return;
            }
            fetchSearchResults(type, 1, $tab.attr('href'), true);
        });

        $section.off('click.haSearchPagination').on('click.haSearchPagination', '.ha-results-search-section__pagination a', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');
            if (!href) return;
            const currentType = $section.attr('data-current-type') || 'all';
            const paged = getPagedFromUrl(href);
            fetchSearchResults(currentType, paged, href, true);
        });

        $(window).off('popstate.haSearchTabs').on('popstate.haSearchTabs', function () {
            try {
                const urlObj = new URL(window.location.href);
                const type = urlObj.searchParams.get('type') || 'all';
                const paged = getPagedFromUrl(window.location.href);
                fetchSearchResults(type, paged, window.location.href, false);
            } catch (err) {
                // Ignore malformed URL
            }
        });
    };

    $(document).ready(function () {
        modalSearch();
        heroSlider();
        destinationPreview();
        tourSwiper();
        carsMobileSwiper();
        haMediaCarousel();
        initFaqAccordion();
        initTourGalleryLightbox();
        initAnchorNav();
        vmTableOfContent();
        initLicenseModal();
        initCounters();
        initBookingModals();
        initGlobalAnchorSmoothScroll();
        initSearchPageTabs();
    });
})(jQuery);
