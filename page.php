<?php
if (!defined('ABSPATH')) exit;
pz_page_open();
while (have_posts()) : the_post(); ?>
<main id="main">
<section class="phero"><div class="wrap"><nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> › <span aria-current="page"><?php the_title(); ?></span></nav>
<h1><?php the_title(); ?></h1></div></section>
<section class="sec"><div class="wrap narrow prose"><?php the_content(); ?></div></section>
</main>
<?php endwhile;
pz_page_close();
