<?php

/**
 * HTML Cleaner Usage Example
 * 
 * This file demonstrates how to use the HtmlCleaner package.
 * It's recommended to use the class directly in your projects.
 * 
 * @package tekintian\HtmlCleaner
 */

require_once __DIR__ . '/vendor/autoload.php';

use tekintian\HtmlCleaner\HtmlCleaner;

// Example 1: Basic HTML cleaning
$dirtyHtml = '<p style="color: red;" cid="n1" mdtype="paragraph">Test content from Tekin</p>';
$cleanHtml = HtmlCleaner::clean($dirtyHtml);
echo "Example 1 - Basic Cleaning:\n";
echo "Input: " . htmlspecialchars($dirtyHtml) . "\n";
echo "Output: " . htmlspecialchars($cleanHtml) . "\n\n";

// Example 2: With tag links
$tagLinks = [
    'Tekin' => 'https://dev.tekin.cn/',
    'PHP' => 'https://www.php.net',
    'HTML' => 'https://developer.mozilla.org/en-US/docs/Web/HTML'
];

$htmlWithKeywords = 'This is a PHP and HTML example.';
$linkedHtml = HtmlCleaner::clean($htmlWithKeywords, $tagLinks);
echo "Example 2 - With Tag Links:\n";
echo "Input: " . htmlspecialchars($htmlWithKeywords) . "\n";
echo "Output: " . htmlspecialchars($linkedHtml) . "\n\n";

// Example 3: File cleaning (if test files exist)
if (file_exists('tests/testdata/1.html')) {
    try {
        $cleanedHtml = HtmlCleaner::cleanFile('tests/testdata/1.html', 'tests/testdata/final_cleaned.html');
        echo "Example 3 - File Cleaning:\n";
        echo "File cleaned successfully! Output: <a href='tests/testdata/final_cleaned.html'>tests/testdata/final_cleaned.html</a>\n";
    } catch (Exception $e) {
        echo "File cleaning error: " . $e->getMessage() . "\n";
    }
}

echo "\nFor more examples and detailed usage, please refer to the README.md file.\n";
