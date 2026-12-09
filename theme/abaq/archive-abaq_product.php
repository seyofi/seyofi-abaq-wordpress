<?php
get_header();
$products = function_exists( 'abaq_products' ) ? abaq_products() : array();
?>
  <section class="section shop" id="shop"><div class="wrap">
    <h1 data-reveal>كل العطور</h1>
    <p class="count-line" id="shown" aria-live="polite"></p>
    <ul class="grid" id="grid"><?php foreach ( $products as $i => $p ) { get_template_part( 'parts/card', null, array( 'p' => $p, 'i' => $i ) ); } ?></ul>
  </div></section>
<?php get_footer();
