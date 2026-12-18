<?php
if (!defined('ABSPATH')) exit;
pz_page_open();
$t = is_category() ? single_cat_title('', false) : (is_search() ? 'Search results' : (is_tag() ? single_tag_title('', false) : 'News and Farming Guides'));
?>
<main id="main">
<section class="phero"><div class="wrap"><nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> › <a href="<?php echo esc_url(pz_blog_url()); ?>">News</a> › <span aria-current="page"><?php echo esc_html($t); ?></span></nav>
<p class="eyebrow">News</p><h1><?php echo esc_html($t); ?></h1><?php if (is_category() && category_description()) echo '<div class="sub">' . wp_kses_post(category_description()) . '</div>'; ?></div></section>
<section class="sec"><div class="wrap"><div class="grid c3 newsgrid"><?php pz_news_cards(); ?></div></div></section>
<section class="sec tight"><div class="wrap"><div class="join reveal"><div><h2>Join PANOG Remo</h2><p>Get the association's training, news and Fiesta updates first.</p></div><div class="btns"><a class="btn btn-green" href="<?php echo esc_url(home_url('/membership/')); ?>">Join PANOG Remo</a></div></div></div></section>
</main>
<?php pz_page_close();
