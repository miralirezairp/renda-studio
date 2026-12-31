<?php get_header(); ?>
<main id="renda-main" class="renda-listing"><div class="renda-wrap">
<header class="renda-listing-head"><p class="renda-kicker">SELECTED WORK</p><h1>نمونه‌کارهای <em>رندا</em></h1><p>پروژه‌ها و تجربه‌هایی که ایده را به اثر تبدیل کرده‌اند.</p></header>
<div class="renda-listing-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article class="renda-listing-card"><a href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?><div><h2><?php the_title(); ?></h2><?php if ( has_excerpt() ) { the_excerpt(); } ?><span>مشاهده پروژه ↗</span></div></a></article>
<?php endwhile; the_posts_pagination(); else : ?><p>هنوز نمونه‌کاری منتشر نشده است.</p><?php endif; ?></div>
</div></main><?php get_footer(); ?>