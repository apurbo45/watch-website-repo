</div> <!-- End Main Content Spacer -->

<footer class="footer-premium pt-5 pb-4" style="background-color: #000; color: #fff; font-family: 'Outfit', sans-serif;">
    <div class="container pb-5">
        <div class="row g-4">
            <!-- Brand & Intro -->
            <div class="col-lg-3">
                <h2 class="mb-4 fw-bold" style="letter-spacing: 2px;">AUREX</h2>
                <p class="text-secondary small mb-4" style="max-width: 250px;">Be the first to receive the latest news on our brand, products and upcoming events.</p>
                <?php 
                $fb_img = 'assets/images/footer-brand-img.jpg';
                if (!file_exists($fb_img)) $fb_img = 'assets/images/hero-bg.jpg';
                ?>
                <div class="brand-img-footer mb-4" style="max-width: 180px; opacity: 0.8;">
                    <img src="<?php echo $fb_img; ?>?v=<?php echo time(); ?>" class="img-fluid" alt="Footer Brand">
                </div>
            </div>

            <!-- Collections -->
            <div class="col-lg-2 col-md-3">
                <h6 class="text-uppercase fw-bold mb-4 small" style="letter-spacing: 1px;">Collections</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><a href="shop.php" class="text-decoration-none text-secondary">All Watches</a></li>
                    <li class="mb-2"><a href="shop.php" class="text-decoration-none text-secondary">Our collection</a></li>
                    <li class="mb-2"><a href="shop.php" class="text-decoration-none text-secondary">New releases</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="col-lg-2 col-md-3">
                <h6 class="text-uppercase fw-bold mb-4 small" style="letter-spacing: 1px;">Company</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><a href="about.php" class="text-decoration-none text-secondary">Our Company</a></li>
                    <li class="mb-2"><a href="about.php" class="text-decoration-none text-secondary">Our Story</a></li>
                    <li class="mb-2"><a href="about.php" class="text-decoration-none text-secondary">Savoir-Faire</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">Press Corner</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">Career</a></li>
                    <li class="mb-2"><a href="index.php" class="text-decoration-none text-secondary">Site map</a></li>
                </ul>
            </div>

            <!-- Our Service -->
            <div class="col-lg-2 col-md-3">
                <h6 class="text-uppercase fw-bold mb-4 small" style="letter-spacing: 1px;">Our Service</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">Maintenance & services</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">Return your watch</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">Vintage watch restoration</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">Extracts and certificates</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-decoration-none text-secondary">FAQ</a></li>
                    <li class="mb-2"><a href="shop.php" class="text-decoration-none text-secondary">Catalogue</a></li>
                </ul>
            </div>

            <!-- Privacy & Terms -->
            <div class="col-lg-3 col-md-3">
                <h6 class="text-uppercase fw-bold mb-4 small" style="letter-spacing: 1px;">Privacy & Terms</h6>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Terms & Conditions</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Privacy Policy</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Terms of Use</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Human Rights Policy</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Supply Chain Policies</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Legal Notice</a></li>
                    <li class="mb-2"><a href="privacy.php" class="text-decoration-none text-secondary">Accessibility Statement</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bangladesh Timer Section -->
    <div class="timer-section py-5 text-center" style="border-top: 1px solid #222; border-bottom: 1px solid #222;">
        <h2 class="mb-3 text-uppercase fw-light" style="letter-spacing: 5px; opacity: 0.6;">AUREX</h2>
        <div id="bd-time" class="display-6 fw-bold text-uppercase" style="letter-spacing: 3px;">
            <span id="bd-day">Monday</span> <span id="bd-clock">00:00 AM</span>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-md-3">
                <!-- Removed Force Connected -->
            </div>
            <div class="col-md-6 text-center">
                <span class="small text-secondary">© <?php echo date('Y'); ?> ALL RIGHTS RESERVED PRIVACY TERMS OF USE</span>
            </div>
            <div class="col-md-3 text-end">
                <div class="social-links d-flex justify-content-end gap-3 rounded-circle">
                    <a href="#" class="text-white text-decoration-none border border-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px;"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white text-decoration-none border border-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px;"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white text-decoration-none border border-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px;"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white text-decoration-none border border-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px;"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="text-white text-decoration-none border border-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px;"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
function updateBangladeshTime() {
    // Bangladesh is GMT+6
    const options = {
        timeZone: 'Asia/Dhaka',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    };
    
    const dayOptions = {
        timeZone: 'Asia/Dhaka',
        weekday: 'long'
    };

    const now = new Date();
    const timeString = new Intl.DateTimeFormat('en-US', options).format(now);
    const dayString = new Intl.DateTimeFormat('en-US', dayOptions).format(now);

    document.getElementById('bd-clock').textContent = timeString;
    document.getElementById('bd-day').textContent = dayString;
}

// Update every second
setInterval(updateBangladeshTime, 1000);
updateBangladeshTime();
</script>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
