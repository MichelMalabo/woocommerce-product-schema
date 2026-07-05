# WooCommerce Product Schema

**Adds comprehensive Schema.org structured data (JSON-LD) to WooCommerce products for improved SEO and rich snippets.**

[![WordPress Compatibility](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)](https://wordpress.org)
[![WooCommerce Compatibility](https://img.shields.io/badge/WooCommerce-5.0%2B-purple.svg)](https://woocommerce.com)
[![PHP Compatibility](https://img.shields.io/badge/PHP-7.0%2B-green.svg)](https://php.net)
[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](https://www.gnu.org/licenses/gpl-2.0)

## Description

This plugin automatically adds Schema.org Product structured data (JSON-LD) to your WooCommerce product pages. Search engines use this data to understand your products better and display rich snippets in search results, potentially increasing click-through rates and visibility.

### Supported Product Types

- ✅ **Simple Products** - Basic products with single price and SKU
- ✅ **Variable Products** - Products with multiple variations, each with individual offers
- ✅ **Grouped Products** - Products that are a collection of simple products
- ✅ **External/Affiliate Products** - Products sold on other websites
- ✅ **Downloadable Products** - Digital products with download links
- ✅ **Virtual Products** - Services or digital products without shipping

### Features

- 🚀 **Zero Configuration** - Simply activate and it works
- 📊 **Complete Schema Data** - Includes name, description, image, price, availability, SKU, and more
- 🔄 **Variable Products Support** - Shows price range and individual variation offers
- 💰 **Sale Pricing** - Properly structured price specifications for sale items
- ⭐ **Ratings & Reviews** - Automatically includes aggregate ratings if available
- 🔧 **Extensible** - Filter hooks for custom modifications
- 🎯 **SEO Friendly** - Properly formatted JSON-LD compliant with Schema.org standards
- ⚡ **Performance Optimized** - Lightweight with minimal database queries
- 🌍 **Internationalization Ready** - Fully translatable

## Requirements

- **WordPress:** 5.0 or higher
- **WooCommerce:** 5.0 or higher
- **PHP:** 7.0 or higher

## Installation

### Standard Installation (WordPress Admin)

1. Download the plugin zip file
2. Go to **Plugins → Add New** in your WordPress admin
3. Click **Upload Plugin** and select the zip file
4. Click **Install Now** and then **Activate**

### Manual Installation

1. Upload the `woocommerce-product-schema` folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** menu in WordPress

### Via Composer

```bash
composer require your-vendor/woocommerce-product-schema