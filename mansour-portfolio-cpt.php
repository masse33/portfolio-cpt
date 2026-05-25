<?php
/**
 * Plugin Name:       Portfolio CPT
 * Plugin URI:        https://github.com/mansour-ndiaye/portfolio-cpt
 * Description:       Registers a custom "Project" post type with meta fields, saves them via save_post, and exposes a REST endpoint.
 * Version:           1.0.0
 * Author:            Mansour Ndiaye
 * Author URI:        https://github.com/mansour-ndiaye
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       portfolio-cpt
 * Requires at least: 6.0
 * Requires PHP:      8.0
 *
 * @package PortfolioCPT
 */

defined( 'ABSPATH' ) || exit;

define( 'PCPT_VERSION',  '1.0.0' );
define( 'PCPT_DIR',      plugin_dir_path( __FILE__ ) );
define( 'PCPT_URL',      plugin_dir_url( __FILE__ ) );

require_once PCPT_DIR . 'includes/class-post-type.php';
require_once PCPT_DIR . 'includes/class-meta-box.php';
require_once PCPT_DIR . 'includes/class-rest-endpoint.php';

/**
 * Bootstrap all plugin components.
 */
function pcpt_init(): void {
	PortfolioCPT\Post_Type::register();
	PortfolioCPT\Meta_Box::register();
	PortfolioCPT\Rest_Endpoint::register();
}
add_action( 'init', 'pcpt_init' );
