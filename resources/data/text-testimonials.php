<?php

/*
|--------------------------------------------------------------------------
| Client reviews (text cards)
|--------------------------------------------------------------------------
| The cards in the "What Our Clients Say" section (resources/views/components/testimonials.blade.php),
| shown on the homepage and on every page that includes that section.
|
| To add a review, copy one entry below and change its values:
|   'title' => the short heading on the card (the existing ones end with "…")
|   'text'  => the review itself
|   'name'  => the client's name
|   'bark'  => true to show the Bark logo (linked to the Bark profile), false for no logo
| Every card shows 5 stars. The order here is the order of the cards.
*/

/*
| Cards taken from the video testimonials (each client's own words from their video).
| Clients who don't say their name in the video are shown as "Bookora Author".
*/
return [
    [
        'title' => 'What an awesome time I had in publishing this book…',
        'text'  => '“What an awesome time I had in publishing this book, writing this book. It was straight from my heart. I want to thank my publishing company, none other than Bookora Publishing, and my editor, Mr. Ron Adams. Thank you so much for helping me.”',
        'name'  => 'Apostle Dr. Jeffrey Benza',
        'bark'  => false,
    ],
    [
        'title' => 'It has been such an amazing and rewarding experience…',
        'text'  => '“It has been such an amazing and rewarding experience. I truly appreciate the professionalism, support, and dedication the entire team brought throughout the publishing process. Ronnie Adams has been incredibly supportive, professional, and attentive. He and his team made the entire process smooth, enjoyable, and stress-free.”',
        'name'  => 'Michele Brewer',
        'bark'  => false,
    ],
    [
        'title' => 'I’m really glad I chose Bookora Publishing…',
        'text'  => '“I’m really glad I chose Bookora Publishing. A special thanks to Ronnie Adams for guiding me through every step of the process. The team handled everything professionally, from editing and proofreading to cover design, e-book formatting and publishing my book on Amazon, Barnes & Noble, Apple Books, Google Books and Kobo. I highly recommend Bookora Publishing to any author looking for a team that delivers on its promises.”',
        'name'  => 'Jill',
        'bark'  => false,
    ],
    [
        'title' => 'They have made it possible that I can reprint my books…',
        'text'  => '“I would like to thank Bookora Publishing of California. They have made it possible that I can reprint my books. My book is now on Amazon in two formats. I want to thank them again very much.”',
        'name'  => 'Stephen',
        'bark'  => false,
    ],
    [
        'title' => 'If you need a good publishing company…',
        'text'  => '“My first book. This is on sale now. And if you need a good publishing company, Bookora Publishing is legit. I’m using them for my books. Two more books are coming, and there’ll be more.”',
        'name'  => 'Bookora Author',
        'bark'  => false,
    ],
    [
        'title' => 'I want to thank Bookora and especially Ronnie Adams…',
        'text'  => '“I want to thank Bookora and especially Ronnie Adams for all their support, their guidance, and patience during the whole publishing process.”',
        'name'  => 'Mary Luz Orjuela',
        'bark'  => false,
    ],
    [
        'title' => 'Thank you for helping me make a dream come true…',
        'text'  => '“I want to thank Bookora Publishing, and also Jay and Ronnie Adams and his team, for helping me make a dream come true. This is an awesome book and I recommend it for everybody. Thank you very much, Bookora.”',
        'name'  => 'Najee Jihad',
        'bark'  => false,
    ],
];

/* ===== PREVIOUS CARDS (off) =====
| The earlier 11 cards. To bring them back, move these entries into the list above.

    [
        'title' => 'The team at bookorapubishing was…',
        'text'  => '“The team at bookorapubishing was helpful from start to finish. I had no idea where to begin with publishing my first book, but they walked me through every step patiently. I can\'t wait to see it live on Amazon!”',
        'name'  => 'Sophie Devine',
        'bark'  => false,
    ],
    [
        'title' => 'I was hesitant about the cost…',
        'text'  => '“I was hesitant about the cost at first but the quality of work completely justified it. The editing was thorough, the formatting was clean, and the whole team kept me updated at every stage. Publishing a book felt impossible before, bookorapublishing made it feel easy.”',
        'name'  => 'Sam Willson',
        'bark'  => false,
    ],
    [
        'title' => 'I came to bookorapublishing feeling overwhelmed...',
        'text'  => '“I came to bookorapublishing feeling overwhelmed, but they made the entire process feel manageable. Every question I had was answered clearly and quickly. The final manuscript was polished beautifully and the cover design was exactly what I had imagined. I\'ll definitely be coming back for my next book.”',
        'name'  => 'Daniel Wellington',
        'bark'  => false,
    ],
    [
        'title' => 'My experience was completely stress…',
        'text'  => '“My experience was completely stress free. Initially I was skeptical, I had never worked with an online publisher before. But they proved to be professional, trustworthy, and reliable. They always responded quickly to my messages. The costs are very reasonable. Highly recommend!”',
        'name'  => 'Harry Kane',
        'bark'  => false,
    ],
    [
        'title' => 'I am very happy because I chose the…',
        'text'  => '“I am very happy because I chose the right people. Everything and everyone was perfect. The attention to detail was something I didn\'t expect at this price point. A special thanks to the entire editorial team for making this so smooth.”',
        'name'  => 'Jayden wall',
        'bark'  => false,
    ],
    [
        'title' => 'Anton and his team is a Become an author has never been easy but ghostwriting services made my dream come true.bunch of…',
        'text'  => '“Anton and his team is a bunch of absolute professionals. They really know how to maintain the quality of work while working under a tight deadline. They made my dream of becoming one of the top-rated published author come true. They are top experts with a lot of creative ideas and took care of everything from finalizing the plot to designing and publishing. They revised the draft a few times till I was 100% satisfied.”',
        'name'  => 'Elvin Norbert',
        'bark'  => false,
    ],
    [
        'title' => 'I hired them to publish my book on Amazon, and…',
        'text'  => '“I hired them to publish my book on Amazon, and I’m glad that I picked them because of the results. My children’s book has been performing well and it is all thanks to Bookora Publishing.”',
        'name'  => 'Chelsea Griffin',
        'bark'  => false,
    ],
    [
        'title' => 'I found out about them through an acquaintance and gave…',
        'text'  => '“I found out about them through an acquaintance and gave them a shot after reading his book. So far, I’m happy with their e-book writing services and I’d like to continue working with them in the long term.”',
        'name'  => 'Adam McCain',
        'bark'  => false,
    ],
    [
        'title' => 'Working with American writers was overall a pleasant …',
        'text'  => '“Working with American writers was overall a pleasant experience. I had my papers edited by someone who knew about the subject and that was a huge plus for me as it allowed me to discuss and make necessary changes.”',
        'name'  => 'Merissa',
        'bark'  => false,
    ],
    [
        'title' => 'They are a nice group of professionals …',
        'text'  => '“They are a nice group of professionals who do not charge insane amounts of money for editing. I’m glad I’ve found a go-to company for all my editing and proofreading needs.”',
        'name'  => 'Oliver Finn',
        'bark'  => false,
    ],
    [
        'title' => 'These guys have done a great work …',
        'text'  => '“These guys have done a great work for me. They have very professionally written my book and published it on various platforms. I am too happy working with them and will definitely recommend them to other. They have very cooperative and skilled writers. Thanks for the work.!”',
        'name'  => 'Jonathan Pope',
        'bark'  => false,
    ],
===== PREVIOUS CARDS END ===== */
