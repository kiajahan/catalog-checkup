<?php
/**
 * Plugin Name:       Catalog Checkup for WooCommerce
 * Description:       Finds products that lose sales: no price, a buy button with no link, a sale price that is not lower, no image, no category, wrong stock status and more. Reads only your own WooCommerce data; it never visits any website.
 * Version:           1.7.3
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Kiamars Jahangiry
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       catalog-checkup
 * Domain Path:       /languages
 * WC requires at least: 8.0
 * WC tested up to:   11.3
 *
 * @package CatalogCheckup
 */

defined( 'ABSPATH' ) || exit;

define( 'CATALOGCHECKUP_VERSION', '1.7.3' );
define( 'CATALOGCHECKUP_FILE', __FILE__ );
define( 'CATALOGCHECKUP_DIR', plugin_dir_path( __FILE__ ) );
define( 'CATALOGCHECKUP_URL', plugin_dir_url( __FILE__ ) );

require_once CATALOGCHECKUP_DIR . 'includes/class-catalogcheckup-rules.php';
require_once CATALOGCHECKUP_DIR . 'includes/class-catalogcheckup-check.php';
require_once CATALOGCHECKUP_DIR . 'includes/class-catalogcheckup-admin.php';

// Declare compatibility with WooCommerce High-Performance Order Storage (the plugin does not touch orders).
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return; // WordPress itself says that WooCommerce is needed (Requires Plugins).
		}
		CATALOGCHECKUP_Check::init();
		CATALOGCHECKUP_Admin::init();
	}
);

// GitHub edition: start.
// Loads the bundled translations (e.g. Persian). tools/build-zip.py --wporg leaves this part and
// the languages folder out, because wordpress.org delivers translations itself.
add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'catalog-checkup', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);
// GitHub edition: end.
