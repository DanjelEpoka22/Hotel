<section id="footer">
    <div class="container-fluid padding-side padding-small pt-0" data-aos="fade-up">
        <footer class="row">
            <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                <img src="<?php echo isset($base_path) ? $base_path : ''; ?>assets/images/vila.png" alt="logo-footer" class="img-fluid" onerror="this.style.display='none';">
                <h3 class="mt-3" style="display:none;"><?php echo SITE_NAME; ?></h3>
                <p class="mt-3">Welcome to <?php echo SITE_NAME; ?>, where comfort meets tranquility. Nestled in the heart of Ksamil, our hotel offers a peaceful retreat for both business and leisure travelers.</p>
                <ul class="social-links d-flex flex-wrap list-unstyled mt-4 mb-0">
                    <li>
                        <a href="#">
                            <svg class="social me-4" width="20" height="20">
                                <use xlink:href="#facebook"></use>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <svg class="social me-4" width="20" height="20">
                                <use xlink:href="#instagram"></use>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <svg class="social me-4" width="20" height="20">
                                <use xlink:href="#youtube"></use>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-6 col-lg-3 offset-lg-1 mb-4 mb-lg-0">
                <h4 class="display-6 fw-normal">Join Our Newsletter</h4>
                <p>Sign up to our newsletter to receive latest news and special offers.</p>
                <form class="position-relative" method="POST" action="#">
                    <input type="text" name="name" class="form-control px-4 py-3 bg-transparent mb-3" placeholder="Your Name" required>
                    <input type="email" name="email" class="form-control px-4 py-3 bg-transparent" placeholder="Your email" required>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-arrow btn-primary mt-3">
                            <span>Subscribe Now<svg width="18" height="18">
                                <use xlink:href="#arrow-right"></use>
                            </svg></span>
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-md-6 col-lg-3 offset-lg-1 mb-4 mb-lg-0">
                <h4 class="display-6 fw-normal">Our Info</h4>
                <ul class="nav flex-column">
                    <li class="location text-capitalize d-flex align-items-center">
                        <svg class="color me-1" width="20" height="20">
                            <use xlink:href="#location"></use>
                        </svg><?php echo SITE_NAME; ?>
                    </li>
                    <li class="text-capitalize ms-4">
                        Amantia Street, Neighborhood No. 2
                    </li>
                    <li class="text-capitalize ms-4">
                        Ksamil, Albania
                    </li>
                    <li class="phone text-capitalize d-flex align-items-center mt-2">
                        <svg class="color me-1" width="20" height="20">
                            <use xlink:href="#phone"></use>
                        </svg>+355 69 123 4567
                    </li>
                    <li class="email text-capitalize d-flex align-items-center mt-2">
                        <svg class="color me-1" width="20" height="20">
                            <use xlink:href="#email"></use>
                        </svg>info@villaadrian.com
                    </li>
                </ul>
            </div>
        </footer>
    </div>
    <hr class="text-black">
    <div class="container-fluid padding-side padding-small" data-aos="fade-up">
        <footer class="row">
            <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
                <h4 class="display-6 fw-normal">Quick links</h4>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>index.php" class="p-0">Home</a></li>
                    <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>about.php" class="p-0">About us</a></li>
                    <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>rooms.php" class="p-0">Rooms</a></li>
                    <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>contact.php" class="p-0">Contact us</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>user/index.php" class="p-0">Dashboard</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>login.php" class="p-0">Login</a></li>
                        <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>register.php" class="p-0">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-6 col-lg-3 offset-lg-1 mb-4 mb-lg-0">
                <h4 class="display-6 fw-normal">Services</h4>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>rooms.php" class="p-0">Room Booking</a></li>
                    <li class="nav-item"><a href="#" class="p-0">Restaurant</a></li>
                    <li class="nav-item"><a href="<?php echo isset($base_path) ? $base_path : ''; ?>contact.php" class="p-0">Support</a></li>
                </ul>
            </div>
            <div class="col-md-6 col-lg-3 offset-lg-1 mb-4 mb-lg-0">
                <p class="m-0">© Copyright <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. </p>
                <p>All rights reserved.</p>
            </div>
        </footer>
    </div>
</section>

<?php
// Detect if we're in a user page for correct asset paths
$is_user_page = (strpos($_SERVER['PHP_SELF'], '/user/') !== false);
$base_path = $is_user_page ? '../' : '';
?>
<script src="<?php echo $base_path; ?>assets/js/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="<?php echo $base_path; ?>assets/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="<?php echo $base_path; ?>assets/js/plugins.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script type="text/javascript" src="<?php echo $base_path; ?>assets/js/script.js"></script>
<script src="<?php echo $base_path; ?>assets/js/main.js"></script>

<script>
    // Initialize AOS animations
    AOS.init({ 
        duration: 1000, 
        once: true,
        offset: 100
    });
    
    // Ensure preloader is hidden after page load
    // Use both jQuery and vanilla JS for maximum compatibility
    if (typeof jQuery !== 'undefined') {
        jQuery(window).on('load', function() {
            jQuery('.preloader').fadeOut(500);
            jQuery('body').removeClass('preloader-site');
        });
    } else {
        window.addEventListener('load', function() {
            const preloader = document.querySelector('.preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
            document.body.classList.remove('preloader-site');
        });
    }
</script>

</body>
</html>



