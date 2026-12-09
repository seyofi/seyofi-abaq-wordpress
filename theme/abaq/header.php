<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#shop"><?php echo esc_html( 'انتقلي إلى العطور' ); ?></a>
<header class="top">
  <div class="wrap">
    <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . '، الرئيسية' ); ?>"><?php bloginfo( 'name' ); ?> <small>ABAQ</small></a>
    <nav class="nav" id="nav" aria-label="التنقل الرئيسي">
      <a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>">العطور</a>
      <a href="<?php echo esc_url( home_url( '/#guide' ) ); ?>">دليل الاختيار</a>
      <a href="<?php echo esc_url( home_url( '/#info' ) ); ?>">الشحن والاستبدال</a>
    </nav>
    <div class="tools">
      <button class="bag-btn" id="open-bag" type="button" aria-label="حقيبة التسوق">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
        <span class="count" id="bag-count">0</span>
      </button>
      <button class="menu" type="button" aria-expanded="false" aria-controls="nav" aria-label="القائمة"><span></span></button>
    </div>
  </div>
</header>
<main id="main">
