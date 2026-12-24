<x-admin-layout>

  @if($module !== 'media')
  {{-- Page header (non-media modules) --}}
  <div style="display:flex;justify-content:space-between;gap:16px;align-items:center;margin-bottom:20px">
    <div>
      <h1 style="margin:0;font-size:22px;font-weight:800">{{ $definition['label'] }}</h1>
      <p style="color:#64748b;font-size:13.5px;margin-top:4px">Manage the records used by the public website.</p>
    </div>
    @if(in_array($module, ['blog','categories','fleet','packages','destinations','services','gallery','banners','testimonials','users']))
      <div style="display:flex;gap:10px;flex-wrap:wrap">
      @if($module === 'blog')
        <a class="btn btn--soft" href="{{ route('admin.crud.create', 'categories') }}">Add Category</a>
      @endif
      <a class="btn" href="{{ route('admin.crud.create', $module) }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add {{ $module === 'categories' ? 'Category' : rtrim($definition['label'], 's') }}
      </a>
      </div>
    @endif
  </div>

  {{-- Search --}}
  <form class="card" method="get" style="margin-bottom:20px;display:flex;gap:10px;padding:14px 18px">
    <input name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($definition['label']) }}" style="flex:1">
    <button class="btn">Search</button>
    @if(request('q'))
      <a href="{{ route('admin.module.index', $module) }}" class="btn btn--soft">Clear</a>
    @endif
  </form>
  @endif

  @if($module === 'media')
    {{-- ── MEDIA: Visual Gallery Grid ── --}}
    <style>
      .mg{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
      @media(max-width:1100px){.mg{grid-template-columns:repeat(3,1fr)}}
      @media(max-width:720px){.mg{grid-template-columns:repeat(2,1fr)}}
      .mc{background:#fff;border:1px solid #e8eaf6;border-radius:14px;overflow:hidden;box-shadow:0 2px 10px rgba(99,102,241,.06);transition:transform .2s,box-shadow .2s}
      .mc:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(99,102,241,.14)}
      .mc img{width:100%;height:165px;object-fit:cover;display:block}
      .mc__ph{width:100%;height:165px;background:#f0f2ff;display:grid;place-items:center;color:#a5b4fc}
      .mc__body{padding:11px 14px}
      .mc__name{font-size:12.5px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:2px}
      .mc__meta{font-size:11px;color:#94a3b8;display:flex;justify-content:space-between;align-items:center}
      .mc__acts{display:flex;gap:7px;margin-top:9px}
    </style>

    {{-- Page header with search + add button --}}
    <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px;flex-wrap:wrap">
      <div>
        <h1 style="margin:0;font-size:22px;font-weight:800">{{ $definition['label'] }}</h1>
        <p style="color:#64748b;font-size:13.5px;margin-top:4px">Manage the records used by the public website.</p>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <form method="get" style="display:flex;gap:8px">
          <input name="q" value="{{ request('q') }}" placeholder="Search media library" style="width:220px">
          @if(request('q'))
            <a href="{{ route('admin.module.index','media') }}" class="btn btn--soft" style="white-space:nowrap">Clear</a>
          @endif
        </form>
        <a class="btn" href="{{ route('admin.crud.create','media') }}" style="white-space:nowrap">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Add Media Library
        </a>
      </div>
    </div>

    @forelse($records as $record)
      @if($loop->first)<div class="mg">@endif
      @php
        $ext = strtolower(pathinfo($record->original_name ?? '', PATHINFO_EXTENSION));
        $isImg = in_array($ext, ['jpg','jpeg','png','gif','webp','svg']);
      @endphp
      <div class="mc">
        @if($isImg)
          <img class="admin-image-preview-trigger" data-admin-image-preview src="{{ $record->url() }}" alt="{{ $record->alt_text ?? '' }}" role="button" tabindex="0" aria-label="Preview {{ $record->original_name }}" loading="lazy">
        @else
          <div class="mc__ph">
            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>
        @endif
        <div class="mc__body">
          <div class="mc__name" title="{{ $record->original_name }}">{{ $record->original_name }}</div>
          <div class="mc__meta">
            <span>{{ $record->size ? number_format($record->size / 1024, 0).' KB' : '' }}</span>
            <span>{{ $record->mime_type }}</span>
          </div>
          <div class="mc__acts">
            <a class="btn btn--soft" href="{{ route('admin.crud.edit',[$module,$record->id]) }}" style="font-size:12px;padding:6px 11px;flex:1;justify-content:center">Edit</a>
            <form method="post" action="{{ route('admin.crud.destroy',[$module,$record->id]) }}" onsubmit="return confirm('Delete this image?')" style="margin:0">
              @csrf @method('DELETE')
              <button class="btn btn--danger" style="font-size:12px;padding:6px 9px">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
              </button>
            </form>
          </div>
        </div>
      </div>
      @if($loop->last)</div>@endif
    @empty
      <div class="card" style="text-align:center;padding:48px;color:#94a3b8">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom:12px;opacity:.4"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        <p>No media files yet. Upload your first image.</p>
      </div>
    @endforelse

  @else
    {{-- ── ALL OTHER MODULES: Table ── --}}
    <div class="card" style="overflow:auto">
      <table>
        <thead>
          <tr>
            @if(in_array($module,['fleet','packages','destinations','gallery','banners','testimonials']))<th>Image</th>@endif
            @foreach($definition['columns'] as $col)
              <th>{{ str_replace('_',' ',$col) }}</th>
            @endforeach
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($records as $record)
            <tr>
              @if(in_array($module,['fleet','packages','destinations','gallery','banners','testimonials']))
                @php $img = $module === 'gallery' ? $record->media : $record->image; @endphp
                <td>
                  @if($img)
                    <img class="thumb admin-image-preview-trigger" data-admin-image-preview src="{{ $img->url() }}" alt="{{ $record->title ?? $record->name ?? '' }}" role="button" tabindex="0" aria-label="Preview {{ $record->title ?? $record->name ?? 'image' }}">
                  @else
                    &mdash;
                  @endif
                </td>
              @endif

              @foreach($definition['columns'] as $col)
                <td>
                  @php
                    $val = $record->{$col} ?? null;
                    $casts = method_exists($record, 'getCasts') ? $record->getCasts() : [];
                    $isBool = in_array($casts[$col] ?? '', ['boolean','bool']) || is_bool($val);
                  @endphp
                  @if($isBool)
                    <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:99px;font-size:11.5px;font-weight:600;{{ $val ? 'background:#dcfce7;color:#15803d' : 'background:#fee2e2;color:#b91c1c' }}">
                      <span style="width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block"></span>
                      {{ $val ? 'Active' : 'Inactive' }}
                    </span>
                  @else
                    {{ $val ?? '—' }}
                  @endif
                </td>
              @endforeach

              <td>
                <div class="actions">
                  @if(in_array($module,['blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','users']))
                    <a class="btn btn--soft" href="{{ route('admin.crud.edit',[$module,$record->id]) }}">Edit</a>
                    <form method="post" action="{{ route('admin.crud.destroy',[$module,$record->id]) }}" onsubmit="return confirm('Delete this record?')">
                      @csrf @method('DELETE')
                      <button class="btn btn--danger">Delete</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="20" style="text-align:center;padding:32px;color:#94a3b8">No records found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  @endif

  {{-- Pagination --}}
  @if($records->hasPages())
    <div class="pager">
      @if($records->onFirstPage())<span>&#8249; Previous</span>@else<a href="{{ $records->previousPageUrl() }}">&#8249; Previous</a>@endif
      <span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
      @if($records->hasMorePages())<a href="{{ $records->nextPageUrl() }}">Next &#8250;</a>@else<span>Next &#8250;</span>@endif
    </div>
  @endif

</x-admin-layout>
