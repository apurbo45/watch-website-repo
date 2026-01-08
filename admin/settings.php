<?php
// admin/settings.php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_dir = __DIR__ . "/../assets/images/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $uploads = [
        'hero_slide_1' => 'hero-slide-1.jpg',
        'hero_slide_2' => 'hero-slide-2.jpg',
        'hero_slide_3' => 'hero-slide-3.jpg',
        'hero_slide_4' => 'hero-slide-4.jpg',
        'hero_slide_5' => 'hero-slide-5.jpg',
        'vintage_watch' => 'vintage-watch.jpg',
        'vintage_man' => 'vintage-man.jpg',
        'one_featured' => 'one-featured.jpg',
        'one_watch' => 'one-watch.jpg',
        'chrono_featured' => 'chrono-featured.jpg',
        'chrono_watch' => 'chrono-watch.jpg',
        'corporate_featured' => 'corporate-featured.jpg',
        'corporate_watch' => 'corporate-watch.jpg',
        'website_video' => 'showcase-video.mp4',
        'features_watch' => 'features-watch.jpg',
        'store_locator_bg' => 'store-locator-bg.jpg',
        'appointment_bg' => 'appointment-bg.jpg',
        'newsletter_img' => 'newsletter-img.jpg',
        'footer_brand_img' => 'footer-brand-img.jpg',
        'login_poster' => 'login-poster.jpg'
    ];

    $results = [];
    $errors = [];

    foreach ($uploads as $key => $filename) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] !== UPLOAD_ERR_NO_FILE) {
            $display_name = ucwords(str_replace(['_', '-'], ' ', $key));
            
            if ($_FILES[$key]['error'] === UPLOAD_ERR_OK) {
                $file_ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
                $is_video = in_array($file_ext, ['mp4', 'webm', 'ogg']);

                // Validation based on type
                if ($is_video) {
                    if ($_FILES[$key]["size"] > 52428800) { // 50MB for video
                        $errors[] = "<strong>$display_name:</strong> Video is too large (max 50MB).";
                        continue;
                    }
                } else {
                    $check = @getimagesize($_FILES[$key]["tmp_name"]);
                    if($check === false) {
                        $errors[] = "<strong>$display_name:</strong> File is not a valid image.";
                        continue;
                    }
                    if ($_FILES[$key]["size"] > 10485760) { // 10MB for image
                        $errors[] = "<strong>$display_name:</strong> Image is too large (max 10MB).";
                        continue;
                    }
                }

                if (move_uploaded_file($_FILES[$key]["tmp_name"], $target_dir . $filename)) {
                    $results[] = "<strong>$display_name:</strong> Updated successfully.";
                } else {
                    $errors[] = "<strong>$display_name:</strong> Failed to save to server.";
                }
            } else {
                $error_msgs = [
                    UPLOAD_ERR_INI_SIZE => "File exceeds server's upload_max_filesize limit.",
                    UPLOAD_ERR_FORM_SIZE => "File exceeds MAX_FILE_SIZE directive.",
                    UPLOAD_ERR_PARTIAL => "File was only partially uploaded.",
                    UPLOAD_ERR_NO_TMP_DIR => "Missing a temporary folder.",
                    UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk.",
                    UPLOAD_ERR_EXTENSION => "A PHP extension stopped the file upload."
                ];
                $msg = $error_msgs[$_FILES[$key]['error']] ?? "Unknown upload error (" . $_FILES[$key]['error'] . ")";
                $errors[] = "<strong>$display_name:</strong> $msg";
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_FILES) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $max_post = ini_get('post_max_size');
        setFlashMessage('danger', "The total upload size is too large for this server (Limit: $max_post). Please upload fewer images at once.");
    }

    if (!empty($errors)) {
        setFlashMessage('danger', implode('<br>', $errors) . (!empty($results) ? "<hr>" . implode('<br>', $results) : ""));
    } elseif (!empty($results)) {
        setFlashMessage('success', implode('<br>', $results));
    }
}
?>

<h2 class="mb-4 fw-bold text-uppercase" style="letter-spacing: 2px;">Website Settings</h2>

<div class="alert alert-dark py-3 border-0 rounded-0 mb-4" style="background: rgba(255,255,255,0.05); border-left: 4px solid var(--accent-color) !important;">
    <div class="d-flex align-items-center">
        <i class="bi bi-info-circle me-3 fs-4" style="color: var(--accent-color);"></i>
        <div>
            <strong class="text-uppercase small fw-bold" style="letter-spacing: 1px;">Server Statistics:</strong><br>
            <span class="small text-muted">Upload Max: <?php echo ini_get('upload_max_filesize'); ?> | Post Max: <?php echo ini_get('post_max_size'); ?></span>
        </div>
    </div>
</div>

<form method="POST" enctype="multipart/form-data">
    <div class="row g-4">
        <!-- Hero Slider Section -->
        <div class="col-12">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Homepage Hero Slider</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-4 small">Manage your premium homepage backgrounds. We recommend using high-quality 1920x1080 images.</p>
                    <div class="row g-4">
                        <?php for($i=1; $i<=5; $i++): ?>
                        <div class="col-md-2" style="width: 20%;">
                            <div class="mb-3">
                                <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Slide <?php echo $i; ?></label>
                                <input type="file" class="form-control form-control-sm mb-2" name="hero_slide_<?php echo $i; ?>" accept="image/*" style="font-size: 0.75rem;">
                                <?php 
                                $slide_path = "../assets/images/hero-slide-$i.jpg";
                                if (!file_exists($slide_path) && $i == 1) $slide_path = "../assets/images/hero-bg.jpg";
                                
                                if (file_exists($slide_path)): ?>
                                    <div class="position-relative overflow-hidden rounded bg-dark border border-secondary" style="height: 100px;">
                                        <img src="<?php echo $slide_path; ?>?v=<?php echo time(); ?>" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                <?php else: ?>
                                    <div class="mt-2 text-muted small py-4 border border-secondary border-dashed text-center rounded d-flex align-items-center justify-content-center" style="height: 100px; border-style: dashed !important; font-size: 0.7rem;">
                                        EMPTY
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vintage Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Vintage Watch Club Section</h5></div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Watch Preview (Small)</label>
                        <input type="file" class="form-control mb-2" name="vintage_watch" accept="image/*">
                        <?php 
                        $v_watch_path = "../assets/images/vintage-watch.jpg";
                        if (file_exists($v_watch_path)): ?>
                            <img src="<?php echo $v_watch_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Featured Image (Man/Side)</label>
                        <input type="file" class="form-control mb-2" name="vintage_man" accept="image/*">
                        <?php 
                        $v_man_path = "../assets/images/vintage-man.jpg";
                        if (file_exists($v_man_path)): ?>
                            <img src="<?php echo $v_man_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- A One and Only Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">A One and Only Watch Section</h5></div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Background/Man (Left Side)</label>
                        <input type="file" class="form-control mb-2" name="one_featured" accept="image/*">
                        <?php 
                        $one_only_path = "../assets/images/one-featured.jpg";
                        if (file_exists($one_only_path)): ?>
                            <img src="<?php echo $one_only_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Watch Image (Overlay)</label>
                        <input type="file" class="form-control mb-2" name="one_watch" accept="image/*">
                        <?php 
                        $one_only_watch_path = "../assets/images/one-watch.jpg";
                        if (file_exists($one_only_watch_path)): ?>
                            <img src="<?php echo $one_only_watch_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chornography Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Chornography Watch Section</h5></div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Background/Side (Right Side)</label>
                        <input type="file" class="form-control mb-2" name="chrono_featured" accept="image/*">
                        <?php 
                        $chrono_path = "../assets/images/chrono-featured.jpg";
                        if (file_exists($chrono_path)): ?>
                            <img src="<?php echo $chrono_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Watch (Under Text)</label>
                        <input type="file" class="form-control mb-2" name="chrono_watch" accept="image/*">
                        <?php 
                        $chrono_watch_path = "../assets/images/chrono-watch.jpg";
                        if (file_exists($chrono_watch_path)): ?>
                            <img src="<?php echo $chrono_watch_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Corporate Man Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Corporate Man Section</h5></div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Background/Side (Left Side)</label>
                        <input type="file" class="form-control mb-2" name="corporate_featured" accept="image/*">
                        <?php 
                        $corp_path = "../assets/images/corporate-featured.jpg";
                        if (file_exists($corp_path)): ?>
                            <img src="<?php echo $corp_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Watch (Under Text)</label>
                        <input type="file" class="form-control mb-2" name="corporate_watch" accept="image/*">
                        <?php 
                        $corp_watch_path = "../assets/images/corporate-watch.jpg";
                        if (file_exists($corp_watch_path)): ?>
                            <img src="<?php echo $corp_watch_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 80px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Showcase Video Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Showcase Video Section</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Cinematic background video for the homepage showcase.</p>
                    <div class="mb-0">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Background Video (MP4)</label>
                        <input type="file" class="form-control mb-2" name="website_video" accept="video/mp4,video/webm">
                        <?php 
                        $video_path = "../assets/images/showcase-video.mp4";
                        if (file_exists($video_path)): ?>
                            <video width="100%" height="auto" controls class="mt-2 rounded border border-secondary">
                                <source src="<?php echo $video_path; ?>?v=<?php echo time(); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Features Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Features Watch Section</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Large watch image for the interactive features hotspot section.</p>
                    <div class="mb-0">
                        <label class="form-label text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;">Main Watch Image</label>
                        <input type="file" class="form-control mb-2" name="features_watch" accept="image/*">
                        <?php 
                        $feat_path = "../assets/images/features-watch.jpg";
                        if (file_exists($feat_path)): ?>
                            <img src="<?php echo $feat_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 150px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store Locator Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Store Locator Section</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Background image for the premium Store Locator panel.</p>
                    <div class="mb-0">
                        <input type="file" class="form-control mb-2" name="store_locator_bg" accept="image/*">
                        <?php 
                        $sl_path = "../assets/images/store-locator-bg.jpg";
                        if (file_exists($sl_path)): ?>
                            <img src="<?php echo $sl_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 100px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointment Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Appointment Section</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Background image for the Book an Appointment panel.</p>
                    <div class="mb-0">
                        <input type="file" class="form-control mb-2" name="appointment_bg" accept="image/*">
                        <?php 
                        $ap_path = "../assets/images/appointment-bg.jpg";
                        if (file_exists($ap_path)): ?>
                            <img src="<?php echo $ap_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 100px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Newsletter Section -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Newsletter Section</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Promotional image for the Newsletter subscription area.</p>
                    <div class="mb-0">
                        <input type="file" class="form-control mb-2" name="newsletter_img" accept="image/*">
                        <?php 
                        $ns_path = "../assets/images/newsletter-img.jpg";
                        if (file_exists($ns_path)): ?>
                            <img src="<?php echo $ns_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 100px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Brand Image -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Footer Brand Image</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Brand logo or signature image for the footer area.</p>
                    <div class="mb-0">
                        <input type="file" class="form-control mb-2" name="footer_brand_img" accept="image/*">
                        <?php 
                        $fb_path = "../assets/images/footer-brand-img.jpg";
                        if (file_exists($fb_path)): ?>
                            <img src="<?php echo $fb_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 100px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Login Page Poster -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header"><h5 class="mb-0">Login Page Poster</h5></div>
                <div class="card-body p-4">
                    <p class="text-muted mb-3 small">Large vertical image displayed on the login page.</p>
                    <div class="mb-0">
                        <input type="file" class="form-control mb-2" name="login_poster" accept="image/*">
                        <?php 
                        $lp_path = "../assets/images/login-poster.jpg";
                        if (file_exists($lp_path)): ?>
                            <img src="<?php echo $lp_path; ?>?v=<?php echo time(); ?>" class="rounded border border-secondary mt-2" style="max-height: 100px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4 text-end">
            <button type="submit" class="btn btn-primary btn-lg px-5 text-uppercase" style="font-size: 0.9rem;">Save All Changes</button>
        </div>
    </div>
    </form>
<?php require_once 'includes/footer.php'; ?>
