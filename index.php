<?php
@include('header.php');
@include('nav.php');

// Movies Data Arrays
$sliderMovies = [
    [
        "title" => "Jai Bheem",
        "thumbnail" => "images/regional-movie-1-portrait.webp",
        "bg_image" => "images/jai-bheem-bg.webp",
        "duration" => "2hr : 45m",
        "rating" => "U/A",
        "stars" => 5,
        "imdb_logo" => "images/imdb-logo.svg",
        "description" => "Based on true events, Jai Bheem follows the journey of a tribal man who fights against systemic injustice with the help of a determined lawyer. This powerful Tamil drama highlights social inequality and the relentless pursuit of justice.",
        "tags" => ["Drama", "Social Justice", "Courtroom"],
        "genres" => ["Drama", "Thriller", "Legal"],
        "actors" => ["Suriya", "Lijomol Jose", "Manikandan"],
        "button_text" => "Coming Soon",
        "button_link" => "movie-detail.html"
    ],
    [
        "title" => "Kantara",
        "thumbnail" => "images/regional-movie-2-portrait.webp",
        "bg_image" => "images/kantara-bg.webp",
        "duration" => "2hr : 28m",
        "rating" => "U/A",
        "stars" => 4.5,
        "imdb_logo" => "images/imdb-logo.svg",
        "description" => "A visually stunning Kannada film that explores the conflict between ancient traditions and modern development. Set in a coastal village, it follows a local hero's journey to protect his community's sacred forest from greedy landlords.",
        "tags" => ["Action", "Drama", "Folklore"],
        "genres" => ["Action", "Thriller", "Fantasy"],
        "actors" => ["Rishab Shetty", "Sapthami Gowda", "Kishore Kumar G."],
        "button_text" => "Play Now",
        "button_link" => "movie-detail.html"
    ],
    [
        "title" => "777 Charlie",
        "thumbnail" => "images/regional-movie-3-portrait.webp",
        "bg_image" => "images/777-charlie-bg.webp",
        "duration" => "2hr : 44m",
        "rating" => "U",
        "stars" => 5,
        "imdb_logo" => "images/imdb-logo.svg",
        "description" => "A heartwarming Kannada film about a lonely factory worker whose life transforms when he adopts an energetic Labrador named Charlie. Their journey together teaches him about love, friendship, and the joy of living.",
        "tags" => ["Drama", "Comedy", "Friendship"],
        "genres" => ["Drama", "Comedy", "Adventure"],
        "actors" => ["Rakshit Shetty", "Sangeetha Sringeri", "Raj B. Shetty"],
        "button_text" => "Play Now",
        "button_link" => "movie-detail.html"
    ],
    [
        "title" => "Sita Ramam",
        "thumbnail" => "images/regional-movie-4-portrait.webp",
        "bg_image" => "images/sita-ramam-bg.webp",
        "duration" => "2hr : 43m",
        "rating" => "U",
        "stars" => 4.5,
        "imdb_logo" => "images/imdb-logo.svg",
        "description" => "An epic Telugu romance set against the backdrop of the 1960s, following an Indian Army officer who falls in love with a princess through their heartfelt letters. When war separates them, their love story becomes a legend that spans decades.",
        "tags" => ["Romance", "Drama", "Period"],
        "genres" => ["Romance", "Drama", "Historical"],
        "actors" => ["Dulquer Salmaan", "Mrunal Thakur", "Rashmika Mandanna"],
        "button_text" => "Play Now",
        "button_link" => "movie-detail.html"
    ],
    [
        "title" => "Vikram Vedha",
        "thumbnail" => "images/regional-movie-5-portrait.webp",
        "bg_image" => "images/vikram-vedha-bg.webp",
        "duration" => "2hr : 27m",
        "rating" => "U/A",
        "stars" => 5,
        "imdb_logo" => "images/imdb-logo.svg",
        "description" => "A gripping Tamil neo-noir action thriller where a tough police officer is tasked with tracking down and killing a dreaded gangster. As the cat-and-mouse game unfolds, the cop begins to question his own notions of good and evil.",
        "tags" => ["Action", "Thriller", "Crime"],
        "genres" => ["Action", "Thriller", "Crime"],
        "actors" => ["Madhavan", "Vijay Sethupathi", "Shraddha Srinath"],
        "button_text" => "Play Now",
        "button_link" => "movie-detail.html"
    ],
    [
        "title" => "Ponniyin Selvan",
        "thumbnail" => "images/regional-movie-6-portrait.webp",
        "bg_image" => "images/ponniyin-selvan-bg.webp",
        "duration" => "2hr : 52m",
        "rating" => "U/A",
        "stars" => 4.5,
        "imdb_logo" => "images/imdb-logo.svg",
        "description" => "A grand Tamil historical epic based on Kalki Krishnamurthy's novel, set in the Chola dynasty. The film follows the political intrigues, royal conspiracies, and heroic adventures that shape the future of one of India's greatest empires.",
        "tags" => ["Historical", "Drama", "Epic"],
        "genres" => ["Historical", "Drama", "Action"],
        "actors" => ["Vikram", "Aishwarya Rai", "Jayam Ravi"],
        "button_text" => "Play Now",
        "button_link" => "movie-detail.html"
    ]
];

$upcomingMovies = [
    [
        'title' => 'Game of hero',
        'image' => 'images/jai-bheem-bg.webp',
        'release' => 'Jun-2025',
        'left' => '70 m',
        'progress' => 50
    ],
    [
        'title' => 'Red Giant Warrior',
        'image' => 'images/warrior.webp',
        'release' => 'Aug-2025',
        'left' => '55 m',
        'progress' => 40
    ],
    [
        'title' => 'Shadow Empire',
        'image' => 'images/shadowempire.webp',
        'release' => 'Nov-2025',
        'left' => '32 m',
        'progress' => 20
    ],
    [
        'title' => 'Iron Blood',
        'image' => 'images/ironblood.webp',
        'release' => 'Jan-2026',
        'left' => '80 m',
        'progress' => 60
    ],
    [
        'title' => 'Future Legend',
        'image' => 'images/futurelegend.webp',
        'release' => 'Mar-2026',
        'left' => '45 m',
        'progress' => 70
    ]
];

$top10Movies = [
    ['image' => 'images/topten/kuruvi.webp', 'title' => 'Kuruvi'],
    ['image' => 'images/topten/aadhavan.webp', 'title' => 'Aadhavan'],
    ['image' => 'images/topten/manmadhan-ambu.webp', 'title' => 'Manmadhan Ambu'],
    ['image' => 'images/topten/7aum-arivu.webp', 'title' => '7 Aum Arivu'],
    ['image' => 'images/topten/okok.webp', 'title' => 'Oru Kal Oru Kannadi'],
    ['image' => 'images/topten/neerparavai.webp', 'title' => 'Neerparavai'],
    ['image' => 'images/topten/vanakkam-chennai.webp', 'title' => 'Vanakkam Chennai'],
    ['image' => 'images/topten/manithan.webp', 'title' => 'Manithan'],
    ['image' => 'images/topten/saravanan-irukka-bayamaen.webp', 'title' => 'Saravanan Irukka Bayamaen'],
    ['image' => 'images/topten/maamannan.webp', 'title' => 'Maamannan']
];

$ottMovies = [
    [
        "title" => "Kalaga Thalaivan",
        "image" => "images/ott/kalaga-thalaivan.webp",
        "genre" => "Action Thriller",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "Maamannan",
        "image" => "images/ott/maamannan.webp",
        "genre" => "Political Drama",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Manithan",
        "image" => "images/ott/manithan.webp",
        "genre" => "Courtroom Drama",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "Idhu Kathirvelan Kadhal",
        "image" => "images/ott/idhu-kathirvelan-kadhal.webp",
        "genre" => "Romantic Comedy",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Gethu",
        "image" => "images/ott/gethu.webp",
        "genre" => "Action Thriller",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "7aum Arivu",
        "image" => "images/ott/7aum-arivu.webp",
        "genre" => "Sci-Fi Thriller",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "Kuruvi",
        "image" => "images/ott/kuruvi.webp",
        "genre" => "Action",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Oru Kal Oru Kannadi",
        "image" => "images/ott/okok.webp",
        "genre" => "Comedy Romance",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Manmadan Ambu",
        "image" => "images/ott/manmadan-ambu.webp",
        "genre" => "Comedy Drama",
        "language" => "Tamil",
        "premium" => true
    ]
];

$latestReleases = [
    [
        "title" => "Migration",
        "image" => "images/migration.webp",
        "genre" => "Action",
        "premium" => true
    ],
    [
        "title" => "Giirek",
        "image" => "images/giirek.webp",
        "genre" => "Action",
        "premium" => false
    ],
    [
        "title" => "John Wick",
        "image" => "images/john-wick.webp",
        "genre" => "Action",
        "premium" => true
    ],
    [
        "title" => "War for the Planet",
        "image" => "images/war-for-the-planet.webp",
        "genre" => "Action",
        "premium" => false
    ],
    [
        "title" => "Dinoosaur",
        "image" => "images/dinoosaur.webp",
        "genre" => "Action",
        "premium" => false
    ],
    [
        "title" => "Bumblebee",
        "image" => "images/Bumblebee.webp",
        "genre" => "Action",
        "premium" => false
    ]
];

$upcomingSlider = [
    [
        "title" => "Maamannan",
        "image" => "images/ott/maamannan.webp",
        "genre" => "Political Drama",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Manithan",
        "image" => "images/ott/manithan.webp",
        "genre" => "Courtroom Drama",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "Idhu Kathirvelan Kadhal",
        "image" => "images/ott/idhu-kathirvelan-kadhal.webp",
        "genre" => "Romantic Comedy",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Gethu",
        "image" => "images/ott/gethu.webp",
        "genre" => "Action Thriller",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "Kalaga Thalaivan",
        "image" => "images/ott/kalaga-thalaivan.webp",
        "genre" => "Action Thriller",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "7aum Arivu",
        "image" => "images/ott/7aum-arivu.webp",
        "genre" => "Sci-Fi Thriller",
        "language" => "Tamil",
        "premium" => true
    ],
    [
        "title" => "Kuruvi",
        "image" => "images/ott/kuruvi.webp",
        "genre" => "Action",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Oru Kal Oru Kannadi",
        "image" => "images/ott/okok.webp",
        "genre" => "Comedy Romance",
        "language" => "Tamil",
        "premium" => false
    ],
    [
        "title" => "Manmadan Ambu",
        "image" => "images/ott/manmadan-ambu.webp",
        "genre" => "Comedy Drama",
        "language" => "Tamil",
        "premium" => true
    ]
];

$verticalMovies = [
    [
        "title" => "Jai Bheem",
        "image" => "images/jai-bheem-bg.webp",
        "duration" => "2hr : 45m",
        "rating" => "U/A",
        "stars" => 5,
        "genres" => ["Drama", "Social Justice", "Courtroom"],
        "description" => "Based on true events, Jai Bheem follows the journey of a tribal man who fights against systemic injustice with the help of a determined lawyer. This powerful Tamil drama highlights social inequality and the relentless pursuit of justice.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Kantara",
        "image" => "images/kantara-bg.webp",
        "duration" => "2hr : 28m",
        "rating" => "U/A",
        "stars" => 4.5,
        "genres" => ["Action", "Drama", "Folklore"],
        "description" => "A visually stunning Kannada film that explores the conflict between ancient traditions and modern development. Set in a coastal village, it follows a local hero's journey to protect his community's sacred forest from greedy landlords.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "777 Charlie",
        "image" => "images/777-charlie-bg.webp",
        "duration" => "2hr : 44m",
        "rating" => "U",
        "stars" => 5,
        "genres" => ["Drama", "Comedy", "Friendship"],
        "description" => "A heartwarming Kannada film about a lonely factory worker whose life transforms when he adopts an energetic Labrador named Charlie. Their journey together teaches him about love, friendship, and the joy of living.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Sita Ramam",
        "image" => "images/sita-ramam-bg.webp",
        "duration" => "2hr : 43m",
        "rating" => "U",
        "stars" => 4.5,
        "genres" => ["Romance", "Drama", "Period"],
        "description" => "An epic Telugu romance set against the backdrop of the 1960s, following an Indian Army officer who falls in love with a princess through their heartfelt letters. When war separates them, their love story becomes a legend that spans decades.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Vikram Vedha",
        "image" => "images/vikram-vedha-bg.webp",
        "duration" => "2hr : 27m",
        "rating" => "U/A",
        "stars" => 5,
        "genres" => ["Action", "Thriller", "Crime"],
        "description" => "A gripping Tamil neo-noir action thriller where a tough police officer is tasked with tracking down and killing a dreaded gangster. As the cat-and-mouse game unfolds, the cop begins to question his own notions of good and evil.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Ponniyin Selvan",
        "image" => "images/ponniyin-selvan-bg.webp",
        "duration" => "2hr : 52m",
        "rating" => "U/A",
        "stars" => 4.5,
        "genres" => ["Historical", "Drama", "Epic"],
        "description" => "A grand Tamil historical epic based on Kalki Krishnamurthy's novel, set in the Chola dynasty. The film follows the political intrigues, royal conspiracies, and heroic adventures that shape the future of one of India's greatest empires.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ]
];

$streamingMovies = [
    [
        "title" => "Ponniyin Selvan",
        "image" => "images/ponniyin-selvan-bg.webp",
        "rank" => " Today",
        "release" => "July 2025",
        "seasons" => "1 Season",
        "description" => "A grand historical epic based on the Chola dynasty. Political intrigue, royal conspiracies, and heroic adventures shape the story of Ponniyin Selvan.",
        "detail_url" => "tv-show-detail.html",
        "play_url" => "tv-show-detail.html"
    ],
    [
        "title" => "Jai Bheem",
        "image" => "images/jai-bheem-bg.webp",
        "rank" => "Today",
        "release" => "February 2025",
        "seasons" => "1 Season",
        "description" => "Based on true events, Jai Bheem follows a tribal man fighting systemic injustice with the help of a determined lawyer.",
        "detail_url" => "tv-show-detail.html",
        "play_url" => "tv-show-detail.html"
    ],
    [
        "title" => "777 Charlie",
        "image" => "images/777-charlie-bg.webp",
        "rank" => "Today",
        "release" => "December 2024",
        "seasons" => "1 Season",
        "description" => "A heartwarming story about a lonely man whose life transforms when he adopts a lively Labrador named Charlie.",
        "detail_url" => "tv-show-detail.html",
        "play_url" => "tv-show-detail.html"
    ]
];

$movieGenres = [
    [
        "title" => "Jai Bheem",
        "image" => "images/jai-bheem-bg.webp",
        "duration" => "2hr : 45m",
        "rating" => "U/A",
        "stars" => 5,
        "genres" => ["Drama", "Social Justice", "Courtroom"],
        "description" => "Based on true events, Jai Bheem follows the journey of a tribal man who fights against systemic injustice with the help of a determined lawyer.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Kantara",
        "image" => "images/kantara-bg.webp",
        "duration" => "2hr : 28m",
        "rating" => "U/A",
        "stars" => 4.5,
        "genres" => ["Action", "Drama", "Folklore"],
        "description" => "A visually stunning Kannada film that explores the conflict between ancient traditions and modern development.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "777 Charlie",
        "image" => "images/777-charlie-bg.webp",
        "duration" => "2hr : 44m",
        "rating" => "U",
        "stars" => 5,
        "genres" => ["Drama", "Comedy", "Friendship"],
        "description" => "A heartwarming Kannada film about a lonely factory worker whose life transforms when he adopts an energetic Labrador.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Sita Ramam",
        "image" => "images/sita-ramam-bg.webp",
        "duration" => "2hr : 43m",
        "rating" => "U",
        "stars" => 4.5,
        "genres" => ["Romance", "Drama", "Period"],
        "description" => "An epic Telugu romance set against the backdrop of the 1960s, following an Indian Army officer who falls in love.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Vikram Vedha",
        "image" => "images/vikram-vedha-bg.webp",
        "duration" => "2hr : 27m",
        "rating" => "U/A",
        "stars" => 5,
        "genres" => ["Action", "Thriller", "Crime"],
        "description" => "A gripping Tamil neo-noir action thriller where a tough police officer tracks down a dreaded gangster.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ],
    [
        "title" => "Ponniyin Selvan",
        "image" => "images/ponniyin-selvan-bg.webp",
        "duration" => "2hr : 52m",
        "rating" => "U/A",
        "stars" => 4.5,
        "genres" => ["Historical", "Drama", "Epic"],
        "description" => "A grand Tamil historical epic based on Kalki Krishnamurthy's novel, set in the Chola dynasty.",
        "detail_url" => "movie-detail.html",
        "play_url" => "movie-detail.html"
    ]
];

// Helper Functions
function generateStarRating($stars) {
    $html = '';
    $fullStars = floor($stars);
    $hasHalfStar = ($stars - $fullStars) >= 0.5;
    
    for ($i = 0; $i < $fullStars; $i++) {
        $html .= '<li><i class="ph-fill ph-star"></i></li>';
    }
    if ($hasHalfStar) {
        $html .= '<li><i class="ph-fill ph-star-half"></i></li>';
    }
    for ($i = $fullStars + ($hasHalfStar ? 1 : 0); $i < 5; $i++) {
        $html .= '<li><i class="ph ph-star"></i></li>';
    }
    return $html;
}

function generateGenresList($genres) {
    $html = '';
    foreach ($genres as $genre) {
        $html .= '<li class="list-inline-item"><a href="./view-all-movie.html" class="text-body text-decoration-none fw-normal">'.$genre.'</a></li>';
    }
    return $html;
}
?>

<main class="main-content">
    <!-- Banner Slider -->
    <div class="iq-banner-thumb-slider overflow-hidden">
        <div class="slider">
            <div class="position-relative slider-bg my-auto">
                <!-- Thumbnail Slider -->
                <div class="horizontal_thumb_slider" data-swiper="slider-thumbs-ott">
                    <div class="banner-thumb-slider-nav">
                        <div class="swiper-container" data-swiper="slider-thumbs-inner-ott">
                            <div class="swiper-wrapper">
                                <?php foreach ($sliderMovies as $movie): ?>
                                <div class="swiper-slide swiper-bg">
                                    <div class="block-images position-relative">
                                        <div class="img-box">
                                            <img src="<?= $movie['thumbnail'] ?>" class="img-fluid" alt="<?= $movie['title'] ?>" loading="lazy">
                                            <div class="block-description">
                                                <h6 class="iq-title fw-500 line-count-1"><?= $movie['title'] ?></h6>
                                                <div class="d-flex align-items-center gap-1">
                                                    <i class="ph ph-clock"></i>
                                                    <span class="fs-12"><?= $movie['duration'] ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="slider-prev swiper-button">
                            <i class="ph ph-caret-left"></i>
                        </div>
                        <div class="slider-next swiper-button">
                            <i class="ph ph-caret-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Main Slider -->
                <div class="slider-images" data-swiper="slider-images-ott">
                    <div class="swiper-container" data-swiper="slider-images-inner-ott">
                        <div class="swiper-wrapper m-0">
                            <?php foreach ($sliderMovies as $movie): ?>
                            <div class="swiper-slide banner-bg p-0">
                                <div class="slider--image block-images" style="background-image: url(<?= $movie['bg_image'] ?>);">
                                    <div class="container-fluid position-relative">
                                        <div class="row align-items-center h-100 slider-content-full-height">
                                            <div class="col-lg-5 col-md-12">
                                                <div class="slider-content">
                                                    <h2 class="texture-text big-font letter-spacing-1 line-count-1 RightAnimate-two mb-1 mb-md-3">
                                                        <?= $movie['title'] ?>
                                                    </h2>
                                                    <div class="d-flex flex-wrap align-items-center gap-3 py-2 RightAnimate-three">
                                                        <span class="badge rounded-0 text-white text-uppercase bg-secondary mr-3 fw-bold">
                                                            <?= $movie['rating'] ?>
                                                        </span>
                                                        <div class="d-flex align-items-center gap-3">
                                                            <ul class="ratting-start p-0 m-0 list-inline text-warning d-flex align-items-center justify-content-left gap-1">
                                                                <?= generateStarRating($movie['stars']) ?>
                                                            </ul>
                                                            <img src="<?= $movie['imdb_logo'] ?>" alt="imdb logo" class="img-fluid imdb-img">
                                                        </div>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <i class="ph ph-clock"></i>
                                                            <span class="font-size-16 fw-500"><?= $movie['duration'] ?></span>
                                                        </div>
                                                    </div>
                                                    <p class="line-count-3 my-3 RightAnimate-two"><?= $movie['description'] ?></p>
                                                    <div class="RightAnimate-three mt-2">
                                                        <div class="text-primary font-size-14 text-capitalize mb-1">
                                                            Tags: <?= implode(', ', array_map(fn($tag) => "<a href='./view-all-movie.html' class='text-body text-decoration-none fw-normal'>$tag</a>", $movie['tags'])) ?>
                                                        </div>
                                                        <div class="text-primary font-size-14 text-capitalize mb-1">
                                                            Genres: <?= implode(', ', array_map(fn($genre) => "<a href='./view-all-movie.html' class='text-body text-decoration-none fw-normal'>$genre</a>", $movie['genres'])) ?>
                                                        </div>
                                                        <div class="text-primary font-size-14 text-capitalize">
                                                            Starring: <?= implode(', ', array_map(fn($actor) => "<a href='person-detail.html' class='text-body text-decoration-none fw-normal'>$actor</a>", $movie['actors'])) ?>
                                                        </div>
                                                    </div>
                                                    <div class="RightAnimate-four mt-4 pt-2">
                                                        <a href="#" class="btn btn-primary text-capitalize position-relative rounded-3">
                                                            <span class="d-flex align-items-center gap-2">
                                                                <span class="button-text"><?= $movie['button_text'] ?></span>
                                                                
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="overflow-hidden">
            <!-- Upcoming Movies Section -->
            <div class="continue-watching-block home-continue-watch section-padding-top">
                <div class="d-flex align-items-center justify-content-between px-1 mb-4">
                    <h4 class="main-title text-capitalize mb-0 fw-medium">Upcoming Movies</h4>
                </div>
                <div class="position-relative swiper swiper-card" data-slide="6" data-laptop="3" data-tab="3" data-mobile="2" 
                     data-mobile-sm="2" data-autoplay="false" data-loop="true" data-navigation="true" data-pagination="false">
                    <ul class="p-0 swiper-wrapper m-0 list-inline">
                        <?php foreach ($upcomingMovies as $movie): ?>
                        <li class="swiper-slide">
                            <div class="iq-watching-block">
                                <div class="block-images position-relative">
                                    <div class="iq-image-box overly-images">
                                        <a href="./movie-detail.html" class="d-block">
                                            <img src="<?= $movie['image'] ?>" alt="movie-card" class="w-100 d-block border-0 rounded-3 continue-image">
                                        </a>
                                    </div>
                                    <div class="iq-preogress">
                                        <span class="px-2 text-white fw-semibold font-size-14 iq-progress-left-data">
                                            <?= $movie['left'] ?> Left
                                        </span>
                                        <div class="d-flex align-items-center justify-content-between px-2 mb-1">
                                            <ul class="list-inline m-0 p-0 d-flex row-gap-1 column-gap-3 flex-wrap movie-list-item">
                                                <li class="iq-preogress-movie-title position-relative font-size-14">
                                                    <span class="text-capitalize fw-semibold"><?= $movie['title'] ?></span>
                                                </li>
                                                <li class="flex-shrink-0 fw-semibold font-size-14">
                                                    <span><?= $movie['release'] ?></span>
                                                </li>
                                            </ul>
                                            <a><i class="ph-fill ph-play iq-preogress-play-btn fs-6"></i></a>
                                        </div>
                                        <div class="progress" style="height: 2px">
                                            <div class="progress-bar" style="width: <?= $movie['progress'] ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="close-icon-section">
                                        <div class="position-absolute d-flex align-items-center justify-content-center iq-watching-close-icon"
                                             data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Remove from list">
                                            <i class="ph ph-x font-size-14 fw-bold align-middle"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="d-none d-lg-block">
                        <div class="swiper-button swiper-button-next"></div>
                        <div class="swiper-button swiper-button-prev"></div>
                    </div>
                </div>
            </div>

            <!-- Top 10 Movies Section -->
            <div class="top-ten-block">
                <div class="d-flex align-items-center justify-content-between px-1 mb-4">
                    <h4 class="main-title text-capitalize mb-0 fw-medium">top 10 movies to watch</h4>
                </div>
                <div class="card-style-slider">
                    <div class="position-relative swiper swiper-card iq-top-ten-block-slider" data-slide="6" data-laptop="6"
                         data-tab="3" data-mobile="2" data-mobile-sm="2" data-autoplay="false" data-loop="false"
                         data-navigation="true" data-pagination="true">
                        <ul class="p-0 swiper-wrapper mb-5 list-inline">
                            <?php $rank = 1; foreach ($top10Movies as $movie): ?>
                            <li class="swiper-slide">
                                <div class="iq-top-ten-block position-relative">
                                    <div class="block-image position-relative">
                                        <div class="img-box">
                                            <a class="overly-images" href="#">
                                                <img src="<?= $movie['image'] ?>" alt="<?= $movie['title'] ?>" class="object-cover rounded-3">
                                            </a>
                                            <span class="top-ten-numbers texture-text"><?= $rank++ ?></span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-none d-lg-block">
                            <div class="swiper-button swiper-button-next"></div>
                            <div class="swiper-button swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- OTT Movies Section -->
            <div class="streamit-block section-wraper">
                <div class="d-flex align-items-center justify-content-between px-1 mb-4">
                    <h4 class="main-title text-capitalize mb-0 fw-medium">Movies in Netflix</h4>
                </div>
                <div class="card-style-slider">
                    <div class="position-relative swiper swiper-card" data-slide="6" data-laptop="6" data-tab="3"
                         data-mobile="2" data-mobile-sm="2" data-autoplay="false" data-loop="true" data-navigation="true"
                         data-pagination="true">
                        <ul class="p-0 swiper-wrapper m-0 list-inline">
                            <?php foreach ($ottMovies as $movie): ?>
                            <li class="swiper-slide">
                                <div class="iq-card card-hover">
                                    <div class="block-images position-relative w-100">
                                        <div class="img-box w-100">
                                            <a href="./movie-detail.html" class="position-relative top-0 bottom-0 start-0 end-0">
                                                <img src="<?= $movie['image'] ?>" alt="movie-card" class="img-fluid object-cover w-100 d-block border-0 rounded-3">
                                            </a>
                                        </div>
                                        <div class="card-description with-transition">
                                            <ul class="genres-list p-0 mb-2 d-flex align-items-center flex-wrap list-inline">
                                                <li class="fw-semi-bold">
                                                    <a href="./view-all-movie.html" class="font-size-14"><?= $movie['genre'] ?></a>
                                                </li>
                                            </ul>
                                            <div class="cart-content">
                                                <div class="content-left">
                                                    <h5 class="iq-title text-capitalize">
                                                        <a href="./movie-detail.html"><?= $movie['title'] ?></a>
                                                    </h5>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="ph ph-translate"></i>
                                                            <small class="font-size-12"><?= $movie['language'] ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($movie['premium']): ?>
                                        <div class="position-absolute z-1 primium-product d-flex align-items-center justify-content-center"
                                             data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Premium">
                                            <i class="ph-fill ph-crown"></i>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-none d-lg-block">
                            <div class="swiper-button swiper-button-next"></div>
                            <div class="swiper-button swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest Releases Section -->
            <div class="streamit-card-height-block">
                <div class="d-flex align-items-center justify-content-between px-1 mb-4">
                    <h4 class="main-title text-capitalize mb-0 fw-medium">Latest Release</h4>
                    <a href="./view-all-movie.html" class="text-primary iq-view-all text-decoration-none flex-none">View All</a>
                </div>
                <div class="card-style-slider">
                    <div class="position-relative swiper swiper-card" data-slide="5" data-laptop="3" data-tab="3"
                         data-mobile="2" data-mobile-sm="2" data-autoplay="false" data-loop="true" data-navigation="true"
                         data-pagination="true">
                        <ul class="p-0 swiper-wrapper m-0 list-inline">
                            <?php foreach ($latestReleases as $movie): ?>
                            <li class="swiper-slide">
                                <div class="iq-card card-hover landscape-card-hover">
                                    <div class="block-images position-relative w-100">
                                        <div class="img-box w-100">
                                            <a href="./movie-detail.html" class="position-relative top-0 bottom-0 start-0 end-0">
                                                <img src="<?= $movie['image'] ?>" alt="movie-card" class="img-fluid object-cover w-100 d-block border-0 rounded-3">
                                            </a>
                                        </div>
                                        <div class="card-description with-transition">
                                            <ul class="genres-list p-0 mb-2 d-flex align-items-center flex-wrap list-inline">
                                                <li class="fw-semi-bold">
                                                    <a href="./view-all-movie.html" class="font-size-14"><?= $movie['genre'] ?></a>
                                                </li>
                                            </ul>
                                            <div class="cart-content">
                                                <div class="content-left">
                                                    <h5 class="iq-title text-capitalize mb-0">
                                                        <a href="./movie-detail.html"><?= $movie['title'] ?></a>
                                                    </h5>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                                                <a href="./watchlist-detail.html"
                                                   class="d-flex align-items-center justify-content-center flex-shrink-0 border-0 add-to-wishlist-btn btn btn-secondary"
                                                   data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                                   data-bs-title="Add to Watchlist">
                                                    <i class="ph ph-plus font-size-18"></i>
                                                </a>
                                                <div class="iq-play-button iq-button">
                                                    <a href="./movie-detail.html" class="btn btn-primary w-100">Play Now</a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($movie['premium']): ?>
                                        <div class="position-absolute z-1 premium-product d-flex align-items-center justify-content-center"
                                             data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Premium">
                                            <i class="ph-fill ph-crown"></i>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="swiper-button swiper-button-next"></div>
                        <div class="swiper-button swiper-button-prev"></div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Slider Section -->
            <div class="streamit-block section-wraper">
                <div class="d-flex align-items-center justify-content-between px-1 mb-4">
                    <h4 class="main-title text-capitalize mb-0 fw-medium">Upcoming Movies</h4>
                </div>
                <div class="card-style-slider">
                    <div class="position-relative swiper swiper-card" data-slide="6" data-laptop="6" data-tab="3"
                         data-mobile="2" data-mobile-sm="2" data-autoplay="false" data-loop="true" data-navigation="true"
                         data-pagination="true">
                        <ul class="p-0 swiper-wrapper m-0 list-inline">
                            <?php foreach ($upcomingSlider as $movie): ?>
                            <li class="swiper-slide">
                                <div class="iq-card card-hover">
                                    <div class="block-images position-relative w-100">
                                        <div class="img-box w-100">
                                            <a href="./movie-detail.html" class="position-relative top-0 bottom-0 start-0 end-0">
                                                <img src="<?= $movie['image'] ?>" alt="movie-card" class="img-fluid object-cover w-100 d-block border-0 rounded-3">
                                            </a>
                                        </div>
                                        <div class="card-description with-transition">
                                            <ul class="genres-list p-0 mb-2 d-flex align-items-center flex-wrap list-inline">
                                                <li class="fw-semi-bold">
                                                    <a href="./view-all-movie.html" class="font-size-14"><?= $movie['genre'] ?></a>
                                                </li>
                                            </ul>
                                            <div class="cart-content">
                                                <div class="content-left">
                                                    <h5 class="iq-title text-capitalize">
                                                        <a href="./movie-detail.html"><?= $movie['title'] ?></a>
                                                    </h5>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="ph ph-translate"></i>
                                                            <small class="font-size-12"><?= $movie['language'] ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($movie['premium']): ?>
                                        <div class="position-absolute z-1 primium-product d-flex align-items-center justify-content-center"
                                             data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Premium">
                                            <i class="ph-fill ph-crown"></i>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-none d-lg-block">
                            <div class="swiper-button swiper-button-next"></div>
                            <div class="swiper-button swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vertical Slider Section -->
    <div class="verticle-slider section-padding-bottom">
        <div class="slider">
            <div class="slider-flex position-relative">
                <div class="slider--col position-relative">
                    <div class="vertical-slider-prev swiper-button"><i class="iconly-Arrow-Up-2 icli"></i></div>
                    <div class="slider-thumbs" data-swiper="slider-thumbs">
                        <div class="swiper-container" data-swiper="slider-thumbs-inner">
                            <div class="swiper-wrapper top-ten-slider-nav">
                                <?php foreach ($verticalMovies as $movie): ?>
                                <div class="swiper-slide swiper-bg">
                                    <div class="block-images position-relative">
                                        <div class="img-box slider--image">
                                            <img src="<?= $movie['image'] ?>" class="w-100 rounded-3" alt="<?= htmlspecialchars($movie['title']) ?>" loading="lazy">
                                        </div>
                                        <div class="block-description">
                                            <h6 class="iq-title"><?= htmlspecialchars($movie['title']) ?></h6>
                                            <div class="movie-time d-flex align-items-center my-2">
                                                <div class="d-flex align-items-center gap-1 font-size-12">
                                                    <i class="ph ph-clock"></i>
                                                    <span class="text-body"><?= $movie['duration'] ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="vertical-slider-next swiper-button"><i class="iconly-Arrow-Down-2 icli"></i></div>
                </div>

                <div class="slider-images" data-swiper="slider-images">
                    <div class="swiper-container" data-swiper="slider-images-inner">
                        <div class="swiper-wrapper">
                            <?php foreach ($verticalMovies as $movie): ?>
                            <div class="swiper-slide">
                                <div class="slider--image block-images">
                                    <img src="<?= $movie['image'] ?>" loading="lazy" alt="<?= htmlspecialchars($movie['title']) ?>">
                                </div>
                                <div class="description">
                                    <div class="block-description">
                                        <ul class="ps-0 mb-2 pb-1 list-inline d-flex flex-wrap align-items-center movie-tag justify-content-center justify-content-lg-start genres-list gap-1 gap-sm-0">
                                            <?= generateGenresList($movie['genres']) ?>
                                        </ul>
                                        <h2 class="iq-title m-0 line-count-2">
                                            <a href="<?= $movie['detail_url'] ?>"><?= htmlspecialchars($movie['title']) ?></a>
                                        </h2>
                                        <div class="d-flex align-items-center gap-3 py-2 justify-content-center justify-content-lg-start flex-wrap">
                                            <div class="slider-ratting d-flex align-items-center gap-1">
                                                <ul class="ratting-start p-0 m-0 list-inline text-warning d-flex align-items-center justify-content-left">
                                                    <?= generateStarRating($movie['stars']) ?>
                                                </ul>
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <p class="mb-0"><?= $movie['rating'] ?></p>
                                                <img class="imdb-img" alt="imdb-logo" src="images/imdb-logo.svg">
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <i class="ph ph-clock font-size-14"></i>
                                                <span class="text-body"><?= $movie['duration'] ?></span>
                                            </div>
                                        </div>
                                        <p class="mt-2 mb-3 line-count-3"><?= htmlspecialchars($movie['description']) ?></p>
                                        <a href="<?= $movie['play_url'] ?>" class="btn btn-primary text-capitalize position-relative rounded-3">
                                            <span class="d-flex align-items-center gap-2">
                                                <span class="button-text">play now</span>
                                                <i class="ph-fill ph-play fs-6"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-block d-lg-none">
                            <div class="swiper-button swiper-button-next"></div>
                            <div class="swiper-button swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Streaming Movies Section -->
    <div class="tab-slider otthome-tab-slider">
        <div class="slider">
            <div class="position-relative swiper swiper-card" data-slide="1" data-laptop="1" data-tab="1" data-mobile="1"
                 data-mobile-sm="1" data-autoplay="false" data-loop="true" data-navigation="true" data-pagination="true"
                 data-effect="fade">
                <ul class="p-0 swiper-wrapper m-0 list-inline">
                    <?php foreach ($streamingMovies as $movie): ?>
                    <li class="swiper-slide tab-slider-banner p-0">
                        <div class="tab-slider-banner-images" style="background-image: url(<?= $movie['image'] ?>);">
                            <div class="block-images position-relative w-100">
                                <div class="container-fluid">
                                    <div class="row align-items-center h-100 my-4">
                                        <div class="col-lg-5 col-xxl-5">
                                            <div class="tab-left-details">
                                                <div class="d-flex align-items-center gap-3 mb-4">
                                                    <span class="text-gold fw-bold font-size-18"><?= $movie['rank'] ?></span>
                                                </div>
                                                <h1 class="mb-2 fw-500 text-capitalize texture-text"><?= $movie['title'] ?></h1>
                                                <p class="my-3 line-count-3 RightAnimate-three"><?= $movie['description'] ?></p>
                                                <ul class="d-flex align-items-center list-inline gap-2 movie-tag p-0 mt-3 mb-40">
                                                    <li class="font-size-18 trending-list"><?= $movie['release'] ?></li>
                                                    <li class="font-size-18"><?= $movie['seasons'] ?></li>
                                                </ul>
                                                <a href="<?= $movie['play_url'] ?>" class="btn btn-primary text-capitalize position-relative rounded-3">
                                                    <span class="d-flex align-items-center gap-2">
                                                        <span class="button-text">stream now</span>
                                                        <i class="ph-fill ph-play fs-6"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-1 col-lg-2 col-xxl-3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="joint-arrows d-none d-lg-block">
                    <div class="swiper-button swiper-button-next"></div>
                    <div class="swiper-button swiper-button-prev"></div>
                </div>
                <div class="swiper-pagination d-block d-lg-none"></div>
            </div>
        </div>
    </div>

    <!-- Movie Genres Section -->
    <div class="container-fluid">
        <div class="overflow-hidden">
            <div class="movie-geners-block section-wraper">
                <div class="d-flex align-items-center justify-content-between px-1 mb-4">
                    <h4 class="main-title text-capitalize mb-0 fw-medium">movie geners</h4>
                    <a href="./all-geners.html" class="text-primary iq-view-all text-decoration-none flex-none">View All</a>
                </div>
                <div class="card-style-slider">
                    <div class="position-relative swiper swiper-card" data-slide="6" data-laptop="6" data-tab="3"
                         data-mobile="2" data-mobile-sm="2" data-autoplay="false" data-loop="true" data-navigation="true"
                         data-pagination="true">
                        <ul class="p-0 swiper-wrapper m-0 list-inline">
                            <?php foreach ($movieGenres as $movie): ?>
                            <li class="swiper-slide">
                                <div class="iq-card card-hover">
                                    <div class="block-images position-relative w-100">
                                        <div class="img-box w-100">
                                            <a href="<?= $movie['detail_url'] ?>" class="position-relative top-0 bottom-0 start-0 end-0">
                                                <img src="<?= $movie['image'] ?>" alt="movie-card" class="img-fluid object-cover w-100 d-block border-0 rounded-3">
                                            </a>
                                        </div>
                                        <div class="card-description with-transition">
                                            <ul class="genres-list p-0 mb-2 d-flex align-items-center flex-wrap list-inline">
                                                <?php foreach ($movie['genres'] as $genre): ?>
                                                <li class="fw-semi-bold">
                                                    <a href="view-all-movie.php?genre=<?= urlencode($genre) ?>" class="font-size-14"><?= $genre ?></a>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            <div class="cart-content">
                                                <div class="content-left">
                                                    <h5 class="iq-title text-capitalize">
                                                        <a href="<?= $movie['detail_url'] ?>"><?= $movie['title'] ?></a>
                                                    </h5>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="ph ph-translate"></i>
                                                            <small class="font-size-12">Tamil</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                                                <a href="./watchlist-detail.html"
                                                   class="d-flex align-items-center justify-content-center flex-shrink-0 border-0 add-to-wishlist-btn btn btn-secondary"
                                                   data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Add to Watchlist">
                                                    <i class="ph ph-plus font-size-18"></i>
                                                </a>
                                                <div class="iq-play-button iq-button">
                                                    <a href="<?= $movie['play_url'] ?>" class="btn btn-primary w-100">Play Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-none d-lg-block">
                            <div class="swiper-button swiper-button-next"></div>
                            <div class="swiper-button swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php @include('footer.php'); ?>