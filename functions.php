<?php
/**
 * PANOG Remo theme. Custom design, no page builder.
 * Page text and photos are edited in Pages > Edit (the "Page content" box);
 * phone, email and address in Settings > PANOG Settings; news in Posts.
 */
if (!defined('ABSPATH')) exit;
define('PZ_T', get_template_directory_uri());
define('PZ_DIR', get_template_directory());

/* ---------------- setup ---------------- */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    register_nav_menus(['primary' => 'Main menu (header)', 'footer' => 'Footer: Explore links']);
});
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'rest_output_link_wp_head');
/* block-editor styles are only needed where block content is shown (posts, extra sections) */
add_action('wp', function () {
    if (is_admin() || is_singular('post') || pz_has_extra()) return;
    remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
    remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
    remove_action('wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles');
    remove_action('wp_head', 'wp_print_auto_sizes_contain_css_fix', 1);
});

add_action('wp_enqueue_scripts', function () {
    $css = PZ_DIR . '/assets/css/site.css';
    $js = PZ_DIR . '/assets/js/site.js';
    // inline the stylesheet: no render-blocking CSS request
    $c = (string) file_get_contents($css);
    $c = str_replace(['url(../', "url('../", 'url("../'], ['url(' . PZ_T . '/assets/', "url('" . PZ_T . '/assets/', 'url("' . PZ_T . '/assets/'], $c);
    wp_register_style('pz-site', false, [], filemtime($css));
    wp_enqueue_style('pz-site');
    wp_add_inline_style('pz-site', $c);
    wp_enqueue_script('pz-site', PZ_T . '/assets/js/site.js', [], filemtime($js), ['in_footer' => true, 'strategy' => 'defer']);
    wp_add_inline_script('pz-site', 'window.PZ=' . wp_json_encode(['phone' => pz_opt('phone')]) . ';', 'before');
    if (!is_singular('post') && !pz_has_extra()) {
        foreach (['wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles'] as $h) wp_dequeue_style($h);
    }
}, 20);

add_action('wp_head', function () {
    echo '<meta name="theme-color" content="#0F3D1E">' . "\n";
    echo '<link rel="preload" href="' . esc_url(PZ_T . '/assets/fonts/lexend-latin-var.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
    if (!has_site_icon()) {
        echo '<link rel="icon" type="image/png" href="' . esc_url(PZ_T . '/assets/img/logo/favicon.png') . '"><link rel="apple-touch-icon" href="' . esc_url(PZ_T . '/assets/img/logo/apple-touch-icon.png') . '">' . "\n";
    }
    if (is_front_page()) {
        $s = pz_slide_src('hero1');
        printf('<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n", esc_url($s['src']), esc_attr($s['srcset']));
    }
}, 2);

/* Google tag (Site Kit): load after the first interaction (or 10 s), so analytics never slows the first paint */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if ($handle === 'google_gtagjs' && !is_admin()) return str_replace(' src=', ' data-pzdelay=', $tag);
    return $tag;
}, 20, 3);
add_action('wp_footer', function () {
    echo "<script>(function(){var d=0;function go(){if(d)return;d=1;document.querySelectorAll('script[data-pzdelay]').forEach(function(s){var n=document.createElement('script');n.async=true;n.src=s.getAttribute('data-pzdelay');document.head.appendChild(n);});}['scroll','touchstart','pointerdown','mousemove','keydown'].forEach(function(e){addEventListener(e,go,{once:true,passive:true});});})();</script>\n";
}, 99);

/* ---------------- site settings (Settings > PANOG Settings) ---------------- */
function pz_defaults() {
    return ['phone' => '+234 802 297 2434', 'email' => 'panogremo@gmail.com',
        'address' => 'Shop 40, Sagamu Modern Shopping Complex, Ijoku, Sagamu, Ogun State',
        'area' => 'Ijoku, Sagamu, Ogun State', 'notify_email' => 'panogremo@gmail.com'];
}
function pz_opt($k) {
    static $o = null;
    if ($o === null) $o = wp_parse_args(array_filter((array) get_option('pz_settings', [])), pz_defaults());
    if ($k === 'tel') {
        $d = preg_replace('/\D/', '', $o['phone']);
        if (strpos($d, '0') === 0) $d = '234' . substr($d, 1);
        return '+' . $d;
    }
    return isset($o[$k]) ? $o[$k] : '';
}
add_action('admin_menu', function () {
    add_options_page('PANOG website settings', 'PANOG Settings', 'manage_options', 'pz-settings', 'pz_settings_page');
});
add_action('admin_init', function () {
    register_setting('pz_settings', 'pz_settings', ['sanitize_callback' => function ($in) {
        $out = [];
        foreach (pz_defaults() as $k => $d) {
            $v = isset($in[$k]) ? trim(wp_unslash($in[$k])) : '';
            $out[$k] = in_array($k, ['email', 'notify_email'], true) ? sanitize_email($v) : sanitize_text_field($v);
        }
        return $out;
    }]);
});
function pz_settings_page() {
    $o = wp_parse_args(array_filter((array) get_option('pz_settings', [])), pz_defaults());
    $labels = ['phone' => 'Phone / WhatsApp number (shown everywhere on the site)', 'email' => 'Public email address',
        'address' => 'Secretariat address', 'area' => 'Short location (top bar)', 'notify_email' => 'Send website form messages to'];
    echo '<div class="wrap"><h1>PANOG website settings</h1><p>These details appear in the header, footer, contact sections and buttons across the whole website.</p><form method="post" action="options.php">';
    settings_fields('pz_settings');
    echo '<table class="form-table">';
    foreach ($labels as $k => $l) {
        printf('<tr><th><label for="pz-%1$s">%2$s</label></th><td><input class="regular-text" id="pz-%1$s" name="pz_settings[%1$s]" value="%3$s"></td></tr>', esc_attr($k), esc_html($l), esc_attr($o[$k]));
    }
    echo '</table>';
    submit_button();
    echo '</form></div>';
}

/* ---------------- page fields ---------------- */
$GLOBALS['pz_f'] = [];
function pz_fields($key) {
    static $c = [];
    if (!isset($c[$key])) {
        $f = PZ_DIR . "/fields/$key.json";
        $m = [];
        if (file_exists($f)) foreach ((array) json_decode(file_get_contents($f), true) as $x) $m[$x['key']] = $x;
        $c[$key] = $m;
    }
    return $c[$key];
}
function pz_use($key) { $GLOBALS['pz_f'] = pz_fields($key); }
function pz_pid() {
    if (is_home() && !is_front_page()) return (int) get_option('page_for_posts');
    if (is_front_page() && get_option('show_on_front') === 'page') return (int) get_option('page_on_front');
    return (int) get_queried_object_id();
}
function pz_tokens($s) {
    return strtr((string) $s, ['{phone}' => esc_html(pz_opt('phone')), '{tel}' => esc_attr(pz_opt('tel')), '{email}' => esc_html(pz_opt('email')),
        '{address}' => esc_html(pz_opt('address')), '{years}' => (string) (gmdate('Y') - 2002), '{T}' => PZ_T]);
}
function pz_val($k) {
    $pid = pz_pid();
    $v = $pid ? get_post_meta($pid, 'pz_' . $k, true) : '';
    if ($v === '' || $v === false) $v = isset($GLOBALS['pz_f'][$k]) ? $GLOBALS['pz_f'][$k]['default'] : '';
    return $v;
}
function pz($k, $html = true) {
    $v = pz_tokens(pz_val($k));
    if (!$html) { echo esc_attr(trim(wp_strip_all_tags($v))); return; }
    echo $v; // defaults are theme code; saved values pass wp_kses_post on save
}
function pz_default_alt($f) { return preg_match('/alt="([^"]*)"/', $f['default'], $m) ? html_entity_decode($m[1]) : ''; }
function pz_img($k) {
    $f = isset($GLOBALS['pz_f'][$k]) ? $GLOBALS['pz_f'][$k] : null;
    if (!$f) return;
    $id = (int) get_post_meta(pz_pid(), 'pz_' . $k, true);
    if ($id && wp_attachment_is_image($id)) {
        $a = isset($f['attrs']) ? $f['attrs'] : [];
        $attr = ['decoding' => 'async', 'sizes' => isset($a['sizes']) ? $a['sizes'] : '(max-width: 900px) 100vw, 50vw'];
        if (!empty($a['class'])) $attr['class'] = is_array($a['class']) ? implode(' ', $a['class']) : $a['class'];
        if (!empty($a['fetchpriority'])) { $attr['fetchpriority'] = 'high'; $attr['loading'] = false; } else $attr['loading'] = 'lazy';
        if (!empty($a['style'])) $attr['style'] = $a['style'];
        if (get_post_meta($id, '_wp_attachment_image_alt', true) === '') $attr['alt'] = pz_default_alt($f);
        echo wp_get_attachment_image($id, 'full', false, $attr);
        return;
    }
    echo pz_tokens($f['default']);
}
function pz_slide_src($k) {
    $f = pz_fields('home');
    $f = isset($f[$k]) ? $f[$k] : ['default' => 'hall-audience-2024', 'pos' => '50% 50%'];
    $pid = (int) get_option('page_on_front');
    $id = $pid ? (int) get_post_meta($pid, 'pz_' . $k, true) : 0;
    if ($id && wp_attachment_is_image($id)) {
        return ['src' => wp_get_attachment_image_url($id, 'large'), 'srcset' => (string) wp_get_attachment_image_srcset($id, 'full'), 'pos' => '50% 50%'];
    }
    $b = PZ_T . '/assets/img/photos/' . $f['default'];
    $ss = [];
    foreach ([480, 640, 768, 960, 1200, 1440, 1920] as $w) $ss[] = $b . ($w === 1920 ? '' : "-$w") . ".webp {$w}w";
    return ['src' => "$b-1200.webp", 'srcset' => implode(', ', $ss), 'pos' => $f['pos']];
}
function pz_hero_json() {
    $o = [];
    foreach (['hero1', 'hero2', 'hero3', 'hero4'] as $k) if (isset($GLOBALS['pz_f'][$k])) $o[] = pz_slide_src($k);
    return wp_json_encode($o);
}
function pz_hero_first() {
    $s = pz_slide_src('hero1');
    printf('<img class="on" src="%s" srcset="%s" sizes="100vw" alt="" width="1200" height="800" fetchpriority="high" decoding="async" style="object-position:%s">',
        esc_url($s['src']), esc_attr($s['srcset']), esc_attr($s['pos']));
}
function pz_has_extra() {
    if (!is_page() && !is_front_page() && !is_home()) return false;
    return trim((string) get_post_meta(pz_pid(), 'pz_extra', true)) !== '';
}
function pz_extra() {
    $v = trim((string) get_post_meta(pz_pid(), 'pz_extra', true));
    if ($v === '') return;
    echo '<section class="sec pz-extra"><div class="wrap narrow prose">' . apply_filters('the_content', $v) . '</div></section>';
}

/* ---------------- news ---------------- */
function pz_blog_url() { $p = (int) get_option('page_for_posts'); return $p ? get_permalink($p) : home_url('/blog/'); }
function pz_post_cat($p = null) {
    $c = get_the_category($p);
    foreach ($c as $x) if ($x->slug !== 'uncategorized') return $x;
    return $c ? $c[0] : null;
}
function pz_card($p, $tag = 'h3') {
    $u = get_permalink($p);
    $cat = pz_post_cat($p);
    $cn = $cat ? $cat->name : 'News';
    $img = has_post_thumbnail($p)
        ? get_the_post_thumbnail($p, 'medium_large', ['alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 1000px) 100vw, 33vw'])
        : '<img src="' . esc_url(PZ_T . '/assets/img/photos/egg-display-2025-768.webp') . '" alt="" width="768" height="548" loading="lazy" decoding="async">';
    printf('<article class="card img post reveal" data-cat="%1$s"><a class="ph" href="%2$s" tabindex="-1" aria-hidden="true">%3$s</a><div class="body"><p class="meta"><span class="cat">%4$s</span><span>%5$s</span></p><%6$s%7$s><a href="%2$s">%8$s</a></%6$s><a class="tlink" href="%2$s">Read the article</a></div></article>',
        esc_attr($cn), esc_url($u), $img, esc_html($cn), esc_html(get_the_date('j M Y', $p)), $tag, $tag === 'h2' ? ' class="h3"' : '', esc_html(get_the_title($p)));
}
function pz_latest_cards($n = 3) {
    foreach (get_posts(['numberposts' => $n, 'post_status' => 'publish']) as $p) pz_card($p, 'h3');
}
function pz_news_cards() {
    if (have_posts()) { while (have_posts()) { the_post(); pz_card(get_post(), 'h2'); } }
    else echo '<p>No articles yet.</p>';
}
function pz_news_filters() {
    $cats = get_categories(['hide_empty' => true, 'exclude' => [get_option('default_category')]]);
    if (count($cats) < 2) return;
    echo '<div class="filters" role="toolbar" aria-label="Filter articles"><button type="button" data-c="all" aria-pressed="true">All</button>';
    foreach ($cats as $c) printf('<button type="button" data-c="%1$s" aria-pressed="false">%2$s</button>', esc_attr($c->name), esc_html($c->name));
    echo '</div>';
}
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && ($q->is_home() || $q->is_category() || $q->is_tag())) $q->set('posts_per_page', 60);
});
add_filter('the_content', function ($c) {
    if (!is_singular('post') || !in_the_loop()) return $c;
    if (preg_match('/^\s*<h2[^>]*>(.*?)<\/h2>/s', $c, $m)) {
        $n = function ($s) { $s = html_entity_decode(wp_strip_all_tags($s), ENT_QUOTES, 'UTF-8'); $s = str_replace(['’', '‘', '“', '”'], ["'", "'", '"', '"'], $s); return strtolower(trim(preg_replace('/\s+/u', ' ', $s))); };
        if ($n($m[1]) === $n(get_the_title())) $c = substr($c, strlen($m[0]));
    }
    return preg_replace('#(?<!<div class="tbl">)<table#', '<div class="tbl"><table', str_replace('</table>', '</table></div>', $c));
}, 20);

/* ---------------- header / footer ---------------- */
function pz_ico($n, $cls = 'ico') {
    $I = [
        'phone' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/>',
        'mail' => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
        'pin' => '<path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
    ];
    return '<svg class="' . esc_attr($cls) . '" viewBox="0 0 24 24" aria-hidden="true">' . $I[$n] . '</svg>';
}
function pz_default_nav() {
    return [['Home', home_url('/')], ['About Us', home_url('/about-us/')], ['What We Do', home_url('/our-services/')], ['Membership', home_url('/membership/')],
        ['Egg & Chicken Fiesta', home_url('/egg-and-chicken-fiesta/')], ['Gallery', home_url('/gallery/')], ['News', home_url('/blog/')], ['Contact', home_url('/contact-us/')]];
}
function pz_nav_items($loc) {
    $locs = get_nav_menu_locations();
    if (!empty($locs[$loc])) {
        $items = wp_get_nav_menu_items($locs[$loc]);
        if ($items) {
            $o = [];
            foreach ($items as $i) if (!$i->menu_item_parent) $o[] = [$i->title, $i->url];
            if ($o) return $o;
        }
    }
    $d = pz_default_nav();
    if ($loc === 'footer') { array_shift($d); $d[] = ['Partners & Exhibitors', home_url('/partners/')]; }
    return $d;
}
function pz_nav_html($loc) {
    $path = trailingslashit(wp_parse_url(home_url(add_query_arg([])), PHP_URL_PATH) ?: '/');
    $req = trailingslashit(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
    $o = '';
    foreach (pz_nav_items($loc) as $it) {
        $p = trailingslashit(wp_parse_url($it[1], PHP_URL_PATH) ?: '/');
        $cur = ($p === $req) || (is_singular('post') && $p === trailingslashit(wp_parse_url(pz_blog_url(), PHP_URL_PATH)));
        $o .= sprintf('<a href="%s"%s>%s</a>', esc_url($it[1]), $cur ? ' aria-current="page"' : '', esc_html(html_entity_decode($it[0])));
    }
    return $o;
}
function pz_page_open() {
    ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); $nav = pz_nav_html('primary'); $tel = esc_attr(pz_opt('tel')); $ph = esc_html(pz_opt('phone')); $em = esc_html(pz_opt('email')); $logo = esc_url(PZ_T . '/assets/img/logo/pan-remo-emblem-56.webp'); $logo2 = esc_url(PZ_T . '/assets/img/logo/pan-remo-emblem-112.webp'); $home = esc_url(home_url('/')); $mem = esc_url(home_url('/membership/')); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="topbar"><div class="wrap">
<a href="tel:<?php echo $tel; ?>"><?php echo pz_ico('phone') . $ph; ?></a>
<a class="mail" href="mailto:<?php echo $em; ?>"><?php echo pz_ico('mail') . $em; ?></a>
<span class="addr"><?php echo pz_ico('pin') . esc_html(pz_opt('area')); ?></span>
</div></div>
<header class="hdr"><div class="wrap">
<a class="brand" href="<?php echo $home; ?>"><img src="<?php echo $logo; ?>" srcset="<?php echo $logo; ?> 1x, <?php echo $logo2; ?> 2x" alt="PANOG Remo, Poultry Association of Nigeria, Remo Zone: home" width="44" height="56"></a>
<nav class="nav" aria-label="Main"><?php echo $nav; ?></nav>
<a class="btn btn-yolk cta" href="<?php echo $mem; ?>">Join PANOG Remo</a>
<button type="button" class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="drawer"><span></span></button>
</div></header>
<div class="drawer" id="drawer" aria-hidden="true"><div class="scrim"></div><div class="panel" role="dialog" aria-label="Menu">
<button type="button" class="close" aria-label="Close menu">×</button>
<nav aria-label="Mobile"><?php echo $nav; ?></nav>
<a class="btn btn-yolk" href="<?php echo $mem; ?>">Join PANOG Remo</a>
<a class="btn btn-ghost" href="tel:<?php echo $tel; ?>"><?php echo pz_ico('phone'); ?>Call the Secretariat</a>
<p class="meta"><?php echo $ph; ?><br><?php echo $em; ?><br><?php echo esc_html(pz_opt('address')); ?></p>
</div></div>
<?php
}
function pz_page_close() {
    $tel = esc_attr(pz_opt('tel')); $ph = esc_html(pz_opt('phone')); $em = esc_html(pz_opt('email'));
    $quick = '';
    foreach (pz_nav_items('footer') as $it) $quick .= sprintf('<li><a href="%s">%s</a></li>', esc_url($it[1]), esc_html(html_entity_decode($it[0])));
    ?>
<footer class="ftr"><div class="wrap">
<div class="cols">
<div><a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(PZ_T . '/assets/img/logo/pan-remo-emblem-56.webp'); ?>" srcset="<?php echo esc_url(PZ_T . '/assets/img/logo/pan-remo-emblem-112.webp'); ?> 2x" alt="" width="44" height="56" loading="lazy"><span><b>PANOG Remo</b><small>Poultry Association of Nigeria · Remo Zone</small></span></a>
<p style="margin-top:18px">The voice of poultry farmers in Sagamu, Ikenne and Remo North since 2002. Part of the Poultry Association of Nigeria, Ogun State Chapter.</p></div>
<div><h2 class="fh">Explore</h2><ul><?php echo $quick; ?></ul></div>
<div><h2 class="fh">Get involved</h2><ul><li><a href="<?php echo esc_url(home_url('/membership/')); ?>">Join PANOG Remo</a></li><li><a href="<?php echo esc_url(home_url('/egg-and-chicken-fiesta/#notify')); ?>">5th Fiesta: get notified</a></li><li><a href="<?php echo esc_url(home_url('/contact-us/?topic=exhibit')); ?>">Exhibit or sponsor</a></li><li><a href="https://panog.org.ng" rel="noopener">PANOG Ogun State</a></li></ul></div>
<div><h2 class="fh">Secretariat</h2><ul><li><a href="tel:<?php echo $tel; ?>"><?php echo $ph; ?></a></li><li><a href="mailto:<?php echo $em; ?>"><?php echo $em; ?></a></li><li><?php echo esc_html(pz_opt('address')); ?></li></ul></div>
</div>
<div class="bottom"><span>© <?php echo esc_html(gmdate('Y')); ?> Poultry Association of Nigeria, Ogun State Chapter, Remo Zone. All rights reserved.</span><span><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a></span></div>
</div></footer>
<?php wp_footer(); ?>
</body></html>
<?php
}

/* ---------------- old URLs -> new homes (301) ---------------- */
add_action('template_redirect', function () {
    $map = ['our-executives' => '/about-us/#leadership', 'chicken-and-egg-fiesta-event-registration' => '/egg-and-chicken-fiesta/#notify',
        'about' => '/about-us/', 'what-we-do' => '/our-services/', 'contact' => '/contact-us/', 'news' => '/blog/'];
    $p = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if (isset($map[$p])) { wp_safe_redirect(home_url($map[$p]), 301); exit; }
}, 1);

/* ---------------- forms -> email + Enquiries list ---------------- */
add_action('init', function () {
    register_post_type('pz_enquiry', ['labels' => ['name' => 'Form enquiries', 'singular_name' => 'Enquiry', 'menu_name' => 'Enquiries', 'edit_item' => 'View enquiry'],
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 25, 'menu_icon' => 'dashicons-email-alt',
        'supports' => ['title', 'editor'], 'capability_type' => 'post', 'map_meta_cap' => true, 'capabilities' => ['create_posts' => 'do_not_allow']]);
});
add_action('rest_api_init', function () {
    register_rest_route('pz/v1', '/form', ['methods' => 'POST', 'callback' => 'pz_form_submit', 'permission_callback' => '__return_true']);
});
function pz_form_submit(WP_REST_Request $r) {
    $p = $r->get_body_params();
    if (!empty($p['website'])) return ['ok' => true, 'msg' => 'Thank you.'];
    // only accept posts sent from this website, by a real page view (bots usually post instantly or cross-site)
    $host = wp_parse_url(home_url(), PHP_URL_HOST);
    $org = $r->get_header('origin') ?: $r->get_header('referer');
    if ($org && wp_parse_url($org, PHP_URL_HOST) !== $host) return new WP_REST_Response(['ok' => false, 'msg' => 'Please send the form from our website.'], 403);
    $t = isset($p['_t']) ? (int) $p['_t'] : 0;
    if (!$t || (time() - $t) < 3 || (time() - $t) > 86400) return new WP_REST_Response(['ok' => false, 'msg' => 'Please wait a moment and send the form again.'], 400);
    foreach (['name', 'phone', 'message'] as $fk) if (isset($p[$fk]) && preg_match('#https?://|<a\s|\[url#i', (string) $p[$fk]) && $fk !== 'message') return ['ok' => true, 'msg' => 'Thank you.'];
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $tk = 'pz_rl_' . md5($ip);
    $n = (int) get_transient($tk);
    $err = function ($m, $c = 400) { return new WP_REST_Response(['ok' => false, 'msg' => $m], $c); };
    if ($n >= 6) return $err('Too many messages from your connection. Please call or WhatsApp ' . pz_opt('phone') . '.', 429);
    set_transient($tk, $n + 1, 15 * MINUTE_IN_SECONDS);
    $kind = isset($p['form']) ? sanitize_key($p['form']) : 'contact';
    if (!in_array($kind, ['contact', 'membership', 'notify'], true)) $kind = 'contact';
    $name = isset($p['name']) ? sanitize_text_field($p['name']) : '';
    $phone = isset($p['phone']) ? sanitize_text_field($p['phone']) : '';
    if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 7) return $err('Please enter your name and a phone number we can reach you on.');
    if (empty($p['consent'])) return $err('Please tick the box to agree to be contacted.');
    $lab = ['name' => 'Name', 'phone' => 'Phone (WhatsApp)', 'email' => 'Email', 'who' => 'I am a', 'topic' => 'About', 'farm' => 'Farm or business name',
        'location' => 'Farm location', 'business' => 'Type of business', 'flock' => 'Flock size', 'message' => 'Message'];
    $lines = [];
    foreach ($p as $k => $v) {
        if (in_array($k, ['form', 'website', 'consent', '_t'], true) || !preg_match('/^[a-z0-9_-]{1,30}$/', $k)) continue;
        if (is_array($v)) $v = implode(', ', $v);
        $v = sanitize_textarea_field(mb_substr((string) $v, 0, 2000));
        if ($v === '') continue;
        $lines[] = (isset($lab[$k]) ? $lab[$k] : ucfirst(str_replace(['_', '-'], ' ', $k))) . ': ' . $v;
    }
    $kn = ['contact' => 'Contact message', 'membership' => 'Membership request', 'notify' => 'Fiesta: notify me'][$kind];
    $title = "$kn – $name ($phone)";
    wp_insert_post(['post_type' => 'pz_enquiry', 'post_status' => 'private', 'post_title' => $title, 'post_content' => implode("\n", $lines)]);
    $h = [];
    if (!empty($p['email']) && is_email($p['email'])) $h[] = 'Reply-To: ' . $name . ' <' . sanitize_email($p['email']) . '>';
    wp_mail(pz_opt('notify_email'), '[PANOG Remo website] ' . $title, implode("\n", $lines) . "\n\nSent from the website form at " . home_url('/') . "\nA copy is saved in WordPress under Enquiries.", $h);
    $msg = ['contact' => "Thank you. Your message has reached the PANOG Remo secretariat. We'll get back to you soon.",
        'membership' => "Thank you. Your request has reached the PANOG Remo secretariat. We'll call or WhatsApp you soon.",
        'notify' => "Thank you. We'll let you know as soon as the date for the 5th Egg & Chicken Fiesta is announced."][$kind];
    return ['ok' => true, 'msg' => $msg];
}

/* ---------------- admin: "Page content" editor ---------------- */
function pz_slug_map() {
    return ['about-us' => 'about', 'our-services' => 'whatwedo', 'contact-us' => 'contact', 'membership' => 'membership', 'egg-and-chicken-fiesta' => 'fiesta',
        'gallery' => 'gallery', 'partners' => 'partners', 'privacy-policy' => 'privacy'];
}
function pz_key_for_post($post) {
    if (!$post || !isset($post->post_type) || $post->post_type !== 'page') return '';
    if ((int) get_option('page_on_front') === (int) $post->ID) return 'home';
    if ((int) get_option('page_for_posts') === (int) $post->ID) return 'news';
    $t = get_page_template_slug($post);
    if (preg_match('/^tpl-(\w+)\.php$/', (string) $t, $m)) return $m[1];
    if ($t === 'page.php' || $t === 'default-plain') return '';
    if ($post->post_name === '2026-edition' && $post->post_parent && get_post_field('post_name', $post->post_parent) === 'egg-and-chicken-fiesta') return 'fiesta2026';
    if (!$post->post_parent) { $m = pz_slug_map(); if (isset($m[$post->post_name])) return $m[$post->post_name]; }
    return '';
}
add_filter('template_include', function ($t) {
    if (is_page() && !is_front_page() && !is_home()) {
        $k = pz_key_for_post(get_queried_object());
        if ($k && !in_array($k, ['home', 'news'], true) && file_exists(PZ_DIR . "/tpl-$k.php")) return PZ_DIR . "/tpl-$k.php";
    }
    return $t;
}, 99);
add_filter('use_block_editor_for_post', function ($use, $post) { return pz_key_for_post($post) ? false : $use; }, 50, 2);
add_action('load-post.php', function () {
    $post = isset($_GET['post']) ? get_post((int) $_GET['post']) : null;
    if (pz_key_for_post($post)) remove_post_type_support('page', 'editor');
});
add_action('add_meta_boxes_page', function ($post) {
    if (!pz_key_for_post($post)) return;
    add_meta_box('pz_fields', 'Page content: text and photos', 'pz_box', 'page', 'normal', 'high');
    add_meta_box('pz_extra_box', 'Extra section (optional, shows near the bottom of the page)', 'pz_extra_box', 'page', 'normal', 'default');
});
add_action('admin_enqueue_scripts', function ($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) return;
    wp_enqueue_media();
    wp_enqueue_script('pz-admin', PZ_T . '/assets/js/admin.js', ['jquery'], filemtime(PZ_DIR . '/assets/js/admin.js'), true);
    wp_add_inline_style('wp-admin', '.pz-sec{border:1px solid #dcdcde;border-radius:6px;margin:0 0 10px;background:#fff}.pz-sec>summary{cursor:pointer;padding:10px 14px;font-weight:600;font-size:14px}.pz-sec .pz-in{padding:4px 14px 14px}.pz-f{margin:0 0 12px}.pz-f label{display:block;font-weight:600;margin:0 0 4px;color:#1d2327}.pz-f textarea{width:100%}.pz-img{display:flex;gap:12px;align-items:center}.pz-img img{width:150px;height:100px;object-fit:cover;border-radius:4px;background:#f0f0f1}.pz-help{color:#50575e;margin:0 0 12px}');
});
function pz_box($post) {
    $key = pz_key_for_post($post);
    wp_nonce_field('pz_save', 'pz_nonce');
    echo '<p class="pz-help">Edit the words and photos for each part of this page, then click <b>Update</b>. Leave a box as it is to keep the original text. Codes like <code>{phone}</code>, <code>{email}</code> and <code>{years}</code> fill in automatically from <a href="' . esc_url(admin_url('options-general.php?page=pz-settings')) . '">Settings › PANOG Settings</a>.</p>';
    $secs = [];
    foreach (pz_fields($key) as $f) $secs[$f['section']][] = $f;
    $first = true;
    foreach ($secs as $sec => $fs) {
        printf('<details class="pz-sec"%s><summary>%s</summary><div class="pz-in">', $first ? ' open' : '', esc_html($sec));
        $first = false;
        foreach ($fs as $f) {
            $k = $f['key'];
            $v = get_post_meta($post->ID, 'pz_' . $k, true);
            if ($f['type'] === 'image' || $f['type'] === 'slide') {
                if ($f['type'] === 'slide') $def = PZ_T . '/assets/img/photos/' . $f['default'] . '-768.webp';
                else $def = preg_match('/src="([^"]+)"/', $f['default'], $m) ? str_replace('{T}', PZ_T, $m[1]) : '';
                $src = ($v && wp_attachment_is_image((int) $v)) ? wp_get_attachment_image_url((int) $v, 'medium') : $def;
                printf('<div class="pz-f"><label>%1$s</label><div class="pz-img" data-def="%2$s"><img src="%3$s" alt=""><input type="hidden" name="pz[%4$s]" value="%5$s"><span><button type="button" class="button pz-pick">Choose photo</button> <button type="button" class="button-link pz-reset">Use original</button></span></div></div>',
                    esc_html($f['label']), esc_url($def), esc_url($src), esc_attr($k), esc_attr($v));
            } else {
                $val = ($v === '' || $v === false) ? $f['default'] : $v;
                $rows = max(1, min(8, (int) ceil(strlen(wp_strip_all_tags($val)) / 90)));
                printf('<div class="pz-f"><label for="pz-%1$s">%2$s</label><textarea id="pz-%1$s" name="pz[%1$s]" rows="%3$d">%4$s</textarea></div>',
                    esc_attr($k), esc_html($f['label']), $rows, esc_textarea($val));
            }
        }
        echo '</div></details>';
    }
}
function pz_extra_box($post) {
    echo '<p class="pz-help">Anything you add here (text, photos, a gallery) appears as an extra section at the bottom of the page. Leave empty if not needed.</p>';
    wp_editor((string) get_post_meta($post->ID, 'pz_extra', true), 'pzextra', ['textarea_name' => 'pz_extra', 'textarea_rows' => 8, 'media_buttons' => true]);
}
add_action('save_post_page', function ($id, $post) {
    if (!isset($_POST['pz_nonce']) || !wp_verify_nonce($_POST['pz_nonce'], 'pz_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_page', $id)) return;
    $key = pz_key_for_post($post);
    $fields = pz_fields($key);
    $norm = function ($s) { return trim(preg_replace('/\s+/', ' ', (string) $s)); };
    foreach ((array) (isset($_POST['pz']) ? $_POST['pz'] : []) as $k => $raw) {
        if (!isset($fields[$k])) continue;
        $f = $fields[$k];
        $raw = wp_unslash($raw);
        if ($f['type'] === 'image' || $f['type'] === 'slide') {
            $n = (int) $raw;
            if ($n) update_post_meta($id, 'pz_' . $k, $n); else delete_post_meta($id, 'pz_' . $k);
            continue;
        }
        $v = $f['type'] === 'number' ? preg_replace('/[^0-9{}a-z]/', '', $raw) : wp_kses_post($raw);
        if ($norm($v) === '' || $norm($v) === $norm($f['default'])) delete_post_meta($id, 'pz_' . $k);
        else update_post_meta($id, 'pz_' . $k, $v);
    }
    if (isset($_POST['pz_extra'])) {
        $e = wp_kses_post(wp_unslash($_POST['pz_extra']));
        if (trim($e) === '') delete_post_meta($id, 'pz_extra'); else update_post_meta($id, 'pz_extra', $e);
    }
}, 10, 2);

/* posts: optional author name shown on the article */
add_action('add_meta_boxes_post', function () {
    add_meta_box('pz_author', 'Article author (shown on the page)', function ($post) {
        wp_nonce_field('pz_author', 'pz_author_nonce');
        printf('<input class="widefat" name="pz_author" value="%s" placeholder="PANOG Remo">', esc_attr(get_post_meta($post->ID, 'pz_author', true)));
    }, 'post', 'side');
});
add_action('save_post_post', function ($id) {
    if (!isset($_POST['pz_author_nonce']) || !wp_verify_nonce($_POST['pz_author_nonce'], 'pz_author') || !current_user_can('edit_post', $id)) return;
    $v = sanitize_text_field(wp_unslash($_POST['pz_author'] ?? ''));
    if ($v === '') delete_post_meta($id, 'pz_author'); else update_post_meta($id, 'pz_author', $v);
});
