<?php
/**
 * Plugin Name: WooCommerce Product Schema
 * Plugin URI:  https://github.com/MichelMalabo/woocommerce-product-schema
 * Description: Adds comprehensive Schema.org structured data (JSON-LD) to WooCommerce products for improved SEO and rich snippets.
 * Version:     1.0.0
 * Author:      Michel Malabo
 * Author URI:  https://michelmalabo.com
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wc-product-schema
 * Domain Path: /languages
 * Requires Plugins: woocommerce
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main class for WooCommerce Product Schema plugin
 */
final class WC_Product_Schema {

    /**
     * The single instance of the class.
     *
     * @var WC_Product_Schema
     */
    protected static $instance = null;

    /**
     * Main instance.
     *
     * @return WC_Product_Schema
     */
    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     */
    private function init_hooks() {
        // Only run on product pages
        add_action( 'wp_head', array( $this, 'render_product_schema' ), 10 );
    }

    /**
     * Render product schema on single product pages.
     */
    public function render_product_schema() {
        // Only run on single product pages
        if ( ! is_product() ) {
            return;
        }

        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        // Generate schema based on product type
        $schema_data = $this->get_product_schema( $product );

        if ( empty( $schema_data ) ) {
            return;
        }

        // Output the schema
        printf(
            '<!-- WooCommerce Product Schema -->' . "\n" .
            '<script type="application/ld+json">%s</script>' . "\n",
            wp_json_encode( $schema_data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT )
        );
    }

    /**
     * Get product schema data.
     *
     * @param WC_Product $product Product object.
     * @return array Schema data.
     */
    private function get_product_schema( $product ) {
        $schema = array(
            '@context' => 'https://schema.org/',
            '@type'    => 'Product',
            'name'     => $this->get_safe_string( $product->get_name() ),
            'description' => $this->get_safe_string( $this->get_product_description( $product ) ),
            'image'    => $this->get_product_image_url( $product ),
            'url'      => $product->get_permalink(),
            'sku'      => $product->get_sku(),
        );

        // Add product-specific data based on type
        if ( $product->is_type( 'simple' ) ) {
            $schema = array_merge( $schema, $this->get_simple_product_data( $product ) );
        } elseif ( $product->is_type( 'variable' ) ) {
            $schema = array_merge( $schema, $this->get_variable_product_data( $product ) );
        } elseif ( $product->is_type( 'grouped' ) ) {
            $schema = array_merge( $schema, $this->get_grouped_product_data( $product ) );
        } elseif ( $product->is_type( 'external' ) ) {
            $schema = array_merge( $schema, $this->get_external_product_data( $product ) );
        }

        // Add downloadable product data if applicable
        if ( $product->is_downloadable() ) {
            $schema = array_merge( $schema, $this->get_downloadable_product_data( $product ) );
        }

        // Add review/rating data if available
        if ( $product->get_review_count() > 0 ) {
            $schema['aggregateRating'] = array(
                '@type'       => 'AggregateRating',
                'ratingValue' => $product->get_average_rating(),
                'reviewCount' => $product->get_review_count(),
            );
        }

        return apply_filters( 'wc_product_schema_data', $schema, $product );
    }

    /**
     * Get data for simple products.
     *
     * @param WC_Product $product Product object.
     * @return array Schema data.
     */
    private function get_simple_product_data( $product ) {
        $currency = get_woocommerce_currency();

        $offer = array(
            '@type'         => 'Offer',
            'priceCurrency' => $currency,
            'price'         => (string) $product->get_price(),
            'availability'  => $this->get_availability_schema( $product ),
            'url'           => $product->get_permalink(),
            'sku'           => $product->get_sku(),
        );

        // Add sale price if applicable
        if ( $product->is_on_sale() ) {
            $offer['priceSpecification'] = array(
                '@type'      => 'UnitPriceSpecification',
                'priceType'  => 'https://schema.org/ListPrice',
                'price'      => (string) $product->get_regular_price(),
                'priceCurrency' => $currency,
            );
        }

        return array( 'offers' => $offer );
    }

    /**
     * Get data for variable products.
     *
     * @param WC_Product_Variable $product Product object.
     * @return array Schema data.
     */
    private function get_variable_product_data( $product ) {
        $currency = get_woocommerce_currency();
        $variations = $product->get_available_variations();
        $min_price = $product->get_variation_price( 'min', true );
        $max_price = $product->get_variation_price( 'max', true );

        $data = array(
            'offerCount' => count( $variations ),
            'offers'     => array()
        );

        // Add aggregate offer if there are variations
        if ( ! empty( $variations ) ) {
            $data['offers'][] = array(
                '@type'      => 'AggregateOffer',
                'offerCount' => count( $variations ),
                'lowPrice'   => (string) $min_price,
                'highPrice'  => (string) $max_price,
                'priceCurrency' => $currency,
                'availability' => 'https://schema.org/InStock',
            );
        }

        // Add individual variation offers
        foreach ( $variations as $variation_data ) {
            $variation = wc_get_product( $variation_data['variation_id'] );
            if ( ! $variation ) {
                continue;
            }

            $offer = array(
                '@type'         => 'Offer',
                'sku'           => $variation->get_sku(),
                'price'         => (string) $variation_data['display_price'],
                'priceCurrency' => $currency,
                'availability'  => $variation->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url'           => $variation->get_permalink(),
            );

            // Add attributes
            $attributes = array();
            foreach ( $variation->get_attributes() as $name => $value ) {
                $taxonomy = str_replace( 'attribute_', '', $name );
                $label = wc_attribute_label( $taxonomy );
                $attributes[] = $label . ': ' . $value;
            }

            if ( ! empty( $attributes ) ) {
                $offer['name'] = $this->get_safe_string( implode( ' - ', $attributes ) );
            }

            // Add sale price if applicable
            if ( $variation->is_on_sale() ) {
                $offer['priceSpecification'] = array(
                    '@type'      => 'UnitPriceSpecification',
                    'priceType'  => 'https://schema.org/ListPrice',
                    'price'      => (string) $variation->get_regular_price(),
                    'priceCurrency' => $currency,
                );
            }

            $data['offers'][] = $offer;
        }

        return $data;
    }

    /**
     * Get data for grouped products.
     *
     * @param WC_Product_Grouped $product Product object.
     * @return array Schema data.
     */
    private function get_grouped_product_data( $product ) {
        $currency = get_woocommerce_currency();
        $children = $product->get_children();

        $offers = array();
        foreach ( $children as $child_id ) {
            $child = wc_get_product( $child_id );
            if ( ! $child ) {
                continue;
            }

            $offers[] = array(
                '@type'         => 'Offer',
                'name'          => $this->get_safe_string( $child->get_name() ),
                'priceCurrency' => $currency,
                'price'         => (string) $child->get_price(),
                'availability'  => $this->get_availability_schema( $child ),
                'url'           => $child->get_permalink(),
                'sku'           => $child->get_sku(),
            );
        }

        return array( 'offers' => $offers );
    }

    /**
     * Get data for external products.
     *
     * @param WC_Product_External $product Product object.
     * @return array Schema data.
     */
    private function get_external_product_data( $product ) {
        $currency = get_woocommerce_currency();

        $offer = array(
            '@type'         => 'Offer',
            'priceCurrency' => $currency,
            'price'         => (string) $product->get_price(),
            'url'           => $product->get_product_url(),
            'sku'           => $product->get_sku(),
        );

        return array( 'offers' => $offer );
    }

    /**
     * Get downloadable product data.
     *
     * @param WC_Product $product Product object.
     * @return array Schema data.
     */
    private function get_downloadable_product_data( $product ) {
        $data = array(
            'isDownloadable' => true,
        );

        // Add download files if available
        $downloads = $product->get_downloads();
        if ( ! empty( $downloads ) ) {
            $files = array();
            foreach ( $downloads as $download ) {
                $files[] = array(
                    '@type' => 'Download',
                    'name'  => $this->get_safe_string( $download->get_name() ),
                    'file'  => $download->get_file(),
                );
            }
            $data['downloads'] = $files;
        }

        return $data;
    }

    /**
     * Get product description.
     *
     * @param WC_Product $product Product object.
     * @return string Product description.
     */
    private function get_product_description( $product ) {
        $description = $product->get_short_description();
        
        if ( empty( $description ) ) {
            $description = $product->get_description();
        }

        return strip_tags( $description );
    }

    /**
     * Get product image URL.
     *
     * @param WC_Product $product Product object.
     * @return string Image URL.
     */
    private function get_product_image_url( $product ) {
        $image_id = $product->get_image_id();
        
        if ( $image_id ) {
            $image = wp_get_attachment_image_src( $image_id, 'large' );
            if ( $image ) {
                return $image[0];
            }
        }

        return '';
    }

    /**
     * Get availability schema string.
     *
     * @param WC_Product $product Product object.
     * @return string Schema availability URL.
     */
    private function get_availability_schema( $product ) {
        if ( ! $product->is_in_stock() ) {
            return 'https://schema.org/OutOfStock';
        } elseif ( $product->is_on_backorder() ) {
            return 'https://schema.org/BackOrder';
        } else {
            return 'https://schema.org/InStock';
        }
    }

    /**
     * Get safe string for JSON output.
     *
     * @param string $string String to sanitize.
     * @return string Sanitized string.
     */
    private function get_safe_string( $string ) {
        return wp_kses_decode_entities( strip_tags( html_entity_decode( $string ) ) );
    }
}

/**
 * Initialize the plugin.
 */
function WC_Product_Schema() {
    return WC_Product_Schema::instance();
}

// Start the plugin
add_action( 'plugins_loaded', 'WC_Product_Schema' );