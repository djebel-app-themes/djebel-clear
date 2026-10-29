# Cleanup - todo

- [ ] [P200] The sidebar's About link joins the web path by hand,
  `Dj_App_Util::removeSlash($web_path) . '/about'` (`functions.php:142`), which is the join core
  `Dj_App_Request::url('/about')` already does, and a listener on its `app.core.request.url`
  filter never reaches this link (read, 2026-10-28).
