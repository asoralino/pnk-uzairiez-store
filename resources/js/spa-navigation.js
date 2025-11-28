/**
 * Simplified SPA Navigation
 * Keeps banner and nav persistent, updates main content only
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('SPA Navigation initialized');

    // Initialize the first page state
    history.replaceState({ url: window.location.href }, '', window.location.href);

    // Handle all internal link clicks
    document.body.addEventListener('click', function(e) {
        const link = e.target.closest('a');

        // Check if it's a valid internal link for SPA navigation
        if (shouldHandleLink(link)) {
            e.preventDefault();
            const url = link.href;

            // Don't navigate if already on this page
            if (url === window.location.href) {
                return;
            }

            loadPage(url, true);
        }
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function(e) {
        if (e.state && e.state.url) {
            loadPage(e.state.url, false);
        }
    });

    // Handle form submissions (like search)
    document.addEventListener('submit', function(e) {
        const form = e.target;

        if (form && !form.classList.contains('no-spa') && form.method.toLowerCase() === 'get') {
            e.preventDefault();
            const formData = new FormData(form);
            const params = new URLSearchParams(formData);
            const url = `${form.action}?${params.toString()}`;
            loadPage(url, true);
        }
    });

    /**
     * Check if link should be handled by SPA navigation
     */
    function shouldHandleLink(link) {
        if (!link || !link.href) return false;

        // Skip if:
        // - External link
        // - Has target attribute (opens in new tab)
        // - Has download attribute
        // - Has 'no-spa' class
        // - Is a form submit button
        // - Is logout button
        // - Is checkout/invoice/cart page
        if (
            !link.href.startsWith(window.location.origin) ||
            link.hasAttribute('target') ||
            link.hasAttribute('download') ||
            link.classList.contains('no-spa') ||
            link.closest('form') ||
            link.querySelector('form') ||
            link.href.includes('/logout') ||
            link.href.includes('/cart') ||
            link.href.includes('/checkout') ||
            link.href.includes('/invoice')
        ) {
            return false;
        }

        return true;
    }

    /**
     * Load page content via AJAX
     */
    async function loadPage(url, pushState = true) {
        // Don't use SPA navigation for cart/checkout/invoice pages
        if (url.includes('/cart') || url.includes('/checkout') || url.includes('/invoice')) {
            window.location.href = url;
            return;
        }

        // Show loading indicator
        showLoader();

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const html = await response.text();

            // Parse the response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // Update main content ONLY
            const newContent = doc.querySelector('#main-content');
            const currentContent = document.querySelector('#main-content');

            if (newContent && currentContent) {
                // Fade out transition
                currentContent.style.opacity = '0';

                setTimeout(() => {
                    // Replace content
                    currentContent.innerHTML = newContent.innerHTML;

                    // Update page title
                    document.title = doc.title;

                    // Update URL
                    if (pushState) {
                        history.pushState({ url: url }, '', url);
                    }

                    // Update active navigation
                    updateActiveNav(url);

                    // Re-initialize page scripts
                    initializePageScripts();

                    // Scroll to top smoothly
                    window.scrollTo({ top: 0, behavior: 'smooth' });

                    // Fade in transition
                    currentContent.style.opacity = '1';
                }, 150);
            } else {
                // Fallback to regular navigation if structure doesn't match
                throw new Error('Page structure mismatch');
            }

        } catch (error) {
            console.error('Navigation error:', error);
            // Fallback to regular navigation
            window.location.href = url;
        } finally {
            hideLoader();
        }
    }

    /**
     * Show loading progress bar
     */
    function showLoader() {
        let loader = document.getElementById('spa-loader');
        if (!loader) {
            loader = document.createElement('div');
            loader.id = 'spa-loader';
            loader.innerHTML = `
                <div style="position: fixed; top: 0; left: 0; right: 0; z-index: 9999; background: linear-gradient(90deg, #000 0%, #666 50%, #000 100%); height: 3px; overflow: hidden;">
                    <div style="height: 100%; background: linear-gradient(90deg, transparent, #fff, transparent); width: 30%; animation: loading 1s linear infinite;"></div>
                </div>
            `;
            document.body.appendChild(loader);
        }
        loader.style.display = 'block';
    }

    /**
     * Hide loading progress bar
     */
    function hideLoader() {
        setTimeout(() => {
            const loader = document.getElementById('spa-loader');
            if (loader) {
                loader.style.display = 'none';
            }
        }, 300);
    }

    /**
     * Update active state of navigation links
     */
    function updateActiveNav(url) {
        const urlObj = new URL(url);
        const currentPath = urlObj.pathname;
        const currentQuery = urlObj.search;

        // Remove all active classes
        document.querySelectorAll('nav a, header a').forEach(link => {
            link.classList.remove('active', 'text-black', 'font-bold');
            if (!link.classList.contains('text-gray-600') && !link.classList.contains('text-white')) {
                link.classList.add('text-gray-600');
            }
        });

        // Add active class to matching links
        document.querySelectorAll('nav a, header a').forEach(link => {
            try {
                const linkObj = new URL(link.href);
                const linkPath = linkObj.pathname;
                const linkQuery = linkObj.search;

                // Exact match including query string for category links
                if (linkPath === currentPath && linkQuery === currentQuery) {
                    link.classList.add('active');
                    link.classList.remove('text-gray-600');
                    link.classList.add('text-black', 'font-bold');
                }
                // Path match for main pages
                else if (linkPath === currentPath && currentPath !== '/') {
                    link.classList.add('active');
                    link.classList.remove('text-gray-600');
                    link.classList.add('text-black', 'font-bold');
                }
            } catch (e) {
                // Skip invalid URLs
            }
        });
    }

    /**
     * Initialize scripts on the new page content
     */
    function initializePageScripts() {
        const mainContent = document.querySelector('#main-content');
        if (!mainContent) return;

        // Execute inline scripts
        const scripts = mainContent.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const newScript = document.createElement('script');

            // Copy attributes
            Array.from(oldScript.attributes).forEach(attr => {
                newScript.setAttribute(attr.name, attr.value);
            });

            // Copy content
            newScript.textContent = oldScript.textContent;

            // Replace old script with new one to execute it
            oldScript.parentNode.replaceChild(newScript, oldScript);
        });

        // Update cart count in header
        updateHeaderCartCount();
    }

    /**
     * Update cart count in header
     */
    async function updateHeaderCartCount() {
        try {
            const response = await fetch('/cart/count');
            const data = await response.json();

            if (data.count !== undefined) {
                const cartCountElements = document.querySelectorAll('.cart-count');
                cartCountElements.forEach(el => {
                    el.textContent = data.count;
                });
            }
        } catch (error) {
            console.error('Failed to update cart count:', error);
        }
    }

    // Initial cart count update
    updateHeaderCartCount();
});

// Expose global function for manual page loads
window.spaNavigate = function(url) {
    history.pushState({ url: url }, '', url);
    window.dispatchEvent(new PopStateEvent('popstate', { state: { url: url } }));
};
