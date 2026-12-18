<?php

/*
|--------------------------------------------------------------------------
| Video testimonials
|--------------------------------------------------------------------------
| One list for both places that show the video reviews:
|   - the testimonials page (vertical layout)   resources/views/testimonials-new.blade.php
|   - the homepage slider ("Authors on Working With Us")   resources/views/index.blade.php
|
| To add a review, copy one entry below and change its four values:
|   'video'  => the video file, uploaded to public/assets/testimonials/
|   'poster' => the thumbnail shown before the video plays, in public/assets/images/thumbnails/
|   'title'  => the heading shown next to the video
|   'text'   => the review text
| The order here is the order on both pages. On the testimonials page the rows
| alternate automatically: video on the left, then video on the right.
*/

return [
    [
        'video'  => '/assets/testimonials/testimonial-3.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-3.png',
        'title'  => 'How Bookora Publishing Turned My Manuscript Into a Best-Seller',
        'text'   => 'Working with Bookora Publishing was a transformative experience. From refining the manuscript to launch, their dedicated editorial and marketing team supported me at every step—turning my book into a true reader favorite. I couldn’t have asked for a more professional, caring, and results-driven partner.',
    ],
    [
        'video'  => '/assets/testimonials/testimonial-4.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-4.png',
        'title'  => 'A heartfelt thank you to Bookora Publishing',
        'text'   => 'for making my dream of becoming a published author a reality.',
    ],
    [
        'video'  => '/assets/testimonials/testimonial-2.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-2.png',
        'title'  => 'I would like to thank bookora publishing',
        'text'   => 'I would like to thank bookora publishing, especially Ronnie Adams. They have made it possible',
    ],
    [
        'video'  => '/assets/testimonials/testimonial-1-2.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-1-2.png',
        'title'  => 'How Bookora Publishing Turned My Manuscript Into a Best-Seller',
        'text'   => 'Working with Bookora Publishing was a transformative experience. From refining the manuscript to launch, their dedicated editorial and marketing team supported me at every step—turning my book into a true reader favorite. I couldn’t have asked for a more professional, caring, and results-driven partner.',
    ],
    [
        'video'  => '/assets/testimonials/testimonial-5.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-5.png',
        'title'  => 'I would like to thank bookora publishing',
        'text'   => 'I would like to thank bookora publishing, especially Ronnie Adams. They have made it possible',
    ],
    [
        'video'  => '/assets/testimonials/spanish.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-6.png',
        'title'  => 'Cómo Bookora Publishing convirtió mi manuscrito en un éxito de ventas',
        'text'   => '"Hola, soy Mariluz Orjuela y este es nuestro libro Luke the Keeshond On the Farm. Quiero agradecer a Book Ora y especialmente a Ronnie Adams por su apoyo, consejos y paciencia durante todo el proceso.',
    ],
    [
        'video'  => '/assets/testimonials/Sequence 01 3.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-6-2.png',
        'title'  => 'I would like to thank bookora publishing',
        'text'   => 'I am Mary Luz Orjuela and this is my new book, Luke the Keeshond On the Farm. I want to thank Book Ora and especially Ronnie Adams for all their support, their guidance and patience during the whole publishing process.',
    ],
    [
        'video'  => '/assets/testimonials/Najee.mp4',
        'poster' => '/assets/images/thumbnails/testimonial-7.png',
        'title'  => 'How Bookora Publishing Turned My Manuscript Into a Best-Seller',
        'text'   => 'My name is Najee Jihad, I m an author of Seeking Truth, and I want to thank Book Ora Publishing Company, Jay, and Ronnie Adams for helping make a dream come true.',
    ]
];
