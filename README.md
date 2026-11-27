# Basalio Portal Free preview

A public preview of the Basalio WordPress client portal, matched to the current Basalio website.

Live landing page: https://cdzn77.github.io/basalio-portal-preview/

The browser demo runs the actual 0.1.0-rc.3 theme and companion plugin in WordPress Playground (WordPress 7.1, PHP 8.3). Its fictional projects and changes are temporary and local to the browser session. Optional third-party plugins are included in the review bundle, not activated in the browser demo. No payment or email service is connected.

This is a free preview for staging and evaluation. Provider payment and inbox checks, complete screen-reader journeys, and host-specific deployment checks remain open. See `docs/verification.html` and the bundled documentation.

## Local preview

Run `python3 -m http.server 8120` in this directory, then visit `http://localhost:8120`. The landing page has no build step. The browser demo requires internet access to load WordPress Playground.

## Deployment

GitHub Pages serves the root of the main branch. All project-relative asset paths work under the repository subpath. Publishing changes to the demo does not change the downloadable WordPress ZIPs.

## Assets and notices

The portrait is the existing generated Basalio website campaign image, reused for this owner-authorized promotion. It does not depict a client or provide a testimonial. Basalio branding and campaign artwork remain Basalio assets. Theme and plugin licenses, including the unmodified vendor notices, remain in the download. Website fonts are locally hosted under SIL OFL; see `assets/fonts`.
