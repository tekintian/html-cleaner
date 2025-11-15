<?php

/**
 * Basic Usage Example for HtmlCleaner
 * 
 * This example demonstrates the basic usage of the HtmlCleaner class.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use tekintian\HtmlCleaner\HtmlCleaner;

// Example HTML content with Typora-specific attributes and styles
$dirtyHtml = <<<HTML
<h1 style="color: red; font-size: 24px;" cid="n0" mdtype="heading">
    <span style="font-weight: bold;" md-inline="plain">Document Title</span>
</h1>
<p style="margin: 10px 0;" cid="n1" mdtype="paragraph">
    This is a <strong>PHP</strong> example with <span class="md-inline md-expand">Typora</span> generated HTML.
</p>
<pre lang="php">
&lt;?php
echo "Hello World!";<br>
?&gt;
</pre>
HTML;

// Clean the HTML
$cleanHtml = HtmlCleaner::clean($dirtyHtml);

echo "=== Original HTML ===\n";
echo $dirtyHtml . "\n\n";

echo "=== Cleaned HTML ===\n";
echo $cleanHtml . "\n\n";

echo "=== HTML Special Characters (for display) ===\n";
echo htmlspecialchars($cleanHtml) . "\n";