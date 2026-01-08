<?php
// contact.php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'partials/header.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic processing (can be expanded to save to DB or send email)
    $success = true;
}
?>

<div style="background-color: #000; color: #fff; font-family: 'Outfit', sans-serif; min-height: 100vh;">
    <div class="contact-header py-5" style="border-bottom: 1px solid #222;">
        <div class="container text-center pt-5">
            <h1 class="display-4 fw-bold mb-3" style="letter-spacing: 3px; text-transform: uppercase;">CONTACT US</h1>
            <p class="text-secondary" style="opacity: 0.8;">We are here to assist with your horological journey.</p>
        </div>
    </div>

    <section class="contact-content py-5">
        <div class="container py-lg-5">
            <div class="row g-5">
                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="p-5" style="background-color: #0a0a0a; border: 1px solid #1a1a1a; height: 100%;">
                        <h3 class="fw-bold mb-5" style="letter-spacing: 2px; text-transform: uppercase;">GET IN TOUCH</h3>
                        
                        <div class="mb-5">
                            <p class="text-secondary small text-uppercase mb-2" style="letter-spacing: 2px;">Our Boutique</p>
                            <p class="fs-5 fw-light">123 Luxury Avenue, Suite 400<br>Manhattan, NY 10022</p>
                        </div>

                        <div class="mb-5">
                            <p class="text-secondary small text-uppercase mb-2" style="letter-spacing: 2px;">Email Enquiries</p>
                            <p class="fs-5 fw-light">concierge@aurex.com</p>
                        </div>

                        <div class="mb-5">
                            <p class="text-secondary small text-uppercase mb-2" style="letter-spacing: 2px;">Private Viewing</p>
                            <p class="fs-5 fw-light">+1 (212) 555-0890</p>
                        </div>

                        <div class="social-links d-flex gap-4 pt-5 border-top border-secondary">
                            <a href="#" class="text-white opacity-75 hover-opacity-100 transition-all"><i class="bi bi-instagram fs-4"></i></a>
                            <a href="#" class="text-white opacity-75 hover-opacity-100 transition-all"><i class="bi bi-facebook fs-4"></i></a>
                            <a href="#" class="text-white opacity-75 hover-opacity-100 transition-all"><i class="bi bi-twitter-x fs-4"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <?php if ($success): ?>
                        <div class="alert alert-dark border-secondary rounded-0 p-4 mb-5 text-white" style="background-color: #111;">
                            <h5 class="fw-bold mb-2">Message Received</h5>
                            <p class="mb-0 opacity-75">Thank you for contacting AUREX. Our concierge team will reach out to you within 24 hours.</p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="ps-lg-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-secondary" style="letter-spacing: 1.5px;">Full Name</label>
                                <input type="text" class="form-control rounded-0 p-3 bg-transparent border-secondary text-white shadow-none focus-border-white" placeholder="JOHN DOE" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-secondary" style="letter-spacing: 1.5px;">Email Address</label>
                                <input type="email" class="form-control rounded-0 p-3 bg-transparent border-secondary text-white shadow-none focus-border-white" placeholder="JOHN@EXAMPLE.COM" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase text-secondary" style="letter-spacing: 1.5px;">Subject</label>
                                <select class="form-select rounded-0 p-3 bg-transparent border-secondary text-white shadow-none focus-border-white dropdown-dark">
                                    <option class="bg-dark">PRODUCT INQUIRY</option>
                                    <option class="bg-dark">ORDER STATUS</option>
                                    <option class="bg-dark">PRIVATE APPOINTMENT</option>
                                    <option class="bg-dark">GENERAL FEEDBACK</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase text-secondary" style="letter-spacing: 1.5px;">Message</label>
                                <textarea class="form-control rounded-0 p-3 bg-transparent border-secondary text-white shadow-none focus-border-white" rows="6" placeholder="HOW CAN WE HELP YOU?" required></textarea>
                            </div>
                            <div class="col-12 mt-5">
                                <button type="submit" class="btn btn-outline-light w-100 py-3 rounded-0 fw-bold" style="letter-spacing: 3px;">SEND MESSAGE</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.focus-border-white:focus {
    border-color: #fff !important;
}
.transition-all {
    transition: all 0.3s ease;
}
.hover-opacity-100:hover {
    opacity: 1 !important;
}
.dropdown-dark option {
    background-color: #000;
}
</style>

<?php require_once 'partials/footer.php'; ?>
