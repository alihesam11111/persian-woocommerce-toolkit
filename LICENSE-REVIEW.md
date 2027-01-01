# License and release-readiness record

## License decision

With maintainer authorization, this project is licensed under the GNU General Public License, version 2 or (at your option) any later version: `GPL-2.0-or-later`.

- The complete license text is in the repository-root `LICENSE` file.
- Theme metadata and the WordPress.org readme declare the same license.
- This is a strong copyleft license. Distribution of covered modified/derived works carries source and same-license obligations under its terms.
- The repository is public. The maintainer explicitly authorized public release of this repository only; this does not authorize publishing or changing the visibility of any other repository.

## Release gates

Before creating a versioned release or submitting to a theme directory:

1. Complete a file-by-file provenance and third-party license review, including all code, fonts, icons, images, and other assets.
2. Run a final secret and personal-data scan on the exact release commit and package. Do not claim a clean scan unless its output is reviewed.
3. Complete runtime, accessibility, compatibility, and security testing on the declared supported WordPress, PHP, and WooCommerce versions.
4. Review the complete Theme Check report and resolve or document every warning.
5. Build the installable ZIP from a clean checkout and inspect its contents for development files, credentials, test fixtures, and unrelated material.
6. Verify installation, activation, update, rollback, and uninstall behavior on a disposable WordPress site.
7. Tag the exact tested commit and publish release notes that describe tested versions and known limitations.

A successful CI run is necessary but does not, by itself, establish security, full accessibility, or release readiness.

## Scope boundary

This repository contains generic storefront presentation. It must not absorb private Easy Bizy business rules, customer or supplier data, pricing and margin logic, partner-specific pricing, accounting, procurement, or multi-warehouse inventory workflows.

Do not change repository ownership or visibility, publish a versioned release, or submit to an external directory without a separate explicit publication instruction from the maintainer.
