<?php
$gallery_items = array();

$cover = $_settings->info('cover');
if (!empty($cover)) {
    $gallery_items[] = array(
        'src' => validate_image($cover),
        'title' => 'Featured Destination',
        'caption' => 'Travel Compass highlights',
        'category' => 'featured'
    );
}

$packages = $conn->query("SELECT id, title, tour_location FROM `packages` WHERE status = 1 ORDER BY date_created DESC");
if ($packages) {
    while ($row = $packages->fetch_assoc()) {
        $upload_dir = base_app . 'uploads/package_' . $row['id'];
        if (!is_dir($upload_dir)) {
            continue;
        }
        foreach (scandir($upload_dir) as $img) {
            if (in_array($img, array('.', '..'))) {
                continue;
            }
            $gallery_items[] = array(
                'src' => validate_image('uploads/package_' . $row['id'] . '/' . $img),
                'title' => $row['title'],
                'caption' => $row['tour_location'],
                'category' => 'tours'
            );
        }
    }
}

if (count($gallery_items) < 6) {
    $placeholders = array(
        array('title' => 'Coastal Escape', 'caption' => 'Sun, sand & serenity', 'category' => 'beach'),
        array('title' => 'Mountain Trail', 'caption' => 'Peaks & panoramas', 'category' => 'adventure'),
        array('title' => 'City Lights', 'caption' => 'Urban discovery', 'category' => 'city'),
        array('title' => 'Cultural Journey', 'caption' => 'Stories & heritage', 'category' => 'culture'),
        array('title' => 'Island Paradise', 'caption' => 'Turquoise horizons', 'category' => 'beach'),
        array('title' => 'Desert Dawn', 'caption' => 'Golden horizons', 'category' => 'adventure'),
    );
    foreach ($placeholders as $i => $ph) {
        if (count($gallery_items) >= 12) {
            break;
        }
        $gallery_items[] = array(
            'src' => validate_image(''),
            'title' => $ph['title'],
            'caption' => $ph['caption'],
            'category' => $ph['category']
        );
    }
}

$categories = array('all' => 'All');
foreach ($gallery_items as $item) {
    $categories[$item['category']] = ucfirst($item['category']);
}
?>
<style>
    header.gallery-hero {
        background-image: linear-gradient(135deg, rgba(15, 23, 42, .85), rgba(255, 193, 7, .25)),
            url('<?php echo validate_image($_settings->info('cover')) ?>');
        min-height: 55vh;
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
    }
    header.gallery-hero .hero-inner {
        padding-top: 7rem;
        padding-bottom: 4rem;
    }
    .gallery-filters .filter-btn {
        border-radius: 50px;
        padding: .45rem 1.25rem;
        font-size: .85rem;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        transition: all .35s ease;
        border: 1px solid rgba(255, 193, 7, .35);
        color: #f8f9fa;
        background: transparent;
    }
    .gallery-filters .filter-btn:hover,
    .gallery-filters .filter-btn.active {
        background: #ffc107;
        color: #212529;
        border-color: #ffc107;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 193, 7, .35);
    }
    .travel-gallery-grid {
        column-count: 3;
        column-gap: 1.25rem;
    }
    @media (max-width: 992px) {
        .travel-gallery-grid { column-count: 2; }
    }
    @media (max-width: 576px) {
        .travel-gallery-grid { column-count: 1; }
    }
    .gallery-tile {
        break-inside: avoid;
        margin-bottom: 1.25rem;
        opacity: 0;
        transform: translateY(40px) scale(.96);
        transition: opacity .7s cubic-bezier(.22, 1, .36, 1),
            transform .7s cubic-bezier(.22, 1, .36, 1);
    }
    .gallery-tile.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .gallery-tile-inner {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 12px 40px rgba(0, 0, 0, .25);
    }
    .gallery-tile-inner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, .75) 0%, transparent 55%);
        opacity: .7;
        transition: opacity .45s ease;
    }
    .gallery-tile:hover .gallery-tile-inner::after {
        opacity: 1;
    }
    .gallery-tile img {
        width: 100%;
        display: block;
        transition: transform .65s cubic-bezier(.22, 1, .36, 1);
    }
    .gallery-tile:hover img {
        transform: scale(1.08);
    }
    .gallery-tile-meta {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 1.25rem 1.5rem;
        z-index: 2;
        color: #fff;
        transform: translateY(12px);
        opacity: 0;
        transition: all .45s cubic-bezier(.22, 1, .36, 1);
    }
    .gallery-tile:hover .gallery-tile-meta,
    .gallery-tile.is-visible .gallery-tile-meta {
        transform: translateY(0);
        opacity: 1;
    }
    .gallery-tile-meta h3 {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: .25rem;
    }
    .gallery-tile-meta p {
        margin: 0;
        font-size: .9rem;
        opacity: .9;
    }
    .gallery-zoom-icon {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 193, 7, .95);
        color: #212529;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
        opacity: 0;
        transform: scale(.6) rotate(-90deg);
        transition: all .4s cubic-bezier(.34, 1.56, .64, 1);
    }
    .gallery-tile:hover .gallery-zoom-icon {
        opacity: 1;
        transform: scale(1) rotate(0);
    }
    .gallery-tile[data-hidden="true"] {
        display: none;
    }
</style>

<header class="masthead gallery-hero">
    <div class="container hero-inner text-center text-white">
        <div class="masthead-subheading animated fadeInUp delay-1">Visual Journeys</div>
        <div class="masthead-heading text-uppercase animated fadeInUp delay-2">Travel Gallery</div>
        <p class="lead animated fadeInUp delay-3 mx-auto" style="max-width: 36rem;">
            Wander through moments captured from our tours — beaches, peaks, cities, and culture in motion.
        </p>
    </div>
</header>

<section class="page-section bg-dark text-white">
    <div class="container">
        <div class="gallery-filters d-flex flex-wrap justify-content-center gap-2 mb-5 animated fadeInUp delay-2">
            <?php foreach ($categories as $key => $label): ?>
            <button type="button" class="filter-btn <?php echo $key === 'all' ? 'active' : '' ?>" data-filter="<?php echo $key ?>">
                <?php echo $label ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="travel-gallery-grid" id="travelGallery">
            <?php foreach ($gallery_items as $i => $item): ?>
            <article class="gallery-tile" data-category="<?php echo $item['category'] ?>" style="transition-delay: <?php echo min($i * 0.06, 0.6) ?>s">
                <div class="gallery-tile-inner uni-open-viewer" data-src="<?php echo $item['src'] ?>">
                    <img src="<?php echo $item['src'] ?>" alt="<?php echo htmlspecialchars($item['title']) ?>" loading="lazy">
                    <span class="gallery-zoom-icon"><i class="fas fa-search-plus"></i></span>
                    <div class="gallery-tile-meta">
                        <h3><?php echo htmlspecialchars($item['title']) ?></h3>
                        <p><?php echo htmlspecialchars($item['caption']) ?></p>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
$(function () {
    var tiles = document.querySelectorAll('.gallery-tile');
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        tiles.forEach(function (tile) { observer.observe(tile); });
    } else {
        tiles.forEach(function (tile) { tile.classList.add('is-visible'); });
    }

    $('.filter-btn').on('click', function () {
        var filter = $(this).data('filter');
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        $('.gallery-tile').each(function () {
            var match = filter === 'all' || $(this).data('category') === filter;
            $(this).attr('data-hidden', match ? 'false' : 'true');
            if (match) {
                $(this).show().removeClass('is-visible');
                setTimeout(function (el) {
                    el.classList.add('is-visible');
                }.bind(null, this), 50);
            }
        });
    });

    $('.uni-open-viewer').click(function () {
        var src = $(this).data('src');
        if (src) {
            viewer_modal(src);
        }
    });
});
</script>
