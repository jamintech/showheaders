# Progressive .htaccess Security Headers Implementation

## Step 1: Minimal Version (if 500 error persists)
```apache
# php -- BEGIN cPanel-generated handler, do not edit
# Set the "ea-php81" package as the default "PHP" programming language.
<IfModule mime_module>
  AddHandler application/x-httpd-ea-php81 .php .php8 .phtml
</IfModule>
# php -- END cPanel-generated handler, do not edit

# Basic security headers - minimal version
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>
```

## Step 2: Current Version (should work on most hosting)
```apache
# php -- BEGIN cPanel-generated handler, do not edit
# Set the "ea-php81" package as the default "PHP" programming language.
<IfModule mime_module>
  AddHandler application/x-httpd-ea-php81 .php .php8 .phtml
</IfModule>
# php -- END cPanel-generated handler, do not edit

# Security Headers - Compatible version for shared hosting
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    Header set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header unset Server
    Header unset X-Powered-By
</IfModule>
```

## Step 3: Alternative PHP Implementation
If .htaccess headers don't work, you can add headers via PHP in each page:

```php
<?php
// Add at the top of each PHP file
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
?>
```

## Troubleshooting Steps:
1. If 500 error persists, replace with Step 1 version
2. Check Apache error logs for specific error messages
3. Contact hosting provider about mod_headers support
4. Use PHP headers as fallback (Step 3)
