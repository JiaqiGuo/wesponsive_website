<?php
/**
 * Template Name: Contact Page
 * The template for displaying the Contact Us page
 *
 * @package Wesponsive
 */

get_header();
?>

    <!-- Contact Hero -->
    <section class="contact-hero">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Contact Us</span>
                <h1 class="section-title">Let's Start a Conversation</h1>
                <p class="section-description">
                    Have a project in mind? We'd love to hear about it. Get in touch and let's create something amazing together.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-info-centered">
                <h3>Get In Touch</h3>
                <p>
                    We're here to help and answer any questions you might have. We look forward to hearing from you.
                </p>

                <div class="contact-details">
                    <div class="contact-detail-item">
                        <div class="detail-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Phone</span>
                            <span class="detail-value"><a href="tel:4168288060">(416) 828-8060</a></span>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="detail-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Email</span>
                            <span class="detail-value"><a href="mailto:info@wesponsive.com">info@wesponsive.com</a></span>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="detail-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Location</span>
                            <span class="detail-value">Toronto, ON, Canada</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
get_footer();
?>
