<?php
/**
 * Global configuration constants for rupiya.app marketing site.
 * Update BASE_URL if the project lives in a different directory under htdocs.
 */

// Attempt to guess the base URL from the executing script while allowing manual override.
$detectedBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($detectedBase === '' || $detectedBase === '.') {
    $detectedBase = '';
}
if ($detectedBase !== '') {
    $detectedBase .= '/';
}

define('BASE_URL', $detectedBase ?: ''); // Example: '/rupiya-app/public/'
define('CONTACT_EMAIL', 'hello@rupiya.app');
define('CONTACT_PHONE', '+91 98765 43210');
define('CONTACT_ADDRESS', 'Plot 21, AgriTech Park, Hyderabad, India');

/**
 * Simple helper to build asset URLs relative to the public directory.
 */
function asset(string $path): string
{
    return BASE_URL . ltrim($path, '/');
}

