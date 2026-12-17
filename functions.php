<?php

$obj = Djebel_Theme_Clear::getInstance();
$obj->register();

/**
 * Clear theme helper — the theme is design only; every text string comes from
 * the site's config ([site] / [theme] sections).
 */
class Djebel_Theme_Clear
{
    public static function getInstance()
    {
        static $instance = null;

        if (is_null($instance)) {
            $instance = new static();
        }

        return $instance;
    }

    public function register()
    {
        $shortcode_obj = Dj_App_Shortcode::getInstance();
        $shortcode_obj->addShortcode('djebel_clear_sidebar_about', [ $this, 'renderSidebarAbout' ]);
        $shortcode_obj->addShortcode('djebel_clear_blog_heading', [ $this, 'renderBlogHeading' ]);

        Dj_App_Hooks::addFilter('app.page.full_content', [ $this, 'filterHtmlLang' ]);
    }

    /**
     * Sets the <html> lang attribute from the site's config ([site] lang) by
     * rewriting the start of the full page buffer — the theme markup stays
     * static (lang="en"), no PHP needed in the template.
     */
    public function filterHtmlLang($buff, $ctx = [])
    {
        if (empty($buff)) {
            return $buff;
        }

        $site_lang = $this->getSiteLang();

        // The theme markup already ships lang="en"
        if ($site_lang == 'en') {
            return $buff;
        }

        // The <html> tag sits at the very start — parse only the first 100 chars.
        $head_chunk = substr($buff, 0, 100);

        if (stripos($head_chunk, '<html') === false) {
            return $buff;
        }

        $site_lang_esc = Djebel_App_HTML::escAttr($site_lang);

        // Matches lang="..." inside the opening <html ...> tag; capture 1 = everything
        // up to the attr value, capture 2 = the closing quote. Replaces only the value.
        $replacement = '${1}' . $site_lang_esc . '${2}';
        $new_head_chunk = preg_replace('#(<html\b[^>]*\blang=")[^"]*(")#i', $replacement, $head_chunk, 1);

        if (empty($new_head_chunk) || $new_head_chunk == $head_chunk) {
            return $buff;
        }

        $rest_chunk = substr($buff, 100);
        $buff = $new_head_chunk . $rest_chunk;

        return $buff;
    }

    public function getSiteLang()
    {
        $options_obj = Dj_App_Options::getInstance();
        $site_lang = $options_obj->get('site.lang', 'en');

        return $site_lang;
    }

    /**
     * Builds the extra shortcode args for the sidebar newsletter form from the
     * site's [theme] newsletter_* keys. Empty keys are omitted so the newsletter
     * plugin's own defaults apply.
     * @return string
     */
    public function getNewsletterShortcodeArgs()
    {
        $options_obj = Dj_App_Options::getInstance();

        $newsletter_option_keys = [
            'cta_text' => 'theme.newsletter_cta_text',
            'email_placeholder' => 'theme.newsletter_email_placeholder',
            'submit_text' => 'theme.newsletter_submit_text',
            'code_placeholder' => 'theme.newsletter_code_placeholder',
            'verify_text' => 'theme.newsletter_verify_text',
            'agree_text' => 'theme.newsletter_agree_text',
        ];

        $args = '';

        foreach ($newsletter_option_keys as $param_key => $option_key) {
            $param_val = $options_obj->get($option_key);

            if (empty($param_val)) {
                continue;
            }

            // Shortcode args are double-quoted -> keep a config value from breaking the syntax.
            // The newsletter plugin escapes values on output, so no HTML escaping here.
            $param_val = str_replace('"', "'", $param_val);
            $args .= ' ' . $param_key . '="' . $param_val . '"';
        }

        return $args;
    }

    /**
     * Sidebar about box driven by [theme] sidebar_* keys; renders nothing when
     * the site provides no content for it.
     */
    public function renderSidebarAbout($params = [])
    {
        $options_obj = Dj_App_Options::getInstance();

        $sidebar_title = $options_obj->get('theme.sidebar_title');
        $sidebar_text = $options_obj->get('theme.sidebar_text');

        if (empty($sidebar_title) && empty($sidebar_text)) {
            return '';
        }

        $sidebar_link_text = $options_obj->get('theme.sidebar_link_text');

        $sidebar_title_esc = Djebel_App_HTML::escHtml($sidebar_title);
        $sidebar_text_esc = Djebel_App_HTML::escHtml($sidebar_text);
        $sidebar_link_text_esc = Djebel_App_HTML::escHtml($sidebar_link_text);

        $req_obj = Dj_App_Request::getInstance();
        $web_path = $req_obj->getWebPath();
        $about_url = Dj_App_Util::removeSlash($web_path) . '/about';
        $about_url_esc = dj_esc_url($about_url);

        ob_start();
        ?>
        <div class="djebel-theme-clear-sidebar-section djebel-theme-clear-sidebar-about">
            <?php if (!empty($sidebar_title)) { ?>
            <h3 class="djebel-theme-clear-sidebar-heading"><?php echo $sidebar_title_esc; ?></h3>
            <div class="djebel-theme-clear-sidebar-separator"></div>
            <?php } ?>
            <?php if (!empty($sidebar_text)) { ?>
            <p><?php echo $sidebar_text_esc; ?></p>
            <?php } ?>
            <?php if (!empty($sidebar_link_text)) { ?>
            <a href="<?php echo $about_url_esc; ?>" class="djebel-theme-clear-sidebar-link"><?php echo $sidebar_link_text_esc; ?></a>
            <?php } ?>
        </div>
        <?php
        $buff = ob_get_clean();

        return $buff;
    }

    /**
     * Main heading of the blog listing, driven by [theme] blog_heading (default: Blog).
     */
    public function renderBlogHeading($params = [])
    {
        $options_obj = Dj_App_Options::getInstance();
        $blog_heading = $options_obj->get('theme.blog_heading', 'Blog');

        if (empty($blog_heading)) {
            return '';
        }

        $blog_heading_esc = Djebel_App_HTML::escHtml($blog_heading);
        $heading_html = "\n<h1>" . $blog_heading_esc . "</h1>\n";

        return $heading_html;
    }
}
