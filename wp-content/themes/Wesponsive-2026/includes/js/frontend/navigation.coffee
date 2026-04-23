# ===========================================
# WESPONSIVE - NAVIGATION HELPERS
# ===========================================

$ ->
  # ===========================================
  # Active Navigation State
  # ===========================================
  currentPath = window.location.pathname

  # Set active class on current page link
  $('nav a, .main-nav a').each ->
    linkPath = $(this).attr('href')

    # Handle relative and absolute URLs
    if linkPath
      # Normalize paths
      linkPath = linkPath.replace(/\/$/, '') # Remove trailing slash
      normalizedCurrent = currentPath.replace(/\/$/, '')

      if linkPath == normalizedCurrent or linkPath == window.location.href
        $(this).addClass 'active'

  # ===========================================
  # Keyboard Navigation Support
  # ===========================================
  # Escape key closes mobile nav
  $(document).on 'keydown', (e) ->
    if e.key == 'Escape'
      $mobileNav = $('.mobile-nav')
      if $mobileNav.hasClass 'active'
        $mobileNav.removeClass 'active'
        $('body').removeClass 'mobile-nav-open'
        $('.mobile-menu-toggle').attr('aria-expanded', 'false').focus()

  # ===========================================
  # Skip to Main Content Link
  # ===========================================
  # Add focus styles when skip link is used
  $skipLink = $('.skip-link')
  if $skipLink.length
    $skipLink.on 'click', (e) ->
      e.preventDefault()
      $main = $('main')
      $main.attr 'tabindex', '-1'
      $main.focus()

  # ===========================================
  # Dropdown Menu (if needed in future)
  # ===========================================
  $dropdowns = $('.has-dropdown')

  $dropdowns.each ->
    $item = $(this)
    $toggle = $item.find('.dropdown-toggle')
    $menu = $item.find('.dropdown-menu')

    $toggle.on 'click', (e) ->
      e.preventDefault()
      $item.toggleClass 'open'
      isOpen = $item.hasClass 'open'
      $toggle.attr 'aria-expanded', isOpen

    # Close when clicking outside
    $(document).on 'click', (e) ->
      if !$(e.target).closest('.has-dropdown').length
        $dropdowns.removeClass 'open'
        $dropdowns.find('.dropdown-toggle').attr 'aria-expanded', 'false'
