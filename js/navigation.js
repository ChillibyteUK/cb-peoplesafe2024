/**
 * Site navigation (burger menu, mega-menu dropdowns, sticky-header class).
 *
 * This file is hand-written and is NOT part of the Rollup bundle (js/child-theme.js).
 * It is enqueued separately (see cb_enqueue_navigation in functions.php) and tagged
 * `nitro-exclude`, so NitroPack neither delays nor re-orders it.
 *
 * Why it is separate: the navigation used to live inside child-theme.min.js, wrapped in a
 * DOMContentLoaded listener and preceded by a bare AOS.init(). That made the menu depend on
 * NitroPack's delayed script chain (jQuery -> Slick -> AOS -> Swiper (cdnjs) -> theme script)
 * completing and firing its own DOMContentLoaded. If anything in that chain stalled or threw,
 * the menu was dead. This file has no dependencies and runs as soon as it is parsed. It is
 * loaded in the footer, after the header markup, so the DOM it needs already exists.
 */
(function () {
    'use strict';

    // Guard against double initialisation (e.g. if the file is ever loaded twice).
    if (window.__psNavInit) {
        return;
    }
    window.__psNavInit = true;

    var DESKTOP_MIN_WIDTH = 1200;

    var toggles = document.querySelectorAll('.toggle');
    var burgerMenu = document.getElementById('burger-menu');
    var navItems = document.getElementById('navItems');
    var navMenus = document.getElementById('navMenus');
    var navbar = document.querySelector('nav');
    var header = document.querySelector('header');
    var navbarExtras = document.querySelector('.navbar__extras');

    function setActive(el, on) {
        if (el) {
            el.classList.toggle('active', on);
        }
    }

    // Burger menu (mobile / tablet).
    if (burgerMenu && navItems && navMenus) {
        burgerMenu.addEventListener('click', function () {
            var opening = !navItems.classList.contains('active');
            setActive(navbar, opening);
            setActive(navItems, opening);
            setActive(navMenus, opening);
            setActive(navbarExtras, opening);
            burgerMenu.classList.toggle('open', opening);
        });
    }

    // Show the first item of a mega-menu dropdown and hide the rest.
    function resetDropdownMenu(dropdown) {
        var firstItem = dropdown.querySelector('.left > li');
        if (!firstItem) {
            return;
        }

        Array.prototype.forEach.call(firstItem.parentElement.children, function (sibling) {
            sibling.classList.toggle('active', sibling === firstItem);
        });

        dropdown.querySelectorAll('.right').forEach(function (content) {
            content.classList.remove('active');
        });

        var firstContentId = firstItem.getAttribute('aria-controls');
        var firstContent = firstContentId ? document.getElementById(firstContentId) : null;
        if (firstContent) {
            Array.prototype.forEach.call(firstContent.parentElement.children, function (sibling) {
                sibling.classList.toggle('active', sibling === firstContent);
            });
        }
    }

    // Desktop: top-level items open a dropdown. Mobile: they are plain links.
    function handleToggleClick(event) {
        var toggle = event.currentTarget;
        var controls = toggle.getAttribute('aria-controls');

        if (controls === 'link') {
            var url = toggle.getAttribute('data-href');
            if (url) {
                window.location.href = url;
            }
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        var dropdownMenu = document.getElementById(controls);
        if (!dropdownMenu) {
            return;
        }

        var wasActive = dropdownMenu.classList.contains('active');

        document.querySelectorAll('.dropdownMenu').forEach(function (d) {
            d.classList.remove('active');
        });
        document.querySelectorAll('.toggle').forEach(function (t) {
            t.classList.remove('active');
        });

        if (!wasActive) {
            toggle.classList.add('active');
            dropdownMenu.classList.add('active');
        } else {
            resetDropdownMenu(dropdownMenu);
        }
    }

    // Enable/disable the dropdown behaviour depending on viewport width.
    function handleToggleLinks() {
        var isDesktop = window.innerWidth >= DESKTOP_MIN_WIDTH;
        toggles.forEach(function (toggle) {
            if (isDesktop) {
                // addEventListener ignores duplicates of the same function reference.
                toggle.addEventListener('click', handleToggleClick);
                toggle.setAttribute('href', 'javascript:void(0);');
            } else {
                toggle.removeEventListener('click', handleToggleClick);
                var originalHref = toggle.getAttribute('data-href');
                if (originalHref) {
                    toggle.setAttribute('href', originalHref);
                }
            }
        });
    }

    // Left-hand item in a dropdown switches the right-hand panel.
    function handleLeftItemClicks(dropdownId) {
        var leftItems = document.querySelectorAll('#' + dropdownId + ' .left > li');
        leftItems.forEach(function (item) {
            item.addEventListener('click', function () {
                leftItems.forEach(function (li) {
                    li.classList.remove('active');
                });
                item.classList.add('active');

                document.querySelectorAll('#' + dropdownId + ' .right').forEach(function (content) {
                    content.classList.remove('active');
                });
                var target = document.getElementById(item.getAttribute('aria-controls'));
                if (target) {
                    target.classList.add('active');
                }
            });
        });
    }

    // Add .scrolled to the header once the page has scrolled past 100px.
    function handleScroll() {
        if (header) {
            header.classList.toggle('scrolled', window.scrollY > 100);
        }
    }

    // Close an open dropdown when clicking anywhere outside it.
    document.addEventListener('click', function (event) {
        var activeDropdown = document.querySelector('.dropdownMenu.active');
        if (activeDropdown && !activeDropdown.contains(event.target)) {
            var activeToggle = document.querySelector('.toggle.active');
            if (activeToggle) {
                activeToggle.classList.remove('active');
            }
            activeDropdown.classList.remove('active');
            resetDropdownMenu(activeDropdown);
        }
    });

    handleToggleLinks();
    window.addEventListener('resize', handleToggleLinks);
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    handleLeftItemClicks('dropdownSolutions');
    handleLeftItemClicks('dropdownProducts');
})();
