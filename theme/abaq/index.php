<?php get_header(); ?>
<section class="section"><div class="wrap">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article><h1><?php the_title(); ?></h1><div class="prose"><?php the_content(); ?></div></article>
<?php endwhile; else : ?>
  <h1>لا يوجد محتوى هنا</h1><p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة إلى المتجر</a></p>
<?php endif; ?>
</div></section>
<?php get_footer();
