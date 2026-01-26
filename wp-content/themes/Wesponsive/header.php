<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Wesponsive
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-170077596-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-170077596-1');
    </script>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
    <!-- Start of Async Drift Code -->
    <script>
        "use strict";

        !function() {
            var t = window.driftt = window.drift = window.driftt || [];
            if (!t.init) {
                if (t.invoked) return void (window.console && console.error && console.error("Drift snippet included twice."));
                t.invoked = !0, t.methods = [ "identify", "config", "track", "reset", "debug", "show", "ping", "page", "hide", "off", "on" ],
                    t.factory = function(e) {
                        return function() {
                            var n = Array.prototype.slice.call(arguments);
                            return n.unshift(e), t.push(n), t;
                        };
                    }, t.methods.forEach(function(e) {
                    t[e] = t.factory(e);
                }), t.load = function(t) {
                    var e = 3e5, n = Math.ceil(new Date() / e) * e, o = document.createElement("script");
                    o.type = "text/javascript", o.async = !0, o.crossorigin = "anonymous", o.src = "https://js.driftt.com/include/" + n + "/" + t + ".js";
                    var i = document.getElementsByTagName("script")[0];
                    i.parentNode.insertBefore(o, i);
                };
            }
        }();
        drift.SNIPPET_VERSION = '0.3.1';
        drift.load('rigmt3vivpbg');
    </script>
    <!-- End of Async Drift Code -->

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'wesponsive'); ?></a>

<header id="masthead" class="site-header">
    <div class="header-wrapper">
        <!-- Logo -->
        <div class="site-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/wesponsive-logo.png" alt="<?php bloginfo('name'); ?>">
            </a>
        </div>

        <!-- Main Navigation -->
        <nav id="site-navigation" class="main-nav" aria-label="Primary Navigation">
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>" <?php if(is_front_page()) echo 'class="active"'; ?>>Home</a></li>
                <li><a href="<?php echo esc_url(home_url('/about')); ?>" <?php if(is_page('about')) echo 'class="active"'; ?>>About</a></li>
                <li><a href="<?php echo esc_url(home_url('/#services')); ?>">Services</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact')); ?>" <?php if(is_page('contact')) echo 'class="active"'; ?>>Contact</a></li>
            </ul>
        </nav>

        <!-- Header CTA -->
        <div class="header-cta">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary">Get Started</a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">
            <span class="hamburger">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </span>
        </button>
    </div>
</header>

<!-- Mobile Navigation Overlay -->
<div class="mobile-nav-overlay"></div>

<!-- Mobile Navigation -->
<nav id="mobile-nav" class="mobile-nav" aria-label="Mobile Navigation">
    <div class="mobile-nav-header">
        <span class="mobile-nav-title">Menu</span>
        <button class="mobile-nav-close" aria-label="Close menu">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <ul>
        <li><a href="<?php echo esc_url(home_url('/')); ?>" <?php if(is_front_page()) echo 'class="active"'; ?>>Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/about')); ?>" <?php if(is_page('about')) echo 'class="active"'; ?>>About</a></li>
        <li><a href="<?php echo esc_url(home_url('/#services')); ?>">Services</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact')); ?>" <?php if(is_page('contact')) echo 'class="active"'; ?>>Contact</a></li>
    </ul>
    <div class="mobile-nav-cta">
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary btn-lg">Get Started</a>
    </div>
    <div class="mobile-nav-contact">
        <a href="tel:4168288060" class="mobile-nav-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <span>(416) 828-8060</span>
        </a>
        <a href="mailto:info@wesponsive.com" class="mobile-nav-contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span>info@wesponsive.com</span>
        </a>
    </div>
</nav>

<main id="primary" class="site-main">
