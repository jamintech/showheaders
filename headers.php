<?php
// headers.php – A Bootstrap 5-based header inspection tool with error handling
try {
    $headers = getallheaders();
    if (!$headers || !is_array($headers)) {
        throw new Exception("Unable to retrieve headers");
    }
} catch (Exception $e) {
    $headers = $_SERVER; // Fallback to $_SERVER array
    // Filter to only HTTP headers
    $headers = array_filter($headers, function($key) {
        return strpos($key, 'HTTP_') === 0;
    }, ARRAY_FILTER_USE_KEY);
    
    // Clean up header names (remove HTTP_ prefix and convert to proper case)
    $cleanHeaders = [];
    foreach ($headers as $key => $value) {
        $cleanKey = str_replace('HTTP_', '', $key);
        $cleanKey = str_replace('_', '-', $cleanKey);
        $cleanKey = ucwords(strtolower($cleanKey), '-');
        $cleanHeaders[$cleanKey] = $value;
    }
    $headers = $cleanHeaders;
}

// Handle JSON export
if (isset($_GET['format']) && $_GET['format'] === 'json') {
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="headers-' . date('Y-m-d-H-i-s') . '.json"');
    echo json_encode($headers, JSON_PRETTY_PRINT);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="View your browser's HTTP headers in real-time. Export as JSON, get explanations for header values, and learn what each header means.">
  <title>ShowHeaders – HTTP Headers Viewer</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23005bea'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='45' fill='white' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .referer-highlight {
      background-color: #fff3cd;
      border-left: 4px solid #ffc107;
    }
    .tooltip-icon {
      color: #6c757d;
      cursor: help;
      font-size: 0.8rem;
      margin-left: 0.5rem;
    }
    .header-name {
      color: #dc3545;
      font-weight: 600;
    }
    .header-link {
      color: #dc3545;
      text-decoration: none;
      font-weight: 600;
    }
    .header-link:hover {
      color: #b02a37;
      text-decoration: underline;
    }
    .copy-btn {
      background: none;
      border: none;
      color: #6c757d;
      font-size: 0.75rem;
      padding: 0.2rem 0.4rem;
      border-radius: 0.25rem;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    .copy-btn:hover {
      background-color: #f8f9fa;
      color: #495057;
    }
    .copy-btn:active {
      background-color: #e9ecef;
    }
    .copy-success {
      color: #198754 !important;
    }
    .value-cell {
      position: relative;
    }
    .value-wrapper {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.5rem;
    }
    .value-text {
      flex: 1;
      word-break: break-all;
    }
  </style>
</head>
<body>
    
<div class="container py-4">
  <div class="mb-2">
    <a href="index.php" class="btn btn-outline-primary">&larr; Back to Home</a>
    <a href="?format=json" class="btn btn-outline-success ms-2" title="Download headers as JSON">
      <i class="fas fa-download"></i> Export JSON
    </a>
  </div>
  <h1 class="mb-2">🛰️ HTTP Headers Received</h1>
  <p class="text-muted">Below are the request headers sent by your browser to <strong>showheaders.com/headers.php</strong>.</p>

  <div class="table-responsive">


      <table class="table table-bordered table-striped mt-4">
        <thead class="table-dark">
          <tr>
            <th scope="col">Header</th>
            <th scope="col">Value</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          foreach ($headers as $name => $value): 
            $anchor = strtolower(str_replace([' ', '_'], '-', $name));
            $hasDoc = in_array(strtolower($name), [
              'accept', 'accept-encoding', 'accept-language', 'authorization', 'cache-control',
              'connection', 'content-length', 'content-type', 'cookie', 'dnt', 'host',
              'origin', 'referer', 'user-agent', 'upgrade-insecure-requests', 'x-forwarded-for',
              'x-requested-with', 'sec-fetch-dest', 'sec-fetch-mode', 'sec-fetch-site',
              'sec-fetch-user', 'sec-ch-ua', 'sec-ch-ua-mobile', 'sec-ch-ua-platform',
              'if-modified-since', 'if-none-match', 'range', 'te', 'expect', 'priority',
              'x-https', 'x-forwarded-proto', 'x-forwarded-host', 'x-real-ip', 'x-csrf-token',
              'accept-charset', 'sec-websocket-key', 'sec-websocket-version'
            ]);
            
            // Generate explanation for common header values
            $explanation = '';
            switch(strtolower($name)) {
              case 'user-agent':
                if (strpos($value, 'Chrome') !== false) {
                  $explanation = 'Chrome browser detected';
                } elseif (strpos($value, 'Firefox') !== false) {
                  $explanation = 'Firefox browser detected';
                } elseif (strpos($value, 'Safari') !== false) {
                  $explanation = 'Safari browser detected';
                } elseif (strpos($value, 'Edge') !== false) {
                  $explanation = 'Edge browser detected';
                }
                break;
              case 'accept-language':
                if (strpos($value, 'en') !== false) {
                  $explanation = 'English language preferred';
                }
                break;
              case 'accept-encoding':
                $encodings = [];
                if (strpos($value, 'gzip') !== false) $encodings[] = 'GZIP compression';
                if (strpos($value, 'br') !== false) $encodings[] = 'Brotli compression';
                if (strpos($value, 'deflate') !== false) $encodings[] = 'Deflate compression';
                if (!empty($encodings)) {
                  $explanation = 'Supports: ' . implode(', ', $encodings);
                }
                break;
              case 'dnt':
                $explanation = $value === '1' ? 'Do Not Track enabled' : 'Do Not Track disabled';
                break;
              case 'upgrade-insecure-requests':
                $explanation = $value === '1' ? 'Prefers HTTPS when available' : 'No HTTPS preference';
                break;
              case 'sec-ch-ua-mobile':
                $explanation = $value === '?1' ? 'Mobile device detected' : 'Desktop device detected';
                break;
              case 'sec-fetch-site':
                switch($value) {
                  case 'same-origin': $explanation = 'Request from same website'; break;
                  case 'cross-site': $explanation = 'Request from different website'; break;
                  case 'same-site': $explanation = 'Request from same site domain'; break;
                  case 'none': $explanation = 'Direct navigation (typed URL)'; break;
                }
                break;
              case 'sec-fetch-mode':
                switch($value) {
                  case 'navigate': $explanation = 'Page navigation request'; break;
                  case 'cors': $explanation = 'Cross-origin request'; break;
                  case 'no-cors': $explanation = 'Simple cross-origin request'; break;
                  case 'same-origin': $explanation = 'Same-origin request'; break;
                }
                break;
            }
          ?>
            <tr class="<?php echo (strtolower($name) === 'referer') ? 'referer-highlight' : ''; ?>">
              <td>
                <?php if ($hasDoc): ?>
                  <a href="headers-doc.php#<?php echo $anchor; ?>" class="header-link" target="_blank">
                    <code><?php echo htmlspecialchars($name); ?></code>
                  </a>
                  <i class="fas fa-info-circle tooltip-icon" 
                     data-bs-toggle="tooltip" 
                     data-bs-placement="top" 
                     title="Click to learn more about this header"></i>
                <?php else: ?>
                  <code class="header-name"><?php echo htmlspecialchars($name); ?></code>
                  <i class="fas fa-question-circle tooltip-icon" 
                     data-bs-toggle="tooltip" 
                     data-bs-placement="top" 
                     title="This header may be browser-specific or custom"></i>
                <?php endif; ?>
              </td>
              <td class="value-cell">
                <div class="value-wrapper">
                  <div class="value-text">
                    <?php echo htmlspecialchars($value); ?>
                    <?php if ($explanation): ?>
                      <br><small class="text-muted"><em><?php echo htmlspecialchars($explanation); ?></em></small>
                    <?php endif; ?>
                  </div>
                  <button class="copy-btn" onclick="copyToClipboard('<?php echo htmlspecialchars($value, ENT_QUOTES); ?>', this)" 
                          title="Copy value to clipboard">
                    <i class="fas fa-copy"></i>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if (!isset($headers['Referer']) && !isset($headers['referer'])): ?>
      <div class="alert alert-warning mt-4" role="alert">
        🚫 No <code>Referer</code> header was sent by your browser. This may be due to privacy settings, browser extensions, or a restrictive <code>Referrer-Policy</code> header on the referring page.
      </div>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="/headers-doc.php" class="btn btn-outline-primary me-2">📘 Header Documentation</a>
        <a href="/integration-examples.php" class="btn btn-outline-info me-2">🔗 Integration Examples</a>
        <a href="/history.php" class="btn btn-outline-secondary">🕰️ Headers Through Time</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Copy to clipboard functionality
    function copyToClipboard(text, button) {
      navigator.clipboard.writeText(text).then(function() {
        // Visual feedback
        const icon = button.querySelector('i');
        const originalClass = icon.className;
        icon.className = 'fas fa-check';
        button.classList.add('copy-success');
        
        // Reset after 2 seconds
        setTimeout(() => {
          icon.className = originalClass;
          button.classList.remove('copy-success');
        }, 2000);
      }).catch(function(err) {
        console.error('Failed to copy: ', err);
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        
        // Visual feedback for fallback
        const icon = button.querySelector('i');
        const originalClass = icon.className;
        icon.className = 'fas fa-check';
        button.classList.add('copy-success');
        
        setTimeout(() => {
          icon.className = originalClass;
          button.classList.remove('copy-success');
        }, 2000);
      });
    }
  </script>
  
  <!-- Privacy-respecting analytics (no cookies, no personal data) -->
  <script>
    // Simple analytics that respects privacy - only tracks page views
    if (navigator.sendBeacon && !navigator.doNotTrack) {
      const analyticsData = {
        page: 'headers',
        timestamp: Date.now(),
        referrer: document.referrer ? 'present' : 'none',
        userAgent: navigator.userAgent ? 'present' : 'none'
      };
      
      // Send to a privacy-respecting analytics endpoint (implement as needed)
      navigator.sendBeacon('/analytics.php', JSON.stringify(analyticsData));
    }
  </script>
</body>
</html>