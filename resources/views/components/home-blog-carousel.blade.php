@props(['blogs' => collect()])
{{--
    Homepage blog carousel.
    Shows the latest published posts from the dashboard (Blogs). A post appears here
    automatically once its status is "published" and it has a publish date.
    If there are no published posts, the whole section is hidden.
--}}
@if($blogs->isNotEmpty())
<style>
    .hb-section { --hb-navy: #17154c; --hb-orange: #f89838; --hb-cream: #f7f2e8; padding: 90px 0 80px; background: var(--hb-cream); position: relative; overflow: hidden; }
    .hb-section::before { content: ""; position: absolute; width: 440px; height: 440px; border-radius: 50%; border: 2px dashed rgba(248, 152, 56, .35); left: -170px; top: -190px; }
    .hb-section::after { content: ""; position: absolute; width: 300px; height: 300px; border-radius: 50%; background: rgba(23, 21, 76, .05); right: -90px; bottom: -120px; }
    .hb-section .container { position: relative; z-index: 1; }
    .hb-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 30px; margin-bottom: 40px; }
    .hb-eyebrow { display: inline-flex; align-items: center; gap: 10px; color: var(--hb-orange); font-size: 13px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; margin-bottom: 12px; }
    .hb-eyebrow::before { content: ""; width: 34px; height: 2px; background: var(--hb-orange); border-radius: 2px; }
    .hb-head h2 { font-size: 36px; line-height: 1.25; font-weight: 700; color: var(--hb-navy); margin: 0 0 12px; }
    .hb-head h2 span { color: var(--hb-orange); }
    .hb-head p { font-size: 16px; line-height: 1.7; color: #4a4a5e; margin: 0; padding: 0; max-width: 560px; }
    .hb-controls { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }
    .hb-arrow { width: 50px; height: 50px; border-radius: 50%; border: 2px solid var(--hb-navy); background: transparent; color: var(--hb-navy); display: inline-flex; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; transition: all .25s; }
    .hb-arrow:hover:not(:disabled) { background: var(--hb-navy); color: #fff; }
    .hb-arrow:disabled { opacity: .35; cursor: default; }
    .hb-all { display: inline-flex; align-items: center; gap: 10px; margin-left: 6px; padding: 13px 24px; border-radius: 6px; background: var(--hb-orange); border: 2px solid var(--hb-orange); color: #fff; font-weight: 600; font-size: 15px; text-decoration: none; white-space: nowrap; transition: all .25s; }
    .hb-all:hover { background: transparent; color: var(--hb-orange); }

    .hb-track { display: flex; gap: 26px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; padding: 10px 4px 30px; margin: -10px -4px 0; scrollbar-width: none; }
    .hb-track::-webkit-scrollbar { display: none; }
    .hb-card { flex: 0 0 calc((100% - 52px) / 3); scroll-snap-align: start; background: #fff; border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 12px 32px rgba(23, 21, 76, .08); transition: transform .35s ease, box-shadow .35s ease; position: relative; text-decoration: none; }
    .hb-card::after { content: ""; position: absolute; left: 0; bottom: 0; height: 4px; width: 0; background: var(--hb-orange); transition: width .4s ease; }
    .hb-card:hover { transform: translateY(-8px); box-shadow: 0 26px 50px rgba(23, 21, 76, .16); }
    .hb-card:hover::after { width: 100%; }
    .hb-media { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: linear-gradient(135deg, #0f0d38, #232170); display: block; }
    .hb-media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .6s ease; }
    .hb-card:hover .hb-media img { transform: scale(1.07); }
    .hb-media .hb-noimg { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: rgba(255, 255, 255, .35); font-size: 46px; }
    .hb-chip { position: absolute; top: 16px; left: 16px; background: rgba(23, 21, 76, .88); color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; padding: 6px 12px; border-radius: 30px; backdrop-filter: blur(4px); }
    .hb-date { position: absolute; right: 16px; bottom: 16px; width: 58px; height: 62px; border-radius: 12px; background: var(--hb-orange); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1; box-shadow: 0 10px 20px rgba(248, 152, 56, .4); z-index: 1; }
    .hb-date strong { font-size: 22px; font-weight: 800; }
    .hb-date small { font-size: 11px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; margin-top: 4px; }
    .hb-body { padding: 26px 26px 28px; display: flex; flex-direction: column; flex: 1; }
    .hb-meta { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #8a8a9c; margin-bottom: 12px; }
    .hb-meta i { color: var(--hb-orange); }
    .hb-card h3 { font-size: 19px; line-height: 1.4; font-weight: 700; color: var(--hb-navy); margin: 0 0 12px; padding: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .25s; }
    .hb-card:hover h3 { color: var(--hb-orange); }
    .hb-card p { font-size: 15px; line-height: 1.7; color: #4a4a5e; margin: 0 0 20px; padding: 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .hb-more { margin-top: auto; display: inline-flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px; color: var(--hb-navy); text-transform: uppercase; letter-spacing: 1px; }
    .hb-more i { color: var(--hb-orange); transition: transform .25s; }
    .hb-card:hover .hb-more i { transform: translateX(6px); }

    .hb-dots { display: flex; justify-content: center; gap: 8px; margin-top: 6px; }
    .hb-dot { width: 10px; height: 10px; border-radius: 10px; border: 0; padding: 0; background: rgba(23, 21, 76, .2); cursor: pointer; transition: all .3s; }
    .hb-dot.is-active { width: 30px; background: var(--hb-orange); }

    @media (max-width: 991.98px) {
        .hb-section { padding: 70px 0 64px; }
        .hb-head { flex-direction: column; align-items: flex-start; }
        .hb-head h2 { font-size: 30px; }
        .hb-card { flex-basis: calc((100% - 26px) / 2); }
    }
    @media (max-width: 767.98px) {
        .hb-section { padding: 56px 0 52px; }
        .hb-head { margin-bottom: 28px; gap: 20px; }
        .hb-head h2 { font-size: 26px; }
        .hb-controls { width: 100%; }
        .hb-all { margin-left: auto; padding: 11px 18px; font-size: 14px; }
        .hb-arrow { width: 44px; height: 44px; }
        .hb-track { gap: 16px; }
        .hb-card { flex-basis: 86%; }
        .hb-body { padding: 24px 20px 24px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hb-track { scroll-behavior: auto; }
        .hb-card, .hb-media img, .hb-more i { transition: none; }
    }
</style>

<section class="hb-section" aria-labelledby="hb-title">
    <div class="container">
        <div class="hb-head">
            <div>
                <div class="hb-eyebrow">From Our Blog</div>
                <h2 id="hb-title">Tips and Guides for <span>Authors</span></h2>
                <p>Practical advice on writing, editing, publishing, and marketing your book, from the Bookora Publishing team.</p>
            </div>
            <div class="hb-controls">
                <button type="button" class="hb-arrow" data-hb-prev aria-label="Previous articles"><i class="fas fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" class="hb-arrow" data-hb-next aria-label="Next articles"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                <a href="{{ route('blog.index') }}" class="hb-all">View All Articles <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>

        <div class="hb-track" data-hb-track tabindex="0" aria-label="Latest blog articles">
            @foreach($blogs as $blog)
                @php
                    $plain = trim(preg_replace('/\s+/', ' ', strip_tags(\App\Support\BlogSeo::strip((string) $blog->content))));
                    $summary = $blog->excerpt ? strip_tags($blog->excerpt) : \Illuminate\Support\Str::limit($plain, 150);
                    $minutes = max(1, (int) ceil(str_word_count($plain) / 200));
                @endphp
                <a href="{{ route('blog.show', $blog->slug) }}" class="hb-card">
                    <span class="hb-media">
                        @if($blog->featured_image)
                            <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}" loading="lazy">
                        @else
                            <span class="hb-noimg"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                        @endif
                        @if($blog->category)
                            <span class="hb-chip">{{ $blog->category->name }}</span>
                        @endif
                        @if($blog->published_at)
                            <span class="hb-date"><strong>{{ $blog->published_at->format('d') }}</strong><small>{{ $blog->published_at->format('M') }}</small></span>
                        @endif
                    </span>
                    <span class="hb-body">
                        <span class="hb-meta"><i class="far fa-clock" aria-hidden="true"></i> {{ $minutes }} min read</span>
                        <h3>{{ $blog->title }}</h3>
                        <p>{{ $summary }}</p>
                        <span class="hb-more">Read Article <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                    </span>
                </a>
            @endforeach
        </div>

        <div class="hb-dots" data-hb-dots></div>
    </div>
</section>

<script>
(function () {
    var section = document.currentScript.previousElementSibling;
    var track = section.querySelector('[data-hb-track]');
    var prev = section.querySelector('[data-hb-prev]');
    var next = section.querySelector('[data-hb-next]');
    var dotsBox = section.querySelector('[data-hb-dots]');
    var cards = Array.prototype.slice.call(track.children);
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var timer = null, paused = false;

    function step() {
        if (cards.length < 2) return track.clientWidth;
        return cards[1].offsetLeft - cards[0].offsetLeft;
    }
    function perView() { return Math.max(1, Math.round(track.clientWidth / step())); }
    function pages() { return Math.max(1, cards.length - perView() + 1); }
    function current() { return Math.round(track.scrollLeft / step()); }
    function atEnd() { return track.scrollLeft + track.clientWidth >= track.scrollWidth - 4; }
    function go(i) { track.scrollTo({ left: Math.max(0, Math.min(i, pages() - 1)) * step() }); }

    function buildDots() {
        dotsBox.innerHTML = '';
        var n = pages();
        dotsBox.style.display = n > 1 ? '' : 'none';
        for (var i = 0; i < n; i++) {
            var d = document.createElement('button');
            d.type = 'button';
            d.className = 'hb-dot';
            d.setAttribute('aria-label', 'Go to article ' + (i + 1));
            d.addEventListener('click', (function (k) { return function () { go(k); restart(); }; })(i));
            dotsBox.appendChild(d);
        }
        update();
    }
    function update() {
        var c = current();
        Array.prototype.forEach.call(dotsBox.children, function (d, i) { d.classList.toggle('is-active', i === c); });
        prev.disabled = track.scrollLeft <= 4;
        next.disabled = atEnd();
        var noScroll = track.scrollWidth <= track.clientWidth + 4;
        prev.style.display = next.style.display = noScroll ? 'none' : '';
    }

    prev.addEventListener('click', function () { go(current() - 1); restart(); });
    next.addEventListener('click', function () { go(current() + 1); restart(); });
    track.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') { e.preventDefault(); go(current() + 1); restart(); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); go(current() - 1); restart(); }
    });
    var raf;
    track.addEventListener('scroll', function () { cancelAnimationFrame(raf); raf = requestAnimationFrame(update); }, { passive: true });
    window.addEventListener('resize', buildDots);

    // Gentle auto-advance; pauses while the visitor is hovering, focusing or touching.
    function tick() {
        if (paused || document.hidden) return;
        if (atEnd()) go(0); else go(current() + 1);
    }
    function restart() {
        if (reduceMotion) return;
        clearInterval(timer);
        timer = setInterval(tick, 5000);
    }
    ['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) {
        section.addEventListener(ev, function () { paused = true; }, { passive: true });
    });
    ['mouseleave', 'focusout', 'touchend'].forEach(function (ev) {
        section.addEventListener(ev, function () { paused = false; }, { passive: true });
    });

    buildDots();
    restart();
})();
</script>
@endif
