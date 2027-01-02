# Djebel Clear

A clean, minimal blog theme: large type in one font, a centered column and a sidebar. It holds design only;
every text it shows comes from the site's config.

## Setup

In the site's `app.ini`:

```ini
[site]
; Required: the theme's functions.php draws the sidebar's about box and the blog heading
theme_load_functions = 1
; The <html lang> of every page
lang = en

[theme]
theme_id = djebel-clear
```

Without `theme_load_functions = 1` every page stops with `Class "Djebel_Theme_Clear" not found`.

The template places these plugins' tags, so the site has them: `djebel-static-content` (the blog
list in `pages/blog.php`) and `djebel-simple-newsletter` (the sidebar form). With `djebel-seo` each
page also gets its title as the main heading.

## Texts

All under `[theme]`, and each is optional:

| Key | What it is |
|---|---|
| `sidebar_title`, `sidebar_text`, `sidebar_link_text` | the sidebar's about box; with no title and no text it is left out |
| `newsletter_cta_text`, `newsletter_email_placeholder`, `newsletter_submit_text` | the sidebar's newsletter form |
| `newsletter_code_placeholder`, `newsletter_verify_text`, `newsletter_agree_text` | the same form, after the email is sent |
| `blog_heading` | the main heading of the blog list, `Blog` when not set |

## Font

The whole site has one font: the text, the headings, the menus, the sidebar and the forms. It is
`--djebel-theme-clear-font` at the top of `css/style.css`. Only code has a font of its own. The text in
the sidebar and the forms also has the size and color of the main text.

## Menus

The header draws the site's `[page_nav]`. A site with a `[page_footer_nav]` section, with the same kind of
entries, gets a second, smaller menu in the footer. Without one the footer stays as it is. It needs a
djebel-app whose `[djebel_page_nav]` takes `nav`: an older one draws the main menu there again.

```ini
[page_footer_nav]
faq.title = FAQ
faq.url = /faq
```

## Spots for plugins

A plugin prints into these without anyone editing the template. Each sits inside its part's tag:

| Spots | Where |
|---|---|
| `app.theme.clear.header_start`, `app.theme.clear.header_end` | inside `<header>` |
| `app.theme.clear.content_start`, `app.theme.clear.content_end` | inside `<main>`, around the page's content |
| `app.theme.clear.sidebar_start`, `app.theme.clear.sidebar_end` | inside the sidebar |
| `app.theme.clear.footer_start`, `app.theme.clear.footer_end` | inside `<footer>` |

```php
Dj_App_Hooks::addAction('app.theme.clear.sidebar_end', [$obj, 'renderBox']);
```

With `app.theme.*.sidebar_end` instead, the same listener works in every theme that opens that spot.
What djebel adds to every page by itself is in djebel's theme guide.

## Tests

```bash
php tools/testing/run.php <this theme's dir> --entry=functions.php
```

Run from the djebel-app dir.
