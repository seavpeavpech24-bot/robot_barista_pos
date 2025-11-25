<?php
/**
 * Payment API Configuration - EXAMPLE FILE
 * 
 * Copy this file to payment.php and update with your credentials
 * 
 * SECURITY: Never commit payment.php to version control
 */

// Bakong API Configuration
define('BAKONG_API_URL', 'https://api-bakong.nbc.gov.kh/v1/check_transaction_by_md5');
define('BAKONG_API_TOKEN', 'YOUR_BAKONG_API_TOKEN_HERE');

// Merchant Information for KHQR Generation
define('MERCHANT_ACCOUNT_ID', 'your_account@bankcode');
define('MERCHANT_NAME', 'Your Business Name');
define('MERCHANT_CITY', 'Your City');
define('MERCHANT_MOBILE', '012345678');

// API Settings
define('PAYMENT_CHECK_INTERVAL', 1000); // milliseconds (1 second)
define('PAYMENT_CHECK_MAX_ATTEMPTS', 30); // 30 seconds

/**
 * Get Bakong API Configuration
 * @return array
 */
function getBakongConfig() {
    return [
        'api_url' => BAKONG_API_URL,
        'api_token' => BAKONG_API_TOKEN,
        'merchant' => [
            'account_id' => MERCHANT_ACCOUNT_ID,
            'name' => MERCHANT_NAME,
            'city' => MERCHANT_CITY,
            'mobile' => MERCHANT_MOBILE
        ],
        'settings' => [
            'check_interval' => PAYMENT_CHECK_INTERVAL,
            'max_attempts' => PAYMENT_CHECK_MAX_ATTEMPTS
        ]
    ];
}
