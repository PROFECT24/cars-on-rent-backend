(() => {
  const esc = (v = '') => String(v).replace(/[&<>'"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]));
  const url = (image) => image?.url || (image?.path ? `/storage/${image.path}` : '');
  const set = (selector, value) => { const e = document.querySelector(selector); if (e && value !== undefined) e.textContent = value; };
  const icon = (name) => ({
    car:'<path d="M4 16h16M5 16l1.5-4.6A3 3 0 0 1 9.4 9.3h5.2a3 3 0 0 1 2.9 2.1L19 16"/><path d="M8 20v-2M16 20v-2"/>',
    plane:'<path d="M10 20l2-5 8-2.5a1.6 1.6 0 0 0 0-3L12 7 10 2 8 7 3 9.5a1.6 1.6 0 0 0 0 3L8 15Z"/>',
    road:'<path d="M9 3 7 21M15 3l2 18M12 4v3M12 11v3M12 18v3"/>',
    mountain:'<path d="M3 19l6-10 4 6 2-3 6 7Z"/>',
    case:'<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/>',
    users:'<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.7-5 6-5s6 2 6 5"/><path d="M16 6.5a3 3 0 0 1 0 5.8M18 20c0-2-.7-3.5-2-4.5"/>',
    pin:'<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
    calendar:'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18M8 15h2M14 15h2"/>',
    check:'<circle cx="12" cy="12" r="8"/><path d="m9 12 2 2 4-4"/>',
    shield:'<path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-4"/>',
    food:'<path d="M7 3v8M4 3v5a3 3 0 0 0 6 0V3M7 11v10M15 3v18M15 3c3 0 5 2.5 5 5v3h-5"/>',
    bed:'<path d="M3 19v-8h18v8M3 15h18M7 11V7h5a3 3 0 0 1 3 3v1M3 19v2M21 19v2"/>',
    map:'<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3Z"/><path d="M9 3v15M15 6v15"/>',
    chevron:'<path d="m7 10 5 5 5-5"/>'
  }[name] || '');
  const svg = (name) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icon(name)}</svg>`;

  fetch('/cms-content', {headers:{Accept:'application/json'}}).then(r => r.ok ? r.json() : null).then(data => {
    if (!data) return;
    const s = data.settings || {}, sections = data.sections || {}, banners = data.banners || [];
    const nav = document.getElementById('navLinks');
    const hasPackages = (data.packages || []).length > 0;
    const menuItems = (data.menu?.items || []).filter(item => item.is_active && (hasPackages || !['/#packages', '#packages'].includes(item.url)));
    if (hasPackages && !menuItems.some(item => ['/#packages', '#packages'].includes(item.url))) {
      const fleetIndex = menuItems.findIndex(item => item.url === '/#fleet' || item.url === '#fleet');
      menuItems.splice(fleetIndex < 0 ? menuItems.length : fleetIndex + 1, 0, {label: 'Packages', url: '/#packages'});
    }
    if (nav && data.menu && Array.isArray(data.menu.items)) {
      const mobileCta = nav.querySelector('.nav__mobile-cta');
      nav.querySelectorAll('.nav__link').forEach(link => link.remove());
      const links = document.createDocumentFragment();
      menuItems.forEach(item => {
        const link = document.createElement('a');
        link.className = 'nav__link';
        link.href = item.url || '#';
        link.textContent = item.label;
        links.appendChild(link);
      });
      nav.insertBefore(links, mobileCta);
    }
    const heroBanner = banners.find(b => b.position === 1), aboutBanner = banners.find(b => b.position === 2), ctaBanner = banners.find(b => b.position === 3);
    if (typeof CONFIG !== 'undefined') {
      if (s.site_name) CONFIG.BUSINESS_NAME = s.site_name;
      if (s.whatsapp_number) CONFIG.WHATSAPP_NUMBER = String(s.whatsapp_number).replace(/\D/g, '');
    }
    const whatsAppMessage = `Hello ${s.site_name || 'Cars on Rent'},\n\nI would like to enquire about a car rental across Northeast India.\n\nPlease share availability and pricing.\n\nThank you.`;
    document.querySelectorAll('.js-wa').forEach(a => { a.href = `https://wa.me/${s.whatsapp_number || ''}?text=${encodeURIComponent(whatsAppMessage)}`; });
    document.querySelectorAll('a[href^="tel:"]').forEach(a => { a.href = `tel:${String(s.phone || '').replace(/\D/g, '')}`; });
    document.querySelectorAll('a[href^="mailto:"]').forEach(a => { a.href = `mailto:${s.email || ''}`; a.textContent = s.email || ''; });
    if (heroBanner) { const im = document.querySelector('#heroImg'); if(im && url(heroBanner.image)) { im.src=url(heroBanner.image); im.alt=heroBanner.image_alt || ''; } set('.hero__title', heroBanner.title || sections.hero?.title); set('.hero__sub', heroBanner.description || sections.hero?.description); const a = document.querySelector('.hero__cta .btn--accent'); if(a) { a.textContent=heroBanner.button_label || a.textContent; a.href=heroBanner.button_url || '#contact'; } }
    if (aboutBanner) { const im=document.querySelector('.about__media img'); if(im && url(aboutBanner.image)) { im.src=url(aboutBanner.image); im.alt=aboutBanner.image_alt || ''; } }
    if (ctaBanner) { const im=document.querySelector('.cta__bg'); if(im && url(ctaBanner.image)) {im.src=url(ctaBanner.image);im.alt=ctaBanner.image_alt||'';} set('.cta .h2', ctaBanner.title || sections.cta?.title); set('.cta p', ctaBanner.description || sections.cta?.description); const a=document.querySelector('.cta .btn--accent'); if(a) {a.textContent=ctaBanner.button_label||a.textContent;a.href=ctaBanner.button_url||'#contact';} }
    if (sections.about) { set('#about .eyebrow',sections.about.eyebrow);set('#about .h2',sections.about.title);const p=document.querySelectorAll('#about .about__body p:not(.eyebrow)');if(p[0])p[0].textContent=sections.about.lead;if(p[1])p[1].textContent=sections.about.body; const list=document.querySelector('#about .about__list');if(list)list.innerHTML=(sections.about.items||[]).map(x=>`<li>${esc(x)}</li>`).join(''); }
    if (sections.trust) { document.querySelectorAll('.trust-grid .trust').forEach((card,i)=>{const v=sections.trust.items?.[i];if(v){set(`.trust-grid .trust:nth-child(${i+1}) h3`,v.title);set(`.trust-grid .trust:nth-child(${i+1}) p`,v.description);}}); }
    const fleet = document.querySelector('#fleetGrid'); if (fleet) fleet.innerHTML=(data.fleet||[]).map(v=>`<article class="vcard reveal is-in"><div class="vcard__media"><span class="vcard__tag">${esc(v.badge||'')}</span><img src="${url(v.image)}" alt="${esc(v.image_alt||v.name)}" loading="lazy" width="1024" height="768"></div><div class="vcard__body"><div class="vcard__title-row"><h3>${esc(v.name)}</h3><span class="vcard__status"><span></span>Popular</span></div><ul class="vcard__features">${(v.features||[]).map(f=>`<li><span class="vcard__feature-icon">${svg(f.icon)}</span><span>${esc(f.text)}</span></li>`).join('')}</ul><button class="btn btn--fleet-wa js-fleet-wa" type="button" data-vehicle="${esc(v.name)}">${esc(v.enquiry_label||'Enquire on WhatsApp')}</button></div></article>`).join('');
    const packageGrid = document.querySelector('#packageGrid');
    const packageSection = document.querySelector('#packages');
    if (packageGrid && packageSection) {
      const packages = data.packages || [];
      packageSection.hidden = packages.length === 0;
      const phone = String(s.phone || '').replace(/\D/g, '');
      packageGrid.innerHTML = packages.map(item => {
        const price = String(item.price || '').trim();
        const displayPrice = price.startsWith('₹') ? price : `₹${price}`;
        return `<article class="vcard package-card reveal is-in" data-package-id="${esc(item.id)}" tabindex="0" aria-label="View details for ${esc(item.title)}">
          <div class="vcard__media">
            ${item.image ? `<img src="${esc(url(item.image))}" alt="${esc(item.title)}" loading="lazy">` : `<div class="package-card__image-empty" role="img" aria-label="${esc(item.title)} image unavailable"></div>`}
            <span class="package-card__badge">${svg('mountain')}<span>${esc(item.badge || 'TRAVEL PACKAGE')}</span></span>
          </div>
          <div class="package-card__body">
            <div class="package-card__overview">
              <h3 class="package-card__title">${esc(item.title)}</h3>
              ${item.region ? `<p class="package-card__region">${svg('pin')}<span>${esc(item.region)}</span></p>` : ''}
              <p class="package-card__description">${esc(item.description)}</p>
            </div>
            <div class="package-card__meta">
              ${item.duration ? `<span>${svg('calendar')}<span>${esc(item.duration)}</span></span>` : ''}
              ${item.group_size ? `<span>${svg('users')}<span>${esc(item.group_size)}</span></span>` : ''}
              ${item.vehicle ? `<span>${svg('car')}<span>${esc(item.vehicle)}</span></span>` : ''}
            </div>
            <div class="package-card__footer">
              <div><span class="package-card__starting">Starting From</span><strong>${esc(displayPrice)}</strong><span class="package-card__per-person">/ per person</span></div>
              <button class="package-card__cta package-card__details" type="button" data-package-id="${esc(item.id)}">View Details</button>
            </div>
          </div>
        </article>`;
      }).join('');
      initPackageSlider();
      initPackageModal(packages, phone);
    }
    const selectOptions=(data.fleet||[]).map(v=>`<option>${esc(v.name)}</option>`).join(''); document.querySelectorAll('#q-vehicle,#e-vehicle').forEach(sel=>{const first=sel.querySelector('option')?.outerHTML||'<option value="">Select vehicle</option>';sel.innerHTML=first+selectOptions;});
    const destinations=document.querySelector('#destGrid');if(destinations) destinations.innerHTML=(data.destinations||[]).map(d=>`<button class="dcard reveal is-in js-dest-wa" type="button" data-dest="${esc(d.name)}"><img src="${url(d.image)}" alt="${esc(d.image_alt||d.name)}" loading="lazy"><span class="dcard__body"><h3>${esc(d.name)}</h3><p>${esc(d.description)}</p><span class="dcard__cta">Plan This Trip ${svg('road')}</span></span></button>`).join('');
    const services=document.querySelector('#servicesGrid');if(services) services.innerHTML=(data.services||[]).map(x=>`<article class="service reveal is-in"><span class="service__ico">${svg(x.icon)}</span><h3>${esc(x.title)}</h3><p>${esc(x.description)}</p></article>`).join('');
    const gallery = document.querySelector('#galleryGrid');
    const galleryModal = document.querySelector('#galleryModal');
    const galleryModalGrid = document.querySelector('#galleryModalGrid');
    const galleryMore = document.querySelector('#galleryShowMore');
    const galleryEmpty = document.querySelector('#galleryEmpty');
    const galleryItems = (data.gallery || []).map((item, index) => ({
      src: url(item.media),
      alt: item.media?.alt_text || item.title || `Cars on Rent travel photo ${index + 1}`,
    }));
    window.cmsGalleryItems = galleryItems;
    if (gallery && galleryModalGrid) {
      const renderCards = () => galleryItems.map((item, index) => `<button class="gcard reveal is-in" type="button" data-gallery-index="${index}" aria-label="Open gallery photo ${index + 1}"><img src="${esc(item.src)}" alt="${esc(item.alt)}" loading="lazy" decoding="async"><span class="gcard__zoom" aria-hidden="true">${svg('check')}</span></button>`).join('');
      gallery.innerHTML = renderCards();
      gallery.style.display = '';
      galleryModalGrid.innerHTML = renderCards();
      if (galleryEmpty) galleryEmpty.hidden = galleryItems.length > 0;

      const updateGalleryPreview = () => {
        const columns = Math.max(1, getComputedStyle(gallery).gridTemplateColumns.split(' ').length);
        const visibleCount = columns * 3;
        [...gallery.children].forEach((card, index) => { card.hidden = index >= visibleCount; });
        if (galleryMore) galleryMore.hidden = galleryItems.length <= visibleCount;
      };
      updateGalleryPreview();
      window.addEventListener('resize', updateGalleryPreview);

      if (galleryMore && galleryModal) {
        let lastGalleryFocus = null;
        const closeGalleryModal = () => {
          galleryModal.hidden = true;
          document.body.style.overflow = '';
          lastGalleryFocus?.focus?.();
        };
        galleryMore.addEventListener('click', () => {
          lastGalleryFocus = document.activeElement;
          galleryModal.hidden = false;
          document.body.style.overflow = 'hidden';
          document.querySelector('#galleryModalClose')?.focus();
        });
        document.querySelector('#galleryModalClose')?.addEventListener('click', closeGalleryModal);
        galleryModal.addEventListener('click', event => {
          if (event.target === galleryModal) closeGalleryModal();
        });
        galleryModal.addEventListener('keydown', event => {
          if (event.key === 'Escape') closeGalleryModal();
        });
      }
    }
    const testimonialGrid = document.querySelector('#testimonialGrid');
    const testimonialSection = document.querySelector('#testimonials');
    if (testimonialGrid) {
      const items = data.testimonials || [];
      testimonialSection.hidden = items.length === 0;
      testimonialGrid.innerHTML = items.map(t => {
        const name = String(t.name || '');
        const initial = esc(name.trim().charAt(0).toUpperCase() || 'U');
        const rating = Math.min(5, Math.max(0, Number(t.rating) || 0));
        return `<article class="testimonial reveal is-in">
          <span class="testimonial__quote-mark" aria-hidden="true">“</span>
          <p class="testimonial__quote">${esc(t.body)}</p>
          <div class="testimonial__person">
            ${t.image ? `<img class="testimonial__photo" src="${url(t.image)}" alt="${esc(name)}">` : `<span class="testimonial__photo testimonial__photo--initial" aria-hidden="true">${initial}</span>`}
            <div>
              <h3 class="testimonial__name">${esc(name)}</h3>
              ${t.designation ? `<p class="testimonial__role">${esc(t.designation)}</p>` : ''}
              ${rating ? `<span class="testimonial__rating" aria-label="${rating} out of 5 stars">${'★'.repeat(rating)}${'☆'.repeat(5 - rating)}</span>` : ''}
            </div>
          </div>
        </article>`;
      }).join('');
      initTestimonialSlider();
    }
    if(s.address) {document.querySelectorAll('.contact__list li:first-child p,.footer__col p:first-of-type').forEach(e=>e.textContent=s.address);}
    if(s.phone) document.querySelectorAll('.contact__list a[href^="tel:"],.footer__contact-line a[href^="tel:"]').forEach(e=>e.textContent=s.phone);
    if(s.map_embed_url){const map=document.querySelector('.map iframe');if(map)map.src=s.map_embed_url;}
  }).catch(()=>{});

  function initTestimonialSlider() {
    const root = document.getElementById('testimonialSlider');
    const viewport = root?.querySelector('.tslider__viewport');
    const track = document.getElementById('testimonialGrid');
    if (!root || !viewport || !track) return;
    initializeSlider(
      root,
      viewport,
      track,
      root.querySelector('.tslider__arrow--prev'),
      root.querySelector('.tslider__arrow--next'),
      null,
      () => window.matchMedia('(max-width: 900px)').matches ? 1 : 4
    );
  }

  function initPackageSlider() {
    const root = document.getElementById('packageSlider');
    const viewport = root?.querySelector('.package-slider__viewport');
    const track = document.getElementById('packageGrid');
    if (!root || !viewport || !track) return;
    initializeSlider(
      root,
      viewport,
      track,
      root.querySelector('#packagePrev'),
      root.querySelector('#packageNext'),
      null,
      () => window.matchMedia('(max-width: 768px)').matches ? 1 : window.matchMedia('(max-width: 1024px)').matches ? 2 : 3
    );
    const floatingActions = document.querySelector('.fabs');
    if (floatingActions && 'IntersectionObserver' in window) {
      const observer = new IntersectionObserver(([entry]) => {
        floatingActions.classList.toggle('fabs--packages-visible', entry.isIntersecting);
      }, {threshold: 0.1});
      observer.observe(root);
    }
  }

  function initPackageModal(packages, phone) {
    const modal = document.getElementById('packageModal');
    const dialog = modal?.querySelector('.package-modal__dialog');
    const content = document.getElementById('packageModalContent');
    const closeButton = modal?.querySelector('.package-modal__close');
    const packageById = new Map(packages.map(item => [String(item.id), item]));
    let returnFocus = null;
    let imageIndex = 0;
    let packageImages = [];

    if (!modal || !dialog || !content || !closeButton) return;

    const close = () => {
      if (modal.hidden) return;
      modal.hidden = true;
      document.body.style.overflow = '';
      returnFocus?.focus();
    };
    const showImage = (index) => {
      if (!packageImages.length) return;
      imageIndex = (index + packageImages.length) % packageImages.length;
      const mainImage = content.querySelector('.package-modal__main-image');
      if (mainImage) mainImage.src = packageImages[imageIndex];
      content.querySelectorAll('.package-modal__thumb').forEach((thumb, thumbIndex) => {
        thumb.classList.toggle('is-active', thumbIndex === imageIndex);
        thumb.setAttribute('aria-pressed', String(thumbIndex === imageIndex));
      });
    };
    const open = (item, trigger) => {
      returnFocus = trigger;
      const price = String(item.price || '').trim();
      const displayPrice = price.startsWith('₹') ? price : `₹${price}`;
      packageImages = [item.image, ...(item.images || [])]
        .filter(Boolean)
        .map(url)
        .filter((source, index, sources) => source && sources.indexOf(source) === index);
      imageIndex = 0;
      const itinerary = Array.isArray(item.itinerary) ? item.itinerary.filter(Boolean) : [];
      const hasItineraryDescriptions = itinerary.some(value => String(value).includes('|'));
      const badge = item.badge || 'TRAVEL PACKAGE';
      const trustMarkup = `<div class="package-modal__trust"><span class="package-modal__trust-icon">${svg('shield')}</span><div><strong>Trusted &amp; Safe Travel</strong><p>Verified stays, local guides and 24/7 support for a worry-free journey.</p></div></div>`;
      const imageMarkup = packageImages.length
        ? `<div class="package-modal__gallery">
             <div class="package-modal__photo">
               <img class="package-modal__main-image" src="${esc(packageImages[0])}" alt="${esc(item.title)}">
               <span class="package-modal__badge">${svg('mountain')}${esc(badge)}</span>
               <button class="package-modal__image-nav package-modal__image-nav--prev" type="button" aria-label="Previous package photo">‹</button>
               <button class="package-modal__image-nav package-modal__image-nav--next" type="button" aria-label="Next package photo">›</button>
             </div>
             <div class="package-modal__thumbs">${packageImages.map((source, index) => `<button class="package-modal__thumb${index === 0 ? ' is-active' : ''}" type="button" aria-label="Show package photo ${index + 1}" aria-pressed="${index === 0}"><img src="${esc(source)}" alt=""></button>`).join('')}</div>
             ${trustMarkup}
           </div>`
        : `<div class="package-modal__gallery package-modal__gallery--empty"><div class="package-modal__empty-state"><span>${svg('mountain')}</span><strong>${esc(badge)}</strong></div>${trustMarkup}</div>`;
      const itineraryMarkup = itinerary.length
        ? `<section class="package-modal__itinerary">
             <h3>${svg('map')}<span>Itinerary Highlights</span></h3>
             <ol>${itinerary.map((value, index) => {
               const [title, ...descriptionParts] = String(value).split('|');
               const description = descriptionParts.join('|').trim();
               const descriptionLines = description.split(/\r?\n/).filter(Boolean);
               return `<li class="${index >= 6 ? 'package-modal__itinerary-extra' : ''}">
                 <span class="package-modal__itinerary-check">${svg('check')}</span>
                 <div>
                   <strong class="package-modal__itinerary-title">${esc(title.trim())}</strong>
                   ${descriptionLines.length ? `<p class="package-modal__itinerary-description">${esc(descriptionLines[0])}</p><ul class="package-modal__itinerary-description-list">${descriptionLines.map(line => `<li>${esc(line)}</li>`).join('')}</ul>` : ''}
                 </div>
               </li>`;
             }).join('')}</ol>
             ${hasItineraryDescriptions ? `<button class="package-modal__itinerary-toggle" type="button" aria-expanded="false">Show more ${svg('chevron')}</button>` : ''}
           </section>`
        : '';
      const inclusionIcons = `<div class="package-modal__inclusion-icons" aria-label="Package inclusion categories">
        <span>${svg('food')}<small>Food</small></span>
        <span>${svg('bed')}<small>Stay</small></span>
        <span>${svg('car')}<small>Travel</small></span>
      </div>`;

      content.innerHTML = `${imageMarkup}
        <div class="package-modal__details">
          <div class="package-modal__details-scroll">
            <h2 id="packageModalTitle">${esc(item.title)}</h2>
            ${item.region ? `<p class="package-modal__region">${svg('pin')}<span>${esc(item.region)}</span></p>` : ''}
            <p class="package-modal__description">${esc(item.description)}</p>
            <div class="package-modal__meta">
              ${item.group_size ? `<span>${svg('users')}${esc(item.group_size)}</span>` : ''}
              ${item.vehicle ? `<span>${svg('car')}${esc(item.vehicle)}</span>` : ''}
              ${item.duration ? `<span>${svg('calendar')}${esc(item.duration)}</span>` : ''}
            </div>
            <section class="package-modal__inclusions">${inclusionIcons}</section>
            ${itineraryMarkup}
          </div>
          <div class="package-modal__price">
            <div><span>Starting From</span><strong>${esc(displayPrice)}</strong><small>/ per person</small></div>
            <a class="package-card__cta package-card__cta--primary" href="${phone ? `tel:${esc(phone)}` : '#contact'}">${svg('phone')}<span>Call Now</span></a>
          </div>
        </div>`;
      modal.hidden = false;
      document.body.style.overflow = 'hidden';
      closeButton.focus();
    };

    const packageGrid = document.getElementById('packageGrid');
    packageGrid?.addEventListener('click', event => {
      const card = event.target.closest('.package-card');
      if (!card || event.target.closest('button:not(.package-card__details), a')) return;
      const item = packageById.get(card.dataset.packageId);
      if (item) open(item, card);
    });
    packageGrid?.addEventListener('keydown', event => {
      const card = event.target.closest('.package-card');
      if (card !== event.target || !['Enter', ' '].includes(event.key)) return;
      event.preventDefault();
      const item = packageById.get(card.dataset.packageId);
      if (item) open(item, card);
    });
    closeButton.addEventListener('click', close);
    modal.addEventListener('click', event => { if (event.target === modal) close(); });
    dialog.addEventListener('click', event => {
      if (event.target.closest('.package-modal__image-nav--prev')) showImage(imageIndex - 1);
      if (event.target.closest('.package-modal__image-nav--next')) showImage(imageIndex + 1);
      const thumbnail = event.target.closest('.package-modal__thumb');
      if (thumbnail) showImage([...content.querySelectorAll('.package-modal__thumb')].indexOf(thumbnail));
      const itineraryToggle = event.target.closest('.package-modal__itinerary-toggle');
      if (itineraryToggle) {
        const expanded = itineraryToggle.getAttribute('aria-expanded') === 'true';
        itineraryToggle.setAttribute('aria-expanded', String(!expanded));
        itineraryToggle.innerHTML = `${expanded ? 'Show more' : 'Show less'} ${svg('chevron')}`;
        itineraryToggle.closest('.package-modal__itinerary')?.classList.toggle('is-expanded', !expanded);
        content.querySelector('.package-modal__details')?.classList.toggle('is-expanded', !expanded);
        const detailsScroll = content.querySelector('.package-modal__details-scroll');
        if (expanded && detailsScroll) detailsScroll.scrollTop = 0;
        content.querySelectorAll('.package-modal__itinerary-extra').forEach(item => item.classList.toggle('is-visible', !expanded));
      }
    });
    document.addEventListener('keydown', event => {
      if (modal.hidden) return;
      if (event.key === 'Escape') close();
      if (event.key === 'ArrowLeft') showImage(imageIndex - 1);
      if (event.key === 'ArrowRight') showImage(imageIndex + 1);
    });
  }

  function initializeSlider(root, viewport, track, prev, next, dotsContainer, getPerView) {
    if (root.dataset.ready === '1') return;
    root.dataset.ready = '1';
    let index = 0;
    let startX = 0;
    let pointerId = null;
    const maxIndex = () => Math.max(0, track.children.length - getPerView());
    const update = () => {
      const count = getPerView();
      const gap = parseFloat(getComputedStyle(track).columnGap) || 22;
      const width = count === 1 ? viewport.clientWidth : (viewport.clientWidth - gap * (count - 1)) / count;
      [...track.children].forEach((card) => { card.style.flex = `0 0 ${width}px`; card.style.width = `${width}px`; });
      index = Math.min(index, maxIndex());
      track.style.transform = `translateX(${-index * (width + gap)}px)`;
      const idle = track.children.length <= count;
      if (prev) { prev.hidden = idle; prev.disabled = index <= 0; }
      if (next) { next.hidden = idle; next.disabled = index >= maxIndex(); }
      if (dotsContainer) {
        const dotCount = maxIndex() + 1;
        if (dotsContainer.children.length !== dotCount) {
          dotsContainer.replaceChildren(...Array.from({length: dotCount}, (_, dotIndex) => {
            const dot = document.createElement('button');
            dot.className = 'package-slider__dot';
            dot.type = 'button';
            dot.setAttribute('aria-label', `Show package slide ${dotIndex + 1}`);
            dot.addEventListener('click', () => { index = dotIndex; update(); });
            return dot;
          }));
        }
        dotsContainer.hidden = idle;
        [...dotsContainer.children].forEach((dot, dotIndex) => {
          dot.classList.toggle('is-active', dotIndex === index);
          dot.setAttribute('aria-current', dotIndex === index ? 'true' : 'false');
        });
      }
    };
    prev?.addEventListener('click', () => { index = Math.max(0, index - 1); update(); });
    next?.addEventListener('click', () => { index = Math.min(maxIndex(), index + 1); update(); });
    viewport.addEventListener('pointerdown', (event) => {
      if (event.pointerType === 'mouse' && event.button !== 0) return;
      pointerId = event.pointerId;
      startX = event.clientX;
    });
    viewport.addEventListener('pointerup', (event) => {
      if (pointerId !== event.pointerId) return;
      const delta = event.clientX - startX;
      pointerId = null;
      if (delta > 48) index = Math.max(0, index - 1);
      if (delta < -48) index = Math.min(maxIndex(), index + 1);
      update();
    });
    viewport.addEventListener('pointercancel', () => { pointerId = null; });
    window.addEventListener('resize', update);
    update();
  }
})();
