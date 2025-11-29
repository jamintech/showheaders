<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Comprehensive HTTP headers documentation with human-friendly explanations, technical details, and real-world examples. Perfect for both beginners and developers.">
  <title>HTTP Headers Documentation – ShowHeaders</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23005bea'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='45' fill='white' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="footer-styles.css">
  <style>
    body { background-color: #f8f9fa; }
    .header-anchor { scroll-margin-top: 80px; }
    .search-box {
      max-width: 400px;
      margin-bottom: 2rem;
    }
    .header-entry {
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: .5rem;
      padding: 1.25rem;
      margin-bottom: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .header-entry h5 {
      margin-bottom: .5rem;
    }
    .search-highlight {
      background-color: #fff3cd;
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="mb-1">
      <a href="index.php" class="btn btn-outline-primary">&larr; Back to Home</a>
    </div>

    <h1 class="mb-3">📘 HTTP Headers Documentation</h1>
    <p class="lead">A human-friendly guide to understanding the headers your browser sends when making a request.</p>

    <hr class="my-4">

    <section class="mb-5">
      <h2>What Are HTTP Headers?</h2>
      <p>HTTP headers are small pieces of information sent between your browser and a web server every time you visit a website, click a link, or submit a form. They help describe the request or response—like what kind of browser you're using, where you came from, or what language you prefer.</p>
      <p>Headers have been part of the web since the early days of HTTP in the 1990s. While most users never see them, they play a crucial role in how websites function, personalize content, and maintain security.</p>
    </section>

    <section class="mb-5">
      <h2>Search Headers</h2>
      <input type="text" id="searchInput" class="form-control search-box" placeholder="Search for a header...">
    </section>

    <section id="headersList">
      <?php
      $headers = [
        // Request Headers - Core
        "Accept" => [
          "desc" => "Tells the server what kind of content your browser is willing to receive (like HTML, images, or JSON).",
          "technical" => "MIME type negotiation header defined in RFC 7231. Uses quality values (q-values) to indicate preference order.",
          "example" => "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
        ],
        "Accept-Encoding" => [
          "desc" => "Indicates what compression formats your browser supports (like gzip or br).",
          "technical" => "Content-Encoding negotiation header. Modern browsers support gzip, deflate, and Brotli (br) compression.",
          "example" => "gzip, deflate, br"
        ],
        "Accept-Language" => [
          "desc" => "Specifies your preferred language(s) for content (e.g., en-US, fr).",
          "technical" => "Language negotiation header using RFC 3066 language tags with optional quality values.",
          "example" => "en-US,en;q=0.9,es;q=0.8"
        ],
        "Authorization" => [
          "desc" => "Used to send credentials (like tokens or passwords) to access protected resources.",
          "technical" => "Authentication header supporting Basic, Bearer, Digest, and custom schemes as defined in RFC 7235.",
          "example" => "Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
        ],
        "Cache-Control" => [
          "desc" => "Controls how and when content is cached by the browser or intermediary servers.",
          "technical" => "HTTP/1.1 caching directive header. Supersedes Pragma and Expires headers with more granular control.",
          "example" => "no-cache, no-store, must-revalidate"
        ],
        "Connection" => [
          "desc" => "Manages whether the connection stays open after the request (e.g., keep-alive).",
          "technical" => "Connection management header. 'keep-alive' enables persistent connections, reducing latency.",
          "example" => "keep-alive"
        ],
        "Content-Length" => [
          "desc" => "Indicates the size of the request or response body in bytes.",
          "technical" => "Entity header specifying the decimal number of octets in the message body.",
          "example" => "348"
        ],
        "Content-Type" => [
          "desc" => "Describes the format of the data being sent (e.g., text/html, application/json).",
          "technical" => "Entity header indicating the media type of the resource. May include charset parameter.",
          "example" => "application/json; charset=utf-8"
        ],
        "Cookie" => [
          "desc" => "Sends stored cookies from your browser to the server—used for sessions, preferences, etc.",
          "technical" => "HTTP state management header as defined in RFC 6265. Contains name=value pairs.",
          "example" => "sessionId=abc123; theme=dark; lang=en"
        ],
        "DNT" => [
          "desc" => "Stands for 'Do Not Track'—a privacy preference sent by the browser (not always honored).",
          "technical" => "Privacy preference signal header. Value of '1' indicates do not track preference.",
          "example" => "1"
        ],
        "Host" => [
          "desc" => "Specifies the domain name of the server being requested (especially important for shared hosting).",
          "technical" => "Mandatory header in HTTP/1.1 enabling virtual hosting. Contains hostname and optional port.",
          "example" => "example.com:8080"
        ],
        "Origin" => [
          "desc" => "Indicates the origin (protocol + domain) of the request, often used in CORS checks.",
          "technical" => "CORS-related header indicating the origin of the cross-origin request for security validation.",
          "example" => "https://example.com"
        ],
        "Referer" => [
          "desc" => "Tells the server what page you came from when clicking a link or loading a resource.",
          "technical" => "Referrer information header (note: misspelled in HTTP spec). May be blocked by privacy settings.",
          "example" => "https://google.com/search?q=example"
        ],
        "User-Agent" => [
          "desc" => "Identifies your browser, operating system, and device to the server.",
          "technical" => "Client identification string containing browser engine, version, and platform information.",
          "example" => "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36..."
        ],
        "Upgrade-Insecure-Requests" => [
          "desc" => "Signals that the browser prefers secure (HTTPS) content when available.",
          "technical" => "Client hint indicating preference for encrypted and authenticated responses.",
          "example" => "1"
        ],

        // Resource Priority Headers
        "Priority" => [
          "desc" => "Indicates the priority and urgency of the request for resource loading optimization.",
          "technical" => "HTTP/3 priority header using structured fields format with urgency (u) and incremental (i) parameters.",
          "example" => "u=0, i"
        ],

        // Security and Infrastructure Headers
        "X-Https" => [
          "desc" => "Indicates that the original request was made over HTTPS, often added by reverse proxies.",
          "technical" => "Non-standard header used by some proxies and load balancers to indicate HTTPS termination.",
          "example" => "1"
        ],

        // Security Headers
        "Sec-Fetch-Dest" => [
          "desc" => "Indicates the destination for the request (document, image, script, etc.).",
          "technical" => "Fetch metadata header helping servers implement security policies by understanding request context.",
          "example" => "document"
        ],
        "Sec-Fetch-Mode" => [
          "desc" => "Describes the mode of the request (navigate, cors, no-cors, same-origin).",
          "technical" => "Fetch metadata header indicating the request mode for CORS and security policy decisions.",
          "example" => "navigate"
        ],
        "Sec-Fetch-Site" => [
          "desc" => "Indicates the relationship between the request origin and the target (same-origin, cross-site, etc.).",
          "technical" => "Fetch metadata header helping prevent CSRF attacks by indicating origin relationship.",
          "example" => "cross-site"
        ],
        "Sec-Fetch-User" => [
          "desc" => "Indicates whether the request was triggered by user activation (clicking a link, etc.).",
          "technical" => "Fetch metadata header present only when request is due to user activation.",
          "example" => "?1"
        ],
        "Sec-CH-UA" => [
          "desc" => "Provides the browser's brand and version information (Client Hints).",
          "technical" => "User-Agent Client Hint providing structured browser identification data.",
          "example" => "\"Chrome\";v=\"91\", \"Chromium\";v=\"91\""
        ],
        "Sec-CH-UA-Mobile" => [
          "desc" => "Indicates whether the browser is on a mobile device (Client Hints).",
          "technical" => "User-Agent Client Hint indicating mobile device status as boolean.",
          "example" => "?0"
        ],
        "Sec-CH-UA-Platform" => [
          "desc" => "Identifies the operating system platform (Client Hints).",
          "technical" => "User-Agent Client Hint providing platform information.",
          "example" => "\"Windows\""
        ],

        // Conditional Request Headers
        "If-Modified-Since" => [
          "desc" => "Makes the request conditional: only send the resource if it has been modified since the specified date.",
          "technical" => "Conditional request header for efficient caching using HTTP date format.",
          "example" => "Wed, 21 Oct 2015 07:28:00 GMT"
        ],
        "If-None-Match" => [
          "desc" => "Makes the request conditional based on entity tags (ETags) for cache validation.",
          "technical" => "Conditional request header using entity tags for cache revalidation.",
          "example" => "\"33a64df551425fcc55e4d42a148795d9f25f89d4\""
        ],
        "Range" => [
          "desc" => "Requests only a specific part of a resource (used for resumable downloads or streaming).",
          "technical" => "Partial content request header enabling efficient large file transfers.",
          "example" => "bytes=200-1023"
        ],

        // Other Common Headers
        "TE" => [
          "desc" => "Specifies transfer encodings the client is willing to accept.",
          "technical" => "Transfer-Encoding negotiation header, commonly used for chunked encoding.",
          "example" => "trailers, deflate"
        ],
        "Expect" => [
          "desc" => "Indicates expectations that need to be fulfilled by the server for the request to be handled successfully.",
          "technical" => "Request expectation header, most commonly used with '100-continue' for large uploads.",
          "example" => "100-continue"
        ],

        // Proxy and Infrastructure Headers
        "X-Forwarded-For" => [
          "desc" => "Used by proxies to pass along the original IP address of the client.",
          "technical" => "De facto standard header for identifying originating IP through proxy chains.",
          "example" => "192.168.1.1, 10.0.0.1"
        ],
        "X-Forwarded-Proto" => [
          "desc" => "Indicates the protocol (HTTP or HTTPS) used by the client to connect to the proxy.",
          "technical" => "Proxy header indicating original protocol, important for proper redirect handling.",
          "example" => "https"
        ],
        "X-Forwarded-Host" => [
          "desc" => "Contains the original host requested by the client in the Host header.",
          "technical" => "Proxy header preserving original Host header value through proxy chains.",
          "example" => "example.com"
        ],
        "X-Real-IP" => [
          "desc" => "Alternative to X-Forwarded-For, contains the real IP address of the client.",
          "technical" => "Nginx-style header for passing real client IP address through reverse proxies.",
          "example" => "192.168.1.100"
        ],

        // AJAX and API Headers
        "X-Requested-With" => [
          "desc" => "Often used to identify AJAX requests (e.g., XMLHttpRequest).",
          "technical" => "Non-standard header commonly used to distinguish AJAX requests from regular navigation.",
          "example" => "XMLHttpRequest"
        ],
        "X-CSRF-Token" => [
          "desc" => "Contains a token to prevent Cross-Site Request Forgery attacks.",
          "technical" => "Security header containing anti-CSRF token for state-changing requests.",
          "example" => "abc123def456ghi789"
        ],

        // Content Negotiation
        "Accept-Charset" => [
          "desc" => "Indicates which character encodings the client understands.",
          "technical" => "Character encoding negotiation header, though most modern systems use UTF-8.",
          "example" => "utf-8, iso-8859-1;q=0.5"
        ],

        // WebSocket
        "Sec-WebSocket-Key" => [
          "desc" => "Used in WebSocket handshake to ensure the server supports WebSocket protocol.",
          "technical" => "WebSocket protocol handshake header containing base64-encoded random value.",
          "example" => "dGhlIHNhbXBsZSBub25jZQ=="
        ],
        "Sec-WebSocket-Version" => [
          "desc" => "Indicates the WebSocket protocol version the client wants to use.",
          "technical" => "WebSocket protocol version negotiation header.",
          "example" => "13"
        ]
      ];

      ksort($headers);
      foreach ($headers as $name => $data) {
        $anchor = strtolower(str_replace([' ', '_'], '-', $name));
        echo "<div class='header-entry header-anchor' id='$anchor'>";
        echo "<h5><code>$name</code></h5>";
        echo "<p><strong>What it does:</strong> {$data['desc']}</p>";
        echo "<p><strong>Technical details:</strong> {$data['technical']}</p>";
        if (isset($data['example'])) {
          echo "<p><strong>Example:</strong> <code>{$data['example']}</code></p>";
        }
        echo "</div>";
      }
      ?>
    </section>

    <section class="mt-5">
      <h2>Footnotes & Sources</h2>
      <ul>
        <li>Descriptions adapted from <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers" target="_blank">MDN Web Docs</a> and <a href="https://www.w3.org/Protocols/rfc2616/rfc2616-sec14.html" target="_blank">RFC 2616</a>.</li>
        <li>This page is for educational purposes. HTTP header names and formats are part of public web standards and not subject to copyright.</li>
      </ul>
    </section>
  </div>

  <script>
    const searchInput = document.getElementById('searchInput');
    const headersList = document.getElementById('headersList');

    searchInput.addEventListener('input', function () {
      const query = this.value.toLowerCase();
      const entries = headersList.querySelectorAll('.header-entry');

      entries.forEach(entry => {
        // Search only the header name (in the <code> element)
        const codeElement = entry.querySelector('h5 code');
        const headerName = codeElement ? codeElement.textContent.toLowerCase() : '';
        entry.style.display = headerName.includes(query) ? 'block' : 'none';
      });
    });
  </script>

<?php
$showCookieDisclaimer = true;
$currentPage = 'headers-doc';
include 'footer.php';
?>
</body>
</html>