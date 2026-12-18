<?php
if (!defined('ABSPATH')) exit;
pz_use('news');
pz_page_open();
?>
<main id="main">
<section class="phero"><?php pz_img('new001'); ?><div class="wrap"><nav aria-label="Breadcrumb" class="crumbs"><a href="/">Home</a> › <span aria-current="page">News</span></nav>
<p class="eyebrow"><?php pz('new002'); ?></p><h1><?php pz('new003'); ?></h1><p class="sub"><?php pz('new004'); ?></p></div></section>
<section class="sec"><div class="wrap"><?php pz_news_filters(); ?><div class="grid c3 newsgrid"><?php pz_news_cards(); ?></div></div></section>
<section class="sec tight"><div class="wrap"><div class="join reveal"><div><h2><?php pz('new005'); ?></h2><p><?php pz('new006'); ?></p></div><div class="btns"><a class="btn btn-green" href="/membership/"><?php pz('new007'); ?></a></div></div></div></section>
<?php pz_extra(); ?>
</main>
<?php pz_page_close(); ?>
