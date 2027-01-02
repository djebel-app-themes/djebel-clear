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
     * The listener of the spot tests: prints the name of the spot it was called in.
     */
    public function printSpotName($ctx = [])
    {
        $hook_name = Dj_App_Hooks::getCurrentAction();
        $spot_name = basename($hook_name);

        echo "spot:{$spot_name}\n";
    }

    /**
     * Renders the page shell with the spot listener on the given hook.
     * @param string $hook_name
     * @return Dj_App_Result success once the listener came off; html: the page
     */
    private function renderShellWithSpots($hook_name)
    {
        $res_obj = new Dj_App_Result();
        Dj_App_Hooks::addAction($hook_name, [$this, 'printSpotName']);

        try {
            $res_obj->html = $this->renderShell('About me');
        } finally {
            $is_listener_removed = Dj_App_Hooks::removeAction($hook_name, [$this, 'printSpotName']);
        }

        $res_obj->status($is_listener_removed);

        return $res_obj;
    }

    /**
     * Pins the spots a plugin can print in: one at the start and one at the end of each part, inside
     * its tag, so what a plugin prints there looks like that part.
     */
    public function testShellOpensASpotAtEachEndOfEachPart()
    {
        $shell_res_obj = $this->renderShellWithSpots('app.theme.clear.*');

        $this->assertTrue($shell_res_obj->isSuccess());

        // The opening and closing tag of the four parts, and what the listener printed
        $parts_regex = '#</?(?:header|main|aside|footer)\b|spot:\w+#';
        $parts_count = preg_match_all($parts_regex, $shell_res_obj->html, $matches);

        $expected_parts = [
            '<header', 'spot:header_start', 'spot:header_end', '</header',
            '<main', 'spot:content_start', 'spot:content_end', '</main',
            '<aside', 'spot:sidebar_start', 'spot:sidebar_end', '</aside',
            '<footer', 'spot:footer_start', 'spot:footer_end', '</footer',
        ];

        $this->assertNotEmpty($parts_count);
        $this->assertSame($expected_parts, $matches[0]);
    }

    /**
     * Pins that a plugin reaches a spot without knowing which theme the site uses.
     */
    public function testASpotIsReachedWithoutTheNameOfTheTheme()
    {
        $shell_res_obj = $this->renderShellWithSpots('app.theme.*.sidebar_end');
        $spot_count = substr_count($shell_res_obj->html, 'spot:');

        $this->assertTrue($shell_res_obj->isSuccess());
        $this->assertSame(1, $spot_count);
        $this->assertStringContainsString('spot:sidebar_end', $shell_res_obj->html);
    }

    /**
     * Pins that the footer has a menu only on a site with a [page_footer_nav], so the others look as they
     * did, and that the header keeps the site's main menu.
     */
    public function testShellHasAFooterMenuOnlyWhenTheSiteHasOne()
    {
        $options_obj = Dj_App_Options::getInstance();
        $options_data = $options_obj->toArray();
        $plain_options_data = $options_data;
        unset($plain_options_data['page_footer_nav']);

        $nav_options_data = $plain_options_data;
        $nav_options_data['page_footer_nav']['faq'] = [ 'title' => 'FAQ', 'url' => '/faq', ];

        try {
            $options_obj->setData($plain_options_data);
            $plain_html = $this->renderShell('About me');

            $options_obj->setData($nav_options_data);
            $nav_html = $this->renderShell('About me');
        } finally {
            $options_obj->setData($options_data);
        }

        $footer_tag = '[djebel_page_nav nav="page_footer_nav"]';
        $footer_pos = strpos($nav_html, '<footer');
        $footer_tag_pos = strpos($nav_html, $footer_tag);

        $this->assertStringNotContainsString($footer_tag, $plain_html);
        $this->assertNotFalse($footer_tag_pos, 'the footer menu is there');
        $this->assertGreaterThan($footer_pos, $footer_tag_pos, 'it is inside the footer');
        $this->assertStringContainsString('[djebel_page_nav]', $nav_html, 'the header menu stays');
    }

    /**
     * Pins that the site has one font: each rule that sets one takes the theme's or its parent's, and
     * only code is different. A second font makes the sidebar look like another site's.
     */
    public function testStylesheetSetsOneFont()
    {
        $css_file = dirname(__DIR__) . '/css/style.css';
        $read_res_obj = Dj_App_File_Util::read($css_file);

        $this->assertTrue($read_res_obj->isSuccess(), 'the stylesheet is read');

        // font-family: inherit;
        $font_regex = '#font-family:\s*([^;]+);#';
        $fonts_count = preg_match_all($font_regex, $read_res_obj->output, $matches);
        $allowed_fonts = [ 'var(--djebel-theme-clear-font)', 'inherit', ];

        $this->assertNotEmpty($fonts_count);

        foreach ($matches[1] as $font) {
            if (strpos($font, 'monospace') !== false) {
                continue;
            }

            $this->assertContains($font, $allowed_fonts);
        }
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
