<?php
/**
 * Negaresh Moamelegar theme setup.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array(
		'primary' => 'منوی اصلی',
		'footer'  => 'منوی فوتر',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'negaresh-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );
