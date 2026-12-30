# Quality assurance checklist

Use this checklist on a disposable WordPress installation. Do not test checkout with real payment credentials or live customer data.

## Environment
- [ ] WordPress 6.4+ and supported PHP version
- [ ] Latest compatible WooCommerce release
- [ ] One RTL locale (for example Persian) and one LTR locale
- [ ] Fresh install with no unrelated theme overrides

## WordPress templates
- [ ] Front page and posts page
- [ ] Static page and full-width page template
- [ ] Single post, archive, search, and 404
- [ ] Header, footer, primary menu, footer menu
- [ ] Keyboard-only navigation and visible focus

## WooCommerce
- [ ] Shop archive and product category
- [ ] Simple and variable product
- [ ] Product gallery and sale badge
- [ ] Cart and empty cart
- [ ] Checkout fields and validation (test gateway only)
- [ ] My Account login, registration, and endpoints
- [ ] WooCommerce notices and pagination

## Responsive and accessibility
- [ ] 320px, 375px, 768px, 1024px, and desktop widths
- [ ] RTL and LTR layout direction
- [ ] 200% browser zoom
- [ ] Keyboard focus, labels, and skip link
- [ ] Reduced-motion preference
- [ ] No horizontal overflow

## Automated checks
- [ ] PHP syntax workflow passes
- [ ] JavaScript syntax workflow passes
- [ ] Isolated WordPress and WooCommerce runtime workflow passes
- [ ] WordPress Theme Check report reviewed
- [ ] Installable ZIP artifact is generated only after all quality jobs pass
- [ ] WordPress Theme Check review
- [ ] No secrets, personal data, or private commercial logic
- [ ] Third-party asset and dependency license review

A passing syntax workflow is not a substitute for runtime, compatibility, accessibility, or security testing.
