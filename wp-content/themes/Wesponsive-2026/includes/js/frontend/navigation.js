// ===========================================
// WESPONSIVE - NAVIGATION HELPERS
// ===========================================
$(function() {
  var $dropdowns, $skipLink, currentPath;
  // ===========================================
  // Active Navigation State
  // ===========================================
  currentPath = window.location.pathname;
  // Set active class on current page link
  $('nav a, .main-nav a').each(function() {
    var linkPath, normalizedCurrent;
    linkPath = $(this).attr('href');
    // Handle relative and absolute URLs
    if (linkPath) {
      // Normalize paths
      linkPath = linkPath.replace(/\/$/, ''); // Remove trailing slash
      normalizedCurrent = currentPath.replace(/\/$/, '');
      if (linkPath === normalizedCurrent || linkPath === window.location.href) {
        return $(this).addClass('active');
      }
    }
  });
  // ===========================================
  // Keyboard Navigation Support
  // ===========================================
  // Escape key closes mobile nav
  $(document).on('keydown', function(e) {
    var $mobileNav;
    if (e.key === 'Escape') {
      $mobileNav = $('.mobile-nav');
      if ($mobileNav.hasClass('active')) {
        $mobileNav.removeClass('active');
        $('body').removeClass('mobile-nav-open');
        return $('.mobile-menu-toggle').attr('aria-expanded', 'false').focus();
      }
    }
  });
  // ===========================================
  // Skip to Main Content Link
  // ===========================================
  // Add focus styles when skip link is used
  $skipLink = $('.skip-link');
  if ($skipLink.length) {
    $skipLink.on('click', function(e) {
      var $main;
      e.preventDefault();
      $main = $('main');
      $main.attr('tabindex', '-1');
      return $main.focus();
    });
  }
  // ===========================================
  // Dropdown Menu (if needed in future)
  // ===========================================
  $dropdowns = $('.has-dropdown');
  return $dropdowns.each(function() {
    var $item, $menu, $toggle;
    $item = $(this);
    $toggle = $item.find('.dropdown-toggle');
    $menu = $item.find('.dropdown-menu');
    $toggle.on('click', function(e) {
      var isOpen;
      e.preventDefault();
      $item.toggleClass('open');
      isOpen = $item.hasClass('open');
      return $toggle.attr('aria-expanded', isOpen);
    });
    // Close when clicking outside
    return $(document).on('click', function(e) {
      if (!$(e.target).closest('.has-dropdown').length) {
        $dropdowns.removeClass('open');
        return $dropdowns.find('.dropdown-toggle').attr('aria-expanded', 'false');
      }
    });
  });
});
