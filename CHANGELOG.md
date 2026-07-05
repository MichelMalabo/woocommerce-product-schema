# Changelog

All notable changes to the WooCommerce Product Schema plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-06-22

### Added
- Initial plugin release
- Support for all WooCommerce product types (Simple, Variable, Grouped, External, Downloadable, Virtual)
- Schema.org Product structured data generation
- Variable product variations with individual offers
- Aggregate offer for variable products with price range
- AggregateRating integration for products with reviews
- Price specification for sale items
- Filter hook `wc_product_schema_data` for customization
- Internationalization support (i18n)
- WordPress plugin standards compliance
- Comprehensive documentation
- Installation and usage instructions

### Security
- Proper output escaping for all user-provided data
- Sanitization of product data before output

## [Unreleased]

### Planned Features
- [ ] Admin settings page for customization
- [ ] Support for BreadcrumbList schema
- [ ] Support for ProductReview schema
- [ ] Support for Question/FAQ schema
- [ ] WP-CLI commands for testing
- [ ] Additional filter hooks for advanced customization
- [ ] Schema validation tool
- [ ] Support for GTIN, MPN, and other product identifiers