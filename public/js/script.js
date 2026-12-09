/**
 * Official website of the Municipality of San Pascual, Batangas
 * Frontend interactions for the initial Laravel build.
 */
(() => {
    'use strict';

    const select = (selector, context = document) => context.querySelector(selector);
    const selectAll = (selector, context = document) => Array.from(context.querySelectorAll(selector));

    const prefersReducedMotion = () =>
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /**
     * Accessible click-controlled mega menu.
     * The desktop trigger and panel are separate from the mobile Bootstrap
     * submenu so that both layouts remain simple and keyboard friendly.
     */
    const initMegaMenu = () => {
        const nav = select('.site-nav');
        const trigger = select('#aboutMegaTrigger');
        const panel = select('#aboutMegaMenu');
        const mobileNav = select('#primaryNavigation');

        if (!nav || !trigger || !panel) {
            return;
        }

        let isOpen = false;

        const setOpen = (open, restoreFocus = false) => {
            isOpen = open;
            trigger.setAttribute('aria-expanded', String(open));
            trigger.classList.toggle('is-open', open);
            panel.classList.toggle('is-open', open);
            panel.setAttribute('aria-hidden', String(!open));

            if (open) {
                panel.removeAttribute('inert');
            } else {
                panel.setAttribute('inert', '');
            }

            if (!open && restoreFocus) {
                trigger.focus();
            }
        };

        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            setOpen(!isOpen);
        });

        document.addEventListener('click', (event) => {
            if (!isOpen || nav.contains(event.target)) {
                return;
            }

            setOpen(false);
        });

        document.addEventListener('keydown', (event) => {
            if (!isOpen || event.key !== 'Escape') {
                return;
            }

            event.preventDefault();
            setOpen(false, true);
        });

        panel.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                setOpen(false);
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth < 992 && isOpen) {
                setOpen(false);
            }
        });

        mobileNav?.addEventListener('hidden.bs.collapse', () => {
            if (isOpen) {
                setOpen(false);
            }
        });
    };

    /**
     * Mobile navigation behaviour: close the collapsed menu after choosing a
     * destination and support the Escape key.
     */
    const initPrimaryNavigation = () => {
        const collapseElement = select('#primaryNavigation');
        const toggler = select('.navbar-toggler');

        if (!collapseElement) {
            return;
        }

        selectAll('a.nav-link, .mobile-about__link', collapseElement).forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth >= 992 || !window.bootstrap) {
                    return;
                }

                window.bootstrap.Collapse.getOrCreateInstance(collapseElement, {
                    toggle: false,
                }).hide();
            });
        });

        if (toggler) {
            collapseElement.addEventListener('shown.bs.collapse', () => {
                toggler.setAttribute('aria-label', 'Close main navigation');
            });

            collapseElement.addEventListener('hidden.bs.collapse', () => {
                toggler.setAttribute('aria-label', 'Open main navigation');
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape' || window.innerWidth >= 992) {
                    return;
                }

                if (!collapseElement.classList.contains('show') || !window.bootstrap) {
                    return;
                }

                window.bootstrap.Collapse.getOrCreateInstance(collapseElement, {
                    toggle: false,
                }).hide();
                toggler.focus();
            });
        }
    };

    /**
     * Live Philippine Standard Time display in the footer.
     */
    const initClock = () => {
        const dateElement = select('#ph-date');
        const timeElement = select('#ph-time');

        if (!dateElement || !timeElement) {
            return;
        }

        const dateFormatter = new Intl.DateTimeFormat('en-PH', {
            timeZone: 'Asia/Manila',
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });

        const timeFormatter = new Intl.DateTimeFormat('en-PH', {
            timeZone: 'Asia/Manila',
            hour: 'numeric',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
        });

        const updateClock = () => {
            const now = new Date();
            const isoString = now.toISOString();

            dateElement.textContent = dateFormatter.format(now);
            dateElement.setAttribute('datetime', isoString);

            timeElement.textContent = timeFormatter.format(now);
            timeElement.setAttribute('datetime', isoString);
        };

        updateClock();
        window.setInterval(updateClock, 1000);
    };

    /**
     * Keep the copyright year current even if the page is served from cache.
     */
    const initCopyrightYear = () => {
        const yearElement = select('#footer-year');

        if (!yearElement) {
            return;
        }

        yearElement.textContent = new Intl.DateTimeFormat('en-US', {
            timeZone: 'Asia/Manila',
            year: 'numeric',
        }).format(new Date());
    };

    /**
     * Weather widget state machine.
     *
     * The component renders a placeholder until an integration is configured.
     * A Laravel endpoint should return normalized JSON, for example:
     * {
     *   "temperature": 29,
     *   "condition": "Partly cloudy",
     *   "icon": "cloud-sun",
     *   "humidity": "74%",
     *   "wind": "12 km/h",
     *   "updated_at": "2026-12-07T13:00:00+08:00"
     * }
     */
    const initWeatherWidget = () => {
        const widget = select('[data-weather-widget]');

        if (!widget) {
            return;
        }

        const endpoint = (widget.dataset.apiEndpoint || '').trim();

        if (!endpoint) {
            return;
        }

        const placeholder = select('[data-weather-placeholder]', widget);
        const loading = select('[data-weather-loading]', widget);
        const error = select('[data-weather-error]', widget);
        const ready = select('[data-weather-ready]', widget);
        const retry = select('[data-weather-retry]', widget);

        const states = [placeholder, loading, error, ready].filter(Boolean);

        const showState = (activeState) => {
            states.forEach((state) => {
                state.hidden = state !== activeState;
            });
        };

        const setText = (selector, value) => {
            const element = select(selector, widget);

            if (element) {
                element.textContent = value;
            }
        };

        const formatUpdatedTime = (value) => {
            if (!value) {
                return 'Just now';
            }

            const date = new Date(value);

            if (Number.isNaN(date.getTime())) {
                return String(value);
            }

            return new Intl.DateTimeFormat('en-PH', {
                timeZone: 'Asia/Manila',
                month: 'short',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
            }).format(date);
        };

        const renderWeather = (data) => {
            const temperature =
                data.temperature !== undefined
                    ? data.temperature
                    : data.temperature_c !== undefined
                      ? data.temperature_c
                      : null;

            setText(
                '[data-weather-temperature]',
                temperature === null ? '--°' : `${temperature}°`
            );
            setText('[data-weather-condition]', data.condition || 'Condition unavailable');
            setText('[data-weather-humidity]', data.humidity || '--');
            setText('[data-weather-wind]', data.wind || '--');
            setText('[data-weather-updated]', formatUpdatedTime(data.updated_at));

            const iconElement = select('[data-weather-icon]', widget);
            const iconName = typeof data.icon === 'string' ? data.icon.replace(/^bi-/, '') : '';

            if (iconElement && /^[a-z0-9-]+$/i.test(iconName)) {
                iconElement.innerHTML = '';
                const icon = document.createElement('i');
                icon.className = `bi bi-${iconName}`;
                icon.setAttribute('aria-hidden', 'true');
                iconElement.appendChild(icon);
            }
        };

        let activeController = null;
        let timeoutId = null;

        const loadWeather = async () => {
            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();
            showState(loading);

            window.clearTimeout(timeoutId);
            timeoutId = window.setTimeout(() => activeController.abort(), 12000);

            try {
                const response = await fetch(endpoint, {
                    headers: { Accept: 'application/json' },
                    signal: activeController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Weather request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderWeather(data);
                showState(ready);
            } catch (requestError) {
                if (requestError.name !== 'AbortError') {
                    showState(error);
                }
            } finally {
                window.clearTimeout(timeoutId);
            }
        };

        retry?.addEventListener('click', loadWeather);
        loadWeather();
    };

    /**
     * Size the Facebook Page Plugin iframes to their card container.
     *
     * The plugin renders at the width passed in its URL, so the embed has to
     * be reloaded when its container changes width (for example, while
     * resizing the sidebar). The direct page link below each embed remains
     * available as a fallback when third-party content cannot load.
     */
    const initFacebookEmbeds = () => {
        const frames = selectAll('[data-facebook-embed]');

        if (!frames.length) {
            return;
        }

        const buildSource = (frame, width) => {
            const params = new URLSearchParams({
                href: frame.dataset.facebookHref,
                width: String(width),
                height: frame.dataset.facebookHeight,
                small_header: frame.dataset.facebookSmallHeader,
                adapt_container_width: 'true',
                hide_cover: frame.dataset.facebookHideCover,
                show_facepile: frame.dataset.facebookShowFacepile,
            });

            if (frame.dataset.facebookTabs) {
                params.set('tabs', frame.dataset.facebookTabs);
            }

            return `https://www.facebook.com/plugins/page.php?${params.toString()}`;
        };

        const sizeFrame = (frame) => {
            const container = frame.closest('.facebook-card__embed');

            if (!container) {
                return;
            }

            const width = Math.max(180, Math.min(500, Math.round(container.clientWidth)));

            if (frame.dataset.facebookWidth === String(width)) {
                return;
            }

            frame.dataset.facebookWidth = String(width);
            frame.width = String(width);
            frame.src = buildSource(frame, width);
        };

        frames.forEach(sizeFrame);

        let resizeTimer;

        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => frames.forEach(sizeFrame), 200);
        });
    };

    /**
     * Frontend-only contact form preview. No data is transmitted or stored.
     */
    const initContactForm = () => {
        const form = select('[data-contact-form]');
        const submitButton = form ? select('[data-contact-submit]', form) : null;
        const status = select('#contactFormStatus');

        if (!form || !submitButton || !status) {
            return;
        }

        const showPreviewMessage = () => {
            if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                return;
            }

            const message = select('p', status);

            if (message) {
                message.textContent =
                    'This is a frontend preview. Your message has not been sent or stored. Form delivery will be enabled once the official municipal contact channel is configured.';
            }

            status.hidden = false;
            status.setAttribute('tabindex', '-1');
            status.focus({ preventScroll: true });
            status.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'center',
            });
        };

        submitButton.addEventListener('click', showPreviewMessage);

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            showPreviewMessage();
        });
    };

    /**
     * Off-canvas update tabs can be opened with #news, #announcements, or
     * #events so links from the homepage and article pages land correctly.
     */
    const initUpdateTabs = () => {
        const tabs = selectAll('[data-update-tab]');

        if (!tabs.length || !window.bootstrap) {
            return;
        }

        const activateFromHash = () => {
            const key = window.location.hash.replace('#', '');

            if (!/^[a-z-]+$/.test(key)) {
                return;
            }

            const tab = select(`[data-update-tab="${key}"]`);

            if (tab) {
                window.bootstrap.Tab.getOrCreateInstance(tab).show();
            }
        };

        tabs.forEach((tab) => {
            tab.addEventListener('shown.bs.tab', (event) => {
                const key = event.target.dataset.updateTab;

                if (!key || !window.history.replaceState) {
                    return;
                }

                const url = new URL(window.location.href);
                url.hash = key;
                window.history.replaceState(null, '', url);
            });
        });

        activateFromHash();
        window.addEventListener('hashchange', activateFromHash);
    };

    /**
     * Back-to-top control and navigation elevation on scroll.
     */
    const initPageChrome = () => {
        const backToTop = select('#backToTop');
        const nav = select('.site-nav');
        let scheduled = false;

        const updateChrome = () => {
            const scrolled = window.scrollY > 24;

            if (backToTop) {
                backToTop.classList.toggle('is-visible', window.scrollY > 640);
            }

            if (nav) {
                nav.classList.toggle('is-scrolled', scrolled);
            }

            scheduled = false;
        };

        const requestUpdate = () => {
            if (scheduled) {
                return;
            }

            scheduled = true;
            window.requestAnimationFrame(updateChrome);
        };

        window.addEventListener('scroll', requestUpdate, { passive: true });
        updateChrome();

        backToTop?.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
            });
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initMegaMenu();
        initPrimaryNavigation();
        initClock();
        initCopyrightYear();
        initWeatherWidget();
        initFacebookEmbeds();
        initContactForm();
        initUpdateTabs();
        initPageChrome();
    });
})();
