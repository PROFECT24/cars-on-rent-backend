<x-admin-layout>

  {{-- Page Heading --}}
  <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px">
    <div>
      <h1 style="font-size:24px;font-weight:800;color:#1e293b;margin-bottom:4px">
        Welcome back, {{ auth()->user()->name }} 👋
      </h1>
      <p style="color:#64748b;font-size:14px">Here's what's happening with your website today.</p>
    </div>
  </div>

  {{-- ── Stat Cards ── --}}
  <div class="stats-grid">

    {{-- Published Blogs --}}
    <a class="stat-card" href="{{ route('admin.module.index','blog') }}">
      <div class="stat-icon" style="background:#eff6ff">
        <svg viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <div class="stat-num">{{ $stats['posts'] }}</div>
      <div class="stat-label">Published blogs</div>
      <span class="stat-link" style="color:#3b82f6">
        View all
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </span>
      <svg class="stat-wave" viewBox="0 0 200 36" fill="none" preserveAspectRatio="none"><path d="M0 18 C40 5 80 30 120 18 S180 8 200 18 V36 H0Z" fill="#3b82f6" opacity=".12"/><path d="M0 22 C50 10 100 32 150 20 S190 12 200 22" stroke="#3b82f6" stroke-width="2" fill="none" opacity=".4"/></svg>
    </a>

    {{-- Media Files --}}
    <a class="stat-card" href="{{ route('admin.module.index','media') }}">
      <div class="stat-icon" style="background:#f0fdf4">
        <svg viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
      </div>
      <div class="stat-num">{{ $stats['media'] }}</div>
      <div class="stat-label">Media files</div>
      <span class="stat-link" style="color:#22c55e">
        View all
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </span>
      <svg class="stat-wave" viewBox="0 0 200 36" fill="none" preserveAspectRatio="none"><path d="M0 20 C30 8 70 30 110 16 S170 6 200 20 V36 H0Z" fill="#22c55e" opacity=".12"/><path d="M0 24 C40 12 90 32 130 18 S185 10 200 24" stroke="#22c55e" stroke-width="2" fill="none" opacity=".4"/></svg>
    </a>

    {{-- Active Banners --}}
    <a class="stat-card" href="{{ route('admin.module.index','banners') }}">
      <div class="stat-icon" style="background:#fefce8">
        <svg viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="12" y1="6" x2="12" y2="18"/></svg>
      </div>
      <div class="stat-num">{{ $stats['banners'] }}</div>
      <div class="stat-label">Active banners</div>
      <span class="stat-link" style="color:#f59e0b">
        View all
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </span>
      <svg class="stat-wave" viewBox="0 0 200 36" fill="none" preserveAspectRatio="none"><path d="M0 16 C50 4 100 28 140 14 S190 8 200 16 V36 H0Z" fill="#f59e0b" opacity=".12"/><path d="M0 20 C60 8 110 30 155 16 S192 10 200 20" stroke="#f59e0b" stroke-width="2" fill="none" opacity=".4"/></svg>
    </a>

    {{-- Gallery Images --}}
    <a class="stat-card" href="{{ route('admin.module.index','gallery') }}">
      <div class="stat-icon" style="background:#fdf4ff">
        <svg viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
      </div>
      <div class="stat-num">{{ $stats['gallery'] }}</div>
      <div class="stat-label">Gallery images</div>
      <span class="stat-link" style="color:#a855f7">
        View all
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </span>
      <svg class="stat-wave" viewBox="0 0 200 36" fill="none" preserveAspectRatio="none"><path d="M0 22 C35 10 75 32 115 18 S175 8 200 22 V36 H0Z" fill="#a855f7" opacity=".12"/><path d="M0 26 C45 14 85 34 125 20 S180 10 200 26" stroke="#a855f7" stroke-width="2" fill="none" opacity=".4"/></svg>
    </a>

    {{-- Testimonials --}}
    <a class="stat-card" href="{{ route('admin.module.index','testimonials') }}">
      <div class="stat-icon" style="background:#fff1f2">
        <svg viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      </div>
      <div class="stat-num">{{ $stats['testimonials'] }}</div>
      <div class="stat-label">Testimonials</div>
      <span class="stat-link" style="color:#f43f5e">
        View all
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </span>
      <svg class="stat-wave" viewBox="0 0 200 36" fill="none" preserveAspectRatio="none"><path d="M0 18 C45 6 85 28 125 14 S185 6 200 18 V36 H0Z" fill="#f43f5e" opacity=".12"/><path d="M0 22 C50 10 90 30 130 16 S188 8 200 22" stroke="#f43f5e" stroke-width="2" fill="none" opacity=".4"/></svg>
    </a>
  </div>

  {{-- ── Bottom Two Columns ── --}}
  <div class="bottom-grid">

    {{-- Quick Actions --}}
    <div class="card">
      <div class="section-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        Quick actions
      </div>
      <div class="section-sub">Common tasks to manage your website efficiently</div>

      <div class="qa-grid">
        <a href="{{ route('admin.crud.create','blog') }}" class="qa-item">
          <div class="qa-icon" style="background:#eff6ff">
            <svg viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
          </div>
          <div class="qa-text">
            <strong>Add New Blog</strong>
            <span>Create and publish a new blog post</span>
          </div>
          <div class="qa-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
        </a>

        <a href="{{ route('admin.crud.create','media') }}" class="qa-item">
          <div class="qa-icon" style="background:#fdf4ff">
            <svg viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          </div>
          <div class="qa-text">
            <strong>Upload Media</strong>
            <span>Upload and manage media files</span>
          </div>
          <div class="qa-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
        </a>

        <a href="{{ route('admin.crud.create','packages') }}" class="qa-item">
          <div class="qa-icon" style="background:#ecfdf5">
            <svg viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 7 9-4 9 4-9 4-9-4Z"/><path d="M3 7v10l9 4 9-4V7M12 11v10"/></svg>
          </div>
          <div class="qa-text">
            <strong>Create Package</strong>
            <span>Add a new travel package</span>
          </div>
          <div class="qa-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
        </a>

        <a href="{{ route('admin.crud.create','fleet') }}" class="qa-item">
          <div class="qa-icon" style="background:#f0fdf4">
            <svg viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          </div>
          <div class="qa-text">
            <strong>Manage Fleet</strong>
            <span>Add or update vehicles</span>
          </div>
          <div class="qa-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
        </a>

        <a href="{{ route('admin.crud.create','destinations') }}" class="qa-item">
          <div class="qa-icon" style="background:#fff1f2">
            <svg viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <div class="qa-text">
            <strong>Add Destination</strong>
            <span>Manage popular destinations</span>
          </div>
          <div class="qa-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
        </a>

        <a href="{{ route('admin.module.index','testimonials') }}" class="qa-item">
          <div class="qa-icon" style="background:#eff6ff">
            <svg viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          </div>
          <div class="qa-text">
            <strong>View Testimonials</strong>
            <span>See what your customers say</span>
          </div>
          <div class="qa-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></div>
        </a>
      </div>
    </div>

    {{-- Recent Activity --}}
    <div class="card">
      <div class="activity-header">
        <div>
          <div class="section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Recent Activity
          </div>
          <div class="section-sub" style="margin-bottom:0">Latest changes and updates in your CMS</div>
        </div>

      </div>

      <div class="activity-list" style="margin-top:16px">
        @foreach($recentMedia->take(2) as $item)
        <div class="activity-item">
          <div class="activity-dot" style="background:#f0fdf4">
            <svg viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </div>
          <div class="activity-body">
            <strong>Uploaded new image</strong>
            <span>{{ $item->original_name }}</span>
            <div class="activity-time">{{ $item->created_at->diffForHumans() }}</div>
          </div>
        </div>
        @endforeach

        @foreach($recentPosts->take(2) as $post)
        <div class="activity-item">
          <div class="activity-dot" style="background:#eff6ff">
            <svg viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>
          <div class="activity-body">
            <strong>{{ $post->status === 'published' ? 'Published blog post' : 'Blog draft saved' }}</strong>
            <span>{{ $post->title }}</span>
            <div class="activity-time">{{ $post->updated_at->diffForHumans() }}</div>
          </div>
        </div>
        @endforeach

        @foreach($recentBanners->take(1) as $banner)
        <div class="activity-item">
          <div class="activity-dot" style="background:#fefce8">
            <svg viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="12" y1="6" x2="12" y2="18"/></svg>
          </div>
          <div class="activity-body">
            <strong>Updated homepage banner</strong>
            <span>{{ $banner->title }}</span>
            <div class="activity-time">{{ $banner->updated_at->diffForHumans() }}</div>
          </div>
        </div>
        @endforeach

        <div class="activity-item">
          <div class="activity-dot" style="background:#eff6ff">
            <svg viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
          </div>
          <div class="activity-body">
            <strong>Website settings updated</strong>
            <span>General settings changed</span>
            <div class="activity-time">Just now</div>
          </div>
        </div>
      </div>
    </div>

  </div>

</x-admin-layout>
