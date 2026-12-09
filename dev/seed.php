<?php
/** Demonstration only: fills a fresh WordPress with ABAQ's eight demonstration perfumes. */
require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

if ( get_posts( array( 'post_type' => 'abaq_product', 'numberposts' => 1 ) ) ) {
	return;
}
foreach ( array( 1, 2, 3 ) as $default ) { // WordPress's own sample post and pages
	wp_delete_post( $default, true );
}

// slug, name, family, liquid colours, card tint, prices (30/50/100 ml), notes, tags
$perfumes = array(
	array( 'dawn', 'وردة الفجر', 'زهرية', '#C96F86', '#F4C7CF', '#F6DCE0', array( 189, 269, 399 ), array( 'بتلات الورد الدمشقي', 'ياسمين وفاوانيا', 'مسك أبيض' ), 'يومي,مناسبة,ناعم,وسط' ),
	array( 'jasmine', 'غيم الياسمين', 'زهرية', '#B8A3D6', '#F2E4F7', '#ECE3F2', array( 179, 259, 379 ), array( 'برغموت ونيرولي', 'ياسمين سمبك', 'خشب الأرز' ), 'يومي,ناعم,خفيف' ),
	array( 'oud', 'عود المساء', 'شرقية', '#7A2E3A', '#E0A46B', '#F0D9C4', array( 229, 329, 489 ), array( 'زعفران وهيل', 'عود وورد', 'عنبر وفانيليا' ), 'سهرة,مناسبة,دافئ,قوي' ),
	array( 'amber', 'عنبر ناعم', 'شرقية', '#B8691F', '#F1CE8A', '#F5E3C2', array( 209, 299, 439 ), array( 'قرفة وبرتقال', 'عنبر وعسل', 'باتشولي وفانيليا' ), 'مناسبة,سهرة,دافئ,وسط' ),
	array( 'sandal', 'خشب الصندل', 'خشبية', '#7C5A3B', '#E7CCA6', '#EADBC6', array( 199, 289, 419 ), array( 'فلفل وردي', 'صندل كريمي', 'مسك وخشب الأرز' ), 'يومي,مناسبة,دافئ,وسط' ),
	array( 'sidr', 'سدر وحليب', 'خشبية', '#8FA28A', '#EEF0D9', '#E3E8D6', array( 179, 259, 379 ), array( 'حليب وتين', 'زهر السدر', 'خشب أبيض' ), 'يومي,ناعم,خفيف' ),
	array( 'citrus', 'حمضيات الصباح', 'منعشة', '#E39A2D', '#FBE7A5', '#FBEBC4', array( 149, 219, 329 ), array( 'برتقال ويوسفي', 'نيرولي وشاي أخضر', 'مسك خفيف' ), 'يومي,منعش,خفيف' ),
	array( 'sea', 'هواء البحر', 'منعشة', '#4E9CA8', '#D6EFEF', '#D9ECEC', array( 159, 229, 339 ), array( 'ملح بحري وليمون', 'ريحان وأوراق البنفسج', 'خشب طافٍ' ), 'يومي,منعش,وسط' ),
);
$images = get_theme_root() . '/abaq/assets/img/';

foreach ( $perfumes as $i => $p ) {
	list( $slug, $name, $family, $c1, $c2, $tint, $prices, $notes, $tags ) = $p;
	$id = wp_insert_post( array(
		'post_type'    => 'abaq_product',
		'post_status'  => 'publish',
		'post_title'   => $name,
		'post_name'    => $slug,
		'post_excerpt' => 'عطر من عائلة ' . $family . ': ' . $notes[0] . '، ' . $notes[1] . '.',
		'menu_order'   => $i,
	) );
	$meta = array( 'p30' => $prices[0], 'p50' => $prices[1], 'p100' => $prices[2], 'notes' => implode( "\n", $notes ), 'tags' => $tags, 'c1' => $c1, 'c2' => $c2, 'tint' => $tint );
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, '_abaq_' . $key, wp_slash( $value ) );
	}
	wp_set_object_terms( $id, array( $family ), 'abaq_family' );

	$file = $images . 'p-' . $slug . '.jpg';
	if ( file_exists( $file ) ) {
		$tmp = wp_tempnam( 'p-' . $slug . '.jpg' );
		copy( $file, $tmp );
		$attachment = media_handle_sideload( array( 'name' => 'p-' . $slug . '.jpg', 'tmp_name' => $tmp ), $id, $name );
		if ( ! is_wp_error( $attachment ) ) {
			set_post_thumbnail( $id, $attachment );
		}
	}
}

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
flush_rewrite_rules( false );
