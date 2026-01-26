<?php
/**
 * Template Name: Front Page
 * The template for displaying the home page
 *
 * @package Wesponsive
 */

get_header();
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <span class="hero-label">Web Development Agency</span>
            <h1 class="hero-title">
                We Build <span class="highlight">Digital Experiences</span> That Drive Results
            </h1>
            <p class="hero-description">
                From stunning websites to powerful mobile apps, we help businesses establish a strong digital presence and grow online.
            </p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary btn-lg">Get Started</a>
                <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn-outline btn-lg">Learn More</a>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Projects Completed</span>
                </div>
                <div class="stat">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat">
                    <span class="stat-number">99.9%</span>
                    <span class="stat-label">Uptime</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">What We Do</span>
                <h2 class="section-title">Our Services</h2>
                <p class="section-description">
                    We offer comprehensive digital solutions to help your business thrive in the modern world.
                </p>
            </div>

            <div class="services-grid">
                <!-- Web Development -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="service-title">Web Development</h3>
                    <p class="service-description">
                        Custom websites built with modern technologies. Responsive, fast, and optimized for search engines.
                    </p>
                </div>

                <!-- App Development -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="service-title">App Development</h3>
                    <p class="service-description">
                        Native and cross-platform mobile applications that deliver exceptional user experiences.
                    </p>
                </div>

                <!-- Web Hosting -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                        </svg>
                    </div>
                    <h3 class="service-title">Web Hosting</h3>
                    <p class="service-description">
                        Reliable, secure hosting solutions with 99.9% uptime guarantee and 24/7 support.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Why Wesponsive</span>
                <h2 class="section-title">Why Choose Us</h2>
                <p class="section-description">
                    We're committed to delivering excellence in every project we undertake.
                </p>
            </div>

            <div class="why-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4 class="feature-title">Fast Delivery</h4>
                        <p class="feature-description">We deliver projects on time without compromising on quality. Our agile process ensures efficient development.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4 class="feature-title">Secure & Reliable</h4>
                        <p class="feature-description">Security is our priority. All our solutions follow industry best practices and security standards.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4 class="feature-title">24/7 Support</h4>
                        <p class="feature-description">Our dedicated support team is always available to help you with any issues or questions.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h4 class="feature-title">Affordable Pricing</h4>
                        <p class="feature-description">Quality doesn't have to be expensive. We offer competitive pricing for all our services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Projects Delivered</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">99.9%</span>
                    <span class="stat-label">Uptime Guarantee</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">5+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-cta">
        <div class="container">
            <h2>Ready to Start Your Project?</h2>
            <p>Let's discuss how we can help you achieve your digital goals. Get in touch with us today.</p>
            <div class="cta-buttons">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-white btn-lg">Contact Us</a>
                <a href="tel:4168288060" class="btn btn-outline btn-lg" style="border-color: white; color: white;">Call Now</a>
            </div>
        </div>
    </section>

<?php
get_footer();
?>
