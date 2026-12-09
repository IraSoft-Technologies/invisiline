<?php
declare(strict_types=1);

/**
 * Vercel Serverless PHP (vercel-php) front-controller entrypoint.
 * Delegates all routing, SEO endpoints, and page rendering to root index.php.
 */
define('NIVAS_VERCEL_RUNTIME', true);

require dirname(__DIR__) . '/index.php';
