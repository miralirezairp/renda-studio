<?php
/**
 * Plugin Name: Renda Core
 * Description: Core content types for Renda Studio: services and portfolio.
 * Version: 1.0.0
 * Author: Renda Studio
 * Text Domain: renda-core
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function renda_core_register_content() {
	register_post_type( 'renda_service', array(
		'labels' => array( 'name' => 'خدمات رندا', 'singular_name' => 'خدمت', 'add_new_item' => 'افزودن خدمت', 'edit_item' => 'ویرایش خدمت', 'all_items' => 'همه خدمات' ),
		'public' => true, 'has_archive' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-screenoptions',
		'rewrite' => array( 'slug' => 'services' ), 'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_post_type( 'renda_portfolio', array(
		'labels' => array( 'name' => 'نمونه‌کارهای رندا', 'singular_name' => 'نمونه‌کار', 'add_new_item' => 'افزودن نمونه‌کار', 'edit_item' => 'ویرایش نمونه‌کار', 'all_items' => 'همه نمونه‌کارها' ),
		'public' => true, 'has_archive' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-format-gallery',
		'rewrite' => array( 'slug' => 'portfolio' ), 'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'renda_portfolio_category', array( 'renda_portfolio' ), array(
		'labels' => array( 'name' => 'دسته‌بندی نمونه‌کارها', 'singular_name' => 'دسته نمونه‌کار' ),
		'public' => true, 'hierarchical' => true, 'show_in_rest' => true, 'rewrite' => array( 'slug' => 'portfolio-category' ),
	) );
}
add_action( 'init', 'renda_core_register_content' );
register_activation_hook( __FILE__, function(){ renda_core_register_content(); flush_rewrite_rules(); } );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
