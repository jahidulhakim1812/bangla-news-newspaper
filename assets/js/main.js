document.addEventListener('DOMContentLoaded', function () {
  // Mobile nav toggle
  var toggle = document.querySelector('.mobile-toggle');
  var navList = document.querySelector('.nav-list');
  if (toggle && navList) {
    toggle.addEventListener('click', function () {
      navList.classList.toggle('mobile-open');
    });
  }

  // Search overlay
  var searchToggle = document.querySelector('.search-toggle');
  var searchOverlay = document.querySelector('.search-overlay');
  var searchClose = document.querySelector('.search-close');
  var searchInput = document.querySelector('.search-box input');
  if (searchToggle && searchOverlay) {
    searchToggle.addEventListener('click', function () {
      searchOverlay.classList.add('active');
      setTimeout(function () { searchInput && searchInput.focus(); }, 100);
    });
  }
  if (searchClose) {
    searchClose.addEventListener('click', function () {
      searchOverlay.classList.remove('active');
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && searchOverlay) searchOverlay.classList.remove('active');
  });

  // Ticker: duplicate content for seamless loop
  var track = document.querySelector('.ticker-track');
  if (track && track.children.length > 0) {
    track.innerHTML += track.innerHTML;
  }

  // Comment form simple client-side validation feedback handled by server; nothing extra needed here.
});
