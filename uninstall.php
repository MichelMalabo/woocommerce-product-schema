<?php
/**
 * Plugin uninstall script
 *
 * @package WC_Product_Schema
 */

// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Clean up any plugin options
// Delete plugin options if they exist
delete_option( 'wc_product_schema_version' );

// Delete any transient data
global $wpdb;
$wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_wc_product_schema_%'" );
$wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_timeout_wc_product_schema_%'" );