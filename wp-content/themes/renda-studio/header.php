<?php
if (!defined('ABSPATH')) exit;
?><!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="rd-skip" href="#renda-main">رفتن به محتوای اصلی</a>
<header class="rd-header"><div class="rd-container rd-header-inner">
<a class="rd-logo" href="<?php echo esc_url(home_url('/')); ?>"><span class="rd-logo-mark">R<span>.</span></span><span class="rd-logo-word">RENDA<small>STUDIO</small></span></a>
<button class="rd-menu-toggle" type="button" aria-expanded="false" aria-controls="rd-primary-nav"><i></i><i></i><i></i><span class="screen-reader-text">منو</span></button>
<nav id="rd-primary-nav" class="rd-nav" aria-label="منوی اصلی"><?php if(has_nav_menu('primary')) { wp_nav_menu(['theme_location'=>'primary','container'=>false,'menu_class'=>'rd-menu','fallback_cb'=>false]); } else { ?><ul class="rd-menu"><li><a href="<?php echo esc_url(home_url('/')); ?>">خانه</a></li><li><a href="<?php echo esc_url(home_url('/services/')); ?>">خدمات</a></li><li><a href="<?php echo esc_url(home_url('/portfolio/')); ?>">نمونه‌کارها</a></li><li><a href="<?php echo esc_url(home_url('/news/')); ?>">دیدگاه‌ها</a></li><li><a href="<?php echo esc_url(home_url('/about/')); ?>">درباره ما</a></li></ul><?php } ?></nav>
<a class="rd-header-cta" href="<?php echo esc_url(home_url('/contact/')); ?>">شروع همکاری <span>↗</span></a>
</div></header>