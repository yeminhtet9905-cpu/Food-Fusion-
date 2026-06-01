document.addEventListener('DOMContentLoaded', function () {
  const banner = document.querySelector('.CookieBanner');
  if (!banner) return;

  // Utility to set client cookie and remove banner from DOM with animation
  function acceptAndHideBanner() {
    const days = 365; // 1 year
    const d = new Date();
    d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
    document.cookie = 'cookie_accepted=consent_given; expires=' + d.toUTCString() + '; path=/';

    banner.style.transition = 'opacity .25s ease, transform .25s ease';
    banner.style.opacity = '0';
    banner.style.transform = 'translateY(8px)';
    setTimeout(() => {
      if (banner.parentNode) banner.parentNode.removeChild(banner);
    }, 300);
  }

  // Handle click on the Accept button (delegated in case markup changes)
  document.addEventListener('click', function (e) {
    const target = e.target;
    if (!target) return;
    if (target.matches('.btnAcceptCookies')) {
      e.preventDefault();
      acceptAndHideBanner();

      // POST to server to keep server-side state in sync; include credentials
      try {
        fetch(window.location.href, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'btnAcceptCookies=1'
        }).catch(() => { /* ignore errors */ });
      } catch (err) {
        // ignore
      }
    }
  });

  // Also handle the form submit (in case user presses Enter)
  const form = banner.querySelector('form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      acceptAndHideBanner();
      try {
        fetch(window.location.href, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'btnAcceptCookies=1'
        }).catch(() => { /* ignore errors */ });
      } catch (err) {
        // ignore
      }
    });
  }
});
