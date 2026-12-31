# Security Policy

## Supported versions

Security fixes are currently accepted for the latest code on the `main` branch. No older release series is designated as supported yet.

## Reporting a vulnerability

Please do not publish exploitable vulnerability details in a public issue or pull request.

Use GitHub's private vulnerability reporting feature for this repository if it is enabled. If private reporting is unavailable, contact the repository maintainer through the contact method listed on the maintainer's GitHub profile and request a private security-reporting channel.

Include:
- A concise description of the affected component and impact.
- Reproduction steps or a minimal proof of concept that does not expose real user data.
- The affected commit, WordPress/PHP/WooCommerce versions, and relevant configuration.
- Any suggested mitigation, if known.

Do not include passwords, API keys, customer data, production database dumps, or other secrets in a report.

## Project security boundaries

This is a WordPress theme focused on presentation. Authentication, authorization, payment processing, pricing, supplier integrations, and other business-critical workflows should remain in appropriately maintained plugins or services.

A successful automated test run is not a security audit. Security reports are reviewed by the maintainer; no response-time SLA is currently promised.
