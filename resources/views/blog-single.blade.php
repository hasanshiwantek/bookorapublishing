@extends('components.layout')

{{-- SEO: values from the blog form's "SEO (Google search)" fields, with fallbacks
     (see app/Support/BlogSeo.php). Was: title "Home" and canonical pointing to the homepage. --}}
@section('title', $seo['title'])
@section('description', $seo['description'])
@section('canonical')
<link rel="canonical" href="{{ $seo['url'] }}" />
<meta name="title" content="{{ $seo['title'] }}">
@if($seo['tags'] !== '')
<meta name="keywords" content="{{ $seo['tags'] }}">
@endif
<meta property="og:type" content="article">
<meta property="og:site_name" content="Bookora Publishing">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $seo['url'] }}">
@if($seo['image'])
<meta property="og:image" content="{{ $seo['image'] }}">
@endif
<meta name="twitter:card" content="{{ $seo['image'] ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $seo['title'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">
@if($seo['image'])
<meta name="twitter:image" content="{{ $seo['image'] }}">
@endif
@if($blog->published_at)
<meta property="article:published_time" content="{{ $blog->published_at->toIso8601String() }}">
@endif
<link rel="stylesheet" href="/assets/css/blog.css">
{{-- Blog post styles kept here (not in public/assets/css/blog.css) so they always go into the build:
     full featured picture, readable post text, and the FAQ accordion. --}}
<style>
/* =========================================================
   BLOG POST FIXES (added)
   1. Featured image: show the whole picture instead of
      cropping it into a fixed-height box.
   2. Post body: readable sizes and styling for content
      written in the editor or pasted as HTML (div, h1...).
   To undo, delete everything from here to the end of file.
========================================================= */

.single-blog-featured-image,
.single-blog-featured-image img {
    height: auto !important;
}

.single-blog-featured-image {
    background: transparent;
    border-radius: 10px;
}

.single-blog-featured-image img {
    /* whole picture; tall pictures are limited in height and centred */
    width: auto;
    max-width: 100%;
    max-height: 720px;
    margin: 0 auto;
    object-fit: contain;
}

.single-blog-content {
    font-size: 17px;
    line-height: 1.75;
    color: #333333;
    overflow-wrap: break-word;
}

.single-blog-content p,
.single-blog-content div:not([class]) {
    margin: 0 0 16px;
}

.single-blog-content h1 { font-size: 30px; line-height: 1.25; margin: 32px 0 14px; }
.single-blog-content h2 { font-size: 25px; line-height: 1.3;  margin: 30px 0 12px; }
.single-blog-content h3 { font-size: 21px; line-height: 1.35; margin: 24px 0 10px; }
.single-blog-content h4 { font-size: 18px; line-height: 1.4;  margin: 20px 0 8px; }
.single-blog-content h5,
.single-blog-content h6 { font-size: 16px; margin: 18px 0 8px; }

.single-blog-content h1,
.single-blog-content h2,
.single-blog-content h3,
.single-blog-content h4,
.single-blog-content h5,
.single-blog-content h6 {
    color: #17154c;
    font-weight: 700;
    text-transform: none;
    letter-spacing: normal;
}

.single-blog-content > :first-child { margin-top: 0; }

.single-blog-content ul,
.single-blog-content ol { margin: 0 0 18px; padding-left: 24px; }
.single-blog-content ul { list-style: disc; }
.single-blog-content ol { list-style: decimal; }
.single-blog-content li { margin-bottom: 8px; }

.single-blog-content a { color: #f89838; text-decoration: underline; }
.single-blog-content a:hover { color: #17154c; }

.single-blog-content blockquote {
    margin: 24px 0;
    padding: 16px 20px;
    border-left: 4px solid #f89838;
    background: #fff6ec;
    color: #333333;
    font-style: italic;
    border-radius: 0 8px 8px 0;
}

.single-blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
}

.single-blog-content figcaption { font-size: 14px; color: #777777; }

.single-blog-content table { display: block; overflow-x: auto; font-size: 15px; }
.single-blog-content th { background: #17154c; color: #ffffff; }

.single-blog-content pre {
    font-size: 14px;
    background: #f5f5f5;
    border-radius: 6px;
    padding: 14px;
    white-space: pre-wrap;
}

@media (max-width: 767.98px) {
    .single-blog-content { font-size: 16px; }
    .single-blog-content h1 { font-size: 25px; }
    .single-blog-content h2 { font-size: 22px; }
    .single-blog-content h3 { font-size: 19px; }
}



/* =========================================================
   BLOG FAQ ACCORDION (added)
   For FAQ HTML pasted in a post, in this pattern:
     <div class="accordion">
       <input id="item1" type="checkbox" />
       <h3><label for="item1">Question</label></h3>
       <div class="content"><p>Answer</p></div>
       ...
     </div>
   Click a question to open or close its answer.
========================================================= */

.single-blog-content .blog-faqs { margin: 36px 0 10px; }

.single-blog-content .accordion { margin-top: 16px; }

.single-blog-content .accordion > input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.single-blog-content .accordion > h3 {
    margin: 0 0 12px;
    font-size: 17px;
    line-height: 1.45;
}

.single-blog-content .accordion > h3 label {
    display: block;
    position: relative;
    padding: 18px 60px 18px 22px;
    background: #ffffff;
    border: 1px solid #e7e6f0;
    border-radius: 10px;
    color: #17154c;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(23, 21, 76, .04);
    transition: border-color .2s, box-shadow .2s, color .2s;
}

.single-blog-content .accordion > h3 label:hover {
    border-color: #f89838;
    box-shadow: 0 6px 18px rgba(23, 21, 76, .07);
}

/* round icon on the right: a "+" that turns into a "-" when open */
.single-blog-content .accordion > h3 label::before,
.single-blog-content .accordion > h3 label::after {
    content: "";
    position: absolute;
    right: 31px;
    top: 50%;
    width: 12px;
    height: 2px;
    margin: -1px 0 0 0;
    background: #ffffff;
    border-radius: 2px;
    z-index: 1;
    transition: transform .25s ease;
}
.single-blog-content .accordion > h3 label::after { transform: rotate(90deg); }
.single-blog-content .accordion > h3 label {
    background-image: radial-gradient(circle at calc(100% - 37px) 50%, #f89838 0 15px, transparent 15.5px);
}

.single-blog-content .accordion > .content {
    display: none;
    margin: -12px 0 12px;
    padding: 4px 22px 8px;
    background: #ffffff;
    border: 1px solid #f89838;
    border-top: none;
    border-radius: 0 0 10px 10px;
    box-shadow: 0 8px 20px rgba(23, 21, 76, .07);
    color: #4a4a5a;
}

.single-blog-content .accordion > .content > :first-child {
    padding-top: 16px;
    border-top: 1px solid #f3e3d2;
}

.single-blog-content .accordion > input:checked + h3 label {
    border-color: #f89838;
    border-bottom-color: transparent;
    border-radius: 10px 10px 0 0;
    box-shadow: 0 8px 20px rgba(23, 21, 76, .07);
}

.single-blog-content .accordion > input:checked + h3 label::after { transform: rotate(0deg); }

.single-blog-content .accordion > input:checked + h3 + .content {
    display: block;
    animation: blogFaqOpen .25s ease;
}

@keyframes blogFaqOpen {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: none; }
}

.single-blog-content .accordion > input:focus-visible + h3 label {
    outline: 2px solid #f89838;
    outline-offset: 2px;
}

@media (max-width: 767.98px) {
    .single-blog-content .accordion > h3 { font-size: 16px; }
    .single-blog-content .accordion > h3 label { padding: 15px 56px 15px 16px; }
}

@media (prefers-reduced-motion: reduce) {
    .single-blog-content .accordion > input:checked + h3 + .content { animation: none; }
}
</style>
<script>
// Blog FAQ accordion: only one answer open at a time.
// Opening a question closes the one that was open before.
document.addEventListener('change', function (e) {
    var box = e.target;
    if (!box.checked || !box.matches('.single-blog-content .accordion > input[type="checkbox"]')) return;
    box.parentNode.querySelectorAll(':scope > input[type="checkbox"]').forEach(function (other) {
        if (other !== box) other.checked = false;
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById('moreBlogsTrack');
    const sliderContainer = document.querySelector('.more-blogs-slider');

    const prevButton = document.getElementById('moreBlogsPrev');
    const nextButton = document.getElementById('moreBlogsNext');

    if (!slider || !sliderContainer) {
        return;
    }


    const slides = slider.querySelectorAll('.more-blog-slide');


    if (slides.length === 0) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */

    const AUTOPLAY_DELAY = 4000;
    const DRAG_THRESHOLD = 50;


    let currentIndex = 0;

    let autoplayTimer = null;

    let isDragging = false;

    let startX = 0;

    let currentX = 0;

    let startTranslate = 0;

    let currentTranslate = 0;


    /*
    |--------------------------------------------------------------------------
    | Number of visible slides
    |--------------------------------------------------------------------------
    */

    function getVisibleSlides() {

        if (window.innerWidth <= 575) {
            return 1;
        }

        if (window.innerWidth <= 991) {
            return 2;
        }

        return 4;
    }


    /*
    |--------------------------------------------------------------------------
    | Maximum slide index
    |--------------------------------------------------------------------------
    */

    function getMaxIndex() {

        const visibleSlides = getVisibleSlides();

        return Math.max(
            0,
            slides.length - visibleSlides
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Get slide width
    |--------------------------------------------------------------------------
    */

    function getSlideWidth() {

        const visibleSlides = getVisibleSlides();

        return 100 / visibleSlides;
    }


    /*
    |--------------------------------------------------------------------------
    | Update slider
    |--------------------------------------------------------------------------
    */

    function updateSlider(animate = true) {

        const maxIndex = getMaxIndex();

        if (currentIndex > maxIndex) {
            currentIndex = maxIndex;
        }

        if (currentIndex < 0) {
            currentIndex = 0;
        }


        const slideWidth = getSlideWidth();

        currentTranslate = -(currentIndex * slideWidth);


        if (!animate) {
            slider.style.transition = 'none';
        } else {
            slider.style.transition =
                'transform 0.45s ease';
        }


        slider.style.transform =
            `translate3d(${currentTranslate}%, 0, 0)`;


        /*
        |--------------------------------------------------------------------------
        | Buttons
        |--------------------------------------------------------------------------
        */

        if (prevButton) {

            prevButton.disabled =
                currentIndex === 0;

            prevButton.style.opacity =
                currentIndex === 0 ? '0.4' : '1';

        }


        if (nextButton) {

            nextButton.disabled =
                currentIndex >= maxIndex;

            nextButton.style.opacity =
                currentIndex >= maxIndex ? '0.4' : '1';

        }


        /*
        |--------------------------------------------------------------------------
        | Reset transition after resize/no animation
        |--------------------------------------------------------------------------
        */

        if (!animate) {

            requestAnimationFrame(function () {

                slider.style.transition =
                    'transform 0.45s ease';

            });

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Next
    |--------------------------------------------------------------------------
    */

    function nextSlide() {

        const maxIndex = getMaxIndex();

        if (maxIndex === 0) {
            return;
        }


        if (currentIndex >= maxIndex) {

            /*
             * Loop back to first slide
             */

            currentIndex = 0;

        } else {

            currentIndex++;

        }


        updateSlider(true);

    }


    /*
    |--------------------------------------------------------------------------
    | Previous
    |--------------------------------------------------------------------------
    */

    function previousSlide() {

        const maxIndex = getMaxIndex();

        if (maxIndex === 0) {
            return;
        }


        if (currentIndex <= 0) {

            /*
             * Go to last slide
             */

            currentIndex = maxIndex;

        } else {

            currentIndex--;

        }


        updateSlider(true);

    }


    /*
    |--------------------------------------------------------------------------
    | Arrow buttons
    |--------------------------------------------------------------------------
    */

    if (nextButton) {

        nextButton.addEventListener('click', function () {

            stopAutoplay();

            nextSlide();

            startAutoplay();

        });

    }


    if (prevButton) {

        prevButton.addEventListener('click', function () {

            stopAutoplay();

            previousSlide();

            startAutoplay();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | AUTOPLAY
    |--------------------------------------------------------------------------
    */

    function startAutoplay() {

        stopAutoplay();


        if (slides.length <= getVisibleSlides()) {
            return;
        }


        autoplayTimer = setInterval(function () {

            nextSlide();

        }, AUTOPLAY_DELAY);

    }


    function stopAutoplay() {

        if (autoplayTimer) {

            clearInterval(autoplayTimer);

            autoplayTimer = null;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Pause autoplay when mouse enters
    |--------------------------------------------------------------------------
    */

    sliderContainer.addEventListener(
        'mouseenter',
        function () {

            stopAutoplay();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Resume autoplay when mouse leaves
    |--------------------------------------------------------------------------
    */

    sliderContainer.addEventListener(
        'mouseleave',
        function () {

            if (!isDragging) {

                startAutoplay();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | POINTER DOWN
    |--------------------------------------------------------------------------
    */

    sliderContainer.addEventListener(
        'pointerdown',
        function (event) {

            /*
             * Only primary mouse button
             */

            if (
                event.pointerType === 'mouse' &&
                event.button !== 0
            ) {
                return;
            }


            isDragging = true;

            startX = event.clientX;

            currentX = event.clientX;


            const slideWidth = getSlideWidth();

            startTranslate =
                -(currentIndex * slideWidth);


            currentTranslate = startTranslate;


            sliderContainer.classList.add('dragging');


            stopAutoplay();


            slider.style.transition = 'none';


            /*
             * Capture pointer so dragging continues
             * even if pointer leaves the slider.
             */

            if (sliderContainer.setPointerCapture) {

                sliderContainer.setPointerCapture(
                    event.pointerId
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | POINTER MOVE
    |--------------------------------------------------------------------------
    */

    sliderContainer.addEventListener(
        'pointermove',
        function (event) {

            if (!isDragging) {
                return;
            }


            currentX = event.clientX;


            const diff = currentX - startX;


            /*
             * Convert pixels into percentage
             */

            const containerWidth =
                sliderContainer.offsetWidth;


            const diffPercentage =
                (diff / containerWidth) * 100;


            currentTranslate =
                startTranslate + diffPercentage;


            /*
             * Add a little resistance at the edges
             */

            const maxIndex = getMaxIndex();

            const maxTranslate = 0;

            const minTranslate =
                -(maxIndex * getSlideWidth());


            if (currentTranslate > maxTranslate) {

                currentTranslate =
                    maxTranslate +
                    ((currentTranslate - maxTranslate) * 0.25);

            }


            if (currentTranslate < minTranslate) {

                currentTranslate =
                    minTranslate +
                    ((currentTranslate - minTranslate) * 0.25);

            }


            slider.style.transform =
                `translate3d(${currentTranslate}%, 0, 0)`;

        }
    );


    /*
    |--------------------------------------------------------------------------
    | POINTER UP
    |--------------------------------------------------------------------------
    */

    function finishDrag(event) {

        if (!isDragging) {
            return;
        }


        isDragging = false;

        sliderContainer.classList.remove('dragging');


        const diff =
            currentX - startX;


        /*
         * If dragged far enough:
         */

        if (Math.abs(diff) >= DRAG_THRESHOLD) {

            if (diff < 0) {

                /*
                 * Dragged left
                 */

                nextSlide();

            } else {

                /*
                 * Dragged right
                 */

                previousSlide();

            }

        } else {

            /*
             * Not enough movement.
             * Return to current position.
             */

            updateSlider(true);

        }


        startAutoplay();

    }


    sliderContainer.addEventListener(
        'pointerup',
        finishDrag
    );


    sliderContainer.addEventListener(
        'pointercancel',
        finishDrag
    );


    sliderContainer.addEventListener(
        'lostpointercapture',
        function () {

            if (isDragging) {

                finishDrag();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Prevent accidental link click after dragging
    |--------------------------------------------------------------------------
    */

    let wasDragged = false;


    sliderContainer.addEventListener(
        'pointerdown',
        function () {

            wasDragged = false;

        }
    );


    sliderContainer.addEventListener(
        'pointermove',
        function () {

            if (Math.abs(currentX - startX) > 10) {

                wasDragged = true;

            }

        }
    );


    sliderContainer.addEventListener(
        'click',
        function (event) {

            if (wasDragged) {

                event.preventDefault();

                event.stopPropagation();

                wasDragged = false;

            }

        },
        true
    );


    /*
    |--------------------------------------------------------------------------
    | Window resize
    |--------------------------------------------------------------------------
    */

    let resizeTimer;


    window.addEventListener(
        'resize',
        function () {

            clearTimeout(resizeTimer);


            resizeTimer = setTimeout(
                function () {

                    updateSlider(false);

                },
                150
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Initialize
    |--------------------------------------------------------------------------
    */

    updateSlider(false);

    startAutoplay();

});
</script>

@endsection

@section('content')

<section class="single-blog-section">

    <div class="container">

        <div class="row g-4">

            {{-- =====================================================
                 MAIN BLOG CONTENT
            ====================================================== --}}

            <div class="col-lg-8">

                <article class="single-blog">

                    {{-- Category --}}
                    <div class="single-blog-category">
                        {{ strtoupper($blog->category->name ?? 'UNCATEGORIZED') }}
                    </div>


                    {{-- Title --}}
                    <h1 class="single-blog-title">
                        {{ $blog->title }}
                    </h1>


                    {{-- Meta --}}
                    <div class="single-blog-meta">

                        <span class="single-blog-author">
                            @if($blog->author)
                                {{ $blog->author->name }}
                            @endif
                        </span>

                        <span class="single-blog-separator">
                            •
                        </span>

                        <span class="singlepage-blog-meta">
                            {{ optional($blog->published_at)->format('M j, Y') }}
                        </span>

                        <span class="single-blog-separator">
                            •
                        </span>

                        <span class="singlepage-blog-meta">
                            {{ $readingTime }} min read
                        </span>

                    </div>


                    {{-- Featured Image --}}
                    @if($blog->featured_image)

                        <div class="single-blog-featured-image">

                            <img
                                src="{{ asset($blog->featured_image) }}"
                                alt="{{ $blog->title }}"
                            >

                        </div>

                    @endif


                    {{-- Image Caption --}}
                    @if($blog->featured_image)

                        <div class="single-blog-image-caption">
                            An inspiring perspective on
                            {{ strtolower($blog->category->name ?? 'modern life') }}
                            and the ideas shaping today's world.
                        </div>

                    @endif


                    {{-- Content --}}
                    <div class="single-blog-content">

                        {!! $blog->content !!}

                    </div>

                </article>

            </div>


            {{-- =====================================================
                 RECENT SIDEBAR
            ====================================================== --}}

            <div class="col-lg-4">

                <aside class="single-blog-sidebar">

                    <div class="single-sidebar-heading">
                        FEATURED
                    </div>


                    @foreach($recentBlogs as $recentBlog)

                        <article class="sidebar-blog">

                            <a
                                href="{{ route('blog.show', $recentBlog->slug) }}"
                                class="sidebar-blog-link"
                            >

                                <div class="sidebar-blog-image">

                                    @if($recentBlog->featured_image)

                                        <img
                                            src="{{ asset($recentBlog->featured_image) }}"
                                            alt="{{ $recentBlog->title }}"
                                        >

                                    @endif

                                </div>


                                <div class="sidebar-blog-details">

                                    <div class="sidebar-blog-meta">

                                        <span>
                                            {{ strtoupper($recentBlog->category->name ?? 'BLOG') }}
                                        </span>

                                        <span class="single-blog-separator">
                                            •
                                        </span>
                                        <span>
                                            {{ optional($recentBlog->published_at)->format('M j, Y') }}
                                        </span>

                                    </div>


                                    <h3>
                                        {{ $recentBlog->title }}
                                    </h3>

                                </div>

                            </a>

                        </article>

                    @endforeach

                </aside>

            </div>

        </div>


        {{-- =====================================================
             MORE BLOGS
        ====================================================== --}}

        <!-- @if($moreBlogs->isNotEmpty())

            <div class="more-blogs-wrapper single-more-blogs mt-5 pt-4">

                <div class="more-blogs-header d-flex align-items-center justify-content-between mb-4">

                    <h2 class="more-blogs-title">
                        MORE BLOGS
                    </h2>

                    <div class="more-blog-arrows">

                        <button
                            type="button"
                            class="more-blog-arrow"
                            id="moreBlogsPrev"
                        >
                            ‹
                        </button>

                        <button
                            type="button"
                            class="more-blog-arrow"
                            id="moreBlogsNext"
                        >
                            ›
                        </button>

                    </div>

                </div>


                <div class="row g-3">

                    @foreach($moreBlogs as $blogItem)

                        <div class="col-lg-3 col-md-6">

                            <article class="more-blog-card">

                                <a
                                    href="{{ route('blog.show', $blogItem->slug) }}"
                                    class="text-decoration-none"
                                >

                                    <div class="more-blog-image">

                                        @if($blogItem->featured_image)

                                            <img
                                                src="{{ asset($blogItem->featured_image) }}"
                                                alt="{{ $blogItem->title }}"
                                            >

                                        @endif

                                    </div>

                                </a>


                                <div class="blog-meta mt-2">

                                    <span class="blog-category">
                                        {{ strtoupper($blogItem->category->name ?? 'UNCATEGORIZED') }}
                                    </span>

                                    <span class="blog-date">
                                        {{ optional($blogItem->published_at)->format('M j, Y') }}
                                    </span>

                                </div>


                                <h3 class="more-blog-title">

                                    <a
                                        href="{{ route('blog.show', $blogItem->slug) }}"
                                    >
                                        {{ $blogItem->title }}
                                    </a>

                                </h3>


                                @if($blogItem->excerpt)

                                    <p class="more-blog-excerpt">
                                        {{ \Illuminate\Support\Str::limit($blogItem->excerpt, 100) }}
                                    </p>

                                @endif

                            </article>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif -->

        @if($moreBlogs->isNotEmpty())

            <div class="more-blogs-wrapper single-more-blogs mt-5 pt-4">

                <div class="more-blogs-header d-flex align-items-center justify-content-between mb-4">

                    <h2 class="more-blogs-title">
                        MORE BLOGS
                    </h2>

                    <div class="more-blog-arrows">

                        <button
                            type="button"
                            class="more-blog-arrow"
                            id="moreBlogsPrev"
                        >
                            ‹
                        </button>

                        <button
                            type="button"
                            class="more-blog-arrow"
                            id="moreBlogsNext"
                        >
                            ›
                        </button>

                    </div>

                </div>


                {{-- Slider --}}
                <div class="more-blogs-slider">

                    <div
                        class="more-blogs-track"
                        id="moreBlogsTrack"
                    >

                        @foreach($moreBlogs as $blogItem)

                            <div class="more-blog-slide">

                                <article class="more-blog-card">

                                    <a
                                        href="{{ route('blog.show', $blogItem->slug) }}"
                                        class="text-decoration-none"
                                    >

                                        <div class="more-blog-image">

                                            @if($blogItem->featured_image)

                                                <img
                                                    src="{{ asset($blogItem->featured_image) }}"
                                                    alt="{{ $blogItem->title }}"
                                                >

                                            @endif

                                        </div>

                                    </a>


                                    <div class="blog-meta mt-2">

                                        <span class="blog-category">
                                            {{ strtoupper($blogItem->category->name ?? 'UNCATEGORIZED') }}
                                        </span>

                                        <span class="blog-date">
                                            {{ optional($blogItem->published_at)->format('M j, Y') }}
                                        </span>

                                    </div>


                                    <h3 class="more-blog-title">

                                        <a
                                            href="{{ route('blog.show', $blogItem->slug) }}"
                                        >
                                            {{ $blogItem->title }}
                                        </a>

                                    </h3>


                                    @if($blogItem->excerpt)

                                        <p class="more-blog-excerpt">
                                            {{ \Illuminate\Support\Str::limit($blogItem->excerpt, 100) }}
                                        </p>

                                    @endif

                                </article>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        @endif

    </div>

</section>

<section class="cta1-bg">
    <div class="container">
        <div class="row">
            <div class="cta-text text-center" data-aos="zoom-in-down" data-aos-duration="3000">
                <h2>Have a Story That’s Worth Telling?</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We write your story in a way that renders the readers utterly spellbound.</p>
                <div class=" cta-btn pt-3">
                    <div class="contact-btn">
                        <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                            onclick="setButtonURL();"> Live Chat</a>
                    </div>
                    <div class="contact-btn">
                        <a href="tel:+16266860175"> Call us: (626) 686-0175 </a>
                    </div>
                    <div class="service-btn">
                        <a href="/#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">We Make Writing Simpler </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Bookora Publishing offers writing services that accompany you at every stage of your
                    journey, from ghostwriting, formatting, and cover designs, to marketing and publishing. Give
                    us a call now to embark on your journey towards success.</p>
            </div>
            <div class="col-md-6 pt-5">
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="1000">
                        <span>1</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3 data-aos="fade-right">Briefing</h3>
                        <p>Fill in a few important details about your book and let our project manager guide you
                            from that moment forward.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="2000">
                        <span>2</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Selection and Research</h3>
                        <p>Our strategists select the perfect ghost-writer for your project. The selected writer
                            then delves into extensive research and crafts an outline for your work.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="3000">
                        <span>3</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>First Chapter Approval</h3>
                        <p>The writer pens down the first chapter with the hope of captivating the readers to
                            yearn for more. </p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="4000">
                        <span>4</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Editing and Proofreading</h3>
                        <p>As the writer is crafting your masterpiece, our editors are invested in scrutinizing
                            your book for a critical review.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="5000">
                        <span>5</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Formatting</h3>
                        <p>Once the manuscript is completed and approved by you, it is formatted to publishing
                            standards. The book also gets a distinct look with an artistic cover, elegant font
                            selection, and miscellaneous fine touches.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="6000">
                        <span>6</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Publishing and Marketing</h3>
                        <p>After a few finishing touches, your book becomes ready to be published. A customized
                            marketing plan is also developed.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-auto">
                <div class="howdoes-contact text-center">
                    <div class="col-md-9 mx-auto py-3">
                        <h3>CONTACT US</h3>
                        <p>We are an internationally recognized ghostwriting, editing, and publishing agency.
                        </p>
                    </div>
                    <form action='/submitform' id="faram" method='POST' accept-charset='UTF-8'>
                       @csrf
                        <div class="form-floating mb-3">
                            <input type="text" name="firstName" class="form-control" id="floatingInput"
                                placeholder="Name" required>
                            <label for="floatingInput">Name</label>
                            <input type="hidden" class="form-control" name="Designation" placeholder="Title"
                                value="Contact Us Form">
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="emailAddress" class="form-control" ftype='email' id="floatingPassword"
                                placeholder="email" required>
                            <label for="floatingPassword">Email</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" name="mobileNumber" class="form-control" id="floatingInput"
                                placeholder="Number" required>
                            <label for="floatingInput">Number</label>
                        </div>
                        <div class="form-floating">
                            <textarea class="form-control" name="description" placeholder="Leave a comment here"
                                id="floatingTextarea2" style="height: 100px"></textarea>
                            <label for="floatingTextarea2">Message </label>
                        </div>
                        <div class="howdoes-contact-btn">
                            <button type="submit">SEND MESSAGE</button>
                        </div>

                    </form>
                    <!--</form>-->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- How Does It Work End -->
<!-- Testimonial Start -->
<!-- <section class="testimonial-bg">
    <div class="container">
        <div class="row">
            <div class="testimonial-header col-md-9 mx-auto text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">What our clients say about us</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>The invaluable feedback from our clients fuels us with the passion to outperform and fulfill
                    our vision to reach perfection.</p>
            </div>
            <div class="">
                <div class="owl-carousel owl-testimonial owl-theme">
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>The team at bookorapubishing was…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“The team at bookorapubishing was helpful from start to finish. I had no idea where to begin with 
                                publishing my first book, but they walked me through every step patiently. 
                                I can't wait to see it live on Amazon!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing "></a></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Sophie Devine </h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>It was a pleasure working with their…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“It was a pleasure working with their editors. They helped me fix some of the
                                structural errors that had been bugging me for a long time. Their account
                                manager also relayed the information effectively so overall, I’m completely
                                satisfied with their service.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Danny Diazion </h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Thanks so much for translating my work</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“Thanks so much for translating my work. I’ve been getting positive reviews in my
                                Spanish upload of the book so I’m happy, and quite thankful to American writers
                                group.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Carol Anissa</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>I would like to thank Kevin for his…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I would like to thank Kevin for his excellent work on my project, as well as the
                                writing team. Recommended 10/10!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Sasha Grey</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Better than I expected ...</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I was looking to get my manuscript edited and came across American Writers
                                Group. The team here is very friendly and understands your requirements. The
                                price they charge is very competitive compared to the service they provide.
                                Highly recommended for their timely delivery.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Mike</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Anton and his team is a Become an author has never been easy but ghostwriting
                                services made my dream come true.bunch of…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“Anton and his team is a bunch of absolute professionals. They really know how to
                                maintain the quality of work while working under a tight deadline. They made my
                                dream of becoming one of the top-rated published author come true. They are top
                                experts with a lot of creative ideas and took care of everything from finalizing
                                the plot to designing and publishing. They revised the draft a few times till I
                                was 100% satisfied.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Elvin Norbert</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>



                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>I hired them to publish my book on Amazon, and…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I hired them to publish my book on Amazon, and I’m glad that I picked them
                                because of the results. My children’s book has been performing well and it is
                                all thanks to Bookora Publishing.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Chelsea Griffin</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>


                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>I found out about them through an acquaintance and gave…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I found out about them through an acquaintance and gave them a shot after
                                reading his book. So far, I’m happy with their e-book writing services and I’d
                                like to continue working with them in the long term.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Adam McCain</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Working with American writers was overall a pleasant …</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“Working with American writers was overall a pleasant experience. I had my papers
                                edited by someone who knew about the subject and that was a huge plus for me as
                                it allowed me to discuss and make necessary changes.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Merissa</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>They are a nice group of professionals …</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“They are a nice group of professionals who do not charge insane amounts of money
                                for editing. I’m glad I’ve found a go-to company for all my editing and
                                proofreading needs.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Oliver Finn</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>These guys have done a great work …</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“These guys have done a great work for me. They have very professionally written
                                my book and published it on various platforms. I am too happy working with them
                                and will definitely recommend them to other. They have very cooperative and
                                skilled writers. Thanks for the work.!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Jonathan Pope</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
</section> -->
<x-testimonials></x-testimonials>
<!-- Need To Write Start -->
<section class="need-to-write-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto text-center">
                <div class="needto-inner">
                    <h2>Get In Touch With Us</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Our customer representatives are always available, to answer your queries and provide you
                        with project updates.</p>
                    <div class="portfolio-btn-btm d-flex justify-content-center mx-auto pt-4">
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#exampleModal"> SCHEDULE A
                            CONSULTATION</a>
                        <a href="/testimonials" class="mx-3"> TESTIMONIALS</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Need To Write End -->

<!-- Modal  2 -->
<section class="pop-up-modal-bg ">
    <div class="modal fade" id="onpagemodal" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg mx-auto">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close cross-btn" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <div class="row mx-auto col-md-12 text-center popup-modal-content main-modal">
                        <h4>Ready To Become<br> A Bestselling Author?</h4>
                        <div class="">
                            <span id="countdown" style="font-weight: bold; color: #fff;"></span>
                        </div>
                        <h3>Start Your Journey Now With Up To <span>50%</span> <!--<strong> AWG50</strong> -->
                        </h3>
                    </div>
                    <div class="row col-md-10 mx-auto hamzaPHP">
                        <form action='/submitform' method='POST'>
                            @csrf

                            <div class="form-floating mb-3 col-md">
                                <!--<input type="text" name="cn" class="form-control" id="floatingInput" placeholder="Name" required="">-->
                                <input type="text" name='firstName' class="form-control" id="LastName"
                                    placeholder="Last Name" required="">
                                <label for="LastName">Name</label>
                                <input type="hidden" class="form-control" id="Designation" name="Designation"
                                    placeholder="Title" value="Timer Popup Form">

                            </div>
                            <div class="form-floating mb-3 col-md">
                                <input type="email" name="emailAddress" class="form-control" ftype='email' id="Email"
                                    placeholder="Email Address" required="">
                                <label for="Email">Email Address</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="mobileNumber" class="form-control" id="Mobile" placeholder="Number"
                                    maxlength="11" minlength="5"
                                    onkeypress="return event.charCode>=48 && event.charCode<=57" required="">
                                <label for="Mobile">Contact Number</label>
                            </div>
                            <!--<div class="form-floating mb-3 pop-up-coupon">-->
                            <!--  <input type="text" name="coupon" class="form-control" id="floatingInput" placeholder="Number" required="">-->
                            <!--  <label for="floatingInput">Coupon</label>-->
                            <!--</div>-->
                            <div class="form-floating">
                                <textarea class="form-control" name="description" placeholder="Project Details"
                                    id="Description" style="height: 100px"></textarea>
                                <label for="Description">Project Details </label>
                            </div>
                            <div class="main-modal-bg-btn mt-2 col-md-5 mx-auto">
                                <button type="submit" id='btnSubmitFaram'>SEND MESSAGE</button>
                            </div>
                            

                        </form>
                        <!--</form>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Footer Start -->


@endsection