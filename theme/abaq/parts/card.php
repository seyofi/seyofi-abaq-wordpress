<?php
/** One perfume card. Expects $args['p'] (abaq_product_data) and $args['i']. */
$p = $args['p'];
$i = (int) $args['i'];
?>
<li class="card" data-fam="<?php echo esc_attr( $p['fam'] ); ?>" data-reveal>
  <button class="tile" type="button" data-open="<?php echo esc_attr( $p['id'] ); ?>" style="--tint:<?php echo esc_attr( $p['tint'] ); ?>" aria-label="<?php echo esc_attr( 'عرض ' . $p['name'] ); ?>">
    <span class="fam"><?php echo esc_html( $p['fam'] ); ?></span>
    <?php if ( $p['photo'] ) : ?>
      <img src="<?php echo esc_url( $p['photo'] ); ?>" alt="<?php echo esc_attr( $p['name'] . '، زجاجة عطر (صورة مولّدة بالذكاء الاصطناعي)' ); ?>" loading="lazy" width="640" height="800">
    <?php else : ?>
      <?php echo abaq_bottle_svg( $p, 'c' . $i ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <?php endif; ?>
  </button>
  <h3><a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['name'] ); ?></a></h3>
  <p class="notes"><?php echo esc_html( $p['notes'][0] . '، ' . $p['notes'][1] ); ?></p>
  <div class="row"><span class="price"><small>من</small> <?php echo esc_html( abaq_money( $p['prices'][0] ) ); ?></span><button class="btn small" type="button" data-add="<?php echo esc_attr( $p['id'] ); ?>">أضيفي</button></div>
</li>
