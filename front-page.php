<?php
if (!defined('ABSPATH')) exit;
pz_use('home');
pz_page_open();
?>
<main id="main">
<section aria-label="Introduction" class="hero" data-slides='<?php echo esc_attr(pz_hero_json()); ?>'>
<div class="slides"><?php pz_hero_first(); ?></div>
<div class="wrap">
<p class="eyebrow rise"><?php pz('hom001'); ?></p>
<h1 class="rise d2"><?php pz('hom002'); ?></h1>
<p class="sub rise d3"><?php pz('hom003'); ?></p>
<div class="btns rise d4"><a class="btn btn-yolk" href="/membership/"><?php pz('hom004'); ?></a><a class="btn btn-ghost" href="/egg-and-chicken-fiesta/"><?php pz('hom005'); ?></a></div>
<ul class="trust rise d4"><li><?php pz('hom006'); ?></li><li><?php pz('hom007'); ?></li><li><?php pz('hom008'); ?></li></ul>
</div>
<div aria-label="Slideshow" class="ctrl" role="group"><button aria-current="true" aria-label="Show photo 1" type="button"></button><button aria-current="false" aria-label="Show photo 2" type="button"></button><button aria-current="false" aria-label="Show photo 3" type="button"></button><button aria-current="false" aria-label="Show photo 4" type="button"></button></div>
</section>
<div class="wrap"><div class="stats" role="list">
<div class="stat" role="listitem"><b><span class=\"count\" data-to=\"<?php pz('hom009', false); ?>\"><?php pz('hom009'); ?></span></b><span><?php pz('hom010'); ?></span></div>
<div class="stat" role="listitem"><b><span class=\"count\" data-to=\"<?php pz('hom011', false); ?>\"><?php pz('hom011'); ?></span></b><span><?php pz('hom012'); ?></span></div>
<div class="stat" role="listitem"><b><span class=\"count\" data-to=\"<?php pz('hom013', false); ?>\"><?php pz('hom013'); ?></span></b><span><?php pz('hom014'); ?></span></div>
<div class="stat" role="listitem"><b><span class=\"count\" data-to=\"<?php pz('hom015', false); ?>\"><?php pz('hom015'); ?></span><sup><?php pz('hom016'); ?></sup></b><span><?php pz('hom017'); ?></span></div>
</div></div>
<section aria-labelledby="about-h" class="sec"><div class="wrap split">
<div class="collage reveal"><div class="a"><?php pz_img('hom018'); ?></div>
<div class="b"><?php pz_img('hom019'); ?></div>
<div class="badge"><?php pz('hom020'); ?><small><?php pz('hom021'); ?></small></div></div>
<div class="reveal">
<p class="eyebrow"><?php pz('hom022'); ?></p>
<h2 id="about-h"><?php pz('hom023'); ?></h2>
<p><?php pz('hom024'); ?></p>
<ul class="checks"><li><?php pz('hom025'); ?></li><li><?php pz('hom026'); ?></li><li><?php pz('hom027'); ?></li></ul>
<a class="btn btn-green" href="/about-us/"><?php pz('hom028'); ?></a>
</div></div></section>
<section aria-labelledby="do-h" class="sec cream"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow"><?php pz('hom029'); ?></p><h2 id="do-h"><?php pz('hom030'); ?></h2></div><p class="lead"><?php pz('hom031'); ?></p></div>
<div class="grid c3"><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M18 3v18l-6-4H7a4 4 0 0 1 0-8h5l6-4zM5 13h2l1 6H6z"></path></svg></div><h3><?php pz('hom032'); ?></h3><p><?php pz('hom033'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M4 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zm16 0h-4a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h5z"></path></svg></div><h3><?php pz('hom034'); ?></h3><p><?php pz('hom035'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 21s-7.5-4.6-9.5-9.2C1 8 3.4 4.5 7 4.5c2 0 3.3 1.1 5 3 1.7-1.9 3-3 5-3 3.6 0 6 3.5 4.5 7.3C19.5 16.4 12 21 12 21z"></path></svg></div><h3><?php pz('hom036'); ?></h3><p><?php pz('hom037'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M7 11V5a2 2 0 1 1 4 0v4l1-1a2 2 0 1 1 3 2.6L11 15H7zM3 13h3v8H3zm8 4 5.5-4.4a2 2 0 0 1 2.9 2.7L14 21H8v-4z"></path></svg></div><h3><?php pz('hom038'); ?></h3><p><?php pz('hom039'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5zm-1.2 14-3.5-3.5 1.4-1.4 2.1 2.1 4.6-4.6 1.4 1.4z"></path></svg></div><h3><?php pz('hom040'); ?></h3><p><?php pz('hom041'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M9 21h6v-2H9zm3-19a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"></path></svg></div><h3><?php pz('hom042'); ?></h3><p><?php pz('hom043'); ?></p></article></div>
<p style="margin-top:34px;text-align:center"><?php pz('hom044'); ?></p>
</div></section>
<section aria-labelledby="fiesta-h" class="sec dark on-dark"><div class="wrap feature">
<div class="reveal">
<p class="eyebrow"><?php pz('hom045'); ?></p>
<h2 id="fiesta-h"><?php pz('hom046'); ?></h2>
<p class="lead"><?php pz('hom047'); ?></p>
<div class="facts"><div><b><?php pz('hom048'); ?></b><span><?php pz('hom049'); ?></span></div><div><b><?php pz('hom050'); ?></b><span><?php pz('hom051'); ?></span></div><div><b><?php pz('hom052'); ?></b><span><?php pz('hom053'); ?></span></div><div><b><?php pz('hom054'); ?></b><span><?php pz('hom055'); ?></span></div></div>
<span class="pill"><?php pz('hom056'); ?></span>
<div class="btns"><a class="btn btn-yolk" href="/egg-and-chicken-fiesta/#notify"><?php pz('hom057'); ?></a><a class="btn btn-ghost" href="/egg-and-chicken-fiesta/2026-edition/"><?php pz('hom058'); ?></a></div>
</div>
<div class="media reveal"><?php pz_img('hom059'); ?></div>
</div></section>
<section aria-labelledby="who-h" class="sec"><div class="wrap">
<div class="sec-head"><p class="eyebrow"><?php pz('hom060'); ?></p><h2 id="who-h"><?php pz('hom061'); ?></h2><p class="lead"><?php pz('hom062'); ?></p></div>
<div class="grid c4 hscroll"><article class="tile reveal"><?php pz_img('hom063'); ?><div class="t"><h3><?php pz('hom064'); ?></h3><p><?php pz('hom065'); ?></p></div></article><article class="tile reveal"><?php pz_img('hom066'); ?><div class="t"><h3><?php pz('hom067'); ?></h3><p><?php pz('hom068'); ?></p></div></article><article class="tile reveal"><?php pz_img('hom069'); ?><div class="t"><h3><?php pz('hom070'); ?></h3><p><?php pz('hom071'); ?></p></div></article><article class="tile reveal"><?php pz_img('hom072'); ?><div class="t"><h3><?php pz('hom073'); ?></h3><p><?php pz('hom074'); ?></p></div></article></div>
</div></section>
<section aria-labelledby="join-h" class="sec tight"><div class="wrap"><div class="join reveal">
<div><p class="eyebrow"><?php pz('hom075'); ?></p><h2 id="join-h"><?php pz('hom076'); ?></h2>
<p><?php pz('hom077'); ?></p></div>
<div class="btns"><a class="btn btn-green" href="/membership/"><?php pz('hom078'); ?></a><a class="btn btn-ghost" href="tel:<?php echo esc_attr(pz_opt('tel')); ?>"><svg aria-hidden="true" class="ico" viewbox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"></path></svg><?php pz('hom079'); ?></a></div>
</div></div></section>
<section aria-labelledby="team-h" class="sec cream"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow"><?php pz('hom080'); ?></p><h2 id="team-h"><?php pz('hom081'); ?></h2></div><p class="lead"><?php pz('hom082'); ?></p></div>
<div class="grid team"><article class="person reveal"><div class="pic"><?php pz_img('hom083'); ?></div><h3><?php pz('hom084'); ?></h3><p><?php pz('hom085'); ?></p></article><article class="person reveal"><div class="pic"><?php pz_img('hom086'); ?></div><h3><?php pz('hom087'); ?></h3><p><?php pz('hom088'); ?></p></article><article class="person reveal"><div class="pic"><?php pz_img('hom089'); ?></div><h3><?php pz('hom090'); ?></h3><p><?php pz('hom091'); ?></p></article><article class="person reveal"><div class="pic"><?php pz_img('hom092'); ?></div><h3><?php pz('hom093'); ?></h3><p><?php pz('hom094'); ?></p></article><article class="person reveal"><div class="pic"><?php pz_img('hom095'); ?></div><h3><?php pz('hom096'); ?></h3><p><?php pz('hom097'); ?></p></article><article class="person reveal"><div class="pic"><?php pz_img('hom098'); ?></div><h3><?php pz('hom099'); ?></h3><p><?php pz('hom100'); ?></p></article></div>
<p style="margin-top:34px;text-align:center"><?php pz('hom101'); ?></p>
</div></section>
<section aria-labelledby="partners-h" class="sec tight"><div class="wrap">
<div class="sec-head center"><p class="eyebrow"><?php pz('hom102'); ?></p><h2 id="partners-h"><?php pz('hom103'); ?></h2><p class="lead"><?php pz('hom104'); ?></p></div>
<div class="logos"><div class="lg"><img alt="Apple and Pears logo" height="188" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/apple-and-pears.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/apple-and-pears-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/apple-and-pears.webp 200w" width="200"/></div><div class="lg"><img alt="Turner Wright logo" height="165" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/turner-wright.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/turner-wright-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/turner-wright-240.webp 240w, <?php echo PZ_T; ?>/assets/img/partners/turner-wright.webp 360w" width="360"/></div><div class="lg"><img alt="Chi Farms logo" height="170" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/chi-farms.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/chi-farms-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/chi-farms-240.webp 240w, <?php echo PZ_T; ?>/assets/img/partners/chi-farms.webp 360w" width="360"/></div><div class="lg"><img alt="Biacom logo" height="200" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/biacom.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/biacom-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/biacom.webp 200w" width="200"/></div><div class="lg"><img alt="Livestock Feeds logo" height="120" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/livestock-feeds.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/livestock-feeds-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/livestock-feeds-240.webp 240w, <?php echo PZ_T; ?>/assets/img/partners/livestock-feeds.webp 324w" width="324"/></div><div class="lg"><img alt="Novus logo" height="120" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/novus.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/novus-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/novus-240.webp 240w, <?php echo PZ_T; ?>/assets/img/partners/novus.webp 324w" width="324"/></div><div class="lg"><img alt="Animal Care logo" height="120" loading="lazy" sizes="(max-width: 1100px) 160px, 120px" src="<?php echo PZ_T; ?>/assets/img/partners/animal-care.webp" srcset="<?php echo PZ_T; ?>/assets/img/partners/animal-care-160.webp 160w, <?php echo PZ_T; ?>/assets/img/partners/animal-care-240.webp 240w, <?php echo PZ_T; ?>/assets/img/partners/animal-care.webp 324w" width="324"/></div></div>
<p style="margin-top:28px;text-align:center"><?php pz('hom105'); ?></p>
</div></section>
<section aria-labelledby="news-h" class="sec cream"><div class="wrap">
<div class="sec-head split"><div><p class="eyebrow"><?php pz('hom106'); ?></p><h2 id="news-h"><?php pz('hom107'); ?></h2></div><p class="lead"><?php pz('hom108'); ?></p></div>
<div class="grid c3"><?php pz_latest_cards(3); ?></div>
</div></section>
<section aria-labelledby="contact-h" class="sec dark on-dark" id="contact"><div class="wrap contact-grid">
<div class="reveal"><p class="eyebrow"><?php pz('hom109'); ?></p><h2 id="contact-h"><?php pz('hom110'); ?></h2>
<p class="lead"><?php pz('hom111'); ?></p>
<ul class="clist">
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"></path></svg></span><div><b><?php pz('hom112'); ?></b><a href="tel:<?php echo esc_attr(pz_opt('tel')); ?>"><?php pz('hom113'); ?></a></div></li>
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"></path></svg></span><div><b><?php pz('hom114'); ?></b><a href="mailto:<?php echo esc_attr(pz_opt('email')); ?>"><?php pz('hom115'); ?></a></div></li>
<li><span class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"></path></svg></span><div><b><?php pz('hom116'); ?></b><span><?php pz('hom117'); ?></span></div></li>
</ul></div>
<form action="<?php echo esc_url(rest_url('pz/v1/form')); ?>" class="form-card reveal" method="post" novalidate="">
<h3>Send us a message</h3><p class="hint">Takes about a minute. Fields marked <span style="color:#B3261E">*</span> are required.</p>
<div class="fgrid">
<div class="field"><label for="c-name">Full name <span class="req">*</span></label><input autocomplete="name" class="ctl" id="c-name" maxlength="80" name="name" required=""/></div>
<div class="field"><label for="c-phone">Phone (WhatsApp) <span class="req">*</span></label><input autocomplete="tel" class="ctl" id="c-phone" inputmode="tel" maxlength="20" name="phone" required="" type="tel"/></div>
<div class="field full"><label for="c-who">I am a… <span class="req">*</span></label><select class="ctl" id="c-who" name="who" required=""><option value="">Choose…</option><option>Poultry farmer</option><option>Company or supplier</option><option>Government or agency</option><option>Media</option><option>Student</option><option>Other</option></select></div>
<div class="field full"><label for="c-msg">Message <span class="req">*</span></label><textarea class="ctl" id="c-msg" maxlength="2000" name="message" required=""></textarea></div>
<label class="consent full"><input name="consent" required="" type="checkbox"/><span>I agree to PANOG Remo contacting me about this message, as described in the <a href="/privacy-policy/">Privacy Policy</a>.</span></label>
<input aria-hidden="true" autocomplete="off" class="hp" name="website" tabindex="-1" type="text"/>
<div class="full"><button class="btn btn-green" type="submit">Send My Message</button></div>
</div></form>
</div></section>
<?php pz_extra(); ?>
</main>
<?php pz_page_close(); ?>
