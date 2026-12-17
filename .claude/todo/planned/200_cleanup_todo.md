# Cleanup - todo

- [ ] [P200] The sidebar's About link joins the web path by hand,
  `Dj_App_Util::removeSlash($web_path) . '/about'` (`functions.php:142`), which is the join core
  `Dj_App_Request::url('/about')` already does, and a listener on its `app.core.request.url`
  filter never reaches this link (read, 2026-10-28).
- [ ] [P200] The page title comes from the SEO plugin, asked for by its class name
  (`index.php:24-27`), so a site without that plugin shows no main heading. The page object in core
  could carry it instead: `Dj_App_Page::getContentMeta('title')` exists, and `djebel-static-content`
  would add the title to the data it already hands over with the content (read, 2026-12-17).
- [ ] [P200] djebel's test runner finds no theme's tests by itself, since it looks only for
  `plugin.php` or `lib.php`. Until it knows `functions.php`, this suite runs with
  `php tools/testing/run.php <this dir> --entry=functions.php` (run, 2026-12-17).
