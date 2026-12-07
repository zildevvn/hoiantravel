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
