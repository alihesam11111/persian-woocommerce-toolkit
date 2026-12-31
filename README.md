# Persian WooCommerce Toolkit

A clean, accessible, RTL-ready WordPress and WooCommerce starter theme.
یک نقطه شروع سبک و توسعه‌پذیر برای ساخت فروشگاه‌های فارسی و راست‌چین.

> **License:** GNU General Public License v2 or later (`GPL-2.0-or-later`). See [LICENSE](LICENSE). The repository is publicly available. Contributions and redistribution are governed by the GPL-2.0-or-later license.

## Included
- RTL-friendly WordPress theme foundations and standard templates.
- WooCommerce support and neutral shop wrappers.
- Responsive layout, keyboard focus, reduced-motion support.
- Accessible mobile navigation.
- Generic product/category sections powered by WooCommerce shortcodes.
- GitHub Actions checks for PHP and JavaScript syntax, WordPress Theme Check, and isolated WordPress/WooCommerce smoke tests.
- Automated installable theme ZIP artifact after all quality jobs pass.

## Requirements
- WordPress 6.4+
- PHP 8.0+
- WooCommerce 8.0+ for shop features (optional)

## Installation
1. Place this repository in wp-content/themes/persian-woocommerce-toolkit.
2. Activate Persian WooCommerce Toolkit under Appearance → Themes.
3. Install WooCommerce for shop features.
4. Assign a menu to Primary Menu under Appearance → Menus.
5. Configure the site title, description, logo, and language.

The repository root is the theme directory.

## Validation
Run PHP syntax checks for all PHP files and node --check assets/js/main.js.

## Scope and exclusions
This project contains generic storefront presentation only. It excludes private Easy Bizy business rules, customer/supplier data, pricing and margin logic, partner-specific prices, accounting, procurement, and multi-warehouse inventory workflows.

## License
This project is licensed under the GNU General Public License v2 or later. Redistribution and modified distributions must comply with its terms. See [LICENSE](LICENSE) and [LICENSE-REVIEW.md](LICENSE-REVIEW.md).