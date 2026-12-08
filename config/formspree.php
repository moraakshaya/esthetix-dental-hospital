<?php
/**
 * Formspree Configuration for Esthetix Dental
 */

// Set to true while testing on localhost; change to false for client's live form!
if (!defined('FORMSPREE_IS_TEST')) {
    define('FORMSPREE_IS_TEST', true);
}

// 1. YOUR TEST Formspree URL (emails land in your test inbox)
if (!defined('FORMSPREE_TEST_URL')) {
    define('FORMSPREE_TEST_URL', 'https://formspree.io/f/xoedpegl');
}

// 2. CLIENT'S ACTUAL LIVE Formspree URL (replace with client's actual ID when ready)
if (!defined('FORMSPREE_LIVE_URL')) {
    define('FORMSPREE_LIVE_URL', 'https://formspree.io/f/CLIENT_REAL_ID_HERE');
}

// Active endpoint selector
if (!function_exists('getFormspreeUrl')) {
    function getFormspreeUrl() {
        return (defined('FORMSPREE_IS_TEST') && FORMSPREE_IS_TEST) ? FORMSPREE_TEST_URL : FORMSPREE_LIVE_URL;
    }
}

/**
 * Universal Formspree notification sender
 * Works natively via PHP stream contexts even if curl is not installed in Apache
 */
if (!function_exists('sendFormspreeNotification')) {
    function sendFormspreeNotification(array $payload): bool {
        $url = getFormspreeUrl();
        if (empty($url) || strpos($url, 'CLIENT_REAL_ID_HERE') !== false) {
            return false;
        }

        $json = json_encode($payload);

        // 1. Try cURL if extension is available
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json'
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $res = curl_exec($ch);
            curl_close($ch);
            return $res !== false;
        }

        // 2. Robust native fallback (works in any PHP setup)
        $opts = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $json,
                'timeout' => 10,
                'ignore_errors' => true
            ]
        ];
        $ctx = stream_context_create($opts);
        $res = @file_get_contents($url, false, $ctx);
        return $res !== false;
    }
}
