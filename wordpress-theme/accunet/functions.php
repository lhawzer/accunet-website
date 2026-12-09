<?php
/**
 * Accunet theme functions.
 *
 * @package Accunet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACCUNET_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function accunet_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Main menu (header)', 'accunet' ),
			'footer'  => __( 'Footer links', 'accunet' ),
		)
	);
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
 * Business details, editable in Appearance > Customize > Business Details.
 */
function accunet_defaults() {
	return array(
		'phone'   => '(084) 333 9035',
		'tel'     => '+63843339035',
		'address' => "Perkin St., Solariega, Talomo,\nDavao City, 8000 Davao del Sur",
		'hours'   => 'Opens 9:00 AM',
		'maps_q'  => 'Accunet Telecommunication Services, Perkin St, Solariega, Talomo, Davao City',
	);
}

/**
 * Get a business detail.
 *
 * @param string $key Setting key.
 * @return string
 */
function accunet_opt( $key ) {
	$defaults = accunet_defaults();
	$value    = get_theme_mod( 'accunet_' . $key, $defaults[ $key ] );
	return '' === trim( (string) $value ) ? $defaults[ $key ] : $value;
}

/** Phone link, e.g. tel:+63843339035 */
function accunet_tel_link() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', accunet_opt( 'tel' ) );
}

/** Google Maps directions link. */
function accunet_directions_url() {
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( accunet_opt( 'maps_q' ) );
}

/** Google Maps embed for the Contact page. */
function accunet_map_embed_url() {
	return 'https://www.google.com/maps?q=' . rawurlencode( accunet_opt( 'maps_q' ) ) . '&output=embed';
}

/**
 * Customizer: Business Details section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function accunet_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'accunet_business',
		array(
			'title'    => __( 'Business Details', 'accunet' ),
			'priority' => 30,
		)
	);
	$fields   = array(
		'phone'   => array( __( 'Phone number (as shown)', 'accunet' ), 'text' ),
		'tel'     => array( __( 'Phone number for tap-to-call (with country code, e.g. +63843339035)', 'accunet' ), 'text' ),
		'address' => array( __( 'Address', 'accunet' ), 'textarea' ),
		'hours'   => array( __( 'Office hours', 'accunet' ), 'text' ),
		'maps_q'  => array( __( 'Google Maps search (used for the map and Directions buttons)', 'accunet' ), 'text' ),
	);
	$defaults = accunet_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'accunet_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'accunet_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'accunet_business',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'accunet_customize_register' );

/**
 * URL of a page by its slug, falling back to /slug/.
 *
 * @param string $slug Page slug.
 * @return string
 */
function accunet_page_url( $slug ) {
	$template_map = array(
		'about'     => 'templates/template-about.php',
		'services'  => 'templates/template-services.php',
		'our-works' => 'templates/template-works.php',
		'careers'   => 'templates/template-careers.php',
		'contact'   => 'templates/template-contact.php',
	);
	$page = get_page_by_path( $slug );
	if ( ! $page && isset( $template_map[ $slug ] ) ) {
		// The page may have been renamed: find it by its template instead.
		$found = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => $template_map[ $slug ],
				'number'     => 1,
			)
		);
		$page  = $found ? $found[0] : null;
	}
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Page descriptions for search results, and the browser theme color and icon.
 */
function accunet_head_meta() {
	$descriptions = array(
		'templates/template-about.php'    => 'About Accunet Telecommunication Services, a telecommunications contractor based in Talomo, Davao City, working on telecom projects across Mindanao.',
		'templates/template-services.php' => 'Accunet services: technical site surveys, field team coordination, survey documentation and validation, and GPS tracking devices.',
		'templates/template-works.php'    => 'Photos of Accunet telecom projects across Mindanao: pole and tower installation, cell site work and civil works.',
		'templates/template-careers.php'  => 'Careers at Accunet Telecommunication Services: field and back-office roles in Davao City.',
		'templates/template-contact.php'  => 'Contact Accunet Telecommunication Services in Talomo, Davao City. Call ' . accunet_opt( 'phone' ) . '.',
	);
	$desc = '';
	if ( is_front_page() ) {
		$desc = 'Accunet Telecommunication Services is a telecommunications contractor in Talomo, Davao City, providing technical site surveys, field operations, survey documentation validation and GPS tracking devices.';
	} elseif ( is_page() ) {
		$tpl  = get_page_template_slug();
		$desc = isset( $descriptions[ $tpl ] ) ? $descriptions[ $tpl ] : '';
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
 * Menu items with the CSS class "cta" get the amber button style on their link,
 * and the current page link gets aria-current.
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function accunet_menu_link_atts( $atts, $item ) {
	if ( in_array( 'cta', (array) $item->classes, true ) ) {
		$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] . ' ' : '' ) . 'cta' );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'accunet_menu_link_atts', 10, 2 );

/**
 * Header menu used before a menu is set up in Appearance > Menus.
 */
function accunet_fallback_menu() {
	$items = array(
		array( home_url( '/' ), __( 'Home', 'accunet' ), is_front_page(), '' ),
		array( accunet_page_url( 'about' ), __( 'About', 'accunet' ), is_page_template( 'templates/template-about.php' ), '' ),
		array( accunet_page_url( 'services' ), __( 'Services', 'accunet' ), is_page_template( 'templates/template-services.php' ), '' ),
		array( accunet_page_url( 'our-works' ), __( 'Our Works', 'accunet' ), is_page_template( 'templates/template-works.php' ), '' ),
		array( accunet_page_url( 'careers' ), __( 'Careers', 'accunet' ), is_page_template( 'templates/template-careers.php' ), '' ),
		array( accunet_page_url( 'contact' ), __( 'Contact Us', 'accunet' ), is_page_template( 'templates/template-contact.php' ), 'cta' ),
	);
	echo '<ul class="menu" id="menu">';
	foreach ( $items as $i ) {
		printf(
			'<li><a href="%s"%s%s>%s</a></li>',
			esc_url( $i[0] ),
			$i[3] ? ' class="' . esc_attr( $i[3] ) . '"' : '',
			$i[2] ? ' aria-current="page"' : '',
			esc_html( $i[1] )
		);
	}
	echo '</ul>';
}

/**
 * Footer links used before a footer menu is set up.
 */
function accunet_fallback_footer_menu() {
	$items = array(
		home_url( '/' )                => __( 'Home', 'accunet' ),
		accunet_page_url( 'about' )     => __( 'About', 'accunet' ),
		accunet_page_url( 'services' )  => __( 'Services', 'accunet' ),
		accunet_page_url( 'our-works' ) => __( 'Our Works', 'accunet' ),
		accunet_page_url( 'careers' )   => __( 'Careers', 'accunet' ),
		accunet_page_url( 'contact' )   => __( 'Contact', 'accunet' ),
	);
	echo '<ul class="foot-links">';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * On activation: create the pages, set the home page and build the menus.
 * Existing pages and menus are left alone, so switching themes back and forth is safe.
 */
function accunet_activate() {
	$pages = array(
		'home'      => array( 'Home', '' ),
		'about'     => array( 'About', 'templates/template-about.php' ),
		'services'  => array( 'Services', 'templates/template-services.php' ),
		'our-works' => array( 'Our Works', 'templates/template-works.php' ),
		'careers'   => array( 'Careers', 'templates/template-careers.php' ),
		'contact'   => array( 'Contact', 'templates/template-contact.php' ),
	);
	$ids   = array();
	foreach ( $pages as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			if ( $p[1] && ! get_page_template_slug( $existing->ID ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $p[1] );
			}
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $p[0],
				'post_name'   => $slug,
				'post_content' => '',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
			if ( $p[1] ) {
				update_post_meta( $id, '_wp_page_template', $p[1] );
			}
		}
	}

	if ( 'page' !== get_option( 'show_on_front' ) && ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'primary' => array( 'Accunet Main Menu', array( 'Home' => 'home', 'About' => 'about', 'Services' => 'services', 'Our Works' => 'our-works', 'Careers' => 'careers', 'Contact Us' => 'contact' ) ),
		'footer'  => array( 'Accunet Footer Links', array( 'Home' => 'home', 'About' => 'about', 'Services' => 'services', 'Our Works' => 'our-works', 'Careers' => 'careers', 'Contact' => 'contact' ) ),
	);
	foreach ( $menus as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}
		$menu_obj = wp_get_nav_menu_object( $menu[0] );
		$menu_id  = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $menu_obj ) {
			$order = 1;
			foreach ( $menu[1] as $label => $slug ) {
				if ( empty( $ids[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $label,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $ids[ $slug ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $order++,
						'menu-item-classes'   => ( 'primary' === $location && 'contact' === $slug ) ? 'cta' : '',
					)
				);
			}
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'accunet_activate' );
