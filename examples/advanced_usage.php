<?php

/**
 * Advanced Usage Example for HtmlCleaner
 * 
 * This example demonstrates advanced features like tag linking and file processing.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use tekintian\HtmlCleaner\HtmlCleaner;

// Example with tag links
$tagLinks = [
    'Tekin' => 'https://dev.tekin.cn/',
    'PHP' => 'https://www.php.net/manual/en/',
    'MySQL' => 'https://dev.mysql.com/doc/',
    'HTML' => 'https://developer.mozilla.org/en-US/docs/Web/HTML',
    'CSS' => 'https://developer.mozilla.org/en-US/docs/Web/CSS',
    'JavaScript' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript'
];

$content = <<<HTML
<h1>Web Development Technologies</h1>
<p>This document discusses various web technologies including PHP, MySQL, HTML, CSS, and JavaScript.</p>

<h2>Backend Technologies</h2>
<ul>
    <li>PHP: Server-side scripting language</li>
    <li>MySQL: Relational database management system</li>
</ul>

<h2>Frontend Technologies</h2>
<ul>
    <li>HTML: Markup language for web pages</li>
    <li>CSS: Styling language for web pages</li>
    <li>JavaScript: Programming language for interactive web pages</li>
</ul>
HTML;

// Clean with tag links
$linkedHtml = HtmlCleaner::clean($content, $tagLinks);

echo "=== Content with Automatic Tag Links ===\n";
echo $linkedHtml . "\n\n";

echo "=== HTML Special Characters (for display) ===\n";
echo htmlspecialchars($linkedHtml) . "\n\n";

// File processing example
if (isset($argv[1]) && file_exists($argv[1])) {
    $inputFile = $argv[1];
    $outputFile = str_replace('.html', '_cleaned.html', $inputFile);
    
    try {
        $result = HtmlCleaner::cleanFile($inputFile, $outputFile, $tagLinks);
        echo "File processed successfully!\n";
        echo "Input: $inputFile\n";
        echo "Output: $outputFile\n";
        echo "Size reduction: " . round((1 - strlen($result) / filesize($inputFile)) * 100, 2) . "%\n";
    } catch (Exception $e) {
        echo "Error processing file: " . $e->getMessage() . "\n";
    }
} else {
    echo "\nTo process a file, run: php advanced_usage.php path/to/your/file.html\n";
}