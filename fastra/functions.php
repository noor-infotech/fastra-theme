<?php
/**
 * Fastra theme functions and definitions.
 *
 * @package Fastra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FASTRA_VERSION', '1.1.0' );

/**
 * Theme setup.
 */
function fastra_setup() {
	load_theme_textdomain( 'fastra', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'fastra' ),
		'footer'  => __( 'Footer Menu', 'fastra' ),
	) );
}
add_action( 'after_setup_theme', 'fastra_setup' );

/**
 * Content width.
 */
function fastra_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'fastra_content_width', 800 );
}
add_action( 'after_setup_theme', 'fastra_content_width', 0 );

/**
 * Register widget areas.
 */
function fastra_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Sidebar', 'fastra' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Widgets shown beside posts and pages.', 'fastra' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer Widgets', 'fastra' ),
		'id'            => 'footer-1',
		'description'   => __( 'Widgets shown in the footer.', 'fastra' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'fastra_widgets_init' );

/**
 * Enqueue styles and scripts.
 */
function fastra_assets() {
	wp_enqueue_style( 'fastra-style', get_stylesheet_uri(), array(), FASTRA_VERSION );
	wp_enqueue_script( 'fastra-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), FASTRA_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fastra_assets' );

/**
 * Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function fastra_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'fastra_colors', array(
		'title'    => __( 'Theme Colors', 'fastra' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'fastra_primary_color', array(
		'default'           => '#0073aa',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'fastra_primary_color', array(
		'label'    => __( 'Primary Color', 'fastra' ),
		'section'  => 'fastra_colors',
		'settings' => 'fastra_primary_color',
	) ) );

	$wp_customize->add_section( 'fastra_layout', array(
		'title'    => __( 'Layout', 'fastra' ),
		'priority' => 31,
	) );
	$wp_customize->add_setting( 'fastra_container_width', array(
		'default'           => 1200,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'fastra_container_width', array(
		'label'       => __( 'Container Width (px)', 'fastra' ),
		'section'     => 'fastra_layout',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 800, 'max' => 1600, 'step' => 10 ),
	) );

	$wp_customize->add_section( 'fastra_footer', array(
		'title'    => __( 'Footer', 'fastra' ),
		'priority' => 32,
	) );
	$wp_customize->add_setting( 'fastra_footer_text', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'fastra_footer_text', array(
		'label'       => __( 'Footer Text', 'fastra' ),
		'description' => __( 'Leave empty for the default copyright line.', 'fastra' ),
		'section'     => 'fastra_footer',
		'type'        => 'text',
	) );

	$socials = array(
		'x'         => __( 'X (Twitter) URL', 'fastra' ),
		'github'    => __( 'GitHub URL', 'fastra' ),
		'instagram' => __( 'Instagram URL', 'fastra' ),
		'linkedin'  => __( 'LinkedIn URL', 'fastra' ),
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( 'fastra_social_' . $key, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'fastra_social_' . $key, array(
			'label'   => $label,
			'section' => 'fastra_footer',
			'type'    => 'url',
		) );
	}
}
add_action( 'customize_register', 'fastra_customize_register' );

/**
 * Apply customizer values as CSS variables.
 */
function fastra_customizer_css() {
	$primary   = get_theme_mod( 'fastra_primary_color', '#0073aa' );
	$container = absint( get_theme_mod( 'fastra_container_width', 1200 ) );
	$container = max( 800, min( 1600, $container ) );
	$css = sprintf(
		':root{--fastra-primary:%s;--fastra-container:%dpx;}',
		esc_attr( $primary ),
		$container
	);
	wp_add_inline_style( 'fastra-style', $css );
}
add_action( 'wp_enqueue_scripts', 'fastra_customizer_css', 20 );

/**
 * Excerpt length and read-more.
 */
function fastra_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'fastra_excerpt_length' );

function fastra_excerpt_more() {
	return ' &hellip;';
}
add_filter( 'excerpt_more', 'fastra_excerpt_more' );

/**
 * Post meta line (date, author, categories).
 */
function fastra_posted_meta() {
	$date = sprintf(
		'<time class="entry-date" datetime="%s">%s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	echo '<span class="posted-on">' . $date . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	printf(
		' <span class="byline">%s <a href="%s">%s</a></span>',
		esc_html__( 'by', 'fastra' ),
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
	$categories = get_the_category_list( ', ' );
	if ( $categories ) {
		echo ' <span class="cat-links">' . $categories . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated links.
	}
}
