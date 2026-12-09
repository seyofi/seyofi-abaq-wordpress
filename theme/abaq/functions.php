<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' );
	add_image_size( 'abaq-card', 640, 800, true );
	register_nav_menus( array( 'primary' => 'القائمة الرئيسية' ) );
} );

/** Money, as the shop writes it. */
function abaq_money( $value ) {
	return number_format_i18n( (int) $value ) . ' ر.س';
}

/** Texts the owner edits under المظهر ← تخصيص ← نصوص المتجر. */
function abaq_texts() {
	return array(
		'notice'     => array( 'شريط التنبيه', 'متجر توضيحي: «عَبَق» ليس متجرًا حقيقيًا، وصوره مولّدة بالذكاء الاصطناعي.' ),
		'hero_title' => array( 'العنوان الرئيسي', 'رائحتكِ توقيعكِ' ),
		'hero_intro' => array( 'المقدمة', 'ثمانية عطور نسائية بتراكيب خفيفة أو عميقة، تصلكِ في علبة هدية مع عيّنة من عطرٍ آخر لتجربيه.' ),
		'free_ship'  => array( 'حد الشحن المجاني (ر.س)', '300' ),
	);
}
function abaq_text( $key ) {
	return get_theme_mod( 'abaq_' . $key, abaq_texts()[ $key ][1] );
}
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'abaq_texts', array( 'title' => 'نصوص المتجر', 'priority' => 30 ) );
	foreach ( abaq_texts() as $key => $def ) {
		$wp_customize->add_setting( 'abaq_' . $key, array( 'default' => $def[1], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'abaq_' . $key, array( 'section' => 'abaq_texts', 'label' => $def[0], 'type' => 'textarea' ) );
	}
} );

add_action( 'wp_head', function () {
	echo '<link rel="icon" href="data:,">' . "\n";
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'abaq-fonts', get_theme_file_uri( 'assets/fonts/fonts.css' ), array(), $v );
	wp_enqueue_style( 'abaq-base', get_theme_file_uri( 'assets/css/base.css' ), array( 'abaq-fonts' ), $v );
	wp_enqueue_style( 'abaq-theme', get_theme_file_uri( 'assets/css/theme.css' ), array( 'abaq-base' ), $v );
	wp_enqueue_script( 'abaq-kit', get_theme_file_uri( 'assets/js/kit.js' ), array(), $v, true );
	if ( is_front_page() ) {
		wp_enqueue_script( 'abaq-scene', get_theme_file_uri( 'assets/js/scene.js' ), array( 'abaq-kit' ), $v, true );
	}
	wp_enqueue_script( 'abaq-page', get_theme_file_uri( 'assets/js/page.js' ), array( 'abaq-kit' ), $v, true );
	$data = array(
		'products' => function_exists( 'abaq_products' ) ? abaq_products() : array(),
		'freeFrom' => (int) abaq_text( 'free_ship' ),
		'shipFee'  => 25,
	);
	wp_add_inline_script( 'abaq-page', 'window.ABAQ=' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ';', 'before' );
	// The design brings its own styles; WordPress block styles would override them.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 100 );

/** The bottle drawn in SVG, for a perfume that has no photograph yet. */
function abaq_bottle_svg( $p, $uid ) {
	$c1 = esc_attr( $p['c'][0] );
	$c2 = esc_attr( $p['c'][1] );
	return '<svg viewBox="0 0 120 170" aria-hidden="true" focusable="false"><defs>'
		. '<linearGradient id="l' . $uid . '" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="' . $c1 . '"/><stop offset="1" stop-color="' . $c2 . '"/></linearGradient>'
		. '<linearGradient id="b' . $uid . '" x1="0" x2="1"><stop offset="0" stop-color="#8A6226"/><stop offset=".4" stop-color="#E4C58A"/><stop offset="1" stop-color="#8A6226"/></linearGradient></defs>'
		. '<ellipse cx="60" cy="162" rx="40" ry="4.5" fill="#000" opacity=".16"/><rect x="42" y="12" width="36" height="30" rx="5" fill="url(#b' . $uid . ')"/>'
		. '<rect x="52" y="40" width="16" height="14" fill="url(#l' . $uid . ')"/><rect x="18" y="52" width="84" height="106" rx="14" fill="url(#l' . $uid . ')"/>'
		. '<rect x="34" y="82" width="52" height="52" rx="3" fill="#FFF7EA" opacity=".93"/></svg>';
}
