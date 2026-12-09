<?php
/**
 * Plugin Name: ABAQ Core (concept)
 * Description: The perfume product type, scent families and product fields used by the ABAQ concept store theme.
 * Version: 0.1.0
 * Author: Seyofi Intelligent Core
 * License: GPL-2.0-or-later
 * Text Domain: abaq-core
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'abaq_product', array(
		'labels'       => array(
			'name'          => 'العطور',
			'singular_name' => 'عطر',
			'add_new'       => 'إضافة عطر',
			'add_new_item'  => 'إضافة عطر جديد',
			'edit_item'     => 'تعديل العطر',
			'all_items'     => 'كل العطور',
			'menu_name'     => 'العطور',
		),
		'public'       => true,
		'has_archive'  => 'shop',
		'rewrite'      => array( 'slug' => 'perfume' ),
		'menu_icon'    => 'dashicons-art',
		'menu_position' => 5,
		'supports'     => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );
	register_taxonomy( 'abaq_family', 'abaq_product', array(
		'labels'       => array( 'name' => 'عائلات الرائحة', 'singular_name' => 'عائلة', 'menu_name' => 'العائلات' ),
		'public'       => true,
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'family' ),
		'show_in_rest' => true,
	) );
} );

/** The fields of one perfume: key => label. */
function abaq_fields() {
	return array(
		'p30'   => 'السعر 30 مل (ر.س)',
		'p50'   => 'السعر 50 مل (ر.س)',
		'p100'  => 'السعر 100 مل (ر.س)',
		'notes' => 'المكونات: ثلاثة أسطر (البداية، القلب، الأثر)',
		'tags'  => 'الوسوم مفصولة بفواصل (يومي، مناسبة، سهرة، منعش، ناعم، دافئ، خفيف، وسط، قوي)',
		'c1'    => 'لون السائل الأول',
		'c2'    => 'لون السائل الثاني',
		'tint'  => 'لون خلفية البطاقة',
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'abaq_fields', 'بيانات العطر', function ( $post ) {
		wp_nonce_field( 'abaq_save', 'abaq_nonce' );
		echo '<div style="display:grid;gap:12px;max-width:640px">';
		foreach ( abaq_fields() as $key => $label ) {
			$value = get_post_meta( $post->ID, '_abaq_' . $key, true );
			echo '<label style="display:grid;gap:4px"><span>' . esc_html( $label ) . '</span>';
			if ( 'notes' === $key ) {
				echo '<textarea name="abaq_' . esc_attr( $key ) . '" rows="3">' . esc_textarea( $value ) . '</textarea>';
			} else {
				echo '<input type="text" name="abaq_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
			}
			echo '</label>';
		}
		echo '</div>';
	}, 'abaq_product', 'normal', 'high' );
} );

add_action( 'save_post_abaq_product', function ( $post_id ) {
	if ( ! isset( $_POST['abaq_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['abaq_nonce'] ) ), 'abaq_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( abaq_fields() as $key => $label ) {
		$raw = isset( $_POST[ 'abaq_' . $key ] ) ? wp_unslash( $_POST[ 'abaq_' . $key ] ) : '';
		if ( in_array( $key, array( 'p30', 'p50', 'p100' ), true ) ) {
			$value = absint( $raw );
		} elseif ( in_array( $key, array( 'c1', 'c2', 'tint' ), true ) ) {
			$value = (string) sanitize_hex_color( $raw );
		} elseif ( 'notes' === $key ) {
			$value = sanitize_textarea_field( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_abaq_' . $key, $value );
	}
} );

/** One product as the page script and the templates read it. */
function abaq_product_data( $post ) {
	$post = get_post( $post );
	$get  = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, '_abaq_' . $key, true );
	};
	$notes = array_values( array_filter( array_map( 'trim', explode( "\n", (string) $get( 'notes' ) ) ) ) );
	$notes = array_pad( $notes, 3, '' );
	$terms = get_the_terms( $post->ID, 'abaq_family' );
	$photo = get_the_post_thumbnail_url( $post->ID, 'large' );
	return array(
		'id'     => $post->post_name,
		'name'   => get_the_title( $post ),
		'fam'    => $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '',
		'c'      => array( $get( 'c1' ) ?: '#C96F86', $get( 'c2' ) ?: '#F4C7CF' ),
		'tint'   => $get( 'tint' ) ?: '#F6DCE0',
		'prices' => array( (int) $get( 'p30' ), (int) $get( 'p50' ), (int) $get( 'p100' ) ),
		'notes'  => $notes,
		't'      => array_values( array_filter( array_map( 'trim', explode( ',', (string) $get( 'tags' ) ) ) ) ),
		'photo'  => $photo ? $photo : '',
		'url'    => get_permalink( $post ),
	);
}

/** All perfumes in the owner's order. */
function abaq_products() {
	$list = get_posts( array( 'post_type' => 'abaq_product', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	return array_map( 'abaq_product_data', $list );
}

register_activation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );
