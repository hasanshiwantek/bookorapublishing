{{--
    Video testimonials carousel (centre card with smaller, faded cards behind it on each side).
    Used on the homepage and on the testimonials page: <x-video-testimonial-carousel />
    The reviews come from resources/data/video-testimonials.php (only the video and title are shown).
--}}
@once
<style>
    .cf-carousel {
        --cf-w: 480px;          /* width of the centre card */
        --cf-step1: 330px;      /* how far the first side cards sit from the centre */
        --cf-step2: 540px;      /* how far the outer side cards sit from the centre */
        --cf-navy: #011f52;
        --cf-orange: #f89838;
        position: relative; padding: 40px 0 10px; overflow: hidden;
    }
    .cf-stage {
        position: relative;
        height: 600px;          /* updated by the script to fit the centre card */
        margin: 0 auto;
        transition: height .3s ease;
        touch-action: pan-y;
        /* soft fade where the outer cards meet the edges of the section */
        -webkit-mask-image: linear-gradient(90deg, transparent 0, #000 7%, #000 93%, transparent 100%);
                mask-image: linear-gradient(90deg, transparent 0, #000 7%, #000 93%, transparent 100%);
    }
    .cf-card {
        position: absolute;
        top: 0;
        left: 50%;
        width: var(--cf-w);
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(1, 31, 82, .12);
        transform: translateX(-50%) scale(.5);
        opacity: 0;
        z-index: 0;
        pointer-events: none;
        transition: transform .6s cubic-bezier(.25, .8, .25, 1), opacity .6s ease, box-shadow .6s ease;
    }
    /* Soft white veil over the side cards (solid cards, not see-through) */
    .cf-card::after {
        content: ""; position: absolute; inset: 0; z-index: 3;
        background: rgba(255, 255, 255, .55);
        opacity: 1; transition: opacity .6s ease; pointer-events: none;
    }
    .cf-card[data-pos="0"] {
        transform: translateX(-50%) scale(1); opacity: 1; z-index: 5; pointer-events: auto;
        box-shadow: 0 24px 60px rgba(1, 31, 82, .25);
    }
    .cf-card[data-pos="0"]::after { opacity: 0; }
    .cf-card[data-pos="1"]  { transform: translateX(calc(-50% + var(--cf-step1))) scale(.8); opacity: 1; z-index: 4; }
    .cf-card[data-pos="-1"] { transform: translateX(calc(-50% - var(--cf-step1))) scale(.8); opacity: 1; z-index: 4; }
    .cf-card[data-pos="2"]  { transform: translateX(calc(-50% + var(--cf-step2))) scale(.62); opacity: 1; z-index: 3; }
    .cf-card[data-pos="-2"] { transform: translateX(calc(-50% - var(--cf-step2))) scale(.62); opacity: 1; z-index: 3; }
    .cf-card[data-pos="2"]::after, .cf-card[data-pos="-2"]::after { background: rgba(255, 255, 255, .72); }
    /* Side cards: click one to bring it to the centre */
    .cf-card[data-pos="1"], .cf-card[data-pos="-1"],
    .cf-card[data-pos="2"], .cf-card[data-pos="-2"] { pointer-events: auto; cursor: pointer; }
    .cf-card:not([data-pos="0"]) video { pointer-events: none; }

    /* Video frame: the same square frame for every video; the whole video is shown,
       with a blurred copy of its thumbnail filling the space around it */
    .cf-media { position: relative; aspect-ratio: 1 / 1; background: var(--cf-navy); overflow: hidden; }
    .cf-media-bg {
        position: absolute; inset: -30px;
        background-size: cover; background-position: center;
        filter: blur(22px) brightness(.5) saturate(1.1);
    }
    .cf-media video { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: contain; }

    /* Large play button over the video (the video's own controls appear once it plays) */
    .cf-play {
        position: absolute; z-index: 2; top: 50%; left: 50%;
        width: 78px; height: 78px; margin: -39px 0 0 -39px;
        border-radius: 50%; border: 0; padding: 0 0 0 5px;
        background: var(--cf-orange); color: #fff; font-size: 26px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 0 0 10px rgba(248, 152, 56, .28), 0 10px 25px rgba(0, 0, 0, .3);
        cursor: pointer; transition: transform .25s ease, background .25s ease;
    }
    .cf-play:hover, .cf-play:focus-visible { transform: scale(1.08); background: #ff8a14; outline: none; }
    .cf-card:not([data-pos="0"]) .cf-play { pointer-events: none; }
    .cf-card.is-started .cf-play { display: none; }

    /* "Tap for sound" button: shown on the centre video while it plays muted
       (browsers block sound until the visitor clicks, taps or presses a key) */
    .cf-sound {
        /* top-right corner, so the brand logo at the top of the videos stays visible */
        position: absolute; top: 14px; right: 14px; z-index: 3;
        display: none; align-items: center; gap: 8px;
        padding: 9px 16px 9px 14px; border: 0; border-radius: 999px;
        background: var(--cf-orange, #f89838); color: #fff;
        font-size: 14px; font-weight: 600; line-height: 1; white-space: nowrap;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .25); cursor: pointer;
        animation: cfSoundPulse 2s ease-in-out infinite;
    }
    .cf-sound i { font-size: 16px; }
    @media (max-width: 767.98px) {
        .cf-sound { top: 10px; right: 10px; padding: 7px 12px 7px 10px; font-size: 12px; }
        .cf-sound i { font-size: 14px; }
    }
    .cf-sound:hover, .cf-sound:focus-visible { background: #ff8a14; outline: none; }
    .cf-card[data-pos="0"].is-started.is-muted .cf-sound { display: inline-flex; }
    @keyframes cfSoundPulse {
        0%, 100% { box-shadow: 0 6px 18px rgba(0, 0, 0, .25), 0 0 0 0 rgba(248, 152, 56, .55); }
        50%      { box-shadow: 0 6px 18px rgba(0, 0, 0, .25), 0 0 0 10px rgba(248, 152, 56, 0); }
    }
    @media (prefers-reduced-motion: reduce) { .cf-sound { animation: none; } }

    .cf-body { padding: 22px 30px 26px; text-align: center; border-top: 4px solid transparent; transition: border-color .6s ease; }
    .cf-card[data-pos="0"] .cf-body { border-top-color: var(--cf-orange); }
    .cf-title { font-size: 21px; line-height: 1.35; font-weight: 800; color: var(--cf-navy); margin: 0; }

    /* Arrows sit on the edges of the centre card */
    .cf-arrow {
        position: absolute; top: calc(40px + var(--cf-h, 600px) / 2); z-index: 10; transform: translateY(-50%);
        width: 52px; height: 52px; border-radius: 50%;
        border: 2px solid var(--cf-orange); background: var(--cf-orange); color: #fff;
        font-size: 20px; line-height: 1; display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: .3s; box-shadow: 0 8px 20px rgba(1, 31, 82, .2);
    }
    .cf-arrow:hover, .cf-arrow:focus-visible { background: #fff; color: var(--cf-orange); outline: none; }
    .cf-prev { left: calc(50% - var(--cf-w) / 2 - 26px); }
    .cf-next { right: calc(50% - var(--cf-w) / 2 - 26px); }
    .cf-dots { display: flex; justify-content: center; gap: 8px; margin-top: 26px; }
    .cf-dot { width: 10px; height: 10px; padding: 0; border-radius: 50%; border: 0; background: rgba(1, 31, 82, .2); cursor: pointer; transition: .3s; }
    .cf-dot.is-active { width: 28px; border-radius: 5px; background: var(--cf-orange); }

    @media (max-width: 1399.98px) {
        .cf-carousel { --cf-w: 450px; --cf-step1: 310px; --cf-step2: 500px; }
    }
    @media (max-width: 1199.98px) {
        .cf-carousel { --cf-w: 410px; --cf-step1: 280px; --cf-step2: 450px; }
        .cf-title { font-size: 19px; }
    }
    @media (max-width: 991.98px) {
        .cf-carousel { --cf-w: 370px; --cf-step1: 250px; --cf-step2: 400px; }
        .cf-title { font-size: 18px; }
        .cf-play { width: 66px; height: 66px; margin: -33px 0 0 -33px; font-size: 22px; }
    }
    @media (max-width: 767.98px) {
        .cf-carousel { --cf-w: min(84vw, 380px); --cf-step1: 38vw; }
        .cf-card[data-pos="2"], .cf-card[data-pos="-2"] { opacity: 0; pointer-events: none; }
        .cf-stage { -webkit-mask-image: none; mask-image: none; }
        .cf-body { padding: 18px 20px 22px; }
        .cf-title { font-size: 17px; }
        .cf-nav { display: flex; justify-content: center; gap: 18px; margin-top: 18px; }
        .cf-arrow { position: static; transform: none; width: 46px; height: 46px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .cf-card, .cf-card::after, .cf-stage { transition: none; }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cf-carousel').forEach(function (root) {
        var stage = root.querySelector('.cf-stage');
        var cards = Array.prototype.slice.call(stage.querySelectorAll('.cf-card'));
        var dots = Array.prototype.slice.call(root.querySelectorAll('.cf-dot'));
        var count = cards.length;
        if (!count) return;
        var active = 0;
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // AUTOPLAY: the centre video plays by itself while the carousel is on screen.
        // It plays WITH SOUND. Browsers block sound until the visitor has clicked, tapped
        // or pressed a key on the page; until then it plays muted and the sound turns on
        // at the visitor's first click/tap/key anywhere on the page. If the visitor mutes
        // a video themselves, later videos stay muted until they unmute again.
        // When a video ends, the next one moves to the centre and plays.
        // To turn autoplay off, set AUTOPLAY to false.
        var AUTOPLAY = !reduced;
        var inView = false, userMuted = false, needsUnmute = false, userPaused = false;
        // Change muted from the script, remembering it so it isn't mistaken for the visitor's choice
        function setMuted(video, value) { video._cfExpectMuted = value; video.muted = value; }
        function centreVideo() { return cards[active].querySelector('video'); }
        function playCentre() {
            if (!AUTOPLAY || !inView) return;
            var card = cards[active], video = centreVideo();
            userPaused = false;
            card.classList.add('is-started');
            video.setAttribute('controls', '');
            video.removeAttribute('tabindex');
            setMuted(video, userMuted);
            needsUnmute = false;
            var p = video.play();
            if (p && p.catch) p.catch(function () {
                // Sound blocked by the browser: try again without sound
                setMuted(video, true);
                needsUnmute = !userMuted;   // turn the sound on at the first click/tap/key
                var p2 = video.play();
                if (p2 && p2.catch) p2.catch(function () {
                    // Autoplay blocked completely: show the play button again
                    card.classList.remove('is-started');
                    video.removeAttribute('controls');
                });
            });
        }

        function layout() {
            cards.forEach(function (card, i) {
                var pos = i - active;
                if (pos > count / 2) pos -= count;
                if (pos < -count / 2) pos += count;
                card.setAttribute('data-pos', Math.abs(pos) <= 2 ? String(pos) : (pos > 0 ? 'far-right' : 'far-left'));
                var isActive = pos === 0;
                card.setAttribute('aria-hidden', isActive ? 'false' : 'true');
                var video = card.querySelector('video');
                var play = card.querySelector('.cf-play');
                play.tabIndex = isActive ? 0 : -1;
                if (!isActive) {
                    // Leaving the centre: stop the video and show its play button again
                    if (!video.paused) video.pause();
                    video.removeAttribute('controls');
                    video.setAttribute('tabindex', '-1');
                    card.classList.remove('is-started');
                }
            });
            dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === active); });
            var h = cards[active].offsetHeight;
            stage.style.height = h + 'px';
            root.style.setProperty('--cf-h', h + 'px');
        }
        function go(index) {
            active = (index + count) % count;
            layout();
            restart();
            playCentre();
        }

        // Play button: start the centre video and show its controls
        cards.forEach(function (card, i) {
            var video = card.querySelector('video');
            card.querySelector('.cf-play').addEventListener('click', function (e) {
                e.stopPropagation();
                if (i !== active) { go(i); return; }
                card.classList.add('is-started');
                video.setAttribute('controls', '');
                video.removeAttribute('tabindex');
                userMuted = false;
                setMuted(video, false);
                userPaused = false;
                video.play();
            });
            video.addEventListener('play', function () {
                card.classList.add('is-started');
                cards.forEach(function (other) {
                    var v = other.querySelector('video');
                    if (v !== video && !v.paused) v.pause();
                });
            });
            // Visitor turned the sound on or off
            // "Tap for sound" button: shows while this video is muted
            function syncSound() { card.classList.toggle('is-muted', video.muted); }
            syncSound();
            card.querySelector('.cf-sound').addEventListener('click', function (e) {
                e.stopPropagation();
                userMuted = false;
                needsUnmute = false;
                setMuted(video, false);
                syncSound();
                if (video.paused) video.play().catch(function () {});
            });
            video.addEventListener('volumechange', function () {
                syncSound();
                if (video.muted === video._cfExpectMuted) return;   // changed by the script
                video._cfExpectMuted = video.muted;
                if (i === active) { userMuted = video.muted; needsUnmute = false; }
            });
            // Visitor paused the video themselves: stay on it until they move on
            video.addEventListener('pause', function () {
                if (i === active && !video.ended && inView && !document.hidden) userPaused = true;
            });
            // Video finished: bring the next one to the centre and play it
            video.addEventListener('ended', function () {
                if (i === active) go(active + 1);
            });
            card.addEventListener('click', function () { if (i !== active) go(i); });
        });

        root.querySelector('.cf-prev').addEventListener('click', function () { go(active - 1); });
        root.querySelector('.cf-next').addEventListener('click', function () { go(active + 1); });
        dots.forEach(function (dot, i) { dot.addEventListener('click', function () { go(i); }); });

        // Swipe on touch screens
        var startX = null;
        stage.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
        stage.addEventListener('touchend', function (e) {
            if (startX === null) return;
            var dx = e.changedTouches[0].clientX - startX; startX = null;
            if (Math.abs(dx) > 40) go(dx > 0 ? active - 1 : active + 1);
        });

        // Moves on its own, but not while hovered, while a video plays,
        // or for visitors who turned animations off
        var hovering = false, timer = null, DELAY = 6000;
        function playing() {
            return cards.some(function (c) { var v = c.querySelector('video'); return !v.paused && !v.ended; });
        }
        function restart() {
            clearInterval(timer);
            if (reduced) return;
            timer = setInterval(function () {
                if (!hovering && !playing() && !userPaused && !document.hidden) { go(active + 1); }
            }, DELAY);
        }
        root.addEventListener('mouseenter', function () { hovering = true; });
        root.addEventListener('mouseleave', function () { hovering = false; });

        // Play only while the carousel is on screen; pause when scrolled away
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                inView = entries[0].isIntersecting;
                var v = centreVideo();
                if (inView) { if (v.paused && !userPaused) playCentre(); }
                else if (!v.paused) { v.pause(); userPaused = false; }
            }, { threshold: 0.5 }).observe(stage);
        }
        // First click, tap or key press on the page: browsers now allow sound, so unmute
        function unmuteOnGesture(e) {
            if (!needsUnmute || userMuted) return;
            // A click on the video itself (its own sound button) is left to the video
            if (e.target && e.target.tagName === 'VIDEO') return;
            var v = centreVideo();
            needsUnmute = false;
            setMuted(v, false);
            if (v.paused && inView && !userPaused) v.play().catch(function () {});
        }
        ['pointerdown', 'touchstart', 'keydown'].forEach(function (type) {
            document.addEventListener(type, unmuteOnGesture, { capture: true, passive: true });
        });

        document.addEventListener('visibilitychange', function () {
            var v = centreVideo();
            if (document.hidden) { if (!v.paused) v.pause(); userPaused = false; }
            else if (inView && !userPaused) playCentre();
        });

        window.addEventListener('resize', layout);
        window.addEventListener('load', layout);
        layout();
        restart();
    });
});
</script>
@endonce

@php($cfReviews = require resource_path('data/video-testimonials.php'))
<div class="cf-carousel">
    <div class="cf-stage" aria-roledescription="carousel" aria-label="Video testimonials">
        @foreach ($cfReviews as $review)
        <div class="cf-card" data-pos="{{ $loop->first ? '0' : 'far-right' }}" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}">
            <div class="cf-media">
                <div class="cf-media-bg" style="background-image: url('{{ $review['poster'] }}');"></div>
                <video controlsList="nodownload" preload="none" playsinline poster="{{ $review['poster'] }}">
                    <source src="{{ $review['video'] }}" type="video/mp4">
                    Your browser does not support HTML5 video.
                </video>
                <button type="button" class="cf-play" aria-label="Play video: {{ $review['title'] }}"><i class="fa fa-play" aria-hidden="true"></i></button>
                <button type="button" class="cf-sound" aria-label="Turn on sound"><i class="fa fa-volume-up" aria-hidden="true"></i> Tap for sound</button>
            </div>
            <div class="cf-body">
                <h3 class="cf-title">{{ $review['title'] }}</h3>
            </div>
        </div>
        @endforeach
    </div>
    <div class="cf-nav">
        <button type="button" class="cf-arrow cf-prev" aria-label="Previous testimonial"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button" class="cf-arrow cf-next" aria-label="Next testimonial"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>
    </div>
    <div class="cf-dots">
        @foreach ($cfReviews as $review)
        <button type="button" class="cf-dot{{ $loop->first ? ' is-active' : '' }}" aria-label="Show testimonial {{ $loop->iteration }}"></button>
        @endforeach
    </div>
</div>
