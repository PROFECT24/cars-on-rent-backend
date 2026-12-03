<header class="nav nav--page is-stuck" id="nav">
  <div class="container nav__inner">
    <a class="brand" href="/">
      <span class="brand__mark"><img src="{{ asset('site/images/site/Logo.png') }}" alt="{{ $settings['site_name'] ?? 'Cars on Rent' }}" width="38" height="38"></span>
      <span class="brand__text">Cars<span>on</span>Rent</span>
    </a>
    <nav class="nav__links" id="navLinks" aria-label="Main navigation">
      <a href="/#home" class="nav__link">Home</a>
      <a href="/#about" class="nav__link">About</a>
      <a href="/#fleet" class="nav__link">Fleet</a>
      <a href="/#packages" class="nav__link">Packages</a>
      <a href="/#destinations" class="nav__link">Destinations</a>
      <a href="{{ route('blog.index') }}" class="nav__link is-active">Blog</a>
      <a href="/#gallery" class="nav__link">Gallery</a>
      <a href="/#contact" class="nav__link">Contact</a>
      <div class="nav__mobile-cta">
        <a class="btn btn--ghost-dark" href="tel:{{ preg_replace('/\D+/', '', $settings['phone'] ?? '') }}">Call Now</a>
        <a class="btn btn--primary" href="/#contact">Book a Car</a>
      </div>
    </nav>
    <div class="nav__actions">
      <a class="btn btn--ghost js-wa" href="#">WhatsApp</a>
      <a class="btn btn--accent" href="/#contact">Book a Car</a>
      <button class="burger" id="burger" type="button" aria-label="Open menu" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
