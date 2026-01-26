<?php
/**
 * Template Name: About Page
 * The template for displaying the About Us page
 *
 * @package Wesponsive
 */

get_header();
?>

    <!-- About Hero -->
    <section class="about-hero">
        <div class="container">
            <div class="section-header">
                <span class="section-label">About Us</span>
                <h1 class="section-title">Building Digital Excellence Since Day One</h1>
                <p class="section-description">
                    We're a passionate team of developers, designers, and digital strategists dedicated to helping businesses succeed online.
                </p>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <h2>Our Story</h2>
                    <p>
                        Founded in Toronto, Wesponsive started with a simple mission: to make professional web development accessible to businesses of all sizes. We believe that every business deserves a strong digital presence.
                    </p>
                    <p>
                        Over the years, we've grown from a small team to a full-service digital agency, but our core values remain the same. We're committed to delivering quality, innovation, and exceptional customer service in everything we do.
                    </p>
                    <p>
                        Today, we continue to push boundaries and embrace new technologies to help our clients stay ahead in the ever-evolving digital landscape.
                    </p>
                </div>
                <div class="story-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-team.jpg" alt="Wesponsive Team" onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Our Values</span>
                <h2 class="section-title">What We Stand For</h2>
                <p class="section-description">
                    Our values guide everything we do and how we work with our clients.
                </p>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="value-title">Quality First</h3>
                    <p class="value-description">
                        We never compromise on quality. Every project we deliver meets the highest standards of excellence.
                    </p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="value-title">Client Partnership</h3>
                    <p class="value-description">
                        We see our clients as partners. Your success is our success, and we work together to achieve your goals.
                    </p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="value-title">Innovation</h3>
                    <p class="value-description">
                        We stay at the forefront of technology, constantly learning and adopting new tools to deliver better solutions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-cta">
        <div class="container">
            <h2>Let's Work Together</h2>
            <p>Ready to start your next project? We'd love to hear from you and discuss how we can help.</p>
            <div class="cta-buttons">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-white btn-lg">Get In Touch</a>
            </div>
        </div>
    </section>

<?php
get_footer();
?>
