<?php
// index.php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'partials/header.php';

// Swiper CSS
echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />';

// Check for hero slides
$hero_slides = [];
for ($i = 1; $i <= 5; $i++) {
    $slide_file = "assets/images/hero-slide-$i.jpg";
    if (file_exists($slide_file)) {
        $hero_slides[] = $slide_file . '?v=' . time();
    }
}

// Fallback to original hero bg if no slides found
if (empty($hero_slides)) {
    $hero_bg = 'assets/images/hero-bg.jpg';
    if (file_exists('assets/images/hero-bg-custom.jpg')) {
        $hero_bg = 'assets/images/hero-bg-custom.jpg?v=' . time();
    }
    $hero_slides[] = $hero_bg;
}

// Fetch featured products (latest 3)
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 3");
    $featured_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $featured_products = [];
}

// Fetch products by category for sections
$categories = [];
$best_series_products = [];
try {
    $test = $pdo->query("SHOW COLUMNS FROM products LIKE 'category'")->fetch();

    if ($test) {
        // Fetch ALL products for Best Series horizontal scroll
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category = 'best_series' ORDER BY created_at DESC");
        $stmt->execute();
        $best_series_products = $stmt->fetchAll();

        // Get counts/info for other categories if needed (like Trending/Best Selling)
        $best_selling = $pdo->query("SELECT * FROM products WHERE category = 'best_selling' LIMIT 1")->fetch();
        if ($best_selling) {
            $count = $pdo->query("SELECT COUNT(*) as count FROM products WHERE category = 'best_selling'")->fetch()['count'];
            $categories[] = ['name' => 'BEST SELLING', 'slug' => 'best_selling', 'product' => $best_selling, 'count' => $count];
        }

        $trending = $pdo->query("SELECT * FROM products WHERE category = 'trending' LIMIT 1")->fetch();
        if ($trending) {
            $count = $pdo->query("SELECT COUNT(*) as count FROM products WHERE category = 'trending'")->fetch()['count'];
            $categories[] = ['name' => 'TRENDING', 'slug' => 'trending', 'product' => $trending, 'count' => $count];
        }
    }
} catch (PDOException $e) {
    $best_series_products = [];
}

// Fetch all products for Collections section
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 10");
    $collection_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $collection_products = [];
}
?>

<!-- Hero Section Slider -->
<section class="hero-slider-section position-relative overflow-hidden">
    <!-- Swiper -->
    <div class="swiper heroSwiper" style="height: 100vh;">
        <div class="swiper-wrapper">
            <?php foreach ($hero_slides as $slide): ?>
                <div class="swiper-slide h-100">
                    <div class="hero-bg-img w-100 h-100" style="
                    background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url('<?php echo $slide; ?>') no-repeat center center;
                    background-size: cover;
                "></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigation Buttons (Optional but nice) -->
        <div class="swiper-button-next text-white opacity-50"></div>
        <div class="swiper-button-prev text-white opacity-50"></div>

        <!-- Pagination -->
        <div class="swiper-pagination"></div>
    </div>

    <!-- Static Hero Content Overlay -->
    <div class="hero-content-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
        style="z-index: 5; pointer-events: none; padding-top: 80px;">
        <div class="container-fluid px-5">
            <div class="row align-items-center">
                <div class="col-lg-6 ps-lg-5 reveal reveal-up" style="pointer-events: all;">
                    <p class="text-uppercase letter-spacing-2 mb-2 text-muted"
                        style="letter-spacing: 2px; font-size: 0.85rem; color: #ddd !important; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">
                        AUREX | PREMIUM WATCHES</p>
                    <h1 class="display-1 fw-bold text-white mb-4 hero-title"
                        style="font-size: 5rem; line-height: 1.1; text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">
                        LETS YOU<br>
                        WEAR TIME
                    </h1>
                    <p class="lead text-light mb-5 fs-5 fw-light"
                        style="color: #eee !important; text-shadow: 1px 1px 5px rgba(0,0,0,0.5);">The new style for you
                    </p>
                    <a href="shop.php" class="btn btn-light px-4 py-3 rounded-0 fw-bold"
                        style="letter-spacing: 1px; min-width: 180px; font-size: 0.9rem;">LEARN MORE</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<?php if (!empty($featured_products)): ?>
<section class="featured-products py-5" style="background-color: #fff;">
    <div class="container py-lg-4">
        <div class="text-center mb-5 reveal reveal-up">
            <h2 class="display-5 fw-bold text-dark mb-2" style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">FEATURED WATCHES</h2>
            <p class="text-muted" style="font-size: 0.95rem;">Exquisite timepieces handpicked for you</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <?php foreach ($featured_products as $product): ?>
            <div class="col-6 col-md-4 col-lg-4 reveal reveal-up">
                <div class="product-card text-center h-100 p-3" style="transition: all 0.3s ease;">
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none border-0">
                        <div class="product-img-wrapper mb-4 overflow-hidden" style="background: #fdfdfd; padding: 20px;">
                            <img src="<?php echo escape($product['image']); ?>" 
                                 alt="<?php echo escape($product['name']); ?>" 
                                 class="img-fluid" 
                                 style="height: 280px; width: 100%; object-fit: contain; transition: transform 0.5s ease;">
                        </div>
                        <h6 class="text-dark fw-bold text-uppercase mb-2" style="letter-spacing: 1px; font-size: 0.85rem;">
                            <?php echo escape($product['name']); ?>
                        </h6>
                        <p class="text-muted fw-normal" style="font-size: 0.9rem;">
                            $<?php echo number_format($product['price'], 2); ?>
                        </p>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="shop.php" class="btn btn-outline-dark rounded-0 px-5 py-2 fw-bold small" style="letter-spacing: 1px;">VIEW ALL COLLECTIONS</a>
        </div>
    </div>
</section>

<style>
.product-card:hover {
    transform: translateY(-5px);
}
.product-card:hover img {
    transform: scale(1.1);
}
.product-img-wrapper {
    border: 1px solid #f0f0f0;
}
</style>
<?php endif; ?>

<!-- OUR BEST SERIES Section -->
<?php if (!empty($best_series_products)): ?>
    <section class="py-5" style="background-color: #f5f5f5;">
        <div class="container py-5">
            <div class="text-center mb-5 reveal reveal-up">
                <h2 class="display-5 fw-normal mb-3" style="color: #1a1a1a; letter-spacing: 2px;">OUR BEST SERIES</h2>
                <p class="text-muted" style="font-size: 0.95rem;">Discover the Force collections and all of our watches</p>
            </div>

            <div class="scroll-container px-2">
                <?php foreach ($best_series_products as $product): ?>
                    <div class="scroll-item">
                        <div class="category-card text-center" style="transition: transform 0.3s ease;">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none">
                                <div class="category-image mb-3" style="overflow: hidden;">
                                    <img src="<?php echo escape($product['image']); ?>"
                                        alt="<?php echo escape($product['name']); ?>" class="img-fluid"
                                        style="height: 300px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                                </div>
                                <h5 class="fw-normal mb-2" style="color: #1a1a1a; letter-spacing: 1.5px; font-size: 0.9rem;">
                                    <?php echo escape($product['name']); ?>
                                </h5>
                                <p class="text-muted small" style="font-size: 0.85rem;">
                                    $<?php echo number_format($product['price'], 2); ?>
                                </p>
                            </a>
                            <div class="mt-3">
                                <a href="product.php?id=<?php echo $product['id']; ?>"
                                    class="btn btn-sm btn-outline-dark rounded-pill px-4">View</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Optional: Other Categories link -->
            <?php if (!empty($categories)): ?>
                <div class="text-center mt-5 pt-4 border-top border-light">
                    <p class="small text-muted mb-4 text-uppercase fw-bold" style="letter-spacing: 1px;">Discover More</p>
                    <div class="d-flex justify-content-center gap-4">
                        <?php foreach ($categories as $cat): ?>
                            <a href="shop.php?category=<?php echo $cat['slug']; ?>"
                                class="text-decoration-none text-dark small fw-bold"
                                style="letter-spacing: 1.5px;"><?php echo $cat['name']; ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <style>
        .scroll-container {
            display: flex;
            overflow-x: auto;
            gap: 2rem;
            padding-bottom: 2rem;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: var(--accent-color) #e0e0e0;
        }

        .scroll-container::-webkit-scrollbar {
            height: 6px;
        }

        .scroll-container::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 10px;
        }

        .scroll-container::-webkit-scrollbar-track {
            background: #e0e0e0;
        }

        .scroll-item {
            flex: 0 0 auto;
            width: 280px;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-card:hover .category-image img {
            transform: scale(1.05);
        }
    </style>
<?php endif; ?>

<section class="vintage-club-section overflow-hidden" style="background-color: #000; min-height: 80vh;">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Left Side Content -->
            <div class="col-lg-7 d-flex align-items-center py-5">
                <div class="vintage-content mx-auto ps-lg-5 reveal reveal-left" style="max-width: 600px;">
                    <h2 class="display-3 fw-bold text-white mb-0"
                        style="letter-spacing: 2px; font-family: 'Outfit', sans-serif;">VINTAGE WATCH</h2>
                    <h2 class="display-3 fw-light text-white mb-5"
                        style="letter-spacing: 8px; opacity: 0.7; font-family: 'Outfit', sans-serif;">CLUB</h2>

                    <p class="text-light mb-5 fs-6" style="opacity: 0.7; line-height: 1.8; font-weight: 300;">
                        Precision and Accuracy: Luxury watches are meticulously crafted to deliver impeccable
                        timekeeping, employing either intricate mechanical movements (automatic or manual) or
                        cutting-edge quartz mechanisms for unrivaled precision and reliability.
                    </p>

                    <div class="vintage-watch-preview mb-5"
                        style="max-width: 400px; border: 1px solid rgba(255,255,255,0.1);">
                        <?php
                        $v_watch = 'assets/images/vintage-watch.jpg';
                        if (!file_exists($v_watch))
                            $v_watch = 'assets/images/placeholder.jpg';
                        ?>
                        <img src="<?php echo $v_watch; ?>?v=<?php echo time(); ?>" alt="Vintage Watch" class="img-fluid"
                            style="width: 100%; height: 200px; object-fit: cover; filter: grayscale(30%);">
                    </div>

                    <a href="shop.php"
                        class="text-white text-decoration-none d-inline-flex align-items-center fw-bold small"
                        style="letter-spacing: 2px;">
                        <i class="bi bi-chevron-right me-2" style="color: var(--accent-color);"></i> DISCOVER MORE
                    </a>
                </div>
            </div>

            <!-- Right Side Image -->
            <div class="col-lg-5">
                <?php
                $v_man = 'assets/images/vintage-man.jpg';
                if (!file_exists($v_man))
                    $v_man = 'assets/images/hero-bg.jpg'; // fallback to hero or common img
                ?>
                <div class="vintage-featured-img w-100 h-100" style="
                    background: url('<?php echo $v_man; ?>?v=<?php echo time(); ?>') no-repeat center center;
                    background-size: cover;
                    min-height: 700px;
                    filter: grayscale(100%);
                "></div>
            </div>
        </div>
    </div>
</section>

<!-- A One and Only Watch Section -->
<section class="one-only-section overflow-hidden" style="background-color: #000; min-height: 80vh;">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Left Side Image -->
            <div class="col-lg-6">
                <?php
                $one_only_img = 'assets/images/one-featured.jpg';
                if (!file_exists($one_only_img))
                    $one_only_img = 'assets/images/hero-bg.jpg';
                ?>
                <div class="one-only-featured-img w-100 h-100" style="
                    background: url('<?php echo $one_only_img; ?>?v=<?php echo time(); ?>') no-repeat center center;
                    background-size: cover;
                    min-height: 600px;
                "></div>
            </div>

            <!-- Right Side Content -->
            <div class="col-lg-6 d-flex align-items-center py-5">
                <div class="one-only-content mx-auto px-4 px-lg-5 reveal reveal-right" style="max-width: 600px;">
                    <h2 class="display-3 fw-bold text-white mb-0"
                        style="letter-spacing: 2px; font-family: 'Outfit', sans-serif;">A ONE AND ONLY</h2>
                    <h2 class="display-3 fw-light text-white mb-5"
                        style="letter-spacing: 4px; opacity: 0.8; font-family: 'Outfit', sans-serif;">WATCH</h2>

                    <p class="text-light mb-5 fs-6" style="opacity: 0.7; line-height: 1.8; font-weight: 300;">
                        Product development with technical's team and project's managers Shooting AD with marketing team
                        and suppliers 3D rendering with design's team
                    </p>

                    <div class="one-only-watch-preview mb-5"
                        style="max-width: 400px; border: 1px solid rgba(255,255,255,0.1);">
                        <?php
                        $one_only_watch = 'assets/images/one-watch.jpg';
                        if (!file_exists($one_only_watch))
                            $one_only_watch = 'assets/images/placeholder.jpg';
                        ?>
                        <img src="<?php echo $one_only_watch; ?>?v=<?php echo time(); ?>" alt="One and Only Watch"
                            class="img-fluid" style="width: 100%; height: 200px; object-fit: cover;">
                    </div>

                    <a href="shop.php"
                        class="text-white text-decoration-none d-inline-flex align-items-center fw-bold small"
                        style="letter-spacing: 2px;">
                        <i class="bi bi-chevron-right me-2" style="color: var(--accent-color);"></i> DISCOVER MORE
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chornography Watch Section -->
<section class="chrono-section overflow-hidden" style="background-color: #000; min-height: 80vh;">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Left Side Content -->
            <div class="col-lg-7 d-flex align-items-center py-5">
                <div class="chrono-content mx-auto ps-lg-5" style="max-width: 600px;">
                    <h2 class="display-3 fw-bold text-white mb-0"
                        style="letter-spacing: 2px; font-family: 'Outfit', sans-serif;">CHRONOGRAPHY</h2>
                    <h2 class="display-3 fw-light text-white mb-5"
                        style="letter-spacing: 8px; opacity: 0.7; font-family: 'Outfit', sans-serif;">WATCH</h2>

                    <p class="text-light mb-5 fs-6" style="opacity: 0.7; line-height: 1.8; font-weight: 300;">
                        Discover the AP Coverage Service, a 2-year complimentary service covering the risks of theft as
                        well as partial or total
                    </p>

                    <div class="chrono-watch-preview mb-5"
                        style="max-width: 400px; border: 1px solid rgba(255,255,255,0.1);">
                        <?php
                        $chrono_watch = 'assets/images/chrono-watch.jpg';
                        if (!file_exists($chrono_watch))
                            $chrono_watch = 'assets/images/placeholder.jpg';
                        ?>
                        <img src="<?php echo $chrono_watch; ?>?v=<?php echo time(); ?>" alt="Chorno Watch"
                            class="img-fluid" style="width: 100%; height: 200px; object-fit: cover;">
                    </div>

                    <a href="shop.php"
                        class="text-white text-decoration-none d-inline-flex align-items-center fw-bold small"
                        style="letter-spacing: 2px;">
                        <i class="bi bi-chevron-right me-2" style="color: var(--accent-color);"></i> DISCOVER MORE
                    </a>
                </div>
            </div>

            <!-- Right Side Image -->
            <div class="col-lg-5">
                <?php
                $chrono_img = 'assets/images/chrono-featured.jpg';
                if (!file_exists($chrono_img))
                    $chrono_img = 'assets/images/hero-bg.jpg';
                ?>
                <div class="chrono-featured-img w-100 h-100" style="
                    background: url('<?php echo $chrono_img; ?>?v=<?php echo time(); ?>') no-repeat center center;
                    background-size: cover;
                    min-height: 600px;
                "></div>
            </div>
        </div>
    </div>
</section>

<!-- Corporate Man Section -->
<section class="corporate-section py-5" style="background-color: #fff; min-height: 80vh;">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">
            <!-- Left Side Image -->
            <div class="col-lg-6">
                <?php
                $corp_featured = 'assets/images/corporate-featured.jpg';
                if (!file_exists($corp_featured))
                    $corp_featured = 'assets/images/hero-bg.jpg';
                ?>
                <div class="corporate-featured-container" style="padding: 20px;">
                    <img src="<?php echo $corp_featured; ?>?v=<?php echo time(); ?>" class="img-fluid shadow-sm"
                        alt="Corporate Featured">
                </div>
            </div>

            <!-- Right Side Content -->
            <div class="col-lg-6">
                <div class="corporate-content ps-lg-5">
                    <!-- Top Watch Image -->
                    <div class="corporate-watch-preview mb-5" style="max-width: 450px;">
                        <?php
                        $corp_watch = 'assets/images/corporate-watch.jpg';
                        if (!file_exists($corp_watch))
                            $corp_watch = 'assets/images/placeholder.jpg';
                        ?>
                        <img src="<?php echo $corp_watch; ?>?v=<?php echo time(); ?>" alt="Corporate Watch"
                            class="img-fluid shadow-sm">
                    </div>

                    <h2 class="display-5 fw-bold text-dark mb-0"
                        style="letter-spacing: 1px; font-family: 'Outfit', sans-serif; text-transform: uppercase;">
                        CORPORATE</h2>
                    <h2 class="display-5 fw-light text-dark mb-4"
                        style="letter-spacing: 2px; opacity: 0.6; font-family: 'Outfit', sans-serif; text-transform: uppercase;">
                        MAN</h2>

                    <p class="text-dark mb-5 fs-6" style="opacity: 0.8; line-height: 1.6; max-width: 400px;">
                        Discover the TAG Heuer collections and all of our watches
                    </p>

                    <a href="shop.php"
                        class="text-dark text-decoration-none d-inline-flex align-items-center fw-bold small"
                        style="letter-spacing: 1px; text-transform: uppercase;">
                        <i class="bi bi-chevron-right me-2" style="color: #000;"></i> DISCOVER MORE
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Showcase Section -->
<section class="video-showcase-section py-5" style="background-color: #fff;">
    <div class="container py-lg-4">
        <div class="video-container position-relative overflow-hidden shadow-lg"
            style="border-radius: 4px; background: #000;">
            <?php
            $video_url = 'assets/images/showcase-video.mp4';
            if (file_exists($video_url)):
                ?>
                <video id="showcaseVideo" class="w-100" style="display: block; min-height: 400px; object-fit: cover;">
                    <source src="<?php echo $video_url; ?>?v=<?php echo time(); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <!-- Play Button Overlay -->
                <div id="videoOverlay"
                    class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                    style="background: rgba(0,0,0,0.2); cursor: pointer; transition: all 0.3s ease;">
                    <div class="play-button-circle d-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.4);">
                        <i class="bi bi-play-fill text-white fs-1"></i>
                    </div>
                </div>

                <script>
                    (function () {
                        const video = document.getElementById('showcaseVideo');
                        const overlay = document.getElementById('videoOverlay');

                        overlay.addEventListener('click', () => {
                            if (video.paused) {
                                video.play();
                                overlay.style.opacity = '0';
                                overlay.style.pointerEvents = 'none';
                            }
                        });

                        video.addEventListener('click', () => {
                            video.pause();
                            overlay.style.opacity = '1';
                            overlay.style.pointerEvents = 'all';
                        });
                    })();
                </script>
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center text-white"
                    style="min-height: 500px; background: #1a1a1a;">
                    <div class="text-center">
                        <i class="bi bi-play-circle display-1 opacity-25 mb-3"></i>
                        <p class="text-uppercase" style="letter-spacing: 2px;">Upload Showcase Video in Admin</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Collections Showcase Section -->
<section class="collections-section py-5" style="background-color: #fff;">
    <div class="container py-lg-4">
        <div class="text-center mb-5">
            <h2 class="display-4 fw-bold text-dark mb-3"
                style="letter-spacing: 2px; font-family: 'Outfit', sans-serif;">COLLECTIONS</h2>
            <p class="text-muted" style="font-size: 1rem; opacity: 0.8;">Discover the Force collections and all of our
                watches</p>
        </div>

        <div class="collections-scroll-container position-relative">
            <div class="collections-scroll d-flex gap-4 pb-4 px-2"
                style="overflow-x: auto; scrollbar-width: none; -ms-overflow-style: none;">
                <?php foreach ($collection_products as $product): ?>
                    <div class="collection-item" style="flex: 0 0 auto; width: 300px;">
                        <div class="collection-card h-100 bg-white border-0 position-relative group">
                            <!-- Wishlist Icon -->
                            <div class="wishlist-btn position-absolute top-0 end-0 p-3 z-3" style="cursor: pointer;">
                                <i class="bi bi-heart text-dark fs-5"></i>
                            </div>

                            <!-- Product Image Box -->
                            <div class="product-image-box mb-3 d-flex align-items-center justify-content-center"
                                style="background-color: #f8f9fa; height: 350px; transition: all 0.3s ease;">
                                <a href="product.php?id=<?php echo $product['id']; ?>"
                                    class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <img src="<?php echo escape($product['image']); ?>"
                                        alt="<?php echo escape($product['name']); ?>" class="img-fluid p-4"
                                        style="max-height: 100%; object-fit: contain; transition: transform 0.5s ease;">
                                </a>
                            </div>

                            <!-- Product Info -->
                            <div class="collection-info text-center px-2">
                                <h6 class="fw-bold text-dark text-uppercase mb-2"
                                    style="letter-spacing: 1px; font-size: 0.85rem; line-height: 1.4;">
                                    <?php echo escape($product['name']); ?>
                                </h6>
                                <p class="text-dark fw-normal mb-0" style="font-size: 0.9rem; opacity: 0.9;">
                                    $<?php echo number_format($product['price'], 2); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Optional: Scroll Buttons (Desktop) -->
            <button class="scroll-nav prev d-none d-lg-flex"
                onclick="this.parentElement.querySelector('.collections-scroll').scrollBy({left: -320, behavior: 'smooth'})">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button class="scroll-nav next d-none d-lg-flex"
                onclick="this.parentElement.querySelector('.collections-scroll').scrollBy({left: 320, behavior: 'smooth'})">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<style>
    .collections-scroll::-webkit-scrollbar {
        display: none;
    }

    .collection-card:hover .product-image-box {
        background-color: #f0f0f0;
    }

    .collection-card:hover img {
        transform: scale(1.1);
    }

    .scroll-nav {
        position: absolute;
        top: 40%;
        transform: translateY(-50%);
        width: 45px;
        height: 45px;
        background: #000;
        color: #fff;
        border: none;
        border-radius: 0;
        align-items: center;
        justify-content: center;
        z-index: 10;
        transition: all 0.3s ease;
        opacity: 0.6;
    }

    .scroll-nav:hover {
        opacity: 1;
        background: #000;
        color: #fff;
    }

    .scroll-nav.prev {
        left: -20px;
    }

    .scroll-nav.next {
        right: -20px;
    }

    @media (max-width: 991px) {
        .collection-item {
            width: 260px;
        }
    }
</style>

<!-- Features Section -->
<section class="features-section py-5" style="background-color: #000; color: #fff; overflow: hidden;">
    <div class="container">
        <?php
        $feat_watch = 'assets/images/features-watch.jpg';
        if (!file_exists($feat_watch))
            $feat_watch = 'assets/images/placeholder.jpg';
        ?>
        <div class="text-center">
            <img src="<?php echo $feat_watch; ?>?v=<?php echo time(); ?>" alt="Features" class="img-fluid"
                style="max-height: 800px;">
        </div>
    </div>
</section>

<!-- Store Locator & Book Appointment Section -->
<section class="locator-appointment-section py-5" style="background-color: #fff;">
    <div class="container py-lg-4">
        <div class="row g-4">
            <!-- Store Locator Card -->
            <div class="col-md-6">
                <?php
                $sl_bg = 'assets/images/store-locator-bg.jpg';
                if (!file_exists($sl_bg))
                    $sl_bg = 'assets/images/hero-bg.jpg';
                ?>
                <div class="promo-card position-relative overflow-hidden d-flex flex-column align-items-center justify-content-center text-center text-white p-4"
                    style="
                    height: 500px; 
                    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), url('<?php echo $sl_bg; ?>?v=<?php echo time(); ?>') no-repeat center center;
                    background-size: cover;
                ">
                    <div class="promo-content">
                        <h2 class="display-5 fw-bold mb-3"
                            style="letter-spacing: 2px; font-family: 'Outfit', sans-serif;">STORE LOCATORS</h2>
                        <p class="fs-6 mb-5 mx-auto" style="opacity: 0.9; max-width: 350px;">Discover the Force
                            collections and all of our watches</p>
                        <a href="shop.php" class="btn btn-light rounded-0 px-5 py-3 fw-bold small"
                            style="letter-spacing: 2px; text-transform: uppercase; position: relative; z-index: 10;">DISCOVER</a>
                    </div>
                </div>
            </div>

            <!-- Book an Appointment Card -->
            <div class="col-md-6">
                <?php
                $ap_bg = 'assets/images/appointment-bg.jpg';
                if (!file_exists($ap_bg))
                    $ap_bg = 'assets/images/vintage-man.jpg';
                ?>
                <div class="promo-card position-relative overflow-hidden d-flex flex-column align-items-center justify-content-center text-center text-white p-4"
                    style="
                    height: 500px; 
                    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6)), url('<?php echo $ap_bg; ?>?v=<?php echo time(); ?>') no-repeat center center;
                    background-size: cover;
                ">
                    <div class="promo-content">
                        <h2 class="display-5 fw-bold mb-3"
                            style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">BOOK AN APPOINTMENT</h2>
                        <p class="fs-6 mb-5 mx-auto" style="opacity: 0.9; max-width: 350px;">As experts, we give you our
                            professional opinion on any matter you may have.</p>
                        <a href="contact.php" class="btn btn-light rounded-0 px-5 py-3 fw-bold small"
                            style="letter-spacing: 2px; text-transform: uppercase; position: relative; z-index: 10;">BOOK
                            NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .promo-card {
        transition: all 0.5s ease;
    }

    .promo-content {
        position: relative;
        z-index: 2;
    }

    .promo-card:hover {
        transform: scale(1.02);
    }

    .promo-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.1);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .promo-card:hover::after {
        opacity: 1;
    }
</style><!-- Service Highlights Section -->
<section class="service-highlights py-5 border-top border-bottom border-light" style="background-color: #fff;">
    <div class="container py-4">
        <div class="row text-center g-4">
            <div class="col-md-4 border-end border-light">
                <div class="d-flex align-items-center justify-content-center gap-3 py-2">
                    <!-- Delivery Icon SVG -->
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                    <div class="text-start">
                        <h6 class="fw-bold mb-1 text-dark" style="letter-spacing: 1px; font-size: 0.9rem;">RETURN & FREE
                            SHIPPING</h6>
                        <p class="text-muted small mb-0" style="font-size: 0.75rem;">Be the first to receive the latest
                            news on our brand.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 border-end border-light">
                <div class="d-flex align-items-center justify-content-center gap-3 py-2">
                    <!-- Box Icon SVG -->
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                        </path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <div class="text-start">
                        <h6 class="fw-bold mb-1 text-dark" style="letter-spacing: 1px; font-size: 0.9rem;">PREMIUM
                            PACKAGING</h6>
                        <p class="text-muted small mb-0" style="font-size: 0.75rem;">Be the first to receive the latest
                            news on our brand.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center gap-3 py-2">
                    <!-- Certificate Icon SVG -->
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        <circle cx="12" cy="11" r="3"></circle>
                        <path d="M12 14v4l2-1 2 1v-4"></path>
                    </svg>
                    <div class="text-start">
                        <h6 class="fw-bold mb-1 text-dark" style="letter-spacing: 1px; font-size: 0.9rem;">AUTHENTIC AND
                            CERTIFIED</h6>
                        <p class="text-muted small mb-0" style="font-size: 0.75rem;">Be the first to receive the latest
                            news on our brand.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section py-5" style="background-color: #fff;">
    <div class="container py-lg-5">
        <div class="row align-items-center g-0" style="border: 1px solid #eee;">
            <!-- Left Side: Form -->
            <div class="col-lg-6 p-4 p-lg-5">
                <div class="newsletter-content" style="max-width: 450px;">
                    <h2 class="display-5 fw-bold text-dark mb-3"
                        style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">GET THE LATEST NEWS</h2>
                    <p class="text-muted mb-4" style="line-height: 1.6;">Be the first to receive the latest news on our
                        brand, products and upcoming events.</p>

                    <form action="#" method="POST">
                        <div class="mb-4">
                            <input type="email" class="form-control rounded-0 border-0 bg-light py-3 px-4"
                                placeholder="Email Address Here" style="font-size: 0.9rem;">
                        </div>
                        <div class="d-flex gap-4 mb-4">
                            <div class="form-check">
                                <input class="form-check-input rounded-0" type="checkbox" id="menCheck">
                                <label class="form-check-label small fw-bold text-uppercase" for="menCheck"
                                    style="letter-spacing: 1px;">MEN</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input rounded-0" type="checkbox" id="womenCheck">
                                <label class="form-check-label small fw-bold text-uppercase" for="womenCheck"
                                    style="letter-spacing: 1px;">WOMEN</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold"
                            style="letter-spacing: 2px;">CONFIRM</button>
                    </form>
                </div>
            </div>

            <!-- Right Side: Image -->
            <div class="col-lg-6">
                <?php
                $ns_img = 'assets/images/newsletter-img.jpg';
                if (!file_exists($ns_img))
                    $ns_img = 'assets/images/chrono-featured.jpg';
                ?>
                <div class="newsletter-img-container h-100" style="min-height: 400px;">
                    <img src="<?php echo $ns_img; ?>?v=<?php echo time(); ?>" class="img-fluid w-100 h-100"
                        alt="Newsletter" style="object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @media (max-width: 767px) {
        .service-highlights .col-md-4 {
            border-right: none !important;
            border-bottom: 1px solid #eee;
            padding-bottom: 1.5rem;
        }

        .service-highlights .col-md-4:last-child {
            border-bottom: none;
        }
    }
</style>





<style>
    /* Hover effect for products */
    .card:hover .card-img-top {
        transform: scale(1.05);
        filter: grayscale(0%);
    }

    .card:hover a {
        opacity: 1 !important;
    }
</style>

<?php require_once 'partials/footer.php'; ?>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // Initialize Hero Swiper
    const heroSwiper = new Swiper('.heroSwiper', {
        loop: true,
        speed: 2000, // Slower transition for smoothness
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });

    // Scroll Reveal Animation Script
    document.addEventListener('DOMContentLoaded', function () {
        const reveals = document.querySelectorAll('.reveal');

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Add a small timeout for staggered feel if needed, 
                    // but for now just add the class
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1, // Trigger earlier
            rootMargin: '0px 0px -20px 0px'
        });

        reveals.forEach(reveal => {
            revealObserver.observe(reveal);
        });
    });
</script>