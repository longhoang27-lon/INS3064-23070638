<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - security headers
 *             Called once at the top of public/index.php, so EVERY response
 *             gets these headers. Also hides PHP errors from visitors.
 */

namespace App\Core;

class Security
{
    public static function sendHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');          // the browser must not guess file types
        header('X-Frame-Options: DENY');                    // no <iframe> of our pages (clickjacking)
        header('X-XSS-Protection: 1; mode=block');          // old browsers: block reflected XSS
        header('Referrer-Policy: strict-origin-when-cross-origin'); // other sites only see our domain
        // CSP: scripts and styles only from our own site (and the jsDelivr CDN).
        // An injected inline <script> would NOT run. Homework 15 adds the jQuery CDN.
        header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net");
        header_remove('X-Powered-By');                      // do not advertise the PHP version
    }

    /**
     * Errors are written to the PHP error log, never shown on the page
     * (a visible error can leak file paths or SQL).
     */
    public static function hideErrors(): void
    {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);
    }
}
