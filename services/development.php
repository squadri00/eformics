<?php
$page = [
  'title'       => 'Web Development Services — Bug Fixes to Custom Apps | Eformics Systems',
  'description' => 'Full-service web development: bug fixes, custom web applications, payment and API integrations, e-commerce, hosting and deployment, speed and SEO, database work, AI chatbots, and ongoing maintenance — all handled in-house.',
  'canonical'   => '/services/development.php',
  'section'     => 'services',
];
require __DIR__ . '/../partials/head.php';
?>

<?php $ph = page_hero('development'); ?>
<section class="page-hero">
  <div class="container<?= $ph !== '' ? ' page-hero-grid' : '' ?>">
    <?php if ($ph !== ''): ?><div><?php endif; ?>
      <div class="breadcrumb"><a href="<?= url('/') ?>">Home</a> / <a href="<?= url('/') ?>">Services</a> / Web Development</div>
      <span class="pill">Web Development &amp; Solutions</span>
      <h1 style="margin-top:16px;max-width:22ch;">Whatever the job is, we can probably build or fix it.</h1>
      <p class="lede">From a five-minute bug fix to a full custom application &mdash; website design, integrations, e-commerce, hosting, speed and SEO, database work, AI features and ongoing maintenance. One in-house team, every kind of web work, start to finish.</p>
      <div class="hero-cta">
        <a href="<?= url('/contact.php') ?>" class="btn btn-primary">Tell us the job</a>
        <a href="#work" class="btn btn-outline">See what we handle</a>
      </div>
    <?php if ($ph !== ''): ?></div>
    <?= $ph ?>
    <?php endif; ?>
  </div>
</section>

<section id="work">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">What we handle</span>
      <h2>A full menu of web development work &mdash; not just one kind of project.</h2>
      <p class="lede">If it runs on the web, it's likely something we've already fixed, built or connected before. Here's the full range, in plain terms.</p>
    </div>
    <div class="grid-3">
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="6" width="8" height="12" rx="4"/><path d="M8 10H4M8 14H4M16 10h4M16 14h4M10 6V4M14 6V4M9 6l-2-2M15 6l2-2"/></svg></div>
        <h3>Bug fixes &amp; small changes</h3>
        <p>A PHP error, a broken form, a checkout that stopped working, a feature added to a site you already have &mdash; fast, focused fixes with no full rebuild required.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4v5"/></svg></div>
        <h3>Custom web applications</h3>
        <p>Booking systems, customer portals, admin dashboards, directories, quote calculators &mdash; built around your exact process, not a generic template.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3v4M15 3v4M9 17v4M15 17v4M3 9h4M3 15h4M17 9h4M17 15h4"/><rect x="7" y="7" width="10" height="10" rx="2"/></svg></div>
        <h3>Integrations</h3>
        <p>Stripe and PayPal payments, Twilio SMS, SendGrid email, Google APIs, CRM and form connections &mdash; so your existing tools pass data automatically.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/><path d="M2 3h2l2.4 12.2a2 2 0 0 0 2 1.6h7.4a2 2 0 0 0 2-1.6L20 7H6"/></svg></div>
        <h3>E-commerce</h3>
        <p>Store setup, product imports, checkout and payment fixes, shipping and tax configuration &mdash; including WooCommerce stores.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg></div>
        <h3>Website design &amp; redesign</h3>
        <p>Responsive business sites, landing pages and full redesigns. See our <a href="<?= url('/services/web-design.php') ?>">Website Designing</a> service for the details.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="6" rx="1.5"/><rect x="3" y="15" width="18" height="6" rx="1.5"/><path d="M7 6h.01M7 18h.01"/></svg></div>
        <h3>Hosting &amp; deployment</h3>
        <p>Site migrations, domain and DNS setup, SSL certificates, business email configuration, server moves and launching new applications.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 13l3.5-3.5M12 5V3M4.2 8.2l1.4 1.4M19.8 8.2l-1.4 1.4"/></svg></div>
        <h3>Speed &amp; SEO</h3>
        <p>PageSpeed and Core Web Vitals fixes, schema markup, Google Analytics 4 and Tag Manager setup &mdash; the technical foundation both visitors and search engines notice.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></svg></div>
        <h3>Database work</h3>
        <p>MySQL cleanup, data import and export, migrating spreadsheets into a real database, removing duplicate or bad records.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6l1.4 1.4M17 17l1.4 1.4M5.6 18.4L7 17M17 7l1.4-1.4"/><rect x="8" y="8" width="8" height="8" rx="2"/></svg></div>
        <h3>AI features</h3>
        <p>Website chatbots, AI built into forms or support flows, OpenAI API integration &mdash; the same kind of work behind our own product, <a href="<?= url('/products/chantley.php') ?>">Chantley</a>.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.2"/><path d="M5 5l3.5 3.5M19 5l-3.5 3.5M5 19l3.5-3.5M19 19l-3.5-3.5"/></svg></div>
        <h3>Rescue &amp; finishing</h3>
        <p>Inherited an unfinished project, or an AI-built app that needs to actually go live? We pick up where someone else stopped.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18v3h3l6.3-6.3a4 4 0 0 0 5.4-5.4l-2.8 2.8-2-2z"/></svg></div>
        <h3>Ongoing maintenance</h3>
        <p>Monthly updates, backups, security patching and uptime monitoring, so your site keeps running without you having to think about it.</p>
      </div>
    </div>
  </div>
</section>

<?php
/* Web Development gallery — its own admin-managed images, separate from
   the Website Designing portfolio slider. */
$dgOn = setting('dev_gallery_enabled', '1') === '1';
$dgItems = $dgOn ? dev_gallery_public() : [];
if ($dgItems):
  $dgSpv      = max(1, min(3, (int) setting('dev_gallery_per_view', '3')));
  $dgPeek     = $dgSpv === 1 && setting('dev_gallery_peek', '0') === '1';
  $dgAuto     = setting('dev_gallery_autoplay', '1') === '1';
  $dgInterval = max(2, min(30, (int) setting('dev_gallery_interval', '4')));
  $dgHeading  = setting('dev_gallery_heading', 'Recent work');
  $dgIntro    = setting('dev_gallery_intro', '');
?>
<section class="wd-slider-section" style="background:var(--lavender);">
  <div class="container">
    <?php if (trim($dgHeading) !== '' || trim($dgIntro) !== ''): ?>
    <div class="section-head reveal" style="margin-bottom:30px;">
      <span class="eyebrow">Recent work</span>
      <?php if (trim($dgHeading) !== ''): ?><h2><?= e($dgHeading) ?></h2><?php endif; ?>
      <?php if (trim($dgIntro) !== ''): ?><p class="lede"><?= e($dgIntro) ?><?php if (page_is_published('portfolio')): ?> <a href="<?= url('/portfolio.php') ?>">See the full portfolio</a>.<?php endif; ?></p><?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="wd-slider reveal<?= $dgPeek ? ' wd-peek' : '' ?>" data-autoplay="<?= $dgAuto ? '1' : '0' ?>" data-interval="<?= $dgInterval * 1000 ?>" style="--wd-spv:<?= $dgSpv ?>;">
      <button class="wd-arrow wd-prev" type="button" aria-label="Previous">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      </button>
      <div class="wd-viewport">
        <div class="wd-track">
          <?php foreach ($dgItems as $p): ?>
            <?php $link = trim($p['project_url']) !== ''; $alt = $p['image_alt'] !== '' ? $p['image_alt'] : $p['title']; ?>
            <?php if ($link): ?><a class="wd-slide" href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener"><?php else: ?><div class="wd-slide"><?php endif; ?>
              <div class="wd-shot">
                <?php if ($p['image_path'] !== ''): ?><img src="<?= e($p['image_path']) ?>" alt="<?= e($alt) ?>" loading="lazy"><?php endif; ?>
              </div>
              <div class="wd-cap">
                <strong><?= e($p['title']) ?></strong>
                <?php if ($p['client_name'] !== ''): ?><span><?= e($p['client_name']) ?></span><?php endif; ?>
                <?php if ($link): ?><span class="wd-visit">Visit site
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </span><?php endif; ?>
              </div>
            <?= $link ? '</a>' : '</div>' ?>
          <?php endforeach; ?>
        </div>
      </div>
      <button class="wd-arrow wd-next" type="button" aria-label="Next">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
      </button>
    </div>

    <div class="wd-thumbs reveal" aria-label="Choose an image to preview">
      <?php foreach ($dgItems as $i => $p): ?>
        <?php $alt = $p['image_alt'] !== '' ? $p['image_alt'] : $p['title']; ?>
        <button type="button" class="wd-thumb<?= $i === 0 ? ' is-active' : '' ?>" data-index="<?= $i ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="<?= e($p['title']) ?>">
          <?php if ($p['image_path'] !== ''): ?><img src="<?= e($p['image_path']) ?>" alt="<?= e($alt) ?>" loading="lazy"><?php endif; ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
(function () {
  var root = document.querySelector('.wd-slider');
  if (!root) return;
  var viewport = root.querySelector('.wd-viewport');
  var track    = root.querySelector('.wd-track');
  var slides   = Array.prototype.slice.call(track.children);
  var N        = slides.length;
  var GAP      = 22;
  var autoplay = root.getAttribute('data-autoplay') === '1';
  var interval = parseInt(root.getAttribute('data-interval'), 10) || 4000;

  function stepPx() { return track.children[0].getBoundingClientRect().width + GAP; }
  function perView() { return Math.max(1, Math.round((viewport.clientWidth + GAP) / stepPx())); }

  var thumbsWrap = document.querySelector('.wd-thumbs');
  var thumbs     = thumbsWrap ? Array.prototype.slice.call(thumbsWrap.querySelectorAll('.wd-thumb')) : [];

  if (N <= perView()) {
    root.querySelectorAll('.wd-arrow').forEach(function (a) { a.hidden = true; });
    if (thumbsWrap) thumbsWrap.hidden = true;
    return;
  }

  var cloneCount = Math.min(3, N);
  for (var i = 0; i < cloneCount; i++) {
    var c = slides[i].cloneNode(true);
    c.setAttribute('aria-hidden', 'true');
    c.setAttribute('tabindex', '-1');
    track.appendChild(c);
  }

  var index = 0, animating = false, safety = null;

  function done() {
    animating = false;
    clearTimeout(safety);
    if (index >= N) { index = 0; apply(false); }
    else if (index < 0) { index = N - 1; apply(false); }
  }

  function updateThumbs() {
    if (!thumbs.length) return;
    var real = ((index % N) + N) % N;
    thumbs.forEach(function (b, i) {
      var on = i === real;
      b.classList.toggle('is-active', on);
      b.setAttribute('aria-current', on ? 'true' : 'false');
    });
  }

  function apply(anim) {
    track.style.transition = anim ? 'transform .45s cubic-bezier(.22,.68,.36,1)' : 'none';
    track.style.transform  = 'translateX(' + (-index * stepPx()) + 'px)';
    updateThumbs();
    if (anim) { clearTimeout(safety); safety = setTimeout(done, 600); }
  }
  apply(false);

  function next() {
    if (animating) return;
    animating = true; index++; apply(true);
  }
  function prev() {
    if (animating) return;
    animating = true;
    if (index === 0) { index = N; apply(false); void track.offsetWidth; index = N - 1; apply(true); }
    else { index--; apply(true); }
  }
  function goTo(i) {
    if (animating || i === ((index % N) + N) % N) return;
    animating = true; index = i; apply(true);
  }

  thumbs.forEach(function (b, i) {
    b.addEventListener('click', function () { stop(); goTo(i); play(); });
  });

  track.addEventListener('transitionend', function (e) {
    if (e.target !== track || e.propertyName !== 'transform') return;
    done();
  });

  /* Drag to move (mouse, touch, pen — Pointer Events cover all three).
     A short move is left alone so a normal click/link-open still works;
     past the threshold it's treated as a swipe and snaps to the next/prev
     slide, or snaps back to the current one if it didn't go far enough. */
  var CLICK_SLOP  = 6;     // px — below this, it's a click, not a drag
  var COMMIT_RATIO = 0.18; // fraction of a slide's width to commit to a swipe
  var dragging = false, dragMoved = false, dragStartX = 0, dragDeltaX = 0, dragPointerId = null;

  function dragEnd() {
    if (!dragging) return;
    dragging = false;
    track.classList.remove('is-dragging');
    if (dragPointerId !== null) {
      try { track.releasePointerCapture(dragPointerId); } catch (e) {}
      dragPointerId = null;
    }
    var committed = dragMoved && Math.abs(dragDeltaX) >= stepPx() * COMMIT_RATIO;
    animating = true;
    if (committed && dragDeltaX < 0) {
      index++;
    } else if (committed && dragDeltaX > 0) {
      if (index === 0) { index = N; apply(false); void track.offsetWidth; index = N - 1; }
      else { index--; }
    }
    apply(true);
    play();
  }

  track.addEventListener('pointerdown', function (e) {
    if (animating || e.button !== undefined && e.button !== 0 && e.pointerType === 'mouse') return;
    dragging = true; dragMoved = false; dragDeltaX = 0;
    dragStartX = e.clientX;
    dragPointerId = e.pointerId;
    try { track.setPointerCapture(dragPointerId); } catch (err) {}
    track.classList.add('is-dragging');
    track.style.transition = 'none';
    stop();
  });
  track.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    dragDeltaX = e.clientX - dragStartX;
    if (Math.abs(dragDeltaX) > CLICK_SLOP) dragMoved = true;
    if (dragMoved) track.style.transform = 'translateX(' + (-index * stepPx() + dragDeltaX) + 'px)';
  });
  track.addEventListener('pointerup', dragEnd);
  track.addEventListener('pointercancel', dragEnd);

  /* A drag that moved must not also fire the slide's link. */
  track.addEventListener('click', function (e) {
    if (dragMoved) { e.preventDefault(); e.stopPropagation(); dragMoved = false; }
  }, true);

  var timer = null;
  function play() { if (autoplay && !timer && !document.hidden) timer = setInterval(next, interval); }
  function stop() { if (timer) { clearInterval(timer); timer = null; } }

  root.querySelector('.wd-next').addEventListener('click', function () { stop(); next(); play(); });
  root.querySelector('.wd-prev').addEventListener('click', function () { stop(); prev(); play(); });
  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', play);
  root.addEventListener('focusin', stop);
  root.addEventListener('focusout', play);
  document.addEventListener('visibilitychange', function () { document.hidden ? stop() : play(); });

  var rt;
  window.addEventListener('resize', function () {
    clearTimeout(rt);
    rt = setTimeout(function () { apply(false); }, 150);
  });

  play();
})();
</script>
<?php endif; ?>

<section>
  <div class="container">
    <div class="section-head reveal center">
      <span class="eyebrow">Why Eformics</span>
      <h2>What sixteen years in production actually teaches you.</h2>
    </div>
    <div class="grid-3">
      <div class="card reveal">
        <h3>Fully in-house</h3>
        <p>No subcontractors, no outsourcing. The person who scopes your project is on the same team that builds, deploys and supports it.</p>
      </div>
      <div class="card reveal">
        <h3>We run real software, daily</h3>
        <p>Meccora, Quotaire and Chantley are our own SaaS products, live in production. We know what "it actually works" means, because we live it.</p>
      </div>
      <div class="card reveal">
        <h3>One team, start to finish</h3>
        <p>Since 2009, from the first conversation through design, build, launch and ongoing support &mdash; the same team stays with your project.</p>
      </div>
    </div>
  </div>
</section>

<section style="background:var(--lavender);">
  <div class="container two-col">
    <div class="reveal">
      <span class="eyebrow">How we work</span>
      <h2>We start with your business, not a template.</h2>
      <p class="lede">Every successful software project starts with understanding how your business actually runs. Our team works closely with clients to design, develop and maintain solutions that are practical, scalable and built for everyday use.</p>
      <ul class="check-list">
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>Discovery &mdash; understanding your process before writing a line of code.</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>Design &amp; build &mdash; a working application, not just a mockup.</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>Launch &amp; support &mdash; the same team stays with your project after go-live.</li>
      </ul>
    </div>
    <div class="mock-panel reveal">
      <h3 style="margin-bottom:14px;">A note on how we build</h3>
      <p>We run three of our own SaaS products in production &mdash; Meccora, Quotaire and Chantley. Every kind of work on this page, big or small, is handled by the same team that ships and supports that software, day in and day out.</p>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="cta-band reveal">
      <h2>Not sure which of these your project needs?</h2>
      <p class="lede">Tell us what's going on &mdash; a bug, an idea, an unfinished project &mdash; and we'll tell you plainly what it'll take.</p>
      <div class="hero-cta"><a href="<?= url('/contact.php') ?>" class="btn btn-primary">Get started</a></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
