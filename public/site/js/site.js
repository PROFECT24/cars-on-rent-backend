(() => {
  const number = document.documentElement.dataset.whatsapp;
  const wa = (message) => `https://wa.me/${number}?text=${encodeURIComponent(message)}`;
  const nav = document.getElementById('nav');
  const links = document.getElementById('navLinks');
  const burger = document.getElementById('burger');

  document.querySelectorAll('.js-wa').forEach((link) => {
    link.href = wa(link.dataset.message || document.documentElement.dataset.enquiryMessage || 'Hello, I would like to enquire about a car rental.');
    link.target = '_blank'; link.rel = 'noopener';
  });
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-vehicle], [data-destination]');
    if (!button || !number) return;
    const subject = button.dataset.vehicle || button.dataset.destination;
    window.open(wa(`Hello, I am interested in ${button.dataset.vehicle ? 'renting a' : 'planning a trip to'} ${subject}. Please share availability and pricing.`), '_blank', 'noopener');
  });

  const closeMenu = () => { links?.classList.remove('is-open'); burger?.classList.remove('is-open'); burger?.setAttribute('aria-expanded', 'false'); };
  burger?.addEventListener('click', () => { const open = !links.classList.contains('is-open'); links.classList.toggle('is-open', open); burger.classList.toggle('is-open', open); burger.setAttribute('aria-expanded', String(open)); });
  links?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
  const updateNav = () => nav?.classList.toggle('is-stuck', window.scrollY > 40);
  updateNav(); window.addEventListener('scroll', updateNav, { passive: true });

  document.querySelectorAll('a[href^="#"]').forEach((link) => link.addEventListener('click', (event) => {
    const target = document.querySelector(link.getAttribute('href'));
    if (!target) return;
    event.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }));

  const reveal = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-in');
      observer.unobserve(entry.target);
    }), { threshold: .12 });
    reveal.forEach((item) => observer.observe(item));
  } else reveal.forEach((item) => item.classList.add('is-in'));

  const top = document.getElementById('toTop');
  window.addEventListener('scroll', () => { if (top) top.hidden = window.scrollY < 600; }, { passive: true });
  top?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  const box = document.getElementById('lightbox'); const image = document.getElementById('lbImg'); const cards = [...document.querySelectorAll('.gcard')]; let index = 0;
  const show = (next) => { index = (next + cards.length) % cards.length; const source = cards[index].querySelector('img'); image.src = source.currentSrc || source.src; image.alt = source.alt; document.getElementById('lbCount').textContent = `${index + 1} / ${cards.length}`; };
  const close = () => { box.hidden = true; document.body.style.overflow = ''; };
  cards.forEach((card, position) => card.addEventListener('click', () => { box.hidden = false; document.body.style.overflow = 'hidden'; show(position); }));
  document.getElementById('lbClose')?.addEventListener('click', close); document.getElementById('lbPrev')?.addEventListener('click', () => show(index - 1)); document.getElementById('lbNext')?.addEventListener('click', () => show(index + 1));
  document.addEventListener('keydown', (event) => { if (box?.hidden) return; if (event.key === 'Escape') close(); if (event.key === 'ArrowLeft') show(index - 1); if (event.key === 'ArrowRight') show(index + 1); });
})();
