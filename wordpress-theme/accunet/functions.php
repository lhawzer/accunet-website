<?php
/**
 * Accunet block theme functions.
 *
 * @package Accunet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACCUNET_VERSION', '2.0.0' );

/**
 * Theme setup.
 */
function accunet_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/css/editor.css' ) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'accunet_setup' );

/**
 * Styles and scripts.
 */
function accunet_assets() {
	wp_enqueue_style( 'accunet-style', get_stylesheet_uri(), array(), ACCUNET_VERSION );
	wp_enqueue_script( 'accunet-script', get_theme_file_uri( 'assets/js/script.js' ), array(), ACCUNET_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'accunet_assets' );

/**
 * Pattern category for the page layouts.
 */
function accunet_pattern_category() {
	register_block_pattern_category( 'accunet', array( 'label' => __( 'Accunet pages', 'accunet' ) ) );
}
add_action( 'init', 'accunet_pattern_category' );

/**
 * URL of a page by its slug, falling back to /slug/.
 *
 * @param string $slug Page slug.
 * @return string
 */
function accunet_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Page descriptions for search results, and the browser theme color and icon.
 */
function accunet_head_meta() {
	$descriptions = array(
		'about'     => 'About Accunet Telecommunication Services, a telecommunications contractor based in Talomo, Davao City, working on telecom projects across Mindanao.',
		'services'  => 'Accunet services: technical site surveys, field team coordination, survey documentation and validation, and GPS tracking devices.',
		'our-works' => 'Photos of Accunet telecom projects across Mindanao: pole and tower installation, cell site work and civil works.',
		'careers'   => 'Careers at Accunet Telecommunication Services: field and back-office roles in Davao City.',
		'contact'   => 'Contact Accunet Telecommunication Services in Talomo, Davao City. Call (084) 333 9035.',
	);
	$desc = '';
	if ( is_front_page() ) {
		$desc = 'Accunet Telecommunication Services is a telecommunications contractor in Talomo, Davao City, providing technical site surveys, field operations, survey documentation validation and GPS tracking devices.';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$desc = isset( $descriptions[ $slug ] ) ? $descriptions[ $slug ] : '';
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#0b2a4a">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_attr( "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230b2a4a'/%3E%3Cpath d='M32 14 L44 50 H38 L32 30 L26 50 H20 Z' fill='%23ffb020'/%3E%3Ccircle cx='32' cy='14' r='4' fill='%2300c2d1'/%3E%3C/svg%3E" ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'accunet_head_meta', 1 );

/**
 * Block markup of one of the theme's page patterns, with its links filled in.
 *
 * @param string $name Pattern file name without .php.
 * @return string
 */
function accunet_pattern_markup( $name ) {
	$file = get_theme_file_path( 'patterns/' . $name . '.php' );
	if ( ! file_exists( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( ob_get_clean() );
}

/**
 * On activation: create the six pages with their content, set the home page
 * and build the menu. Pages that already have content are left alone.
 */
function accunet_activate() {
	$pages = array(
		'home'      => array( 'Home', 'page-home' ),
		'about'     => array( 'About', 'page-about' ),
		'services'  => array( 'Services', 'page-services' ),
		'our-works' => array( 'Our Works', 'page-works' ),
		'careers'   => array( 'Careers', 'page-careers' ),
		'contact'   => array( 'Contact', 'page-contact' ),
	);
	$ids   = array();
	$fresh = array();

	// First make sure every page exists, so links between pages resolve.
	foreach ( $pages as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			if ( '' === trim( $existing->post_content ) ) {
				$fresh[] = $slug;
			}
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $p[0],
				'post_name'   => $slug,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
			$fresh[]      = $slug;
		}
	}

	// Then fill in the designed content and the full-width template.
	foreach ( $fresh as $slug ) {
		wp_update_post(
			array(
				'ID'           => $ids[ $slug ],
				'post_content' => wp_slash( accunet_pattern_markup( $pages[ $slug ][1] ) ),
			)
		);
		update_post_meta( $ids[ $slug ], '_wp_page_template', 'page-sections' );
	}

	if ( 'page' !== get_option( 'show_on_front' ) && ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	// Menu used by the header and the footer links.
	$nav_id = (int) get_option( 'accunet_nav_id' );
	if ( ! $nav_id || ! get_post( $nav_id ) ) {
		$labels = array(
			'home'      => 'Home',
			'about'     => 'About',
			'services'  => 'Services',
			'our-works' => 'Our Works',
			'careers'   => 'Careers',
			'contact'   => 'Contact Us',
		);
		$links  = '';
		foreach ( $labels as $slug => $label ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			$attrs = array(
				'label' => $label,
				'type'  => 'page',
				'id'    => $ids[ $slug ],
				'url'   => get_permalink( $ids[ $slug ] ),
				'kind'  => 'post-type',
			);
			if ( 'contact' === $slug ) {
				$attrs['className'] = 'cta';
			}
			$links .= '<!-- wp:navigation-link ' . wp_json_encode( $attrs ) . ' /-->' . "\n";
		}
		$nav_id = wp_insert_post(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_title'   => 'Accunet Menu',
				'post_content' => wp_slash( $links ),
			)
		);
		if ( $nav_id && ! is_wp_error( $nav_id ) ) {
			update_option( 'accunet_nav_id', $nav_id );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'accunet_activate' );
