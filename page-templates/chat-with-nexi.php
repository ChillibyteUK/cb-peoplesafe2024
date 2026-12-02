<?php
/*
Template Name: Chat with Nexi
*/

/**
 * Dedicated "Chat with Nexi" page.
 *
 * Nexi is the Zendesk messaging Web Widget. Everywhere else it is a floating launcher
 * (see footer.php). Here it is rendered in Zendesk's EMBEDDED mode, inline in the page,
 * so the chat is the page content rather than a pop-up.
 *
 * Zendesk does not allow floating and embedded mode on the same page, so footer.php
 * skips its floating launcher for this template.
 *
 * @package cb-peoplesafe
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();
the_post();

// Same Zendesk widget as the site-wide launcher in footer.php.
$nexi_zendesk_key = 'a841da69-bcf5-4be4-b159-ffcbd20bcfe7';
// The Nexi artwork already used for the site-wide chat launcher.
$nexi_mascot = '/wp-content/uploads/2026/04/closed-chat.png';
?>
<style>
/*
 * On phones Zendesk sets `position: fixed` inline on <body> to lock page scrolling,
 * because it assumes a full-screen chat. It does this in embedded mode too, which
 * would leave this page unscrollable. This template only: keep the page scrollable.
 */
body {
    position: static !important;
}

.nexi-chat {
    margin-top: var(--h-top);
    overflow: clip;
}

.nexi-chat__hero {
    padding-block: clamp(2.5rem, 6vw, 5rem);
}

.nexi-chat__eyebrow {
    color: var(--col-orange-400);
    font-weight: var(--fw-900);
    font-size: var(--fs-300);
    margin-bottom: 1rem;
}

.nexi-chat h1 {
    font-size: clamp(2.5rem, 5.2vw, 4rem);
    line-height: 1.05;
    margin-bottom: 1.5rem;
}

.nexi-chat h1 span {
    display: block;
    color: var(--col-orange-400);
}

.nexi-chat__lead {
    font-size: var(--fs-400);
    max-width: 34rem;
    margin-bottom: 1.75rem;
}

.nexi-chat__stats {
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem 1.5rem;
    padding: 0;
    margin: 1.5rem 0 0;
    font-size: var(--fs-300);
}

.nexi-chat__stats strong {
    font-weight: var(--fw-900);
}

/* Right-hand column: decorative circle, Nexi, and the chat card */
.nexi-chat__stage {
    position: relative;
    isolation: isolate;
    max-width: 570px;
    margin-inline: auto;
    padding-top: 84px; /* room for Nexi to sit on top of the card */
}

.nexi-chat__circle {
    position: absolute;
    z-index: -1;
    top: -6%;
    right: -22%;
    width: 78%;
    aspect-ratio: 1;
    border-radius: 50%;
    background: var(--gradient-blue);
    opacity: 0.9;
}

.nexi-chat__mascot {
    position: absolute;
    z-index: 2;
    top: 0;
    right: 28px;
    width: 104px;
    height: 104px;
    pointer-events: none; /* never block the chat's own menu button underneath */
}

.nexi-chat__card {
    position: relative;
    z-index: 1;
    background: var(--col-white);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: rgba(4, 57, 80, 0.22) 0 24px 48px -12px, rgba(4, 57, 80, 0.12) 0 8px 16px -8px;
    scroll-margin-top: calc(var(--h-top) + 100px);
    transition: box-shadow var(--transition);
}

.nexi-chat__card.is-highlight {
    box-shadow: 0 0 0 4px var(--col-yellow-400), rgba(4, 57, 80, 0.22) 0 24px 48px -12px;
}

.nexi-chat__embed {
    position: relative;
    height: clamp(460px, 62vh, 620px);
}

/* Zendesk renders its iframe into this element and sizes it to fit */
.nexi-chat__target {
    position: absolute;
    inset: 0;
}

.nexi-chat__status {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 2rem;
    text-align: center;
    color: var(--col-navy-400);
}

.nexi-chat__status p {
    margin: 0;
}

.nexi-chat__card.is-ready .nexi-chat__status {
    display: none;
}

.nexi-chat__spinner {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 3px solid var(--col-blue-200);
    border-top-color: var(--col-yellow-400);
    animation: nexiSpin 0.9s linear infinite;
}

.nexi-chat__card.is-failed .nexi-chat__spinner {
    display: none;
}

@keyframes nexiSpin {
    to { transform: rotate(360deg); }
}

.nexi-chat__emergency {
    margin: 0;
    padding: 0.75rem 1rem;
    background: var(--col-navy-400);
    color: var(--col-white);
    font-size: var(--fs-300);
    text-align: center;
}

@media (max-width: 991.98px) {
    .nexi-chat__circle {
        right: -12%;
    }
}

@media (max-width: 575.98px) {
    .nexi-chat__stage {
        padding-top: 64px;
    }
    .nexi-chat__mascot {
        width: 84px;
        height: 84px;
        right: 16px;
    }
    .nexi-chat__embed {
        height: clamp(420px, 68vh, 560px);
    }
    .nexi-chat__stats {
        flex-direction: column;
        gap: 0.25rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    .nexi-chat__spinner {
        animation: none;
    }
}
</style>

<main id="main" class="nexi-chat">
    <section class="nexi-chat__hero">
        <div class="container-xl">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <p class="nexi-chat__eyebrow">Chat with Nexi</p>
                    <h1>Your safety questions, <span>answered in seconds.</span></h1>
                    <p class="nexi-chat__lead">Meet Nexi, the Peoplesafe assistant. Ask about lone worker protection, our apps and devices, or how our 24/7 Alarm Receiving Centre responds &ndash; and get pointed to the right solution for your people.</p>
                    <a class="button button-yellow text-center" href="#nexi-chat" id="nexi-chat-start"><span>Start a conversation</span></a>
                    <ul class="nexi-chat__stats">
                        <li><strong>375k</strong> employees protected</li>
                        <li><strong>&lt;3s</strong> average alarm handling</li>
                        <li><strong>BS 8484:2022</strong> certified ARC</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="nexi-chat__stage">
                        <div class="nexi-chat__circle" aria-hidden="true"></div>
                        <img class="nexi-chat__mascot nolazy" src="<?= esc_url($nexi_mascot) ?>" alt="" width="104" height="104">
                        <div class="nexi-chat__card" id="nexi-chat">
                            <div class="nexi-chat__embed">
                                <div class="nexi-chat__status" id="nexi-chat-status" role="status">
                                    <div class="nexi-chat__spinner" aria-hidden="true"></div>
                                    <p id="nexi-chat-status-text">Loading Nexi&hellip;</p>
                                </div>
                                <div class="nexi-chat__target" id="nexi-chat-embed"></div>
                            </div>
                            <p class="nexi-chat__emergency">In an emergency, raise your SOS alarm or call 999.</p>
                        </div>
                        <noscript>
                            <p class="mt-3 text-center">Nexi needs JavaScript to run. You can also <a href="/contact-us/">contact our team</a>.</p>
                        </noscript>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    // Optional: anything added in the page editor appears below the chat.
    if (trim(get_the_content()) !== '') {
        ?>
    <div class="container-xl pb-5">
        <?php the_content(); ?>
    </div>
        <?php
    }
    ?>
</main>

<?php
// `nitro-exclude`: the chat IS this page, so it must load on page load rather than
// waiting for NitroPack's "Delay JavaScript" (first scroll / click).
?>
<script nitro-exclude>
    // Stop the widget rendering as a floating launcher; it is rendered inline below.
    window.zEMessenger = { autorender: false };
</script>
<script nitro-exclude id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=<?= esc_attr($nexi_zendesk_key) ?>"></script>
<script nitro-exclude>
(function () {
    var card = document.getElementById('nexi-chat');
    var target = document.getElementById('nexi-chat-embed');
    var statusText = document.getElementById('nexi-chat-status-text');
    var start = document.getElementById('nexi-chat-start');
    if (!card || !target) return;

    var settled = false;

    function ready() {
        if (settled) return;
        settled = true;
        card.classList.add('is-ready');
    }

    // Shown if the chat is blocked (ad blocker, network) so the page is never a dead end.
    function failed() {
        if (settled) return;
        settled = true;
        card.classList.add('is-failed');
        if (statusText) {
            statusText.innerHTML = 'Sorry, Nexi could not be loaded. Please <a href="/contact-us/">contact our team</a> instead.';
        }
    }

    // Zendesk adds its iframe to the target when the chat is up.
    try {
        new MutationObserver(function (mutations, observer) {
            if (target.querySelector('iframe')) {
                observer.disconnect();
                ready();
            }
        }).observe(target, { childList: true, subtree: true });
    } catch (e) {}

    if (typeof window.zE !== 'function') {
        failed();
    } else {
        setTimeout(failed, 15000);
        try {
            window.zE('messenger', 'render', {
                mode: 'embedded',
                widget: { targetElement: '#nexi-chat-embed' }
            }, function (error) {
                if (error) failed();
            });
        } catch (e) {
            failed();
        }

        // Phones only: Zendesk's header has a "minimise" arrow. Embedded, the chat stays
        // put, but Zendesk then resets the page scroll to the top. Put the visitor back.
        try {
            var lastY = window.pageYOffset;
            window.addEventListener('scroll', function () { lastY = window.pageYOffset; }, { passive: true });
            window.zE('messenger:on', 'close', function () {
                var y = lastY;
                [0, 60, 200].forEach(function (ms) {
                    setTimeout(function () { window.scrollTo({ top: y, behavior: 'instant' }); }, ms);
                });
            });
        } catch (e) {}
    }

    // "Start a conversation": bring the chat into view and put focus in it.
    if (start) {
        start.addEventListener('click', function (e) {
            e.preventDefault();
            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            card.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
            card.classList.add('is-highlight');
            setTimeout(function () { card.classList.remove('is-highlight'); }, 1400);
            // Focus once the scroll has finished: focusing straight away cancels a smooth scroll.
            setTimeout(function () {
                var frame = target.querySelector('iframe');
                if (frame) {
                    try { frame.focus({ preventScroll: true }); } catch (err) {}
                }
            }, reduceMotion ? 0 : 700);
        });
    }
})();
</script>
<?php

get_footer();
