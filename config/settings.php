<?php
/**
 * Application Settings
 * Central configuration for Prihata Motor
 */

// Display Settings
define('SHOW_SOLD_ITEMS_DAYS', 3); // Show sold items for 7 days

// Pagination Settings
define('PRODUCTS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Upload Settings
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('MAX_PRODUCT_IMAGES', 5);

// Site Information
define('SITE_NAME', 'Prihata Motor');
define('SITE_TAGLINE', 'Marketplace Motor Bekas Terpercaya');
define('SITE_URL', 'https://otolaris.com');
define('CONTACT_EMAIL', 'info@otolaris.com');
define('CONTACT_PHONE', '0812-3456-7890');
define('CONTACT_ADDRESS', 'Jl. Otomotif No. 123, Jakarta Selatan, 12345');

// Social Media
define('SOCIAL_FACEBOOK', 'https://facebook.com/otolaris');
define('SOCIAL_INSTAGRAM', 'https://instagram.com/otolaris');
define('SOCIAL_TWITTER', 'https://twitter.com/otolaris');

// Business Information
define('BUSINESS_NPWP', '01.234.567.8-912.345');
define('BUSINESS_OWNER', 'PT Prihata Motor Indonesia');

// Invoice Settings
define('INVOICE_PREFIX', 'INV-OTL-');
define('INVOICE_TAX_RATE', 0.11); // 11% PPN

// Bank Account for Payments
define('BANK_ACCOUNTS', [
    [
        'bank' => 'BCA',
        'account_number' => '1234 5678 9012',
        'account_name' => 'PT Prihata Motor Indonesia',
        'branch' => 'KCU Sudirman Jakarta'
    ],
    [
        'bank' => 'Mandiri',
        'account_number' => '9876 5432 1098',
        'account_name' => 'PT Prihata Motor Indonesia',
        'branch' => 'KC Thamrin Jakarta'
    ]
]);

// Feature Flags
define('ENABLE_REVIEWS', false);
define('ENABLE_FAVORITES', false);
define('ENABLE_CHAT', true);

// Base URL detection (useful when app is in a subfolder)
if (!defined('BASE_URL')) {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));

    if ($docRoot && strpos($projectRoot, $docRoot) === 0) {
        $base = substr($projectRoot, strlen($docRoot));
        $base = $base === '/' ? '' : $base;
        // Ensure leading slash if not empty
        if ($base !== '' && $base[0] !== '/') {
            $base = '/' . $base;
        }
    } else {
        // Fallback: use first path segment from SCRIPT_NAME
        $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        $parts = explode('/', trim($script, '/'));
        $base = isset($parts[0]) && $parts[0] !== '' ? '/' . $parts[0] : '';
    }

    define('BASE_URL', $base);
}

?>
