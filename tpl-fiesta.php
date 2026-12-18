<?php
/*
Template Name: PANOG: Fiesta hub
*/
if (!defined('ABSPATH')) exit;
pz_use('fiesta');
pz_page_open();
?>
<main id="main">
<section class="phero"><?php pz_img('fie001'); ?><div class="wrap"><nav aria-label="Breadcrumb" class="crumbs"><a href="/">Home</a> › <span aria-current="page">Egg &amp; Chicken Fiesta</span></nav>
<p class="eyebrow"><?php pz('fie002'); ?></p><h1><?php pz('fie003'); ?></h1><p class="sub"><?php pz('fie004'); ?></p><div class="btns" style="margin-top:26px"><a class="btn btn-yolk" href="#notify"><?php pz('fie005'); ?></a><a class="btn btn-ghost" href="/egg-and-chicken-fiesta/2026-edition/"><?php pz('fie006'); ?></a></div></div></section>
<section aria-labelledby="notify-h" class="sec" id="notify"><div class="wrap contact-grid">
<div class="reveal"><span class="pill"><?php pz('fie007'); ?></span><h2 id="notify-h"><?php pz('fie008'); ?></h2>
<p class="lead"><?php pz('fie009'); ?></p>
<p><?php pz('fie010'); ?></p></div>
<form action="<?php echo esc_url(rest_url('pz/v1/form')); ?>" class="form-card" data-kind="notify" method="post" novalidate="">
<h3>Get notified</h3><p class="hint">No payment needed. We'll only use your details to tell you about the Fiesta.</p>
<input name="form" type="hidden" value="notify"/>
<div class="fgrid"><div class="field"><label for="n-name">Full name <span class="req">*</span></label><input autocomplete="name" class="ctl" id="n-name" maxlength="80" name="name" required="" type="text"/></div><div class="field"><label for="n-phone">Phone (WhatsApp) <span class="req">*</span></label><input autocomplete="tel" class="ctl" id="n-phone" inputmode="tel" maxlength="20" name="phone" required="" type="tel"/></div><div class="field"><label for="n-email">Email (optional)</label><input autocomplete="email" class="ctl" id="n-email" maxlength="120" name="email" type="email"/></div><div class="field"><label for="n-who">I am a… <span class="req">*</span></label><select class="ctl" id="n-who" name="who" required=""><option value="">Choose…</option><option>Poultry farmer</option><option>Exhibitor or sponsor</option><option>Student</option><option>Other</option></select></div>
<label class="consent full"><input name="consent" required="" type="checkbox"/><span>I agree to PANOG Remo contacting me about the Egg &amp; Chicken Fiesta, as described in the <a href="/privacy-policy/">Privacy Policy</a>.</span></label>
<input aria-hidden="true" autocomplete="off" class="hp" name="website" tabindex="-1" type="text"/>
<div class="full"><button class="btn btn-green" type="submit">Notify Me</button></div>
<p aria-live="polite" class="form-msg full" hidden="" role="status"></p>
</div></form>
</div></section>
<section aria-labelledby="what-h" class="sec cream"><div class="wrap split">
<div class="reveal"><p class="eyebrow"><?php pz('fie011'); ?></p><h2 id="what-h"><?php pz('fie012'); ?></h2>
<p><?php pz('fie013'); ?></p></div>
<div class="media reveal" style="border-radius:18px;overflow:hidden;aspect-ratio:4/3"><?php pz_img('fie014'); ?></div>
</div></section>
<section aria-labelledby="hap-h" class="sec"><div class="wrap"><div class="sec-head"><p class="eyebrow"><?php pz('fie015'); ?></p><h2 id="hap-h"><?php pz('fie016'); ?></h2></div><div class="grid c3"><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M4 4h7a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zm16 0h-4a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h5z"></path></svg></div><h3><?php pz('fie017'); ?></h3><p><?php pz('fie018'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M18 3v18l-6-4H7a4 4 0 0 1 0-8h5l6-4zM5 13h2l1 6H6z"></path></svg></div><h3><?php pz('fie019'); ?></h3><p><?php pz('fie020'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M9 21h6v-2H9zm3-19a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"></path></svg></div><h3><?php pz('fie021'); ?></h3><p><?php pz('fie022'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 21s-7.5-4.6-9.5-9.2C1 8 3.4 4.5 7 4.5c2 0 3.3 1.1 5 3 1.7-1.9 3-3 5-3 3.6 0 6 3.5 4.5 7.3C19.5 16.4 12 21 12 21z"></path></svg></div><h3><?php pz('fie023'); ?></h3><p><?php pz('fie024'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M7 11V5a2 2 0 1 1 4 0v4l1-1a2 2 0 1 1 3 2.6L11 15H7zM3 13h3v8H3zm8 4 5.5-4.4a2 2 0 0 1 2.9 2.7L14 21H8v-4z"></path></svg></div><h3><?php pz('fie025'); ?></h3><p><?php pz('fie026'); ?></p></article><article class="card reveal"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5zm-1.2 14-3.5-3.5 1.4-1.4 2.1 2.1 4.6-4.6 1.4 1.4z"></path></svg></div><h3><?php pz('fie027'); ?></h3><p><?php pz('fie028'); ?></p></article></div></div></section>
<section aria-labelledby="att-h" class="sec cream"><div class="wrap split">
<div class="media reveal" style="border-radius:18px;overflow:hidden;aspect-ratio:4/3"><?php pz_img('fie029'); ?></div>
<div class="reveal"><p class="eyebrow"><?php pz('fie030'); ?></p><h2 id="att-h"><?php pz('fie031'); ?></h2><ul class="checks cols2"><li><?php pz('fie032'); ?></li><li><?php pz('fie033'); ?></li><li><?php pz('fie034'); ?></li><li><?php pz('fie035'); ?></li><li><?php pz('fie036'); ?></li><li><?php pz('fie037'); ?></li></ul></div>
</div></section>
<section aria-labelledby="ed-h" class="sec"><div class="wrap"><div class="sec-head"><p class="eyebrow"><?php pz('fie038'); ?></p><h2 id="ed-h"><?php pz('fie039'); ?></h2></div><div class="grid c4"><article class="card img reveal"><div class="ph"><?php pz_img('fie040'); ?></div><div class="body"><p class="meta"><?php pz('fie041'); ?></p><h3><?php pz('fie042'); ?></h3><a class="tlink" href="/gallery/#fiesta-2023"><?php pz('fie043'); ?></a></div></article><article class="card img reveal"><div class="ph"><?php pz_img('fie044'); ?></div><div class="body"><p class="meta"><?php pz('fie045'); ?></p><h3><?php pz('fie046'); ?></h3><a class="tlink" href="/gallery/#fiesta-2024"><?php pz('fie047'); ?></a></div></article><article class="card img reveal"><div class="ph"><?php pz_img('fie048'); ?></div><div class="body"><p class="meta"><?php pz('fie049'); ?></p><h3><?php pz('fie050'); ?></h3><a class="tlink" href="/gallery/#fiesta-2025"><?php pz('fie051'); ?></a></div></article><article class="card img reveal"><div class="ph"><?php pz_img('fie052'); ?></div><div class="body"><p class="meta"><?php pz('fie053'); ?></p><h3><?php pz('fie054'); ?></h3><a class="tlink" href="/egg-and-chicken-fiesta/2026-edition/"><?php pz('fie055'); ?></a></div></article></div></div></section>
<section aria-labelledby="ex-h" class="sec dark on-dark"><div class="wrap feature">
<div class="reveal"><p class="eyebrow"><?php pz('fie056'); ?></p><h2 id="ex-h"><?php pz('fie057'); ?></h2><p class="lead"><?php pz('fie058'); ?></p>
<div class="btns"><a class="btn btn-yolk" href="/contact-us/?topic=exhibit"><?php pz('fie059'); ?></a><a class="btn btn-ghost" href="/partners/"><?php pz('fie060'); ?></a></div></div>
<div class="media reveal"><?php pz_img('fie061'); ?></div></div></section>
<section aria-labelledby="fq-h" class="sec"><div class="wrap narrow"><div class="sec-head"><p class="eyebrow"><?php pz('fie062'); ?></p><h2 id="fq-h"><?php pz('fie063'); ?></h2></div><div class="faq"><details open=""><summary><h3><?php pz('fie064'); ?></h3></summary><div><p><?php pz('fie065'); ?></p></div></details><details><summary><h3><?php pz('fie066'); ?></h3></summary><div><p><?php pz('fie067'); ?></p></div></details><details><summary><h3><?php pz('fie068'); ?></h3></summary><div><p><?php pz('fie069'); ?></p></div></details><details><summary><h3><?php pz('fie070'); ?></h3></summary><div><p><?php pz('fie071'); ?></p></div></details><details><summary><h3><?php pz('fie072'); ?></h3></summary><div><p><?php pz('fie073'); ?></p></div></details></div></div></section>
<?php pz_extra(); ?>
</main>
<?php pz_page_close(); ?>
