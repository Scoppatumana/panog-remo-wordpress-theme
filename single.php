<?php
if (!defined('ABSPATH')) exit;
pz_page_open();
while (have_posts()) : the_post();
    $cat = pz_post_cat();
    $cn = $cat ? $cat->name : 'News';
    $words = str_word_count(wp_strip_all_tags(get_the_content()));
    $mins = max(1, (int) round($words / 220));
    $author = get_post_meta(get_the_ID(), 'pz_author', true) ?: 'PANOG Remo'; ?>
<main id="main">
<article class="post-page"><header class="post-head"><div class="wrap narrow">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> › <a href="<?php echo esc_url(pz_blog_url()); ?>">News</a> › <?php if ($cat) : ?><a href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cn); ?></a><?php else : ?><span><?php echo esc_html($cn); ?></span><?php endif; ?></nav>
<p class="meta"><span class="cat"><?php echo esc_html($cn); ?></span><span><?php echo esc_html(get_the_date('j M Y')); ?></span><span><?php echo (int) $mins; ?> min read</span><span>By <?php echo esc_html($author); ?></span></p>
<h1><?php the_title(); ?></h1></div></header>
<div class="wrap narrow">
<?php if (has_post_thumbnail()) : ?><figure class="post-feat"><?php the_post_thumbnail('full', ['fetchpriority' => 'high', 'loading' => false, 'decoding' => 'async', 'sizes' => '(max-width: 820px) 100vw, 780px']); ?></figure><?php endif; ?>
<div class="prose"><?php the_content(); ?></div>
<aside class="post-cta"><b>Farm poultry in Remo?</b><p>Join PANOG Remo for training, a stronger voice and the Egg &amp; Chicken Fiesta.</p><div class="btns"><a class="btn btn-yolk" href="<?php echo esc_url(home_url('/membership/')); ?>">Join PANOG Remo</a><a class="btn btn-ghost" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Get in Touch</a></div></aside>
</div></article>
<?php
    $rel = get_posts(['numberposts' => 3, 'post__not_in' => [get_the_ID()], 'category__in' => $cat ? [$cat->term_id] : [], 'post_status' => 'publish']);
    if (count($rel) < 3) $rel = array_merge($rel, get_posts(['numberposts' => 3 - count($rel), 'post__not_in' => array_merge([get_the_ID()], wp_list_pluck($rel, 'ID')), 'post_status' => 'publish']));
    if ($rel) : ?>
<section class="sec cream"><div class="wrap"><h2>More <?php echo esc_html(strtolower($cn)); ?></h2><div class="grid c3">
<?php foreach ($rel as $r) { $rc = pz_post_cat($r); printf('<a class="card linkcard" href="%s"><span class="cat">%s</span><h3>%s</h3><span class="tlink">Read the article</span></a>', esc_url(get_permalink($r)), esc_html($rc ? $rc->name : 'News'), esc_html(get_the_title($r))); } ?>
</div></div></section>
<?php endif; ?>
</main>
<?php endwhile;
pz_page_close();
