<!doctype html><html lang="en" data-whatsapp="{{ $settings['whatsapp_number'] ?? '' }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Blog & Travel Guides | {{ $settings['site_name'] }}</title><meta name="description" content="Read travel guides, destination tips, road trip routes, and travel insights across Assam and Northeast India."><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('site/css/style.css') }}"></head><body>
@include('site.partials.header')
<main class="blog-page">
  <section class="blog-hero" style="background-image: linear-gradient(90deg, rgba(7, 28, 34, .82) 0%, rgba(7, 28, 34, .56) 55%, rgba(7, 28, 34, .2) 100%), url('{{ $blogBanner?->image?->url() ?? asset('site/images/site/hero.jpg') }}')">
    <div class="container blog-hero__inner">
      <header class="blog-hero__content">
        <p class="blog-hero__eyebrow">{{ $blogBanner?->eyebrow ?: 'Cars on Rent Journal' }}</p>
        <h1>{{ $blogBanner?->title ?: 'Northeast Travel Guides & Insights' }}</h1>
        <p class="blog-hero__description">{{ $blogBanner?->description ?: 'Explore top road trip itineraries, destination highlights, and travel tips across Assam, Meghalaya, and Arunachal Pradesh.' }}</p>
      </header>
    </div>
  </section>
  <section class="section blog-listing">
    <div class="container">
      <div class="blog-grid">@forelse($posts as $post)<article class="blog-card"><div class="blog-card__media"><a href="{{ route('blog.show',$post->slug) }}"><img src="{{ $post->featuredImage?->url() ?? asset('site/images/site/hero.jpg') }}" alt="{{ $post->title }}"></a></div><div class="blog-card__body"><div class="blog-card__date">{{ $post->published_at?->format('M d, Y') }}</div><h2 class="blog-card__title"><a href="{{ route('blog.show',$post->slug) }}">{{ $post->title }}</a></h2><p class="blog-card__desc">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? ""), 140) }}</p><a class="blog-card__link" href="{{ route('blog.show',$post->slug) }}">Read Article →</a></div></article>@empty<div class="gallery-empty"><h3>No Blog Posts Found</h3><p>Check back soon for travel guides and trip tips.</p></div>@endforelse</div>
      <div style="margin-top:32px">{{ $posts->links() }}</div>
    </div>
  </section>
</main>
@include('site.partials.footer')@include('site.partials.fabs')<script src="{{ asset('site/js/site.js') }}" defer></script></body></html>
