<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

if (!isset($convertedPage) || !is_array($convertedPage)) {
    return;
}

$fragmentRel = (string) ($convertedPage['fragment'] ?? '');
$fragmentPath = ROOT_DIR . '/' . ltrim($fragmentRel, '/');
$fragmentHtml = is_file($fragmentPath) ? (string) file_get_contents($fragmentPath) : '';

// Prefix subfolder basePath cleanly when running in a XAMPP subdirectory (e.g. /nivas-enterprises)
$basePath = nivas_base_path();
if ($basePath !== '' && $fragmentHtml !== '') {
    $fragmentHtml = preg_replace_callback(
        '/\b(href|src)=([\'"])(\/(?!\/)[^\'"#?]*[^\'"\s]*)\2/i',
        static fn(array $m): string => $m[1] . '=' . $m[2] . $basePath . $m[3] . $m[2],
        $fragmentHtml
    ) ?? $fragmentHtml;
}

$marker = '<!-- NIVAS_QUOTE_WIDGET -->';
$defaultService = (string) ($convertedPage['default_service'] ?? '');
$defaultCity = (string) ($convertedPage['default_city'] ?? '');

if (str_contains($fragmentHtml, $marker)) {
    $parts = explode($marker, $fragmentHtml, 2);
    echo $parts[0];
    nivas_render_quote_widget($enquiryResult, $defaultService, $defaultCity);
    echo $parts[1];
} else {
    echo $fragmentHtml;
    echo '<section class="section section-soft" id="service-quote"><div class="container narrow-quote">';
    nivas_render_quote_widget($enquiryResult, $defaultService, $defaultCity);
    echo '</div></section>';
}
