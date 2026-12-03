<footer class="footer">
  <div class="container footer__inner">
    <div class="footer__brand"><span class="brand brand--footer"><span class="brand__mark"><img src="{{ asset('site/images/site/Logo.png') }}" alt="{{ $settings['site_name'] }}" width="38" height="38"></span><span class="brand__text">Cars<span>on</span>Rent</span></span><p>{{ $settings['site_tagline'] ?? 'Premium Car Rental Services Across Northeastern States of India.' }}</p></div>
    <nav class="footer__col"><h3>Quick Links</h3><a href="/#home">Home</a><a href="/#about">About</a><a href="/#fleet">Fleet</a><a href="/#destinations">Destinations</a><a href="/blog">Blog</a><a href="/#gallery">Gallery</a><a href="/#contact">Contact</a></nav>
    <div class="footer__col"><h3>Contact</h3><p>{{ $settings['address'] ?? '' }}</p><p class="footer__contact-line"><a href="tel:{{ preg_replace('/\D+/', '', $settings['phone'] ?? '') }}">{{ $settings['phone'] ?? '' }}</a></p><p class="footer__contact-line"><a href="mailto:{{ $settings['email'] ?? '' }}">{{ $settings['email'] ?? '' }}</a></p></div>
  </div>
  <div class="container footer__bottom"><p>{{ $settings['copyright'] ?? '© '.now()->year.' Cars on Rent. All rights reserved.' }}</p></div>
</footer>
