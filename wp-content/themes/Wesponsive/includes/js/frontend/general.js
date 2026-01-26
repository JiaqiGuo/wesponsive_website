// ===========================================
// WESPONSIVE - GENERAL JAVASCRIPT
// ===========================================
$(function() {
  var $animateElements, $body, $contactForm, $header, $mobileNav, $mobileToggle, handleScroll, observer, observerOptions, scrollThreshold;
  // Fade out preloader
  $('.se-pre-con').fadeOut('slow');
  // Initialize image liquid fill
  $('.img-fill').imgLiquid();
  // ===========================================
  // Header Scroll Effect
  // ===========================================
  $header = $('header');
  scrollThreshold = 50;
  handleScroll = function() {
    if ($(window).scrollTop() > scrollThreshold) {
      return $header.addClass('scrolled');
    } else {
      return $header.removeClass('scrolled');
    }
  };
  $(window).on('scroll', handleScroll);
  handleScroll(); // Check on load
  
  // ===========================================
  // Smooth Scroll for Anchor Links
  // ===========================================
  $('a[href^="#"]').on('click', function(e) {
    var $target, headerHeight, target;
    target = $(this).attr('href');
    if (target === '#') {
      return;
    }
    $target = $(target);
    if (!$target.length) {
      return;
    }
    e.preventDefault();
    headerHeight = $header.outerHeight();
    return $('html, body').animate({
      scrollTop: $target.offset().top - headerHeight - 20
    }, 600);
  });
  // ===========================================
  // Mobile Navigation Toggle
  // ===========================================
  $mobileToggle = $('.mobile-menu-toggle');
  $mobileNav = $('.mobile-nav');
  $body = $('body');
  $mobileToggle.on('click', function() {
    var isExpanded;
    $mobileNav.toggleClass('active');
    $body.toggleClass('mobile-nav-open');
    // Update aria-expanded
    isExpanded = $mobileNav.hasClass('active');
    return $(this).attr('aria-expanded', isExpanded);
  });
  // Close mobile nav when clicking a link
  $mobileNav.find('a').on('click', function() {
    $mobileNav.removeClass('active');
    $body.removeClass('mobile-nav-open');
    return $mobileToggle.attr('aria-expanded', 'false');
  });
  // Close mobile nav on window resize (if desktop)
  $(window).on('resize', function() {
    if ($(window).width() > 768) {
      $mobileNav.removeClass('active');
      $body.removeClass('mobile-nav-open');
      return $mobileToggle.attr('aria-expanded', 'false');
    }
  });
  // ===========================================
  // Animate Elements on Scroll
  // ===========================================
  $animateElements = $('[data-animate]');
  if ($animateElements.length) {
    observerOptions = {
      root: null,
      rootMargin: '0px 0px -50px 0px',
      threshold: 0.1
    };
    observer = new IntersectionObserver((function(entries) {
      return entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          $(entry.target).addClass('animated');
          return observer.unobserve(entry.target);
        }
      });
    }), observerOptions);
    $animateElements.each(function() {
      return observer.observe(this);
    });
  }
  // ===========================================
  // FAQ Accordion (for contact page)
  // ===========================================
  $('.faq-question').on('click', function() {
    var $answer, $item, $this, isExpanded;
    $this = $(this);
    $answer = $this.next('.faq-answer');
    $item = $this.closest('.faq-item');
    // Toggle current
    isExpanded = $this.attr('aria-expanded') === 'true';
    $this.attr('aria-expanded', !isExpanded);
    return $answer.toggleClass('active');
  });
  // ===========================================
  // Form Validation Feedback
  // ===========================================
  $contactForm = $('.contact-form form');
  if ($contactForm.length) {
    return $contactForm.on('submit', function(e) {
      var $submitBtn, originalText;
      $submitBtn = $(this).find('.btn-primary');
      originalText = $submitBtn.text();
      // Show loading state
      return $submitBtn.prop('disabled', true).text('Sending...');
    });
  }
});

// Note: Actual form submission handled by WordPress/backend
// This just adds visual feedback
