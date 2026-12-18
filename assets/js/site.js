/* PANOG Remo site JS: drawer, hero slideshow, counters, reveal. No dependencies. */
(function () {
  var d = document, h = d.documentElement;
  window.PZ_T0 = Math.floor(Date.now() / 1000);
  h.classList.add("js");
  var reduce = window.matchMedia && matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* mobile drawer */
  var dr = d.getElementById("drawer"), bg = d.querySelector(".burger");
  if (dr && bg) {
    var cl = dr.querySelector(".close"), sc = dr.querySelector(".scrim");
    var open = function () { dr.classList.add("open"); dr.removeAttribute("aria-hidden"); bg.setAttribute("aria-expanded", "true"); d.body.style.overflow = "hidden"; setTimeout(function () { cl.focus(); }, 60); };
    var shut = function () { dr.classList.remove("open"); dr.setAttribute("aria-hidden", "true"); bg.setAttribute("aria-expanded", "false"); d.body.style.overflow = ""; bg.focus(); };
    bg.addEventListener("click", open); cl.addEventListener("click", shut); sc.addEventListener("click", shut);
    d.addEventListener("keydown", function (e) { if (e.key === "Escape" && dr.classList.contains("open")) shut(); });
  }

  /* hero slideshow: first image is in the HTML (LCP); each next photo loads only shortly before it is shown */
  var hero = d.querySelector(".hero[data-slides]");
  if (hero) {
    var box = hero.querySelector(".slides"), list = JSON.parse(hero.getAttribute("data-slides")), imgs = [box.querySelector("img")], i = 0, timer, dots = hero.querySelectorAll(".ctrl button"), n = list.length;
    var ensure = function (k) {
      if (imgs[k] || !list[k]) return;
      var s = list[k], im = d.createElement("img"); im.alt = ""; im.decoding = "async";
      im.sizes = "100vw"; im.srcset = s.srcset; im.src = s.src; if (s.pos) im.style.objectPosition = s.pos;
      box.appendChild(im); imgs[k] = im;
    };
    var show = function (k) {
      k = (k + n) % n; ensure(k);
      imgs[i].classList.remove("on"); dots[i] && dots[i].setAttribute("aria-current", "false");
      i = k; imgs[i].classList.add("on"); dots[i] && dots[i].setAttribute("aria-current", "true");
    };
    var cycle = function () {
      clearTimeout(timer);
      timer = setTimeout(function () { ensure((i + 1) % n); timer = setTimeout(function () { show(i + 1); cycle(); }, 1500); }, 4500);
    };
    if (n > 1 && !reduce) window.addEventListener("load", cycle);
    dots.forEach(function (b, k) { b.addEventListener("click", function () { clearTimeout(timer); show(k); }); });
  }

  /* count-up (real values stay in the HTML) */
  var cs = d.querySelectorAll(".count[data-to]");
  if (cs.length && "IntersectionObserver" in window && !reduce) {
    var run = function (el) {
      var to = +el.getAttribute("data-to"), t0 = null;
      var step = function (ts) { if (t0 === null) t0 = ts; var p = Math.min(1, (ts - t0) / 1600); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); };
      requestAnimationFrame(step);
    };
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } }); }, { threshold: .6 });
    cs.forEach(function (el) { el.style.minWidth = String(el.getAttribute("data-to")).length + "ch"; el.textContent = "0"; io.observe(el); });
  }


  /* filters (gallery sections / news cards) */
  d.querySelectorAll(".filters").forEach(function (bar) {
    bar.addEventListener("click", function (e) {
      var b = e.target.closest("button"); if (!b) return;
      bar.querySelectorAll("button").forEach(function (x) { x.setAttribute("aria-pressed", x === b ? "true" : "false"); });
      var f = b.getAttribute("data-f"), c = b.getAttribute("data-c");
      if (f) d.querySelectorAll(".gsec").forEach(function (s) { s.hidden = !(f === "all" || s.getAttribute("data-g") === f); });
      if (c) d.querySelectorAll(".newsgrid .card").forEach(function (s) { s.hidden = !(c === "all" || s.getAttribute("data-cat") === c); });
    });
  });
  if (location.hash && d.querySelector(".gsec" + location.hash)) {
    var fb = d.querySelector('.filters [data-f="' + location.hash.slice(1) + '"]'); if (fb) fb.click();
  }

  /* lightbox */
  var links = [].slice.call(d.querySelectorAll("a.gi"));
  if (links.length) {
    var lb = d.createElement("div"); lb.className = "lb"; lb.hidden = true; lb.setAttribute("role", "dialog"); lb.setAttribute("aria-label", "Photo viewer");
    lb.innerHTML = '<img alt=""><button type="button" class="x" aria-label="Close">×</button><button type="button" class="pv" aria-label="Previous photo">‹</button><button type="button" class="nx" aria-label="Next photo">›</button><p class="count"></p>';
    d.body.appendChild(lb);
    var li = lb.querySelector("img"), cur = 0, last = null;
    var vis = function () { return links.filter(function (a) { return a.offsetParent !== null; }); };
    var showLb = function (a) { var v = vis(); cur = v.indexOf(a); li.src = a.href; li.alt = (a.querySelector("img") || {}).alt || ""; lb.querySelector(".count").textContent = (cur + 1) + " / " + v.length; };
    var step2 = function (n) { var v = vis(); showLb(v[(cur + n + v.length) % v.length]); };
    var close = function () { lb.hidden = true; d.body.style.overflow = ""; if (last) last.focus(); };
    links.forEach(function (a) { a.addEventListener("click", function (e) { e.preventDefault(); last = a; showLb(a); lb.hidden = false; d.body.style.overflow = "hidden"; lb.querySelector(".x").focus(); }); });
    lb.querySelector(".x").onclick = close; lb.querySelector(".pv").onclick = function () { step2(-1); }; lb.querySelector(".nx").onclick = function () { step2(1); };
    lb.addEventListener("click", function (e) { if (e.target === lb) close(); });
    d.addEventListener("keydown", function (e) { if (lb.hidden) return; if (e.key === "Escape") close(); if (e.key === "ArrowLeft") step2(-1); if (e.key === "ArrowRight") step2(1); });
  }

  /* contact topic prefill (?topic=exhibit|partner|membership|fiesta) */
  var tp = new URLSearchParams(location.search).get("topic"), ts = d.getElementById("c2-topic");
  if (tp && ts) { var map = { exhibit: "Exhibiting or sponsorship", partner: "Partnership", membership: "Membership", fiesta: "Egg & Chicken Fiesta" }; if (map[tp]) ts.value = map[tp]; }


  /* forms: send to WordPress (saved under Enquiries + emailed to the secretariat) */
  d.querySelectorAll("form.form-card").forEach(function (f) {
    f.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!f.checkValidity()) { f.reportValidity(); return; }
      var m = f.querySelector(".form-msg"), btn = f.querySelector('button[type="submit"]'), label = btn ? btn.textContent : "";
      if (!m) { m = d.createElement("p"); m.className = "form-msg full"; m.setAttribute("role", "status"); (f.querySelector(".fgrid") || f).appendChild(m); }
      var fail = "Sorry, your message could not be sent. Please call or WhatsApp the secretariat on " + ((window.PZ && PZ.phone) || "") + ".";
      var fd = new FormData(f);
      if (!fd.get("form")) fd.append("form", f.getAttribute("data-kind") || "contact");
      fd.append("_t", String(window.PZ_T0 || 0));
      if (btn) { btn.disabled = true; btn.textContent = "Sending…"; }
      fetch(f.action, { method: "POST", body: fd, credentials: "same-origin" })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (x) {
          m.hidden = false;
          if (x.ok && x.j && x.j.ok) { m.className = "form-msg ok full"; m.textContent = x.j.msg; f.reset(); }
          else { m.className = "form-msg err full"; m.textContent = (x.j && x.j.msg) || fail; }
        })
        .catch(function () { m.hidden = false; m.className = "form-msg err full"; m.textContent = fail; })
        .then(function () { if (btn) { btn.disabled = false; btn.textContent = label; } });
    });
  });

  /* reveal on scroll: the first observer pass hides only items that are below the fold */
  if ("IntersectionObserver" in window && !reduce) {
    var first = true;
    var ro = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        var el = e.target;
        if (e.isIntersecting) { el.classList.add("in"); ro.unobserve(el); }
        else if (first) { el.classList.add("pre"); requestAnimationFrame(function () { el.classList.add("anim"); }); }
      });
      first = false;
    });
    d.querySelectorAll(".reveal").forEach(function (el) { ro.observe(el); });
  }
})();
