<?php
/*
Template Name: PANOG: Contact
*/
if (!defined('ABSPATH')) exit;
pz_use('contact');
pz_page_open();
?>
<main id="main">
<section class="phero"><?php pz_img('con001'); ?><div class="wrap"><nav aria-label="Breadcrumb" class="crumbs"><a href="/">Home</a> › <span aria-current="page">Contact</span></nav>
<p class="eyebrow"><?php pz('con002'); ?></p><h1><?php pz('con003'); ?></h1><p class="sub"><?php pz('con004'); ?></p></div></section>
<section aria-labelledby="rd-h" class="sec"><div class="wrap"><h2 class="sr" id="rd-h"><?php pz('con005'); ?></h2><div class="grid c3">
<a class="card ccard reveal" href="tel:<?php echo esc_attr(pz_opt('tel')); ?>"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"></path></svg></div><h3><?php pz('con006'); ?></h3><p><?php pz('con007'); ?></p></a>
<a class="card ccard reveal" href="mailto:<?php echo esc_attr(pz_opt('email')); ?>"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"></path></svg></div><h3><?php pz('con008'); ?></h3><p><?php pz('con009'); ?></p></a>
<a class="card ccard reveal" href="https://www.google.com/maps/search/?api=1&amp;query=Sagamu+Modern+Shopping+Complex,+Ijoku,+Sagamu,+Ogun+State" rel="noopener"><div class="ic"><svg aria-hidden="true" class="x" viewbox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"></path></svg></div><h3><?php pz('con010'); ?></h3><p><?php pz('con011'); ?></p><span class="tlink"><?php pz('con012'); ?></span></a>
</div></div></section>
<section aria-labelledby="sm-h" class="sec dark on-dark"><div class="wrap contact-grid">
<div class="reveal"><p class="eyebrow"><?php pz('con013'); ?></p><h2 id="sm-h"><?php pz('con014'); ?></h2><p class="lead"><?php pz('con015'); ?></p>
<h3 style="color:#fff;margin-top:30px"><?php pz('con016'); ?></h3>
<ol class="steps small"><li><span><?php pz('con017'); ?></span><p><?php pz('con018'); ?></p></li><li><span><?php pz('con019'); ?></span><p><?php pz('con020'); ?></p></li><li><span><?php pz('con021'); ?></span><p><?php pz('con022'); ?></p></li></ol></div>
<form action="<?php echo esc_url(rest_url('pz/v1/form')); ?>" class="form-card" data-kind="contact" method="post" novalidate="">
<h3>Send us a message</h3><p class="hint">Fields marked <span class="req">*</span> are required.</p>
<input name="form" type="hidden" value="contact"/>
<div class="fgrid"><div class="field"><label for="c2-name">Full name <span class="req">*</span></label><input autocomplete="name" class="ctl" id="c2-name" maxlength="80" name="name" required="" type="text"/></div><div class="field"><label for="c2-phone">Phone (WhatsApp) <span class="req">*</span></label><input autocomplete="tel" class="ctl" id="c2-phone" inputmode="tel" maxlength="20" name="phone" required="" type="tel"/></div><div class="field"><label for="c2-email">Email (optional)</label><input autocomplete="email" class="ctl" id="c2-email" maxlength="120" name="email" type="email"/></div><div class="field"><label for="c2-topic">I'm contacting you about… <span class="req">*</span></label><select class="ctl" id="c2-topic" name="topic" required=""><option value="">Choose…</option><option>Membership</option><option>Egg &amp; Chicken Fiesta</option><option>Exhibiting or sponsorship</option><option>Partnership</option><option>Media</option><option>Other</option></select></div><div class="field full"><label for="c2-msg">Message <span class="req">*</span></label><textarea class="ctl" id="c2-msg" maxlength="2000" name="message" required=""></textarea></div>
<label class="consent full"><input name="consent" required="" type="checkbox"/><span>I agree to PANOG Remo contacting me about this message, as described in the <a href="/privacy-policy/">Privacy Policy</a>.</span></label>
<input aria-hidden="true" autocomplete="off" class="hp" name="website" tabindex="-1" type="text"/>
<div class="full"><button class="btn btn-green" type="submit">Send My Message</button></div>
<p aria-live="polite" class="form-msg full" hidden="" role="status"></p>
</div></form>
</div></section>
<?php pz_extra(); ?>
</main>
<?php pz_page_close(); ?>
