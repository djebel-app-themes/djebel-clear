<?php
/*
dj_theme_name: Clear
dj_theme_uri: https://github.com/djebel-app-themes/djebel-clear
dj_description: Clean, minimal blog theme inspired by James Clear. Large serif fonts, centered layout with sidebar. Built for entrepreneurs and bloggers.
dj_version: 1.0.0
dj_tags: minimal, clean, blog, entrepreneur, serif, sidebar, reading
dj_stable_version: 1.0.0
dj_min_php_ver: 5.6
dj_min_dj_app_ver: 1.0.0
dj_tested_with_dj_app_ver: 1.0.0
dj_author_name: Svetoslav Marinov (Slavi)
dj_company_name: Orbisius
dj_author_uri: https://orbisius.com
dj_text_domain: djebel-theme-clear
*/

$theme_obj = Djebel_Theme_Clear::getInstance();
$newsletter_args = $theme_obj->getNewsletterShortcodeArgs();

// Stays empty on a blog post and on the blog list, which bring a heading of their own.
$content_title = '';

if (class_exists('Djebel_Plugin_SEO', false)) {
    $seo_obj = Djebel_Plugin_SEO::getInstance();
    $content_title = $seo_obj->getContentTitle();
}

$content_title_esc = Djebel_App_HTML::escHtml($content_title);

$options_obj = Dj_App_Options::getInstance();
$footer_nav = $options_obj->get('page_footer_nav');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="__theme_url__/css/style.css" />
</head>
<body class="dj-app-default-body djebel-theme-clear">

    <div class="djebel-theme-clear-site-wrapper">

        <!-- Header -->
        <header class="djebel-theme-clear-header">
            <?php Dj_App_Hooks::doAction('app.theme.clear.header_start'); ?>
            <div class="djebel-theme-clear-header-inner">
                <div class="djebel-theme-clear-site-name">
                    <a href="__SITE_WEB_PATH__/" class="djebel-theme-clear-site-name-link">__SITE_TITLE__</a>
                </div>
                <nav class="djebel-theme-clear-nav dj-app-menu-container">
                    [djebel_page_nav]
                </nav>
            </div>
            <?php Dj_App_Hooks::doAction('app.theme.clear.header_end'); ?>
        </header>

        <!-- Separator -->
        <div class="djebel-theme-clear-header-separator"></div>

        <!-- Content Wrapper: Main + Sidebar -->
        <div class="djebel-theme-clear-content-wrapper">

            <!-- Main Content -->
            <main class="djebel-theme-clear-main dj-app-content">
                <?php Dj_App_Hooks::doAction('app.theme.clear.content_start'); ?>
                <div class="dj-app-page-content">
                    <?php if (!empty($content_title)) : ?>
                        <h1><?php echo $content_title_esc; ?></h1>
                    <?php endif; ?>
                    [djebel_page_content]
                </div>
                <?php Dj_App_Hooks::doAction('app.theme.clear.content_end'); ?>
            </main>

            <!-- Sidebar -->
            <aside class="djebel-theme-clear-sidebar">
                <?php Dj_App_Hooks::doAction('app.theme.clear.sidebar_start'); ?>
                [djebel_clear_sidebar_about]

                <div class="djebel-theme-clear-sidebar-section djebel-theme-clear-sidebar-newsletter">
                    [djebel-simple-newsletter<?php echo $newsletter_args; ?> render_agree=1 auto_focus=0]
                </div>
                <?php Dj_App_Hooks::doAction('app.theme.clear.sidebar_end'); ?>
            </aside>

        </div>

        <!-- Footer -->
        <footer class="djebel-theme-clear-footer dj-app-footer">
            <?php Dj_App_Hooks::doAction('app.theme.clear.footer_start'); ?>
            <?php if (!empty($footer_nav)) : ?>
                <nav class="djebel-theme-clear-nav djebel-theme-clear-footer-nav">
                    [djebel_page_nav nav="page_footer_nav"]
                </nav>
            <?php endif; ?>
            [djebel_page_footer]
            <?php Dj_App_Hooks::doAction('app.theme.clear.footer_end'); ?>
        </footer>

    </div>

</body>
</html>
