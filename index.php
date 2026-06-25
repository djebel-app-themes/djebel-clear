<?php
/*
theme_name: Clear
theme_uri: https://github.com/djebel-app-themes/djebel-clear
description: Clean, minimal blog theme inspired by James Clear. Large serif fonts, centered layout with sidebar. Built for entrepreneurs and bloggers.
version: 1.0.0
tags: minimal, clean, blog, entrepreneur, serif, sidebar, reading
stable_version: 1.0.0
min_php_ver: 5.6
min_dj_app_ver: 1.0.0
tested_with_dj_app_ver: 1.0.0
author_name: Svetoslav Marinov (Slavi)
company_name: Orbisius
author_uri: https://orbisius.com
text_domain: djebel-theme-clear
*/
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="__theme_url__/css/style.css" />
</head>
<body class="dj-app-default-body djebel-theme-clear">

    <div class="djebel-theme-clear-site-wrapper">

        <!-- Header -->
        <header class="djebel-theme-clear-header">
            <div class="djebel-theme-clear-header-inner">
                <div class="djebel-theme-clear-site-name">
                    <a href="__SITE_WEB_PATH__/" class="djebel-theme-clear-site-name-link">__SITE_TITLE__</a>
                </div>
                <nav class="djebel-theme-clear-nav dj-app-menu-container">
                    [djebel_page_nav]
                </nav>
            </div>
        </header>

        <!-- Separator -->
        <div class="djebel-theme-clear-header-separator"></div>

        <!-- Content Wrapper: Main + Sidebar -->
        <div class="djebel-theme-clear-content-wrapper">

            <!-- Main Content -->
            <main class="djebel-theme-clear-main dj-app-content">
                <div class="dj-app-page-content">
                    [djebel_page_content]
                </div>
            </main>

            <!-- Sidebar -->
            <aside class="djebel-theme-clear-sidebar">
                <div class="djebel-theme-clear-sidebar-section djebel-theme-clear-sidebar-about">
                    <h3 class="djebel-theme-clear-sidebar-heading">За мен</h3>
                    <div class="djebel-theme-clear-sidebar-separator"></div>
                    <p>Пиша за предприемачество, продуктивност и създаване на неща онлайн. Вярвам в това да започваш с малки стъпки, да бъдеш постоянен и да споделяш наученото по пътя.</p>
                    <a href="__SITE_WEB_PATH__/about" class="djebel-theme-clear-sidebar-link">Научи повече &rarr;</a>
                </div>

                <div class="djebel-theme-clear-sidebar-section djebel-theme-clear-sidebar-newsletter">
                    [djebel-simple-newsletter cta_text="Абонирай се за бюлетина ми" email_placeholder="Въведи своя имейл адрес" submit_text="Абонирай се" code_placeholder="Въведи кода" verify_text="Потвърди" agree_text="Съгласен съм да получавам известия" render_agree=1 auto_focus=0]
                </div>
            </aside>

        </div>

        <!-- Footer -->
        <footer class="djebel-theme-clear-footer dj-app-footer">
            [djebel_page_footer]
        </footer>

    </div>

</body>
</html>
