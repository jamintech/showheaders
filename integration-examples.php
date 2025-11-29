<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Code samples and integration examples for ShowHeaders. Learn how to integrate HTTP header inspection into your applications with JavaScript, PHP, Python, and more.">
  <title>Integration Examples – ShowHeaders</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23005bea'/%3E%3Ctext x='50' y='65' font-family='Arial' font-size='45' fill='white' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism.min.css">
  <link rel="stylesheet" href="footer-styles.css">
  <style>
    body { background-color: #f8f9fa; }
    .section-title {
      border-bottom: 2px solid #dee2e6; 
      padding-bottom: .5rem; 
      margin-bottom: 2rem;
    }
    .example-card {
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: .5rem;
      padding: 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .copy-code-btn {
      position: absolute;
      top: 0.5rem;
      right: 0.5rem;
      background: #6c757d;
      color: white;
      border: none;
      border-radius: 0.25rem;
      padding: 0.25rem 0.5rem;
      font-size: 0.75rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .copy-code-btn:hover {
      background: #495057;
    }
    .copy-success {
      background: #198754 !important;
    }
    .code-container {
      position: relative;
    }
    pre[class*="language-"] {
      margin-bottom: 0;
    }
    .language-badge {
      position: absolute;
      top: 0.5rem;
      left: 0.5rem;
      background: #007bff;
      color: white;
      padding: 0.2rem 0.5rem;
      border-radius: 0.25rem;
      font-size: 0.7rem;
      font-weight: bold;
      text-transform: uppercase;
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="mb-3">
      <a href="index.php" class="btn btn-outline-primary">&larr; Back to Home</a>
    </div>

    <h1 class="mb-3">🔗 Integration Examples</h1>
    <p class="lead">Code samples and practical examples for integrating ShowHeaders into your applications, debugging workflows, and learning projects.</p>

    <hr class="my-4">

    <!-- JavaScript/Frontend Examples -->
    <section class="mb-5">
      <h2 class="section-title">Frontend Integration</h2>

      <div class="example-card">
        <h5><i class="fab fa-js-square text-warning"></i> JavaScript Fetch API</h5>
        <p>Check headers from a web application using the Fetch API:</p>
        <div class="code-container">
          <span class="language-badge">JavaScript</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-javascript">// Redirect user to see their headers
function showMyHeaders() {
  window.open('https://showheaders.com/headers.php', '_blank');
}

// Or embed in an iframe for seamless integration
function embedHeaderViewer() {
  const iframe = document.createElement('iframe');
  iframe.src = 'https://showheaders.com/headers.php';
  iframe.style.width = '100%';
  iframe.style.height = '600px';
  iframe.style.border = 'none';
  document.getElementById('header-container').appendChild(iframe);
}

// Fetch headers data programmatically (for your own endpoint)
async function getHeadersData() {
  try {
    const response = await fetch('https://showheaders.com/headers.php?format=json');
    const headers = await response.json();
    console.log('User headers:', headers);
    return headers;
  } catch (error) {
    console.error('Error fetching headers:', error);
  }
}</code></pre>
        </div>
      </div>

      <div class="example-card">
        <h5><i class="fab fa-react text-info"></i> React Component</h5>
        <p>A React component for header inspection:</p>
        <div class="code-container">
          <span class="language-badge">JSX</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-jsx">import React, { useState, useEffect } from 'react';

const HeaderInspector = () => {
  const [headers, setHeaders] = useState(null);
  const [loading, setLoading] = useState(false);

  const inspectHeaders = () => {
    // Open in new window for inspection
    window.open('https://showheaders.com/headers.php', 'headers', 
                'width=800,height=600,scrollbars=yes');
  };

  return (
    &lt;div className="header-inspector"&gt;
      &lt;h3&gt;HTTP Header Inspector&lt;/h3&gt;
      &lt;p&gt;Click below to see what headers your browser sends:&lt;/p&gt;
      &lt;button 
        onClick={inspectHeaders}
        className="btn btn-primary"
      &gt;
        🔍 Inspect My Headers
      &lt;/button&gt;
      &lt;p className="mt-2 text-muted"&gt;
        Powered by &lt;a href="https://showheaders.com"&gt;ShowHeaders&lt;/a&gt;
      &lt;/p&gt;
    &lt;/div&gt;
  );
};

export default HeaderInspector;</code></pre>
        </div>
      </div>
    </section>

    <!-- Backend Examples -->
    <section class="mb-5">
      <h2 class="section-title">Backend Integration</h2>

      <div class="example-card">
        <h5><i class="fab fa-php text-primary"></i> PHP Header Analysis</h5>
        <p>Analyze and redirect to ShowHeaders from your PHP application:</p>
        <div class="code-container">
          <span class="language-badge">PHP</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-php">&lt;?php
// Simple header debugging function
function debugHeaders() {
    echo "&lt;h3&gt;Quick Header Debug&lt;/h3&gt;";
    echo "&lt;a href='https://showheaders.com/headers.php' target='_blank' class='btn btn-info'&gt;";
    echo "🔍 View Full Headers on ShowHeaders";
    echo "&lt;/a&gt;";
    
    echo "&lt;h4 class='mt-3'&gt;Key Headers:&lt;/h4&gt;";
    $key_headers = ['HTTP_USER_AGENT', 'HTTP_REFERER', 'HTTP_ACCEPT_LANGUAGE'];
    
    foreach($key_headers as $header) {
        $value = $_SERVER[$header] ?? 'Not set';
        echo "&lt;p&gt;&lt;strong&gt;" . str_replace('HTTP_', '', $header) . ":&lt;/strong&gt; " . htmlspecialchars($value) . "&lt;/p&gt;";
    }
}

// Advanced header inspection with ShowHeaders integration
class HeaderInspector {
    private $showHeadersUrl = 'https://showheaders.com/headers.php';
    
    public function generateInspectionLink($custom_params = []) {
        $params = array_merge(['source' => 'your-app'], $custom_params);
        return $this->showHeadersUrl . '?' . http_build_query($params);
    }
    
    public function embedInspector($width = '100%', $height = '600px') {
        $url = $this->generateInspectionLink();
        return "&lt;iframe src='{$url}' width='{$width}' height='{$height}' frameborder='0'&gt;&lt;/iframe&gt;";
    }
    
    public function getUserAgent() {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }
    
    public function isBot() {
        $ua = strtolower($this->getUserAgent());
        $bots = ['googlebot', 'bingbot', 'slurp', 'crawler', 'spider'];
        
        foreach($bots as $bot) {
            if(strpos($ua, $bot) !== false) {
                return true;
            }
        }
        return false;
    }
}

// Usage
$inspector = new HeaderInspector();
echo $inspector->embedInspector();
?&gt;</code></pre>
        </div>
      </div>

      <div class="example-card">
        <h5><i class="fab fa-python text-success"></i> Python Flask Integration</h5>
        <p>Integrate header inspection into a Flask web application:</p>
        <div class="code-container">
          <span class="language-badge">Python</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-python">from flask import Flask, request, render_template_string
import requests

app = Flask(__name__)

@app.route('/debug-headers')
def debug_headers():
    """Show user headers with link to ShowHeaders for detailed view"""
    
    # Get key headers
    user_agent = request.headers.get('User-Agent', 'Unknown')
    referer = request.headers.get('Referer', 'Direct visit')
    accept_lang = request.headers.get('Accept-Language', 'Not specified')
    
    template = '''
    &lt;!DOCTYPE html&gt;
    &lt;html&gt;
    &lt;head&gt;
        &lt;title&gt;Header Debug&lt;/title&gt;
        &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"&gt;
    &lt;/head&gt;
    &lt;body class="container py-4"&gt;
        &lt;h2&gt;🔍 Header Debug Tool&lt;/h2&gt;
        
        &lt;div class="alert alert-info"&gt;
            &lt;strong&gt;Quick Overview:&lt;/strong&gt;
            &lt;ul&gt;
                &lt;li&gt;&lt;strong&gt;User Agent:&lt;/strong&gt; {{ user_agent }}&lt;/li&gt;
                &lt;li&gt;&lt;strong&gt;Referer:&lt;/strong&gt; {{ referer }}&lt;/li&gt;
                &lt;li&gt;&lt;strong&gt;Language:&lt;/strong&gt; {{ accept_lang }}&lt;/li&gt;
            &lt;/ul&gt;
        &lt;/div&gt;
        
        &lt;a href="https://showheaders.com/headers.php" target="_blank" class="btn btn-primary"&gt;
            🛰️ View Complete Headers on ShowHeaders
        &lt;/a&gt;
        
        &lt;div class="mt-4"&gt;
            &lt;h4&gt;Integration Example:&lt;/h4&gt;
            &lt;iframe src="https://showheaders.com/headers.php" 
                    width="100%" height="400" frameborder="0"&gt;&lt;/iframe&gt;
        &lt;/div&gt;
    &lt;/body&gt;
    &lt;/html&gt;
    '''
    
    return render_template_string(template, 
                                user_agent=user_agent,
                                referer=referer, 
                                accept_lang=accept_lang)

# Header analysis utilities
class HeaderAnalyzer:
    @staticmethod
    def detect_browser(user_agent):
        ua = user_agent.lower()
        if 'chrome' in ua:
            return 'Chrome'
        elif 'firefox' in ua:
            return 'Firefox'
        elif 'safari' in ua:
            return 'Safari'
        elif 'edge' in ua:
            return 'Edge'
        return 'Unknown'
    
    @staticmethod
    def detect_mobile(user_agent):
        mobile_indicators = ['mobile', 'android', 'iphone', 'ipad']
        ua = user_agent.lower()
        return any(indicator in ua for indicator in mobile_indicators)

if __name__ == '__main__':
    app.run(debug=True)</code></pre>
        </div>
      </div>
    </section>

    <!-- Testing & Debugging -->
    <section class="mb-5">
      <h2 class="section-title">Testing & Debugging</h2>

      <div class="example-card">
        <h5><i class="fas fa-bug text-danger"></i> Automated Testing</h5>
        <p>Use ShowHeaders in your testing pipeline to verify header behavior:</p>
        <div class="code-container">
          <span class="language-badge">JavaScript</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-javascript">// Selenium WebDriver example for automated header testing
const { Builder, By, until } = require('selenium-webdriver');

async function testHeaderBehavior() {
  const driver = await new Builder().forBrowser('chrome').build();
  
  try {
    // Navigate to your application
    await driver.get('https://your-app.com');
    
    // Click a link that should send specific headers
    await driver.findElement(By.id('special-link')).click();
    
    // Navigate to ShowHeaders to inspect the result
    await driver.get('https://showheaders.com/headers.php');
    
    // Wait for the table to load
    await driver.wait(until.elementLocated(By.css('table')), 5000);
    
    // Verify specific headers are present
    const pageSource = await driver.getPageSource();
    
    if (pageSource.includes('X-Custom-Header')) {
      console.log('✅ Custom header found');
    } else {
      console.log('❌ Custom header missing');
    }
    
  } finally {
    await driver.quit();
  }
}

// Jest test example
describe('Header Testing', () => {
  test('should include proper referrer header', async () => {
    // Mock fetch to capture outgoing headers
    const mockFetch = jest.fn();
    global.fetch = mockFetch;
    
    // Simulate click that should send headers
    await simulateHeaderSendingAction();
    
    // Verify the call was made with expected headers
    expect(mockFetch).toHaveBeenCalledWith(
      expect.stringContaining('showheaders.com'),
      expect.objectContaining({
        headers: expect.objectContaining({
          'Referer': expect.stringContaining('your-app.com')
        })
      })
    );
  });
});</code></pre>
        </div>
      </div>

      <div class="example-card">
        <h5><i class="fas fa-terminal text-secondary"></i> cURL Commands</h5>
        <p>Command-line header testing with cURL:</p>
        <div class="code-container">
          <span class="language-badge">Bash</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-bash"># Basic header inspection
curl -H "Custom-Header: MyValue" https://showheaders.com/headers.php

# Test with specific User-Agent
curl -H "User-Agent: MyApp/1.0" https://showheaders.com/headers.php

# Test with authentication header
curl -H "Authorization: Bearer token123" https://showheaders.com/headers.php

# Get JSON response for parsing
curl -H "Accept: application/json" "https://showheaders.com/headers.php?format=json"

# Test referrer behavior
curl -H "Referer: https://example.com/test-page" https://showheaders.com/headers.php

# Advanced: Test multiple headers and save output
curl -v \
  -H "X-API-Key: secret123" \
  -H "Content-Type: application/json" \
  -H "Accept-Language: en-US,en;q=0.9" \
  -H "Cache-Control: no-cache" \
  https://showheaders.com/headers.php > headers_test.html

# Parse JSON response with jq
curl -s "https://showheaders.com/headers.php?format=json" | jq '.["User-Agent"]'</code></pre>
        </div>
      </div>
    </section>

    <!-- Educational Examples -->
    <section class="mb-5">
      <h2 class="section-title">Educational Use Cases</h2>

      <div class="example-card">
        <h5><i class="fas fa-graduation-cap text-info"></i> Web Security Demonstration</h5>
        <p>Use ShowHeaders to teach web security concepts:</p>
        <div class="code-container">
          <span class="language-badge">HTML</span>
          <button class="copy-code-btn" onclick="copyCode(this)">Copy</button>
          <pre><code class="language-html">&lt;!-- Security Headers Educational Demo --&gt;
&lt;div class="security-demo"&gt;
  &lt;h3&gt;🔒 Web Security Headers Demo&lt;/h3&gt;
  
  &lt;div class="row"&gt;
    &lt;div class="col-md-6"&gt;
      &lt;h5&gt;Normal Request&lt;/h5&gt;
      &lt;p&gt;Click to see standard browser headers:&lt;/p&gt;
      &lt;a href="https://showheaders.com/headers.php" class="btn btn-primary"&gt;
        View Normal Headers
      &lt;/a&gt;
    &lt;/div&gt;
    
    &lt;div class="col-md-6"&gt;
      &lt;h5&gt;Security-Enhanced Request&lt;/h5&gt;
      &lt;p&gt;Headers with security enhancements:&lt;/p&gt;
      &lt;form action="https://showheaders.com/headers.php" method="GET"&gt;
        &lt;input type="hidden" name="demo" value="security"&gt;
        &lt;button type="submit" class="btn btn-success"&gt;
          View Secure Headers
        &lt;/button&gt;
      &lt;/form&gt;
    &lt;/div&gt;
  &lt;/div&gt;
  
  &lt;div class="mt-4"&gt;
    &lt;h5&gt;Learning Points:&lt;/h5&gt;
    &lt;ul&gt;
      &lt;li&gt;&lt;strong&gt;DNT Header:&lt;/strong&gt; Shows user privacy preferences&lt;/li&gt;
      &lt;li&gt;&lt;strong&gt;Sec-Fetch Headers:&lt;/strong&gt; Help prevent CSRF attacks&lt;/li&gt;
      &lt;li&gt;&lt;strong&gt;Referer Policy:&lt;/strong&gt; Controls referrer information leakage&lt;/li&gt;
    &lt;/ul&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
// Educational: Show how JavaScript can modify headers
function demonstrateHeaderModification() {
  // Note: Most security headers cannot be modified by JavaScript
  console.log('Security headers are typically controlled by the browser');
  
  // Open ShowHeaders to show current state
  window.open('https://showheaders.com/headers.php?educational=true', '_blank');
}
&lt;/script&gt;</code></pre>
        </div>
      </div>
    </section>

    <div class="alert alert-info">
      <h5><i class="fas fa-lightbulb"></i> Pro Tips</h5>
      <ul class="mb-0">
        <li><strong>JSON Export:</strong> Add <code>?format=json</code> to get programmatic access to header data</li>
        <li><strong>Education:</strong> Use ShowHeaders to demonstrate CORS, referrer policies, and browser security</li>
        <li><strong>Debugging:</strong> Integrate into your development workflow for quick header inspection</li>
        <li><strong>Testing:</strong> Use in automated tests to verify header behavior across different scenarios</li>
      </ul>
    </div>

    <div class="text-center mt-5">
      <a href="headers-doc.php" class="btn btn-outline-primary me-2">📘 Header Documentation</a>
      <a href="headers.php" class="btn btn-primary">🛰️ Try ShowHeaders Now</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
  
  <script>
    function copyCode(button) {
      const codeBlock = button.parentElement.querySelector('code');
      const text = codeBlock.textContent;
      
      navigator.clipboard.writeText(text).then(function() {
        const originalText = button.textContent;
        button.textContent = 'Copied!';
        button.classList.add('copy-success');
        
        setTimeout(() => {
          button.textContent = originalText;
          button.classList.remove('copy-success');
        }, 2000);
      }).catch(function(err) {
        console.error('Failed to copy: ', err);
      });
    }
  </script>

<?php
$showCookieDisclaimer = true;
$currentPage = 'integration-examples';
include 'footer.php';
?>
</body>
</html>
