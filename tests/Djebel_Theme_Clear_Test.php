<?php
/**
 * Unit tests for Djebel_Theme_Clear and the page shell. The framework and the theme class are
 * loaded by the shared test bootstrap.
 */

use PHPUnit\Framework\TestCase;

class Djebel_Theme_Clear_Test extends TestCase
{
    /**
     * Renders the theme's page shell for a page whose content file carries the given title.
     * @param string $content_title
     * @return string
     */
    public function renderShell($content_title)
    {
        require_once __DIR__ . '/data/seo_plugin.php';

        $seo_obj = Djebel_Plugin_SEO::getInstance();
        $seo_obj->content_title = $content_title;

        ob_start();
        include dirname(__DIR__) . '/index.php';
        $html = ob_get_clean();

        return $html;
    }

    /**
     * Renders the blog list heading with the given [theme] blog_heading.
     * @param string $blog_heading
     * @return string
     */
    public function renderBlogHeading($blog_heading)
    {
        $options_obj = Dj_App_Options::getInstance();

        try {
            $options_data = $options_obj->toArray();
            $test_options_data = $options_data;
            $test_options_data['theme']['blog_heading'] = $blog_heading;
            $options_obj->setData($test_options_data);

            $theme_obj = Djebel_Theme_Clear::getInstance();
            $heading_html = $theme_obj->renderBlogHeading();
        } finally {
            $options_obj->setData($options_data);
        }

        return $heading_html;
    }

    /**
     * Pins the main heading of a page: printed once, and above the page's text.
     */
    public function testShellPrintsThePageTitleAboveTheContent()
    {
        $html = $this->renderShell('About me');
        $heading_pos = strpos($html, '<h1>About me</h1>');
        $content_pos = strpos($html, '[djebel_page_content]');
        $heading_count = substr_count($html, '<h1');

        $this->assertNotFalse($heading_pos, 'the heading is there');
        $this->assertNotFalse($content_pos, 'the content is there');
        $this->assertLessThan($content_pos, $heading_pos);
        $this->assertEquals(1, $heading_count);
    }

    /**
     * Pins that a page with no title gets no heading at all, not an empty one: a blog post prints
     * its own, and a second one would compete with it.
     */
    public function testShellPrintsNoHeadingWithoutATitle()
    {
        $html = $this->renderShell('');

        $this->assertStringNotContainsString('<h1', $html);
        $this->assertStringContainsString('[djebel_page_content]', $html);
    }

    /**
     * Pins that a title is text: markup written in it shows as typed and never runs.
     */
    public function testShellEscapesThePageTitle()
    {
        $html = $this->renderShell('<script>alert(1)</script> & "more"');

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt; &amp; &quot;more&quot;', $html);
    }

    /**
     * Pins that a Cyrillic title with an emoji comes out whole.
     */
    public function testShellKeepsAMultiByteTitle()
    {
        $html = $this->renderShell('Здравей! 👋');

        $this->assertStringContainsString('<h1>Здравей! 👋</h1>', $html);
        $this->assertTrue(mb_check_encoding($html, 'UTF-8'));
    }

    /**
     * Pins that the shell still renders on a site without the SEO plugin. In a process of its own,
     * since a class loaded by another test stays loaded.
     */
    #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
    public function testShellRendersWithoutTheSeoPlugin()
    {
        $this->assertFalse(class_exists('Djebel_Plugin_SEO', false), 'the SEO plugin is not loaded');

        ob_start();
        include dirname(__DIR__) . '/index.php';
        $html = ob_get_clean();

        $this->assertStringNotContainsString('<h1', $html);
        $this->assertStringContainsString('[djebel_page_content]', $html);
    }

    /**
     * Pins the blog list's heading as the page's main one, with the site's own text in it.
     */
    public function testRenderBlogHeadingPrintsAMainHeading()
    {
        $heading_html = $this->renderBlogHeading('Блог');

        $this->assertStringContainsString('<h1>Блог</h1>', $heading_html);
        $this->assertStringNotContainsString('<h2', $heading_html);
    }

    /**
     * Pins that the configured text is escaped.
     */
    public function testRenderBlogHeadingEscapesTheText()
    {
        $heading_html = $this->renderBlogHeading('Tips & <b>tricks</b>');

        $this->assertStringContainsString('<h1>Tips &amp; &lt;b&gt;tricks&lt;/b&gt;</h1>', $heading_html);
    }
}
