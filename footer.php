<?php
/**
 * ShowHeaders.com - Reusable Footer Component
 * Usage: include 'footer.php';
 */

// Default values
$showCookieDisclaimer = $showCookieDisclaimer ?? false;
$currentPage = $currentPage ?? 'unknown';
?>

<!-- Cookie Disclaimer -->
<?php if ($showCookieDisclaimer): ?>
<div class="cookie-box" id="cookieBox" style="display: none;">
  🍪 We use cookies for session handling &amp; aggregate stats. No personal data is stored.
  <button class="btn btn-sm btn-light mt-2" onclick="acceptCookies()">Understood</button>
</div>
<?php endif; ?>

<!-- FOOTER -->
<footer class="mt-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-3">
        <div class="footer-logo">ShowHeaders</div>
        <small style="color: #ced4da;">Free HTTP header inspection</small>
      </div>
      <div class="col-md-6 text-center">
        <div class="small">&copy; <?php echo date("Y"); ?> Jamin Dynamics, LLC. All rights reserved.</div>
        <div class="mt-1">
          <a href="https://ko-fi.com/showheaders" target="_blank" class="text-muted small me-3" rel="noopener">☕ Support</a>
          <a href="mailto:support@showheaders.com" class="text-muted small me-3">✉️ Contact</a>
          <a href="#" class="text-muted small">📋 Privacy</a>
        </div>
      </div>
      <div class="col-md-3 text-end">
        <div class="social-icons">
          <a href="#"><i class="fab fa-x-twitter"></i></a>
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-tiktok"></i></a>
          <a href="#"><i class="fab fa-github"></i></a>
          <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Common Footer Scripts -->
<script>
<?php if ($showCookieDisclaimer): ?>
  // GDPR Compliant Cookie Management
  function acceptCookies() {
    // Set cookie with 1 year expiration
    const expires = new Date();
    expires.setFullYear(expires.getFullYear() + 1);
    document.cookie = `cookiesAccepted=true; path=/; expires=${expires.toUTCString()}; SameSite=Lax`;
    document.getElementById('cookieBox').style.display = 'none';
  }

  // Check if cookies were already accepted
  function checkCookieConsent() {
    const cookies = document.cookie.split(';');
    for (let cookie of cookies) {
      const [name, value] = cookie.trim().split('=');
      if (name === 'cookiesAccepted' && value === 'true') {
        return true;
      }
    }
    return false;
  }

  // Show cookie banner if not accepted
  window.addEventListener('load', () => {
    if (!checkCookieConsent()) {
      const cookieBox = document.getElementById('cookieBox');
      if (cookieBox) {
        cookieBox.style.display = 'block';
      }
    }
  });
<?php endif; ?>

  // Privacy-respecting analytics (no cookies, no personal data)
  if (navigator.sendBeacon && !navigator.doNotTrack) {
    const analyticsData = {
      page: '<?php echo $currentPage; ?>',
      timestamp: Date.now(),
      referrer: document.referrer ? 'present' : 'none',
      userAgent: navigator.userAgent ? 'present' : 'none'
    };
    
    navigator.sendBeacon('/analytics.php', JSON.stringify(analyticsData));
  }

<?php if ($currentPage === 'index'): ?>
  // Track support and affiliate link clicks (privacy-respecting) - only on index page
  document.addEventListener('click', function(e) {
    if (!navigator.sendBeacon || navigator.doNotTrack) return;
    
    const link = e.target.closest('a');
    if (!link) return;
    
    const href = link.getAttribute('href');
    let eventType = null;
    
    // Track support links
    if (href && (href.includes('ko-fi.com') || href.includes('github.com/sponsors'))) {
      eventType = 'support_click';
    }
    // Track affiliate links
    else if (href && (href.includes('m.do.co') || href.includes('vultr.com/?ref') || 
                     href.includes('linode.com/lp/refer') || href.includes('jetbrains.com/?from') ||
                     href.includes('nordvpn.com/showheaders') || href.includes('1password.com/sign-up/?c'))) {
      eventType = 'affiliate_click';
    }
    
    if (eventType) {
      const eventData = {
        page: 'index',
        event: eventType,
        timestamp: Date.now()
      };
      navigator.sendBeacon('/analytics.php', JSON.stringify(eventData));
    }
  });
<?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
