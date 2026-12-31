<?php get_header(); ?>
<main id="renda-main" class="renda-listing"><div class="renda-wrap">
<header class="renda-listing-head"><p class="renda-kicker">OUR CAPABILITIES</p><h1>خدمات <em>رندا</em></h1><p>استراتژی، طراحی، تولید و رشد در یک مسیر یکپارچه.</p></header>
<div class="renda-listing-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article class="renda-listing-card"><a href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?><div><h2><?php the_title(); ?></h2><?php the_excerpt(); ?><span>جزئیات خدمت ↗</span></div></a></article>
<?php endwhile; the_posts_pagination(); else : ?><p>هنوز خدمتی ثبت نشده است.</p><?php endif; ?></div>
</div></main><?php get_footer(); ?>