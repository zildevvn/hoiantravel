/**
 * Measure fixed/sticky header and WordPress admin bar offset at the current viewport.
 */
export function getStickyOffset() {
    let offset = 0;

    const adminBar = document.getElementById('wpadminbar');
    if (adminBar) {
        const adminPos = window.getComputedStyle(adminBar).position;
        if (adminPos === 'fixed' || adminPos === 'sticky') {
            offset += adminBar.getBoundingClientRect().height || adminBar.offsetHeight || 0;
        }
    }

    const siteHeader = document.getElementById('site-header');
    if (siteHeader) {
        const headerPos = window.getComputedStyle(siteHeader).position;
        if (headerPos === 'fixed' || headerPos === 'sticky') {
            offset += siteHeader.getBoundingClientRect().height || siteHeader.offsetHeight || 0;
        } else {
            const headerInner = siteHeader.querySelector('.header-main-inner');
            if (headerInner) {
                const innerPos = window.getComputedStyle(headerInner).position;
                if (innerPos === 'fixed' || innerPos === 'sticky') {
                    offset += headerInner.getBoundingClientRect().height || headerInner.offsetHeight || 0;
                }
            }
        }
    }

    return offset;
}

/**
 * Scroll smoothly (or instantly when prefers-reduced-motion is enabled)
 * to the top of the target section, accounting for sticky/fixed offsets.
 */
export function scrollToSectionTop(targetElement) {
    if (!targetElement) {
        return;
    }

    const stickyOffset = getStickyOffset();
    const extraOffset = stickyOffset > 0 ? 12 : 0;
    const scrollY = window.scrollY !== undefined ? window.scrollY : (window.pageYOffset || 0);
    const targetTop = targetElement.getBoundingClientRect().top + scrollY - stickyOffset - extraOffset;

    const prefersReducedMotion = typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    window.scrollTo({
        top: Math.max(0, Math.round(targetTop)),
        behavior: prefersReducedMotion ? 'instant' : 'smooth',
    });
}

/**
 * Scroll smoothly so the full target section is visible below the sticky header.
 * Runs inside requestAnimationFrame after DOM/slideDown settles.
 */
export function scrollToFullSection(containerElement) {
    if (!containerElement) {
        return;
    }

    const performScroll = () => {
        const targetEl = containerElement.querySelector('.ha-section') || containerElement;
        const stickyOffset = getStickyOffset();
        const extraTopGap = stickyOffset > 0 ? 12 : 16;
        const bottomPadding = 16;
        const scrollY = window.scrollY !== undefined ? window.scrollY : (window.pageYOffset || 0);
        const rect = targetEl.getBoundingClientRect();
        const sectionTop = rect.top + scrollY;
        const sectionHeight = rect.height;
        const viewportHeight = window.innerHeight || document.documentElement.clientHeight || 0;
        const availableHeight = Math.max(0, viewportHeight - stickyOffset);

        let targetTop = sectionTop - stickyOffset - extraTopGap;

        if (sectionHeight > availableHeight - extraTopGap - bottomPadding) {
            const paddingTop = parseFloat(window.getComputedStyle(targetEl).paddingTop) || 0;
            if (paddingTop > 20) {
                const excessHeight = sectionHeight - availableHeight + extraTopGap + bottomPadding;
                const trimTop = Math.min(paddingTop - 16, Math.max(0, excessHeight));
                targetTop += trimTop;
            }
        }

        const prefersReducedMotion = typeof window.matchMedia === 'function'
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        window.scrollTo({
            top: Math.max(0, Math.round(targetTop)),
            behavior: prefersReducedMotion ? 'instant' : 'smooth',
        });
    };

    if (typeof window.requestAnimationFrame === 'function') {
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(performScroll);
        });
    } else {
        performScroll();
    }
}

/**
 * Execute a jQuery $.ajax POST with automatic 1-time nonce refresh & retry
 * if HTML page cache (LiteSpeed/CDN) served an expired nonce.
 */
export function haPostWithNonceRetry($, ajaxConfig) {
    const config = Object.assign({}, ajaxConfig);
    const originalSuccess = config.success;
    const originalError = config.error;
    let retried = false;

    const sendRequest = (reqData) => {
        return $.ajax(Object.assign({}, config, {
            data: reqData,
            success: function (response) {
                if (!retried && response && !response.success && response.data && response.data.code === 'nonce_expired') {
                    retried = true;
                    const freshNonce = response.data.fresh_nonce || '';
                    if (freshNonce) {
                        window.php_data = window.php_data || {};
                        window.php_data.tour_options_nonce = freshNonce;
                        sendRequest(Object.assign({}, reqData, { nonce: freshNonce }));
                        return;
                    }

                    $.ajax({
                        url: config.url,
                        type: 'POST',
                        dataType: 'json',
                        data: { action: 'ha_ajax_get_nonce' },
                        success: function (nonceRes) {
                            const nextNonce = (nonceRes && nonceRes.success && nonceRes.data && nonceRes.data.nonce) ? nonceRes.data.nonce : '';
                            if (nextNonce) {
                                window.php_data = window.php_data || {};
                                window.php_data.tour_options_nonce = nextNonce;
                                sendRequest(Object.assign({}, reqData, { nonce: nextNonce }));
                            } else if (typeof originalSuccess === 'function') {
                                originalSuccess.apply(this, arguments);
                            }
                        },
                        error: function () {
                            if (typeof originalError === 'function') {
                                originalError.apply(this, arguments);
                            }
                        },
                    });
                    return;
                }

                if (typeof originalSuccess === 'function') {
                    originalSuccess.apply(this, arguments);
                }
            },
        }));
    };

    return sendRequest(Object.assign({}, config.data));
}

/**
 * Shared delegated AJAX pagination handler for .ha-pagination containers.
 */
export function bindAjaxPagination(paginationContainer, options = {}) {
    if (!paginationContainer || paginationContainer.dataset.haPaginationBound === '1') {
        return;
    }

    paginationContainer.dataset.haPaginationBound = '1';

    paginationContainer.addEventListener('click', function (e) {
        const link = e.target.closest('.page-numbers:not(.current):not(.dots)');
        if (!link || !paginationContainer.contains(link)) {
            return;
        }

        e.preventDefault();

        const currentPageRaw = typeof options.getCurrentPage === 'function'
            ? options.getCurrentPage()
            : 1;
        const currentPage = Math.max(1, parseInt(currentPageRaw, 10) || 1);

        let targetPage = 1;
        const href = link.getAttribute('href') || '';

        if (link.classList.contains('prev')) {
            targetPage = Math.max(1, currentPage - 1);
        } else if (link.classList.contains('next')) {
            targetPage = currentPage + 1;
        } else {
            const textVal = parseInt(link.textContent.trim(), 10);
            if (!isNaN(textVal) && textVal > 0) {
                targetPage = textVal;
            } else if (href) {
                const match = href.match(/[?&]paged=(\d+)/i) || href.match(/\/page\/(\d+)/i);
                if (match && match[1]) {
                    targetPage = parseInt(match[1], 10);
                }
            }
        }

        if (typeof options.onPageSelect === 'function') {
            options.onPageSelect(targetPage, link, e);
        }
    });
}
