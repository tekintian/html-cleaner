<?php

namespace tekintian\HtmlCleaner\Tests;

use tekintian\HtmlCleaner\HtmlCleaner;
use PHPUnit\Framework\TestCase;

/**
 * HtmlCleaner Test Class
 * 
 * @package tekintian\HtmlCleaner\Tests
 */
class HtmlCleanerTest extends TestCase
{
    /**
     * Set up test environment
     */
    protected function setUp()
    {
        // Ensure debug output is disabled for tests
        putenv('APP_DEBUG=false');
        putenv('APP_ENV=testing');
    }
    
    /**
     * Clean up test environment
     */
    protected function tearDown()
    {
        // Clean up environment variables
        putenv('APP_DEBUG');
        putenv('APP_ENV');
        putenv('HTML_ADD_TAG_LINK');
        putenv('REMOVE_HTML_SPAN');
    }
    /**
     * Test basic HTML cleaning
     */
    public function testBasicCleaning()
    {
        $dirtyHtml = '<p style="color: red;" cid="n1" mdtype="paragraph">Test content</p>';
        $expected = '<p>Test content</p>';
        $result = HtmlCleaner::clean($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test debug output control with APP_DEBUG
     */
    public function testDebugOutputControl()
    {
        // Ensure APP_ENV is not set to dev or testing
        putenv('APP_ENV=production');
        
        // Test with debug enabled
        putenv('APP_DEBUG=true');
        ob_start();
        HtmlCleaner::clean('<p>Test</p>');
        $outputWithDebug = ob_get_clean();
        
        // Test with debug disabled
        putenv('APP_DEBUG=false');
        ob_start();
        HtmlCleaner::clean('<p>Test</p>');
        $outputWithoutDebug = ob_get_clean();
        
        // Clean up
        putenv('APP_DEBUG');
        putenv('APP_ENV');
        
        $this->assertNotEmpty($outputWithDebug, 'Debug output should be present when APP_DEBUG=true');
        $this->assertEmpty($outputWithoutDebug, 'Debug output should be empty when APP_DEBUG=false');
    }
    
    /**
     * Test debug output control with APP_ENV (backward compatibility)
     */
    public function testDebugOutputWithAppEnv()
    {
        // Test with dev environment
        putenv('APP_ENV=dev');
        ob_start();
        HtmlCleaner::clean('<p>Test</p>');
        $outputDev = ob_get_clean();
        
        // Test with prod environment
        putenv('APP_ENV=prod');
        ob_start();
        HtmlCleaner::clean('<p>Test</p>');
        $outputProd = ob_get_clean();
        
        $this->assertNotEmpty($outputDev, 'Debug output should be present when APP_ENV=dev');
        $this->assertEmpty($outputProd, 'Debug output should be empty when APP_ENV=prod');
    }
    
    /**
     * Test empty tag removal
     */
    public function testEmptyTagRemoval()
    {
        $dirtyHtml = '<span></span><div></div>Content';
        $expected = 'Content';
        $result = HtmlCleaner::clean($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test tag structure simplification
     */
    public function testTagSimplification()
    {
        $dirtyHtml = '<span><strong>Bold text</strong></span>';
        $expected = '<strong>Bold text</strong>';
        $result = HtmlCleaner::clean($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test class attribute filtering
     */
    public function testClassFiltering()
    {
        $dirtyHtml = '<p class="md-paragraph useful-class md-inline">Content</p>';
        $expected = '<p class="useful-class">Content</p>';
        $result = HtmlCleaner::clean($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test external link processing
     */
    public function testExternalLinkProcessing()
    {
        $dirtyHtml = '<a href="https://example.com">External link</a>';
        $result = HtmlCleaner::clean($dirtyHtml);
        
        $this->assertStringContainsString('target="_blank"', $result);
    }
    
    /**
     * Test tag link addition
     */
    public function testTagLinkAddition()
    {
        $dirtyHtml = 'This is PHP content';
        $tagLinks = ['PHP' => 'https://php.net'];
        $result = HtmlCleaner::clean($dirtyHtml, $tagLinks);
        
        $this->assertStringContainsString('<a href="https://php.net" target="_blank">PHP</a>', $result);
    }
    
    /**
     * Test file cleaning
     */
    public function testFileCleaning()
    {
        $inputFile = __DIR__ . '/test_input.html';
        $outputFile = __DIR__ . '/test_output.html';
        
        // Create test input file
        file_put_contents($inputFile, '<p style="color: red;">Test</p>');
        
        try {
            $result = HtmlCleaner::cleanFile($inputFile, $outputFile);
            $this->assertFileExists($outputFile);
            $this->assertEquals('<p>Test</p>', trim(file_get_contents($outputFile)));
        } finally {
            // Clean up
            if (file_exists($inputFile)) unlink($inputFile);
            if (file_exists($outputFile)) unlink($outputFile);
        }
    }
    
    /**
     * Test exception handling for non-existent file
     */
    public function testFileCleaningException()
    {
        $this->expectException(\Exception::class);
        HtmlCleaner::cleanFile('non_existent_file.html');
    }
    
    /**
     * Test pre tag processing
     */
    public function testPreTagProcessing()
    {
        $dirtyHtml = '<pre lang="php">echo "Hello";<br></pre>';
        $expected = '<pre><code class="language-php">echo "Hello";</code></pre>';
        $result = HtmlCleaner::clean($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - unifiedAttributeProcessing
     */
    public function testUnifiedAttributeProcessing()
    {
        $dirtyHtml = '<p style="color: red;" cid="n1">Test</p>';
        $expected = '<p>Test</p>';
        $result = HtmlCleaner::unifiedAttributeProcessing($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - removeEmptyTags
     */
    public function testRemoveEmptyTags()
    {
        $dirtyHtml = '<span></span>Content<div></div>';
        $expected = 'Content';
        $result = HtmlCleaner::removeEmptyTags($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - simplifyTags
     */
    public function testSimplifyTags()
    {
        $dirtyHtml = '<span><strong>Bold</strong></span><span>Text</span>';
        $expected = '<strong>Bold</strong>Text';
        $result = HtmlCleaner::simplifyTags($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - cleanAllTagSpaces
     */
    public function testCleanAllTagSpaces()
    {
        $dirtyHtml = '<p  class="test"  >Content</p>';
        $expected = '<p class="test">Content</p>';
        $result = HtmlCleaner::cleanAllTagSpaces($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - removeUselessAttributes
     */
    public function testRemoveUselessAttributes()
    {
        $dirtyHtml = '<p id="" class="">Content</p>';
        $expected = '<p>Content</p>';
        $result = HtmlCleaner::removeUselessAttributes($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - cleanWhitespace
     */
    public function testCleanWhitespace()
    {
        $dirtyHtml = "   Multiple   \n\n\n   lines   ";
        $expected = "Multiple\n\nlines";
        $result = HtmlCleaner::cleanWhitespace($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test individual processing methods - processPreTags
     */
    public function testProcessPreTags()
    {
        $dirtyHtml = '<pre lang="javascript">console.log("test");<br></pre>';
        $expected = '<pre><code class="language-javascript">console.log("test");</code></pre>';
        $result = HtmlCleaner::processPreTags($dirtyHtml);
        
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test custom processing pipeline using individual methods
     */
    public function testCustomProcessingPipeline()
    {
        $dirtyHtml = '<p style="color: red;" cid="n1"><span><strong>Bold</strong></span></p>';
        
        // Custom processing pipeline
        $result = HtmlCleaner::unifiedAttributeProcessing($dirtyHtml);
        $result = HtmlCleaner::simplifyTags($result);
        $result = HtmlCleaner::cleanWhitespace($result);
        
        $expected = '<p><strong>Bold</strong></p>';
        $this->assertEquals($expected, $result);
    }
    
    /**
     * Test environment variable configurations
     */
    public function testEnvironmentVariableConfigurations()
    {
        // Test REMOVE_HTML_SPAN
        putenv('REMOVE_HTML_SPAN=true');
        $htmlWithSpan = '<span>Content</span>';
        $result = HtmlCleaner::removeUselessAttributes($htmlWithSpan);
        $this->assertEquals('Content', $result);
        
        // Test HTML_ADD_TAG_LINK
        putenv('HTML_ADD_TAG_LINK=true');
        $htmlWithKeyword = 'PHP content';
        $result = HtmlCleaner::clean($htmlWithKeyword);
        $this->assertStringContainsString('<a href="https://www.php.net/manual/en/" target="_blank">PHP</a>', $result);
    }
    
    /**
     * Test external link detection with custom host
     */
    public function testExternalLinkDetection()
    {
        putenv('HTTP_HOST=example.com');
        
        $internalLink = '<a href="https://example.com/page">Internal</a>';
        $externalLink = '<a href="https://other.com/page">External</a>';
        
        $internalResult = HtmlCleaner::clean($internalLink);
        $externalResult = HtmlCleaner::clean($externalLink);
        
        $this->assertStringNotContainsString('target="_blank"', $internalResult);
        $this->assertStringContainsString('target="_blank"', $externalResult);
    }
    
    /**
     * Test tag link addition with custom configuration
     */
    public function testCustomTagLinks()
    {
        $customTagLinks = [
            'Custom' => 'https://custom.com',
            'Test' => 'https://test.com'
        ];
        
        $html = 'This is a Custom Test';
        $result = HtmlCleaner::clean($html, $customTagLinks);
        
        $this->assertStringContainsString('<a href="https://custom.com" target="_blank">Custom</a>', $result);
        $this->assertStringContainsString('<a href="https://test.com" target="_blank">Test</a>', $result);
    }
    
    /**
     * Test complex HTML structure
     */
    public function testComplexHtmlStructure()
    {
        $complexHtml = '<div style="margin: 10px;" cid="n1" mdtype="div">
            <p style="color: red;" class="md-paragraph">
                <span style="font-weight: bold;" md-inline="plain">Bold text</span>
                <span></span>
            </p>
            <pre lang="php">echo "test";<br></pre>
        </div>';
        
        $expected = '<div> <p> Bold text </p> <pre><code class="language-php">echo "test";</code></pre> </div>';
        
        $result = HtmlCleaner::clean($complexHtml);
        $this->assertEquals($expected, $result);
    }
}