// new WOW().init();

// NOTE: the site navigation (burger menu, mega-menu dropdowns, sticky header class) used to
// live in this file. It now lives in js/navigation.js, which is enqueued separately and
// excluded from NitroPack, so a failure anywhere in this bundle's dependency chain
// (AOS, Slick, Swiper, ...) can no longer take the menu down with it.

// AOS is a separate script that NitroPack may delay or reorder. Never let a missing AOS
// throw at the top level: that aborts this whole bundle.
if (typeof AOS !== 'undefined' && typeof AOS.init === 'function') {
    AOS.init({
        duration: 600,
        easing: "ease-in-out",
        once: true,
    });
}

function initThemeUi() {

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate'); // Add the class when in view
                    observer.unobserve(entry.target); // Stop observing once triggered
                }
            });
        }, {
            rootMargin: '0px 0px -125px 0px' // Adjusts the threshold to trigger 125px before the bottom of the element
        });

        document.querySelectorAll('.aos-init').forEach((el) => {
            observer.observe(el);
        });
    }

    // Select all section elements
    const sections = document.querySelectorAll('section');

    // Iterate through each section
    sections.forEach(section => {
        // Select pill and content elements within the section
        const pills = section.querySelectorAll('.pill');
        const contents = section.querySelectorAll('.content');

        // Add click event listener to each pill
        pills.forEach(pill => {
            pill.addEventListener('click', function() {
                // Remove 'active' class from all pills in the section
                pills.forEach(p => p.classList.remove('active'));
                // Add 'active' class to the clicked pill
                pill.classList.add('active');

                // Get the id of the content to show
                const contentId = pill.getAttribute('aria-controls');

                // Hide all content elements in the section
                contents.forEach(content => content.classList.remove('active'));

                // Show the related content element in the section
                const target = section.querySelector(`#${contentId}`);
                if (target) {
                    target.classList.add('active');
                }
            });
        });
    });

}

// This script can run before or after DOMContentLoaded (NitroPack may load it late, and it
// re-dispatches DOMContentLoaded itself), so only wait for the event if it has not fired yet.
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initThemeUi);
} else {
    initThemeUi();
}
