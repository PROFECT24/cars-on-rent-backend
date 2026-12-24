<!doctype html>
<html lang="en" data-whatsapp="{{ $settings['whatsapp_number'] ?? '' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $post->meta_title ?: $post->title.' | '.$settings['site_name'] }}</title>
  <meta name="description" content="{{ $post->meta_description ?: $post->excerpt }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('site/css/style.css') }}">
</head>
<body>
@include('site.partials.header')
<main class="post-page">
  <div class="container post-container">
    <a href="{{ route('blog.index') }}" class="post-back">← Back to All Articles</a>
    <header class="post-header">
      <div class="post-meta">
        @if($post->published_by)<span>Published by {{ $post->published_by }}</span><span>&#8226;</span>@endif
        <span>{{ $post->published_at?->format('F d, Y') }}</span>
        <span>&#8226;</span>
        <span>{{ $post->category?->name ?: 'Northeast Travel Guide' }}</span>
      </div>
      <h1 class="post-title">{{ $post->title }}</h1>
      <p class="post-desc">{{ $post->excerpt }}</p>
    </header>
    @if($post->featuredImage)
      <img class="post-cover" src="{{ $post->featuredImage->url() }}" alt="{{ $post->title }}">
    @endif
    @php
      $body = trim((string) ($post->body ?? ''));
      $isHtml = preg_match('/<(?:p|h[1-6]|ul|ol|blockquote|strong|em|div|a|img|table)\b/i', $body) === 1;
    @endphp
    <article class="post-content">
      {!! $isHtml ? $body : Illuminate\Support\Str::markdown($body) !!}
    </article>
    <div class="post-cta">
      <h3>Ready to Explore Northeast India?</h3>
      <p>Book a comfortable car with a dedicated driver from Guwahati for your scenic travel journey.</p>
      <a class="btn btn--accent btn--lg" href="https://wa.me/{{ $settings['whatsapp_number'] }}">Book on WhatsApp</a>
    </div>
  </div>
</main>
@include('site.partials.footer')
@include('site.partials.fabs')
<script src="{{ asset('site/js/site.js') }}" defer></script>
</body>
</html>
