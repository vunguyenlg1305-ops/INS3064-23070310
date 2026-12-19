# Week 15 — jQuery and AJAX (DOM, Events & JSON APIs)

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 15 | [jQuery UI (`jquery_ui/`) & AJAX Product App (`ajax_app/`)](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 15 | [AJAX-Powered Product Management System (`product_app/`)](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. Debouncing live search input by 300ms avoids spamming the PHP backend on every keystroke while keeping filtering responsive.
2. Event delegation (`$(document).on(...)`) ensures click handlers keep working on rows inserted dynamically by jQuery after AJAX calls.
3. RESTful JSON API endpoints paired with `X-CSRF-Token` headers, `FormData` uploads, and proper HTTP status codes modernize server-rendered MVC apps without sacrificing security.
