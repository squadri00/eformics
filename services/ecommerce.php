<?php
$page = [
  'title'       => 'Ecommerce Development — Online Stores on ecommercetemplates.com | Eformics Systems',
  'description' => 'We design and build fast, good-looking online stores on the ecommercetemplates.com platform — your catalogue, checkout and payments, with a live demo store you can try.',
  'canonical'   => '/services/ecommerce.php',
  'section'     => 'services',
];
require __DIR__ . '/../partials/head.php';

$demoUrl = 'https://ectdemo.eformics.com';
$tick = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>';
$arrow = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>

<?php $ph = page_hero('ecommerce'); ?>
<section class="page-hero">
  <div class="container page-hero-grid">
    <div>
      <div class="breadcrumb"><a href="<?= url('/') ?>">Home</a> / <a href="<?= url('/') ?>#services">Services</a> / Ecommerce Development</div>
      <span class="pill">Ecommerce Development</span>
      <h1 style="margin-top:16px;max-width:20ch;">Online stores that look great and sell.</h1>
      <p class="lede">We design and build complete online stores on the <a href="https://www.ecommercetemplates.com" target="_blank" rel="noopener">ecommercetemplates.com</a> platform &mdash; a proven shopping cart with everything a store needs, wrapped in a fast, modern design made for your brand. Our design and development are done in-house, start to finish.</p>
      <div class="hero-cta">
        <a href="<?= e($demoUrl) ?>" class="btn btn-primary" target="_blank" rel="noopener">View the live demo store</a>
        <a href="<?= url('/contact.php') ?>" class="btn btn-outline">Start your store</a>
      </div>
    </div>
    <?php if ($ph !== ''): ?>
      <?= $ph ?>
    <?php else: ?>
    <a class="ec-mock reveal" href="<?= e($demoUrl) ?>" target="_blank" rel="noopener" aria-label="Open the live demo store">
      <span class="ec-browser">
        <span class="ec-bar"><i></i><i></i><i></i><em>ectdemo.eformics.com</em></span>
        <img src="<?= asset('/images/ecommerce/demo-home.webp') ?>" alt="Hemlane demo store home page" width="1440" height="900" loading="eager">
      </span>
      <span class="ec-phone"><img src="<?= asset('/images/ecommerce/demo-mobile.webp') ?>" alt="Hemlane demo store on a phone" width="390" height="844" loading="eager"></span>
    </a>
    <?php endif; ?>
  </div>
</section>

<section id="demo" style="background:var(--lavender);">
  <div class="container two-col">
    <div class="reveal">
      <span class="eyebrow">Live demo</span>
      <h2>Don&rsquo;t take our word for it &mdash; use a store we built.</h2>
      <p class="lede">Hemlane is a fully working demo store with real products, a real cart and a real checkout. Browse it on your phone and your laptop, switch the theme, change the language and currency, and open the view-only admin to see how a store owner manages it.</p>
      <p style="font-size:.92rem;color:var(--ink-soft);">It is a demonstration: the products and pictures are samples, and orders placed there are not charged or shipped.</p>
      <div class="hero-cta">
        <a href="<?= e($demoUrl) ?>" class="btn btn-primary" target="_blank" rel="noopener">Open the demo store <?= $arrow ?></a>
        <a href="<?= e($demoUrl) ?>/dashboard/" class="btn btn-outline" target="_blank" rel="noopener">See the store admin (view only)</a>
      </div>
    </div>
    <a class="ec-shot reveal" href="<?= e($demoUrl) ?>" target="_blank" rel="noopener" aria-label="Open the live demo store">
      <span class="ec-browser">
        <span class="ec-bar"><i></i><i></i><i></i><em>ectdemo.eformics.com</em></span>
        <img src="<?= asset('/images/ecommerce/demo-products.webp') ?>" alt="Product listing in the Hemlane demo store" width="1440" height="900" loading="lazy">
      </span>
    </a>
  </div>
</section>

<section id="included">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">What you get</span>
      <h2>A complete store, not just a pretty front page.</h2>
      <p class="lede">The platform handles the shopping cart, checkout and order management. We handle the design, the setup and the details that make it yours.</p>
    </div>
    <div class="grid-3">
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8M12 18v3"/></svg></div>
        <h3>Custom storefront design</h3>
        <p>A clean, fast design made around your brand and your products &mdash; not a stock template. Laid out to work first on a phone, where most shoppers are.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 11.5a2 2 0 0 0 2 1.5h8a2 2 0 0 0 2-1.5L21 7H6"/></svg></div>
        <h3>Cart and checkout</h3>
        <p>A full shopping cart with guest and account checkout, coupons, gift certificates, shipping options and order tracking, ready to use.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg></div>
        <h3>Online payments</h3>
        <p>Take cards and wallets through payment providers such as Stripe and PayPal, with the gateway set up and tested before launch.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/></svg></div>
        <h3>Products your way</h3>
        <p>Sizes, colours with their own pictures, options and dropdowns, stock levels, sale prices, reviews and wish lists &mdash; set up the way your catalogue actually works.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></div>
        <h3>Currencies, taxes, languages</h3>
        <p>Multiple currencies, regional sales tax, and a store in more than one language &mdash; set up for the places you actually sell.</p>
      </div>
      <div class="card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></div>
        <h3>An admin you can run yourself</h3>
        <p>Add products, change prices, process orders and see sales in a straightforward back office. No developer needed for day-to-day work.</p>
      </div>
    </div>
  </div>
</section>

<section style="background:var(--lavender);">
  <div class="container two-col">
    <div class="reveal">
      <span class="eyebrow">Why this platform</span>
      <h2>Proven software, with a design that&rsquo;s actually yours.</h2>
      <p class="lede"><a href="https://www.ecommercetemplates.com" target="_blank" rel="noopener">ecommercetemplates.com</a> has been powering online shops for years. We build on top of it rather than reinventing the shopping cart, so you get dependable checkout and order handling &mdash; and all our effort goes into how the store looks, feels and converts.</p>
      <ul class="check-list">
        <li><?= $tick ?>Tried and tested cart, checkout and order management</li>
        <li><?= $tick ?>A design that is made for you, not recycled from a template</li>
        <li><?= $tick ?>You own the store and can add products and content yourself</li>
        <li><?= $tick ?>Hosting, SSL, email and search-engine setup handled for you</li>
        <li><?= $tick ?>The same in-house team supports it after launch</li>
      </ul>
    </div>
    <div class="mock-panel reveal">
      <h3 style="margin-bottom:14px;">Extras we can add</h3>
      <ul class="check-list">
        <li><?= $tick ?>An AI chatbot that answers customer questions from your own store pages</li>
        <li><?= $tick ?>An installable phone app version of your store (PWA)</li>
        <li><?= $tick ?>Catalogue mode, for showing products without selling online</li>
        <li><?= $tick ?>Product likes, reviews and &ldquo;customers also bought&rdquo;</li>
        <li><?= $tick ?>Several store themes to choose from, or a fully custom one</li>
        <li><?= $tick ?>Moving an existing store to a fresh, modern design</li>
      </ul>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">How it works</span>
      <h2>From first call to first order.</h2>
      <p class="lede">A simple process, run by the same small team from start to finish.</p>
    </div>
    <div class="steps">
      <div class="step reveal"><h3>Plan</h3><p>We talk through what you sell, who buys it and how you want to take payment, then agree the scope.</p></div>
      <div class="step reveal"><h3>Design</h3><p>You see the store design before it is built, and we refine it with you.</p></div>
      <div class="step reveal"><h3>Build &amp; load</h3><p>We build the storefront, set up payments, shipping and tax, and load your products.</p></div>
      <div class="step reveal"><h3>Launch &amp; support</h3><p>We test a full order, go live on your domain and stay on hand after launch.</p></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="cta-band reveal">
      <h2>Ready to see it for yourself?</h2>
      <p class="lede">Try the demo store, then tell us about the store you have in mind. We&rsquo;ll tell you honestly what it will take.</p>
      <div class="hero-cta">
        <a href="<?= e($demoUrl) ?>" class="btn btn-primary" target="_blank" rel="noopener">View the live demo store</a>
        <a href="<?= url('/contact.php') ?>" class="btn btn-outline">Contact us</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
