<?php
get_header();
while ( have_posts() ) :
	the_post();
	$p = abaq_product_data( get_post() );
?>
  <section class="section product">
    <div class="wrap product-grid">
      <div class="qv-art" style="--tint:<?php echo esc_attr( $p['tint'] ); ?>">
        <?php if ( $p['photo'] ) : ?>
          <img src="<?php echo esc_url( $p['photo'] ); ?>" alt="<?php echo esc_attr( $p['name'] . '، زجاجة عطر (صورة مولّدة بالذكاء الاصطناعي)' ); ?>" width="640" height="800">
        <?php else : echo abaq_bottle_svg( $p, 'sp' ); endif; // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </div>
      <div class="qv-body">
        <span class="fam">عائلة <?php echo esc_html( $p['fam'] ); ?></span>
        <h1><?php echo esc_html( $p['name'] ); ?></h1>
        <ul class="pyr">
          <li><b>في البداية</b><?php echo esc_html( $p['notes'][0] ); ?></li>
          <li><b>في القلب</b><?php echo esc_html( $p['notes'][1] ); ?></li>
          <li><b>في الأثر</b><?php echo esc_html( $p['notes'][2] ); ?></li>
        </ul>
        <fieldset class="sizes" id="sizes">
          <?php foreach ( array( 30, 50, 100 ) as $k => $s ) : ?>
            <label><input type="radio" name="size" value="<?php echo (int) $s; ?>"<?php checked( 1, $k ); ?>><span><?php echo (int) $s; ?> مل<b><?php echo esc_html( abaq_money( $p['prices'][ $k ] ) ); ?></b></span></label>
          <?php endforeach; ?>
        </fieldset>
        <button class="btn" type="button" id="single-add" data-id="<?php echo esc_attr( $p['id'] ); ?>">أضيفي إلى الحقيبة</button>
        <p><a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>">العودة إلى كل العطور</a></p>
      </div>
    </div>
  </section>
<?php
endwhile;
get_footer();
