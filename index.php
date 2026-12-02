<?php
require_once __DIR__ . '/includes/bootstrap.php';
$products = all_products();
foreach ($products as &$product) { $product['id'] = $product['slug']; unset($product['slug']); }
unset($product);
$whatsapp = preg_replace('/\D/', '', setting('whatsapp_digits', '919282146274'));
$whatsappEnabled = setting('whatsapp_enabled', '1') === '1' && $whatsapp !== '';
$background = setting('background_color', '#07101b');
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $background)) $background = '#07101b';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#07101b" />
  <meta name="description"
    content="Discover considered jewellery and bespoke creations from Kriyash Jewels. Your vision, our creation." />
  <title>Kriyash Jewels — Your Vision • Our Creation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=Great+Vibes&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
  <style>:root{--ink:<?=h($background)?>;--navy:<?=h($background)?>;--navy2:<?=h($background)?>}</style>
</head>

<body>
  <div class="silk-backdrop" aria-hidden="true"></div>
  <div class="page-ornament page-ornament-left" aria-hidden="true"><img src="assets/ornament-left.png" alt=""></div>
  <div class="page-ornament page-ornament-right" aria-hidden="true"><img src="assets/ornament-right.png" alt=""></div>
  <header class="site-header" id="top">
    <a class="brand" href="#home" aria-label="Kriyash Jewels home"><img class="brand-logo" src="assets/kriyash-logo.png" alt="Kriyash Jewels"></a>
    <nav class="desktop-nav" aria-label="Main navigation"><a class="active" href="#home">Home</a><a
        href="#collections">Collections</a><a href="products.php">Products</a><a href="#about">About Us</a><a href="#contact">Contact</a></nav>
    <div class="header-actions"><button class="icon-btn search-open" aria-label="Search designs"><svg
          viewBox="0 0 24 24">
          <circle cx="10.8" cy="10.8" r="6.8" />
          <path d="m16 16 5 5" />
        </svg></button><button class="button button-outline enquire-open"><span class="wa-icon">◉</span> Enquire
        Now</button><button class="menu-toggle" aria-label="Open menu" aria-expanded="false"><i></i><i></i></button>
    </div>
  </header>
  <div class="mobile-nav" aria-hidden="true">
    <div class="mobile-nav-inner"><span class="eyebrow">KRIYASH JEWELS</span><a href="#home">Home <b>01</b></a><a
        href="#collections">Collections <b>02</b></a><a href="products.php">Products <b>03</b></a><a href="#about">About Us <b>04</b></a><a href="#contact">Contact
        <b>05</b></a><button class="button button-gold enquire-open">Enquire Now <span>↗</span></button>
      <p>Your Vision <em>•</em> Our Creation</p>
    </div>
  </div>
  <main>
    <section class="hero" id="home">
      <div class="hero-ornament ornament-left"></div>
      <div class="hero-ornament ornament-right"></div>
      <div class="hero-copy reveal">
        <div class="ganesh-mark" aria-hidden="true"><img src="assets/ganesh-mark.png" alt=""></div>
        <p class="eyebrow">CRAFTED WITH INTENTION · CHENNAI</p>
        <h1>KRIYASH<br><span>JEWELS</span></h1>
        <div class="tagline"><i></i><span>Your Vision <b>✦</b> Our Creation</span><i></i></div>
        <p class="hero-description">Timeless jewellery, thoughtfully created<br class="desktop-only"> for the moments
          that become your story.</p><a class="button button-gold hero-cta" href="#collections">EXPLORE COLLECTION
          <span>→</span></a>
        <div class="hero-note"><span>01</span><i></i> A LEGACY OF YOUR OWN</div>
      </div>
      <div class="hero-visual reveal">
        <div class="hero-image-wrap"><img src="assets/hero-necklace.webp"
            alt="Gold statement necklace styled in dramatic light" fetchpriority="high">
          <div class="image-shade"></div>
          <div class="hero-image-caption"><span>THE HEIRLOOM EDIT</span><small>01 / 04</small></div>
        </div>
        <div class="hero-side-note">MADE FOR YOUR MOMENTS <span>✦</span> MADE TO BE REMEMBERED</div>
        <div class="gold-orbit"></div>
      </div>
      <div class="hero-bottom"><span>SCROLL TO DISCOVER</span><i></i><span>EST. WITH A VISION</span></div>
    </section>
    <section class="category-strip" aria-label="Shop by category"><a class="category-card" href="#collections"
        data-category-link="Necklaces"><img
          src="assets/emerald-bridal-necklace-set.jpeg"
          alt="Emerald bridal necklace set" loading="lazy"><span class="category-frame"></span><span
          class="category-label">NECKLACES <b>↗</b></span></a><a class="category-card" href="#collections"
        data-category-link="Earrings"><img
          src="assets/emerald-pearl-jhumka.jpeg"
          alt="Emerald and pearl jhumka earrings" loading="lazy"><span class="category-frame"></span><span
          class="category-label">EARRINGS <b>↗</b></span></a><a class="category-card" href="#collections"
        data-category-link="Bangles"><img
          src="assets/ruby-floral-bangle.jpeg"
          alt="Gold bangle with ruby-coloured floral accents" loading="lazy"><span class="category-frame"></span><span class="category-label">BANGLES
          <b>↗</b></span></a><a class="category-card" href="#collections" data-category-link="Rings"><img
          src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=700&q=85"
          alt="Gold gemstone ring" loading="lazy"><span class="category-frame"></span><span class="category-label">RINGS
          <b>↗</b></span></a></section>
    <section class="featured section-pad" id="featured">
      <div class="section-heading reveal"><span class="eyebrow">CURATED FOR YOU</span>
        <h2>FEATURED <em>COLLECTION</em></h2>
        <p>Exclusive designs for your most meaningful moments.</p><span class="heading-flourish">✦</span>
      </div>
      <div class="carousel-wrap"><button class="carousel-arrow carousel-prev" aria-label="Previous designs">‹</button>
        <div class="product-track" id="featuredTrack"></div><button class="carousel-arrow carousel-next"
          aria-label="Next designs">›</button>
      </div>
      <div class="carousel-progress"><span></span></div><a class="text-link" href="#collections">DISCOVER ALL DESIGNS
        <b>↗</b></a>
    </section>
    <section class="craft-band">
      <div class="craft-image"><img
        src="<?=h(setting('story_image','assets/hero-necklace.webp'))?>"
          alt="Artisan hands bringing a fine jewellery design to life" loading="lazy"></div>
      <div class="craft-copy reveal"><span class="eyebrow">MADE AROUND YOU</span>
        <h2>Some stories deserve<br><em>their own design.</em></h2>
        <p>Bring us a feeling, a memory, or a sketch. We’ll shape your vision into a piece that feels unmistakably
          yours.</p><button class="button button-gold enquire-open" data-enquiry="custom">START YOUR CREATION
          <span>→</span></button>
        <div class="craft-signature">Designed with care <b>✦</b> Made to be kept</div>
      </div>
    </section>
    <section class="collections section-pad" id="collections">
      <div class="section-heading reveal"><span class="eyebrow">FIND YOUR SIGNATURE</span>
        <h2>THE <em>COLLECTIONS</em></h2>
        <p>Discover jewellery designed around your most precious moments.</p><span class="heading-flourish">✦</span>
      </div>
      <div class="collection-toolbar">
        <div class="filter-list" role="group" aria-label="Filter products"><button class="filter-chip active"
            data-filter="All">All designs <span>17</span></button><button class="filter-chip"
            data-filter="Necklaces">Necklaces</button><button class="filter-chip"
            data-filter="Earrings">Earrings</button><button class="filter-chip"
            data-filter="Bangles">Bangles</button><button class="filter-chip" data-filter="Rings">Rings</button><button
            class="filter-chip" data-filter="Bridal">Bridal</button></div><label class="sort-control">SORT BY <select
            id="sortSelect" aria-label="Sort products">
            <option value="featured">Featured</option>
            <option value="az">Name: A to Z</option>
            <option value="za">Name: Z to A</option>
          </select></label>
      </div>
      <div class="product-grid" id="productGrid"></div>
      <p class="result-count" id="resultCount"></p>
    </section>
    <section class="about section-pad" id="about">
      <div class="about-ornament">✦</div>
      <div class="about-content reveal"><span class="eyebrow">THE ART BEHIND EVERY CREATION</span>
        <h2>A vision becomes<br><em>something lasting.</em></h2>
        <p class="about-lead"><?=h(setting('about_lead','At Kriyash Jewels, every creation begins with you.'))?></p>
        <p><?=nl2br(h(setting('about_text','Founded by Rajensmith Rajendran, our studio is guided by a simple belief: the most beautiful jewellery is the piece that carries your story. We bring thoughtful craftsmanship, a designer’s eye, and personal attention to every detail—from the first conversation to the finishing touch.')))?></p>
        <p><?=nl2br(h(setting('story_text','For celebrations, for heirlooms, and for the feeling you want to keep close. Your vision finds its form here.')))?></p><a class="text-link" href="#contact">MEET YOUR DESIGNER <b>↗</b></a>
      </div>
      <div class="about-visual reveal"><img
        src="<?=h(setting('about_image','https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?auto=format&fit=crop&w=1000&q=85'))?>"
          alt="Intricate handcrafted gold jewellery detail" loading="lazy"><span
          class="about-image-caption">THOUGHTFULLY MADE IN CHENNAI</span><span class="about-stamp">KJ<br><small>EST.
            WITH A VISION</small></span></div>
    </section>
    <section class="contact section-pad" id="contact">
      <div class="section-heading reveal"><span class="eyebrow">LET'S MAKE IT PERSONAL</span>
        <h2>YOUR NEXT <em>HEIRLOOM</em></h2>
        <p>Tell us what you have in mind. We’d love to hear your story.</p><span class="heading-flourish">✦</span>
      </div>
      <div class="contact-layout">
        <div class="contact-details reveal"><span class="eyebrow">KRIYASH JEWELS · CHENNAI</span>
          <h3>Every great design<br>starts with a <em>conversation.</em></h3><a href="tel:<?=h(preg_replace('/\D/','',setting('phone_digits','919282146274')))?>"
            class="contact-line"><span>PHONE</span><b><?=h(setting('phone','+91 92821 46274'))?></b><i>↗</i></a><a
            href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=<?=rawurlencode(setting('email','rajensmith@gmail.com'))?>"
            class="contact-line"><span>EMAIL</span><b><?=h(setting('email','rajensmith@gmail.com'))?></b><i>↗</i></a>
          <div class="contact-line address-line"><span>VISIT</span><b><?=nl2br(h(setting('address','32 Second Street, Anandam Nagar, Ramapuram, Chennai 600089')))?></b></div><?php if($whatsappEnabled):?><a class="button button-outline whatsapp-link" target="_blank" rel="noopener"
            href="https://wa.me/<?=h($whatsapp)?>?text=<?=rawurlencode('Hello Kriyash Jewels, I would love to discuss a design.')?>"><span
              class="wa-icon">◉</span> CHAT WITH US ON WHATSAPP</a><?php endif;?>
        </div>
        <form class="enquiry-form reveal" id="contactForm" novalidate>
          <div class="honeypot" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="form-heading">
            <h3>Tell us your vision</h3><span>WE’LL BE IN TOUCH PERSONALLY</span>
          </div>
          <div class="form-row"><label>Your name<input name="name" required minlength="2"
                placeholder="e.g. Ananya Sharma" autocomplete="name"><small class="error"></small></label><label>Phone
              number<input name="phone" required inputmode="tel" placeholder="+91 98765 43210" autocomplete="tel"><small
                class="error"></small></label></div><label>Email address <span class="optional">OPTIONAL</span><input
              type="email" name="email" placeholder="you@example.com" autocomplete="email"><small
              class="error"></small></label><label>What are you looking for?<select name="category" required>
              <option value="">Choose a category</option>
              <option>Necklaces</option>
              <option>Earrings</option>
              <option>Bangles</option>
              <option>Rings</option>
              <option>Bridal jewellery</option>
              <option>Custom design</option>
              <option>Something else</option>
            </select><small class="error"></small></label><label>Your message<textarea name="message" required
              minlength="10" rows="3"
              placeholder="A little about the occasion or design you have in mind…"></textarea><small
              class="error"></small></label><button class="button button-gold form-submit" type="submit">OPEN GMAIL
            <span>→</span></button>
          <p class="form-footnote">Gmail opens with your enquiry ready. Review it and press Send there.</p>
          <div class="form-success" role="status"></div>
        </form>
      </div>
    </section>
  </main>
  <footer class="site-footer">
    <div class="footer-main">
      <div class="footer-brand"><a class="brand" href="#home" aria-label="Kriyash Jewels home"><img class="brand-logo" src="assets/kriyash-logo.png" alt="Kriyash Jewels"></a>
        <p>Your Vision <b>✦</b> Our Creation</p><small>Thoughtful jewellery, made personal.</small>
      </div>
      <div class="footer-col"><span>EXPLORE</span><a href="#home">Home</a><a href="#collections">Collections</a><a href="products.php">Products</a><a
          href="#about">Our Story</a><a href="#contact">Contact</a></div>
      <div class="footer-col"><span>GET IN TOUCH</span><a href="tel:<?=h(preg_replace('/\D/','',setting('phone_digits','919282146274')))?>"><?=h(setting('phone','+91 92821 46274'))?></a><a
          href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=<?=rawurlencode(setting('email','rajensmith@gmail.com'))?>"><?=h(setting('email','rajensmith@gmail.com'))?></a>
        <p><?=nl2br(h(setting('address','32 Second Street, Anandam Nagar, Ramapuram, Chennai 600089')))?></p>
      </div>
      <div class="footer-col footer-social"><span>FOLLOW THE STORY</span><div class="social-icon-row"><a class="social-icon-link" href="<?=h(setting('instagram_url','https://www.instagram.com/'))?>"
          target="_blank" rel="noopener" aria-label="Instagram" title="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle class="social-icon-dot" cx="18" cy="6" r=".7"></circle></svg></a><a class="social-icon-link" href="https://www.facebook.com/" target="_blank"
          rel="noopener" aria-label="Facebook" title="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.4C17.3 1.2 16.2 1 15 1c-3.5 0-5.8 2.1-5.8 5.9V9H6v4h3.2v8H14z"></path></svg></a><?php if(setting('youtube_url')):?><a class="social-icon-link" href="<?=h(setting('youtube_url'))?>" target="_blank" rel="noopener" aria-label="YouTube">▶</a><?php endif;?><?php if(setting('pinterest_url')):?><a class="social-icon-link" href="<?=h(setting('pinterest_url'))?>" target="_blank" rel="noopener" aria-label="Pinterest">P</a><?php endif;?><?php if($whatsappEnabled):?><a class="social-icon-link" href="https://wa.me/<?=h($whatsapp)?>" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"><svg class="whatsapp-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 11.7a8.2 8.2 0 0 1-12.1 7.2L3 20l1.2-4.9a8.2 8.2 0 1 1 16-3.4Z"></path><path d="M8 7.7c.2-.5.5-.5.8-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4-.1.6l-.6.7c-.2.2-.2.4 0 .6.6 1 1.5 1.8 2.5 2.3.2.1.4.1.6-.1l.8-1c.2-.2.4-.3.6-.2l1.7.8c.3.1.4.3.4.5 0 .4-.2 1.3-.7 1.7-.5.5-1.2.8-1.9.7-1.1-.1-2.6-.7-4.2-2.1-1.5-1.3-2.5-3-2.8-4.1-.3-.9.1-1.6.5-2Z"></path></svg></a><?php endif;?></div></div>
    </div>
    <div class="footer-bottom"><span>© 2026 Kriyash Jewels. All Rights Reserved.</span><span>CREATED WITH CARE IN
        CHENNAI <b>✦</b></span><a href="#top">BACK TO TOP ↑</a></div>
  </footer>
  <?php if($whatsappEnabled):?><a class="mobile-sticky-cta"
    href="https://wa.me/<?=h($whatsapp)?>?text=<?=rawurlencode('Hello Kriyash Jewels, I would love to make an enquiry.')?>"
    target="_blank" rel="noopener"><span>◉</span> ENQUIRE ON WHATSAPP <b>↗</b></a><?php endif;?>
  <a class="call-fab" href="tel:+919282146274" aria-label="Call Kriyash Jewels at +91 92821 46274" title="Call Kriyash Jewels"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 2.8 9.4 2a1.6 1.6 0 0 1 1.8.8l1.3 2.8a1.6 1.6 0 0 1-.4 1.9L10.5 9a14 14 0 0 0 4.5 4.5l1.5-1.6a1.6 1.6 0 0 1 1.9-.4l2.8 1.3a1.6 1.6 0 0 1 .8 1.8l-.8 2.8a2 2 0 0 1-2 1.5C10 18.7 5.3 14 5.1 4.8a2 2 0 0 1 1.5-2z"></path></svg></a>
  <div class="overlay" id="modalOverlay" aria-hidden="true">
    <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="dialogTitle"><button class="dialog-close"
        aria-label="Close dialog">×</button>
      <div class="dialog-content" id="dialogContent"></div>
    </div>
  </div>
  <div class="toast" role="status" aria-live="polite"></div>
  <?php require __DIR__ . '/includes/client-config.php'; ?>
  <script>window.KriyashProducts=<?=json_encode($products, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT)?>;</script>
  <script src="enquiry-form.js"></script>
  <script src="app.js"></script>
</body>

</html>
