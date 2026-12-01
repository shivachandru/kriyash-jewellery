(() => {
  'use strict';

  const products = Array.isArray(window.KriyashProducts) ? window.KriyashProducts : [];
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const escapeHTML = value => String(value).replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  })[char]);
  const storage = {
    get() {
      try { return JSON.parse(localStorage.getItem('kriyash-favorites') || '[]'); }
      catch { return []; }
    },
    set(value) {
      try { localStorage.setItem('kriyash-favorites', JSON.stringify(value)); }
      catch { /* The page still works when browser storage is unavailable. */ }
    }
  };

  const overlay = $('#modalOverlay');
  const dialogContent = $('#dialogContent');
  const grid = $('#productGrid');
  const track = $('#featuredTrack');
  const count = $('#resultCount');
  let favorites = storage.get().filter(id => products.some(product => product.id === id));
  let activeFilter = 'All';
  let lastFocus = null;
  let toastTimer;

  function productCard(product) {
    const saved = favorites.includes(product.id);
    return `<article class="product-card" data-id="${escapeHTML(product.id)}">
      <button class="heart-btn ${saved ? 'faved' : ''}" type="button" data-favorite="${escapeHTML(product.id)}" aria-label="${saved ? 'Remove' : 'Add'} ${escapeHTML(product.name)} ${saved ? 'from' : 'to'} favourites">${saved ? '♥' : '♡'}</button>
      <a class="product-card-link" href="product.php?id=${encodeURIComponent(product.id)}" aria-label="View ${escapeHTML(product.name)} details">
        <div class="product-image"><img src="${escapeHTML(product.image)}" alt="${escapeHTML(product.alt)}" loading="lazy"></div>
        <div class="product-info"><span class="product-kicker">${escapeHTML(product.collection)}</span><h3>${escapeHTML(product.name)}</h3>
        <p>${escapeHTML(product.category)} · Thoughtfully made</p><div class="product-foot"><span class="price">${escapeHTML(product.price)}</span><span class="details-btn">VIEW PRODUCT ↗</span></div></div>
      </a>
    </article>`;
  }

  function renderFeatured() {
    if (track) {
      const featured = products.filter(product => product.featured);
      track.innerHTML = (featured.length ? featured : products).slice(0, 8).map(productCard).join('');
    }
  }

  function renderGrid() {
    if (!grid) return;
    let shown = products.filter(product => activeFilter === 'All' || product.category === activeFilter);
    const sort = $('#sortSelect')?.value;
    if (sort === 'az') shown.sort((a, b) => a.name.localeCompare(b.name));
    if (sort === 'za') shown.sort((a, b) => b.name.localeCompare(a.name));
    grid.innerHTML = shown.length ? shown.map(productCard).join('') : '<div class="no-results"><b>No designs found.</b> Choose another category to discover more pieces.</div>';
    if (count) count.textContent = `SHOWING ${shown.length} ${shown.length === 1 ? 'DESIGN' : 'DESIGNS'}${activeFilter !== 'All' ? ` · ${activeFilter.toUpperCase()}` : ''}`;
  }

  function render() { renderFeatured(); renderGrid(); }

  function hydrateFilters() {
    const preferred = ['Necklaces', 'Earrings', 'Bangles', 'Rings', 'Pendants', 'Bridal'];
    const categories = [...new Set(products.map(product => product.category).filter(Boolean))]
      .sort((a, b) => (preferred.indexOf(a) < 0 ? 999 : preferred.indexOf(a)) - (preferred.indexOf(b) < 0 ? 999 : preferred.indexOf(b)) || a.localeCompare(b));
    $$('.filter-list,[aria-label="Filter products"]').forEach(group => {
      group.innerHTML = `<button class="filter-chip active" data-filter="All">All designs <span>${products.length}</span></button>` +
        categories.map(category => `<button class="filter-chip" data-filter="${escapeHTML(category)}">${escapeHTML(category)}</button>`).join('');
    });
  }

  function showToast(message) {
    const toast = $('.toast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
  }

  function openModal(content) {
    if (!overlay || !dialogContent) return;
    lastFocus = document.activeElement;
    dialogContent.innerHTML = content;
    overlay.classList.add('open');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    $('.dialog-close', overlay)?.focus();
  }

  function closeModal() {
    if (!overlay) return;
    overlay.classList.remove('open');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (dialogContent) dialogContent.innerHTML = '';
    lastFocus?.focus();
  }

  function whatsappURL(message) {
    const number = (window.KriyashSite?.whatsappDigits || '919282146274').replace(/\D/g, '');
    return `https://wa.me/${number}?text=${encodeURIComponent(message)}`;
  }

  function showProduct(product) {
    const message = `Hello Kriyash Jewels, I am interested in ${product.name}. I would like to know more about this design.`;
    openModal(`<article class="product-detail"><div class="detail-image"><img src="${escapeHTML(product.image)}" alt="${escapeHTML(product.alt)}"></div>
      <div class="detail-copy"><span class="eyebrow">${escapeHTML(product.collection)} · ${escapeHTML(product.category)}</span><h2 id="dialogTitle">${escapeHTML(product.name)}</h2>
      <span class="detail-price">${escapeHTML(product.price)}</span><p>${escapeHTML(product.description)}</p><div class="detail-specs">${product.tags.map(tag => `<span>✦ &nbsp;${escapeHTML(tag.toUpperCase())}</span>`).join('')}</div>
      <p>Each Kriyash creation is discussed with you personally. Ask about materials, finish, sizing and customisation.</p>
      <div class="detail-actions">${window.KriyashSite?.whatsappEnabled===false?'':`<a class="button button-gold" target="_blank" rel="noopener" href="${whatsappURL(message)}">ASK ABOUT THIS DESIGN ↗</a>`}<button class="button button-outline enquire-open" data-enquiry="${escapeHTML(product.name)}">REQUEST A CALLBACK</button>
      <a class="text-link" href="product.php?id=${encodeURIComponent(product.id)}">VIEW PRODUCT PAGE ↗</a></div></div></article>`);
  }

  function showSearch() {
    openModal('<div class="search-dialog"><span class="eyebrow">FIND YOUR PIECE</span><h2 id="dialogTitle">Search the collection</h2><input class="search-box" id="searchInput" type="search" placeholder="Try necklace or bridal" autocomplete="off"><div class="search-results" id="searchResults"></div></div>');
    const input = $('#searchInput');
    if (!input) return;
    input.focus();
    const update = () => {
      const query = input.value.trim().toLowerCase();
      const found = products.filter(product => `${product.name} ${product.category} ${product.collection}`.toLowerCase().includes(query));
      $('#searchResults').innerHTML = found.length ? found.map(product => `<button class="search-result" type="button" data-details="${escapeHTML(product.id)}"><img src="${escapeHTML(product.image)}" alt=""><span><strong>${escapeHTML(product.name)}</strong><small>${escapeHTML(product.category)} · ${escapeHTML(product.collection)}</small></span></button>`).join('') : '<div class="no-results">No designs found. Try earrings or rings.</div>';
    };
    input.addEventListener('input', update);
    update();
  }

  function toggleMenu(force) {
    const menu = $('.mobile-nav');
    const button = $('.menu-toggle');
    if (!menu || !button) return;
    const open = typeof force === 'boolean' ? force : !menu.classList.contains('open');
    menu.classList.toggle('open', open);
    menu.setAttribute('aria-hidden', String(!open));
    button.setAttribute('aria-expanded', String(open));
    button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    document.body.classList.toggle('menu-open', open);
  }

  hydrateFilters();
  render();
  if ($('#contactForm')) window.bindKriyashEnquiryForm?.($('#contactForm'));

  $$('.filter-chip').forEach(button => button.addEventListener('click', () => {
    activeFilter = button.dataset.filter || 'All';
    $$('.filter-chip').forEach(chip => chip.classList.toggle('active', chip === button));
    renderGrid();
  }));
  $('#sortSelect')?.addEventListener('change', renderGrid);
  $$('[data-category-link]').forEach(link => link.addEventListener('click', () => {
    activeFilter = link.dataset.categoryLink || 'All';
    $$('.filter-chip').forEach(button => button.classList.toggle('active', button.dataset.filter === activeFilter));
    renderGrid();
  }));

  document.addEventListener('click', event => {
    const target = event.target;
    const favoriteButton = target.closest('[data-favorite]');
    if (favoriteButton) {
      const id = favoriteButton.dataset.favorite;
      favorites = favorites.includes(id) ? favorites.filter(value => value !== id) : [...favorites, id];
      storage.set(favorites);
      render();
      showToast(favorites.includes(id) ? 'Added to your saved designs.' : 'Removed from your saved designs.');
      return;
    }
    const detailButton = target.closest('[data-details]');
    if (detailButton) {
      const product = products.find(item => item.id === detailButton.dataset.details);
      if (product) showProduct(product);
      return;
    }
    const enquiryButton = target.closest('.enquire-open');
    if (enquiryButton) {
      const subject = enquiryButton.dataset.enquiry || '';
      const form = document.querySelector('#contactForm');
      if (form && !overlay?.classList.contains('open')) {
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        form.querySelector('[name="category"]')?.focus({ preventScroll: true });
      } else {
        closeModal();
        if (form) form.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      if (subject && form) {
        const message = form.querySelector('[name="message"]');
        if (message && !message.value.trim()) message.value = `I’m interested in ${subject}. `;
      }
      return;
    }
    if (target.closest('.search-open')) { showSearch(); return; }
    if (target.closest('.dialog-close') || target === overlay) closeModal();
    if (target.closest('.menu-toggle')) toggleMenu();
    if (target.closest('.mobile-nav a')) toggleMenu(false);
    if (target.closest('.carousel-prev')) track?.scrollBy({ left: -(track.clientWidth * 0.82), behavior: 'smooth' });
    if (target.closest('.carousel-next')) track?.scrollBy({ left: track.clientWidth * 0.82, behavior: 'smooth' });
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      if (overlay?.classList.contains('open')) closeModal();
      toggleMenu(false);
    }
  });

  if (track) track.addEventListener('scroll', () => {
    const progress = $('.carousel-progress span');
    if (!progress) return;
    const max = track.scrollWidth - track.clientWidth;
    progress.style.width = max > 0 ? `${Math.min(100, 34 + 66 * track.scrollLeft / max)}%` : '100%';
  }, { passive: true });

  const header = $('.site-header');
  window.addEventListener('scroll', () => header?.classList.toggle('scrolled', window.scrollY > 30), { passive: true });
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('in-view'); observer.unobserve(entry.target); }
    }), { threshold: 0.13 });
    $$('.reveal').forEach(element => observer.observe(element));
  } else $$('.reveal').forEach(element => element.classList.add('in-view'));
})();
