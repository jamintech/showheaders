<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="ShowHeaders - Instantly see exactly which HTTP headers your browser sends. Free, real-time header inspection tool with comprehensive documentation and privacy protection.">
  <title>ShowHeaders – See What Your Browser Sends</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23005bea'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='45' fill='white' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="footer-styles.css">
  <style>
    /* Base */
    body { background-color: #f4f6f8; color: #333; }
    pre code { font-size: 0.9rem; }
    .mono { font-family: "Courier New", Courier, monospace; }

    /* Hero */
    .hero {
      background: linear-gradient(135deg, #005bea 0%, #00c6fb 100%);
      color: #fff; 
      /* halved padding */
      padding: 2.5rem 0;
    }
    .hero h1 { font-size: 3rem; }
    .hero p { font-size: 1.25rem; }

    /* Section titles */
    .section-title {
      border-bottom: 2px solid #dee2e6; 
      padding-bottom: .5rem; 
      margin-bottom: 2rem;
    }

    /* Example boxes */
    .example {
      background: #fff;
      border: 1px solid #e1e4e8;
      border-radius: .5rem;
      padding: 1.5rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
      height: 100%;
    }
    .example h6 { margin-bottom: .75rem; }

    /* Privacy */
    .privacy {
      background: #fff;
      border-radius: .5rem;
      padding: 2rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Cookie disclaimer */
    .cookie-box {
      position: fixed; 
      bottom: 20px; 
      left: 20px;
      background-color: #212529; 
      color: #f8f9fa;
      padding: 1rem; 
      border-radius: .5rem;
      font-family: "Courier New", Courier, monospace; 
      font-size: .85rem;
      max-width: 320px; 
      z-index: 9999;
    }


    
    /* Support section styling */
    .support-badge {
      background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
      color: white;
      border: none;
      transition: transform 0.2s ease;
    }
    .support-badge:hover {
      transform: translateY(-2px);
      color: white;
    }
    
    /* Affiliate links styling */
    .recommended-tools a {
      color: #007bff;
      text-decoration: none;
    }
    .recommended-tools a:hover {
      color: #0056b3;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- HERO -->
  <section class="hero text-center">
    <div class="container">
      <h1 class="fw-bold">ShowHeaders</h1>
      <p class="lead mb-4">Instantly see exactly which HTTP headers your browser sends—completely free, real-time, no storage.</p>
      <a href="https://showheaders.com/headers.php" class="btn btn-lg btn-light me-2">Try It Now</a>
      <a href="#examples" class="btn btn-outline-light btn-lg">View Examples</a>
    </div>
  </section>

  <div class="container my-5">

    <!-- UNDER THE HOOD -->
    <section class="mb-5">
      <h2 class="section-title">What’s Happening Under the Hood?</h2>
      <p>Every time you click a link in your browser—whether you’re opening an article, streaming a video, or logging into your bank—your browser sends an HTTP request to the server hosting that link. But it’s more than just the address: along with the URL, your browser includes a set of HTTP headers that give servers important context.</p>
      <p>Headers are key/value pairs like <code class="mono">Referer</code> (which page you came from), <code class="mono">User-Agent</code> (your browser and device), <code class="mono">Accept-Language</code> (your preferred language), and <code class="mono">Cookie</code> (session data). ShowHeaders exists to demystify that process by displaying exactly which headers your browser sends when making a request.</p>
    </section>

    <!-- HOW IT WORKS -->
    <section class="mb-5">
      <h2 class="section-title">How It Works</h2>
      <div class="row gy-4">
        <div class="col-md-4 text-center">
          <i class="fas fa-link fa-2x mb-3 text-primary"></i>
          <h5>1. Link to Our Script</h5>
          <p>Create a link or button pointing to <code class="mono">headers.php</code>.</p>
        </div>
        <div class="col-md-4 text-center">
          <i class="fas fa-network-wired fa-2x mb-3 text-primary"></i>
          <h5>2. Browser Sends Headers</h5>
          <p>When clicked, your browser will transmit all HTTP headers in the request.</p>
        </div>
        <div class="col-md-4 text-center">
          <i class="fas fa-eye fa-2x mb-3 text-primary"></i>
          <h5>3. See Them Displayed</h5>
          <p>Our script renders the headers in a neat table—no data is stored.</p>
        </div>
      </div>
    </section>

    <!-- EXAMPLES -->
    <section id="examples" class="mb-5">
      <h2 class="section-title">Examples</h2>
      <div class="row row-cols-1 row-cols-md-2 g-4">

        <!-- Button Link -->
        <div class="col">
          <div class="example">
            <h6>🔘 Button Link</h6>
            <a href="https://showheaders.com/headers.php" class="btn btn-primary mb-3">Test Headers</a>
            <pre><code class="mono">&lt;a href="https://showheaders.com/headers.php" class="btn btn-primary"&gt;Test Headers&lt;/a&gt;</code></pre>
          </div>
        </div>

        <!-- Simple Link -->
        <div class="col">
          <div class="example">
            <h6>🔗 Simple Hyperlink</h6>
            <a href="https://showheaders.com/headers.php" target="_blank">Click Here to View Headers</a>
            <pre><code class="mono">&lt;a href="https://showheaders.com/headers.php" target="_blank"&gt;Click Here to View Headers&lt;/a&gt;</code></pre>
          </div>
        </div>

        <!-- JavaScript Redirect -->
        <div class="col">
          <div class="example">
            <h6>📜 JavaScript Redirect</h6>
            <button class="btn btn-secondary mb-3" onclick="window.location.href='https://showheaders.com/headers.php'">Redirect Now</button>
            <pre><code class="mono">&lt;script&gt;
window.location.href = "https://showheaders.com/headers.php";
&lt;/script&gt;</code></pre>
          </div>
        </div>

        <!-- Form Submission -->
        <div class="col">
          <div class="example">
            <h6>📩 Form Submission</h6>
            <form action="https://showheaders.com/headers.php" method="get">
              <button type="submit" class="btn btn-outline-dark mb-3">Submit Form</button>
            </form>
            <pre><code class="mono">&lt;form action="https://showheaders.com/headers.php" method="get"&gt;
  &lt;button type="submit"&gt;Submit Form&lt;/button&gt;
&lt;/form&gt;</code></pre>
          </div>
        </div>

      </div>
    </section>

    <!-- PRIVACY -->
    <section class="privacy mb-5">
      <h2 class="section-title">Privacy &amp; Data Use</h2>
      <p>ShowHeaders is a <strong>fully free</strong> service. We display your HTTP headers in real time and do <strong>not store</strong> any personal or request-level data.</p>
      <p>We employ cookies <em>only</em> for session management, and use Apache logs to collect <em>aggregate usage statistics</em> (no identifying details). Your privacy is our top priority.</p>
    </section>

    <!-- Additional Resources -->
    <section class="mb-5">
      <h2 class="section-title">Learn More</h2>
      <div class="row">
        <div class="col-md-4">
          <div class="example">
            <h6>📘 Documentation</h6>
            <p>Comprehensive guide to understanding HTTP headers with examples and technical details.</p>
            <a href="headers-doc.php" class="btn btn-primary">Read Documentation</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="example">
            <h6>🔗 Integration Examples</h6>
            <p>Code samples and practical examples for developers integrating ShowHeaders.</p>
            <a href="integration-examples.php" class="btn btn-info">View Examples</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="example">
            <h6>🕰️ Headers Through Time</h6>
            <p>Explore the fascinating evolution of HTTP headers from the early web to today.</p>
            <a href="history.php" class="btn btn-secondary">Read History</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Support Section -->
    <section class="mb-5">
      <div class="privacy">
        <h2 class="section-title">💖 Support This Project</h2>
        <div class="row align-items-center">
          <div class="col-md-8">
            <p>ShowHeaders is completely free and will always remain so. If you find this tool useful for your development work, debugging, or learning, consider supporting its continued development and hosting.</p>
            <p class="mb-0"><small class="text-muted">Your support helps keep the servers running and enables us to add new features and maintain comprehensive documentation.</small></p>
          </div>
          <div class="col-md-4 text-center">
            <a href="https://ko-fi.com/showheaders" target="_blank" class="btn btn-outline-primary me-2" rel="noopener">
              <i class="fas fa-coffee"></i> Buy me a coffee
            </a>
            <br><br>
            <a href="https://github.com/sponsors/showheaders" target="_blank" class="btn btn-outline-secondary" rel="noopener">
              <i class="fab fa-github"></i> GitHub Sponsor
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Recommended Tools -->
    <section class="mb-5 recommended-tools">
      <h2 class="section-title">🛠️ Recommended Developer Tools</h2>
      <p class="text-muted mb-4">Tools we use and recommend for web development and header analysis. <small>(Some links are affiliate links that help support this project)</small></p>
      
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
          <div class="example h-100">
            <h6><i class="fas fa-server text-primary"></i> Hosting & Infrastructure</h6>
            <ul class="list-unstyled">
              <li><a href="https://m.do.co/c/d9d1369878fc" target="_blank" rel="noopener">DigitalOcean</a> - Reliable cloud hosting</li>
              <li><a href="https://www.vultr.com/?ref=9779068" target="_blank" rel="noopener">Vultr</a> - High-performance cloud hosting</li>
              <li><a href="https://www.linode.com/lp/refer/?r=showheaders" target="_blank" rel="noopener">Linode</a> - Developer-friendly cloud platform</li>
            </ul>
          </div>
        </div>
        
        <div class="col">
          <div class="example h-100">
            <h6><i class="fas fa-code text-success"></i> Development Tools</h6>
            <ul class="list-unstyled">
              <li><a href="https://poc.bash.cards" target="_blank" rel="noopener">Bash Cards</a> - Interactive bash reference</li>
              <li><a href="https://www.jetbrains.com/?from=showheaders" target="_blank" rel="noopener">JetBrains IDEs</a> - Professional development tools</li>
              <li><a href="https://code.visualstudio.com/" target="_blank" rel="noopener">VS Code</a> - Code editor</li>
            </ul>
          </div>
        </div>
        
        <div class="col">
          <div class="example h-100">
            <h6><i class="fas fa-graduation-cap text-info"></i> Learning & Tools</h6>
            <ul class="list-unstyled">
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers" target="_blank" rel="noopener">MDN Web Docs</a> - HTTP reference</li>
              <li><a href="https://nordvpn.com/showheaders" target="_blank" rel="noopener">NordVPN</a> - Secure development environment</li>
              <li><a href="https://1password.com/sign-up/?c=showheaders" target="_blank" rel="noopener">1Password</a> - Developer credential management</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

  </div>


<?php
$showCookieDisclaimer = true;
$currentPage = 'index';
include 'footer.php';
?>
</body>
</html>