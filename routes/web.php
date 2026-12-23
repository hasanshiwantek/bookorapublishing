<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoicePaymentController;
use App\Http\Controllers\StripeWebhookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // Book store covers shown on the homepage. If the database is unavailable,
    // the homepage still loads, just without the covers.
    try {
        $books = \App\Models\Book::where('publish_status', 'published')
            ->latest('published_date')
            ->take(12)
            ->get();
    } catch (\Throwable $e) {
        report($e);
        $books = collect();
    }

    // Latest blog posts for the homepage carousel: the same rules as the blog page
    // (published, with a publish date). New posts from the dashboard appear automatically.
    try {
        $blogs = \App\Models\Blog::with('category')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(9)
            ->get();
    } catch (\Throwable $e) {
        report($e);
        $blogs = collect();
    }

    return view('index', compact('books', 'blogs'));
});

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->name('blog.show');

// Blog sitemap for Google: every published post, updated automatically.
// Submit https://bookorapublishing.com/sitemap-blog.xml once in Google Search Console.
Route::get('/sitemap-blog.xml', [BlogController::class, 'sitemap'])
    ->name('blog.sitemap');

Route::get('/about', function () {
    return view('about');
});

Route::get('/bookora-publishing-llc', function () {
    return view('bookora-publishing-llc');
});

Route::get('/action-and-adventure', function () {
    return view('action-and-adventure');
});

Route::get('/arabic-translation', function () {
    return view('arabic-translation');
});
Route::get('/audiobook-narration', function () {
    return view('audiobook-narration');
});
Route::get('/author-website-design', function () {
    return view('author-website-design');
});
Route::get('/autobiography', function () {
    return view('autobiography');
});
Route::get('/biography-writing', function () {
    return view('biography-writing');
});

Route::get('/book-editing', function () {
    return view('book-editing');
});
Route::get('/book-cover-design', function () {
    return view('book-cover-design');
});
Route::get('/book-formatting', function () {
    return view('book-formatting');
});


Route::get('/book-marketing', function () {
    return view('book-marketing');
});
Route::get('/book-publishing', function () {
    return view('book-publishing');
});
Route::get('/book-trailer', function () {
    return view('book-trailer');
});
Route::get('/childrens-book-editors', function () {
    return view('childrens-book-editors');
});
Route::get('/childrens-book-printing', function () {
    return view('childrens-book-printing');
});
Route::get('/childrens-books', function () {
    return view('childrens-books');
});
Route::get('/comedy-writing', function () {
    return view('comedy-writing');
});
Route::get('/comic-book-translation', function () {
    return view('comic-book-translation');
});
Route::get('/comic-book-writing', function () {
    return view('comic-book-writing');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/ebook-writing', function () {
    return view('ebook-writing');
});
Route::get('/fantasy-writing', function () {
    return view('fantasy-writing');
});
Route::get('/fiction-writing', function () {
    return view('fiction-writing');
});
Route::get('/french-translation', function () {
    return view('french-translation');
});
Route::get('/ghostwriting-services', function () {
    return view('ghostwriting-services');
});
Route::get('/hip-hop-writing', function () {
    return view('hip-hop-writing');
});
Route::get('/horror-writing', function () {
    return view('horror-writing');
});
Route::get('/memoir-writing', function () {
    return view('memoir-writing');
});
Route::get('/military-fiction', function () {
    return view('military-fiction');
});
Route::get('/movie-writing', function () {
    return view('movie-writing');
});
Route::get('/narrative-writing', function () {
    return view('narrative-writing');
});

Route::get('/non-fiction-writing', function () {
    return view('non-fiction-writing');
});
Route::get('/novel-writing', function () {
    return view('novel-writing');
});
Route::get('/portfolio', function () {
    return view('portfolio');
});
// Route::get('/privacy', function () {
//     return view('privacy');
// });

Route::get('/privacy-policy', function () {
    return view('privacy');
});
Route::get('/proofreading', function () {
    return view('proofreading');
});
Route::get('/rhyme-writing', function () {
    return view('rhyme-writng');
});
Route::get('/sci-fi-writing', function () {
    return view('sci-fi-writing');
});
Route::get('/screen-writing', function () {
    return view('screen-writing');
});
Route::get('/script-writing', function () {
    return view('script-writing');
});
Route::get('/seo-writing', function () {
    return view('seo-writing');
});

Route::get('/song-writing', function () {
    return view('song-writing');
});
Route::get('/spanish-translation', function () {
    return view('spanish-translation');
});
Route::get('/speech-writing', function () {
    return view('speech-writing');
});
Route::get('/story-writing', function () {
    return view('story-writing');
});


// Route::get('/terms', function () {
//     return view('terms');
// });

Route::get('/terms-and-conditions', function () {
    return view('terms');
});

Route::get('/testimonials', function () {
    return view('testimonials-new');
});


Route::get('/thank-you', function () {
    return view('thank-you');
});
Route::get('/wiki-writing', function () {
    return view('wiki-writing');
});
Route::get('/pricing', function () {
    return view('pricing');
});
// Route::get('/book-publishing-offers', function () {
//     return view('book-landing');
// });


Route::post('/submitform', [LeadController::class, 'create']);

Route::get('/book-store', [BookController::class, 'index'])->name('book-store.index');

Route::get('/book-store/{slug}', [BookController::class, 'show'])->name('book-store.show');

Route::get('/invoice/{token}', [InvoiceController::class, 'show'])
    ->name('invoice.show');

Route::get(
    '/invoice/{token}/pay',
    [InvoicePaymentController::class, 'checkout']
)->name('invoice.payment.checkout');

Route::get(
    '/invoice/{token}/payment-success',
    [InvoicePaymentController::class, 'success']
)->name('invoice.payment.success');

Route::get(
    '/invoice/{token}/payment-cancel',
    [InvoicePaymentController::class, 'cancel']
)->name('invoice.payment.cancel');    

Route::post(
    '/stripe/webhook',
    [StripeWebhookController::class, 'handle']
)->name('stripe.webhook');

Route::get('/invoice/{token}/download', [
    \App\Http\Controllers\InvoiceController::class,
    'downloadPdf'
])->name('invoice.download');

// Route::get('/blog', function () {
//     return view('blog');
// });