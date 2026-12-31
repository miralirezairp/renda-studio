<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="renda-skip" href="#renda-main">رفتن به محتوای اصلی</a>
<header class="renda-header">
 <div class="renda-wrap renda-header-inner">
  <a class="renda-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><b>R</b><span>RENDA<small>STUDIO</small></span></a>
  <button class="renda-toggle" aria-expanded="false" aria-controls="renda-nav" type="button"><i></i><i></i><i></i><span class="screen-reader-text">باز کردن منو</span></button>
  <nav id="renda-nav" class="renda-nav" aria-label="منوی اصلی">
  <?php if ( has_nav_menu( 'primary' ) ) { wp_nav_menu( array( 'theme_location'=>'primary', 'container'=>false, 'menu_class'=>'renda-menu', 'fallback_cb'=>false ) ); } else { ?>
   <ul class="renda-menu">
    <li><a href="<?php echo esc_url( home_url('/') ); ?>">خانه</a></li>
    <li><a href="<?php echo esc_url( home_url('/services/') ); ?>">خدمات</a></li>
    <li><a href="<?php echo esc_url( home_url('/portfolio/') ); ?>">نمونه‌کارها</a></li>
    <li><a href="<?php echo esc_url( home_url('/academy/') ); ?>">آکادمی</a></li>
    <li><a href="<?php echo esc_url( home_url('/about/') ); ?>">درباره رندا</a></li>
   </ul><?php } ?>
  </nav>
  <a class="renda-contact-link" href="<?php echo esc_url( home_url('/contact/') ); ?>">شروع یک پروژه <span>↗</span></a>
 </div>
</header>
