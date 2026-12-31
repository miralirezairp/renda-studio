<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'RENDA_STUDIO_VERSION', '1.0.0' );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'renda-studio-main', get_stylesheet_directory_uri() . '/assets/css/main.css', array(), RENDA_STUDIO_VERSION );
	wp_enqueue_script( 'renda-studio-main', get_stylesheet_directory_uri() . '/assets/js/main.js', array(), RENDA_STUDIO_VERSION, true );
}, 30 );

add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'primary' => __( 'Renda Primary Menu', 'renda-studio' ),
		'footer'  => __( 'Renda Footer Menu', 'renda-studio' ),
	) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
} );

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'renda-studio-site';
	return $classes;
} );
