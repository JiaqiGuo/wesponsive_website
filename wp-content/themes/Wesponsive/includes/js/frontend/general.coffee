# ===========================================
# WESPONSIVE - GENERAL JAVASCRIPT
# ===========================================

$ ->
  # Fade out preloader
  $('.se-pre-con').fadeOut 'slow'

  # Initialize image liquid fill
  $('.img-fill').imgLiquid()

  # ===========================================
  # Header Scroll Effect
  # ===========================================
  $header = $('header')
  scrollThreshold = 50

  handleScroll = ->
    if $(window).scrollTop() > scrollThreshold
      $header.addClass 'scrolled'
    else
      $header.removeClass 'scrolled'

  $(window).on 'scroll', handleScroll
  handleScroll() # Check on load

  # ===========================================
  # Smooth Scroll for Anchor Links
  # ===========================================
  $('a[href^="#"]').on 'click', (e) ->
    target = $(this).attr('href')
    return if target == '#'

    $target = $(target)
    return unless $target.length

    e.preventDefault()
    headerHeight = $header.outerHeight()

    $('html, body').animate
      scrollTop: $target.offset().top - headerHeight - 20
    , 600

  # ===========================================
  # Mobile Navigation Toggle
  # ===========================================
  $mobileToggle = $('.mobile-menu-toggle')
  $mobileNav = $('.mobile-nav')
  $mobileOverlay = $('.mobile-nav-overlay')
  $mobileClose = $('.mobile-nav-close')
  $body = $('body')

  openMobileNav = ->
    $mobileNav.addClass 'active'
    $mobileOverlay.addClass 'active'
    $mobileToggle.addClass 'active'
    $body.addClass 'mobile-nav-open'
    $mobileToggle.attr 'aria-expanded', 'true'

  closeMobileNav = ->
    $mobileNav.removeClass 'active'
    $mobileOverlay.removeClass 'active'
    $mobileToggle.removeClass 'active'
    $body.removeClass 'mobile-nav-open'
    $mobileToggle.attr 'aria-expanded', 'false'

  # Toggle on hamburger click
  $mobileToggle.on 'click', ->
    if $mobileNav.hasClass 'active'
      closeMobileNav()
    else
      openMobileNav()

  # Close on close button click
  $mobileClose.on 'click', ->
    closeMobileNav()

  # Close on overlay click
  $mobileOverlay.on 'click', ->
    closeMobileNav()

  # Close mobile nav when clicking a link
  $mobileNav.find('a').on 'click', ->
    closeMobileNav()

  # Close mobile nav on window resize (if desktop)
  $(window).on 'resize', ->
    if $(window).width() > 768
      closeMobileNav()

  # Close on escape key
  $(document).on 'keydown', (e) ->
    if e.key == 'Escape' and $mobileNav.hasClass 'active'
      closeMobileNav()

  # ===========================================
  # Animate Elements on Scroll
  # ===========================================
  $animateElements = $('[data-animate]')

  if $animateElements.length
    observerOptions =
      root: null
      rootMargin: '0px 0px -50px 0px'
      threshold: 0.1

    observer = new IntersectionObserver ((entries) ->
      entries.forEach (entry) ->
        if entry.isIntersecting
          $(entry.target).addClass 'animated'
          observer.unobserve entry.target
    ), observerOptions

    $animateElements.each ->
      observer.observe this

  # ===========================================
  # FAQ Accordion (for contact page)
  # ===========================================
  $('.faq-question').on 'click', ->
    $this = $(this)
    $answer = $this.next('.faq-answer')
    $item = $this.closest('.faq-item')

    # Toggle current
    isExpanded = $this.attr('aria-expanded') == 'true'
    $this.attr 'aria-expanded', !isExpanded
    $answer.toggleClass 'active'

  # ===========================================
  # Form Validation Feedback
  # ===========================================
  $contactForm = $('.contact-form form')

  if $contactForm.length
    $contactForm.on 'submit', (e) ->
      $submitBtn = $(this).find('.btn-primary')
      originalText = $submitBtn.text()

      # Show loading state
      $submitBtn.prop('disabled', true).text 'Sending...'

      # Note: Actual form submission handled by WordPress/backend
      # This just adds visual feedback
