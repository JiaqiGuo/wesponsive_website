<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Wesponsive
 */
?>

</main><!-- #primary -->

<footer id="colophon" class="site-footer">
    <div class="footer-wrapper">
        <div class="footer-main">
            <!-- Brand Column -->
            <div class="footer-brand">
                <div class="footer-logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/wesponsive-logo.png" alt="<?php bloginfo('name'); ?>">
                    </a>
                </div>
                <p class="footer-description">
                    We build digital experiences that help businesses grow. From websites to apps, we've got you covered.
                </p>
            </div>

            <!-- Services Column -->
            <div class="footer-column">
                <h4>Services</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/#services')); ?>">Web Development</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#services')); ?>">App Development</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#services')); ?>">Web Hosting</a></li>
                    <li><a href="<?php echo esc_url(home_url('/#services')); ?>">Maintenance</a></li>
                </ul>
            </div>

            <!-- Company Column -->
            <div class="footer-column">
                <h4>Company</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/about')); ?>">About Us</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a></li>
                    <li><a href="<?php echo esc_url(home_url('/terms')); ?>">Terms of Service</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="footer-column footer-contact">
                <h4>Contact</h4>
                <div class="contact-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span><a href="tel:4168288060">(416) 828-8060</a></span>
                </div>
                <div class="contact-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span><a href="mailto:info@wesponsive.com">info@wesponsive.com</a></span>
                </div>
                <div class="contact-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Toronto, ON, Canada</span>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p class="footer-copyright">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
            </p>
            <div class="footer-links">
                <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy</a>
                <a href="<?php echo esc_url(home_url('/terms')); ?>">Terms</a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
