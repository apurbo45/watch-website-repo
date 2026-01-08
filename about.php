<?php
// about.php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'partials/header.php';
?>

<div class="about-page" style="background-color: #000; color: #fff; font-family: 'Outfit', sans-serif;">
    <div class="about-hero py-5" style="min-height: 40vh; display: flex; align-items: center; border-bottom: 1px solid #222;">
        <div class="container text-center pt-5">
            <h1 class="display-3 fw-bold mb-4" style="letter-spacing: 5px; text-transform: uppercase;">OUR STORY</h1>
            <p class="lead text-secondary mx-auto" style="max-width: 700px; font-size: 1.1rem; line-height: 1.8; opacity: 0.8;">
                At AUREX, we don't just sell watches; we curate timepieces that define generations. Our journey began with a simple passion for horological excellence and a commitment to timeless craftsmanship.
            </p>
        </div>
    </div>

    <section class="story-section py-5" style="border-bottom: 1px solid #222;">
        <div class="container py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="position-relative overflow-hidden" style="box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
                        <img src="assets/images/vintage-man.jpg" class="img-fluid" alt="Our Heritage" style="filter: grayscale(20%);">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(45deg, rgba(0,0,0,0.4), transparent);"></div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h2 class="display-5 fw-bold mb-4" style="letter-spacing: 2px;">THE MANIFESTO</h2>
                    <p class="text-secondary mb-4" style="line-height: 1.8; opacity: 0.9;">
                        In an age of digital transience, we believe in the permanence of mechanical mastery. Every watch in our collection is a testament to the patient art of watchmaking—where every gear, spring, and jewel serves a dedicated purpose.
                    </p>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <h4 class="h5 fw-bold text-white mb-2" style="letter-spacing: 1px; text-transform: uppercase;">Heritage</h4>
                            <p class="text-secondary small" style="opacity: 0.8;">Decades of combined expertise in selecting the world's finest timepieces.</p>
                        </div>
                        <div class="col-md-6">
                            <h4 class="h5 fw-bold text-white mb-2" style="letter-spacing: 1px; text-transform: uppercase;">Precision</h4>
                            <p class="text-secondary small" style="opacity: 0.8;">Rigorous authentication processes to ensure every second counts.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="values-section py-5">
        <div class="container py-lg-5 text-center">
            <h2 class="display-6 fw-bold mb-5" style="letter-spacing: 3px; text-transform: uppercase;">BEYOND THE DIAL</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-5 h-100" style="background-color: #0a0a0a; border: 1px solid #1a1a1a; transition: all 0.3s ease;">
                        <i class="bi bi-award fs-1 text-white mb-4"></i>
                        <h5 class="fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Certified Quality</h5>
                        <p class="text-secondary small mb-0" style="opacity: 0.8;">Every timepiece is deep-inspected by our master watchmakers before it reaches your wrist.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-5 h-100" style="background-color: #0a0a0a; border: 1px solid #1a1a1a; transition: all 0.3s ease;">
                        <i class="bi bi-globe fs-1 text-white mb-4"></i>
                        <h5 class="fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Global Reach</h5>
                        <p class="text-secondary small mb-0" style="opacity: 0.8;">We ship curated excellence to collectors across 120+ countries with full insurance.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-5 h-100" style="background-color: #0a0a0a; border: 1px solid #1a1a1a; transition: all 0.3s ease;">
                        <i class="bi bi-shield-check fs-1 text-white mb-4"></i>
                        <h5 class="fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Trust & Security</h5>
                        <p class="text-secondary small mb-0" style="opacity: 0.8;">Our 24-month comprehensive warranty provides the peace of mind true collectors deserve.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.values-section .col-md-4 > div:hover {
    background-color: #111 !important;
    border-color: #333 !important;
    transform: translateY(-10px);
}
</style>

<?php require_once 'partials/footer.php'; ?>
