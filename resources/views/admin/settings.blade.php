<x-admin-layout>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div>
      <h1 style="margin:0;font-size:22px;font-weight:800">Website Settings</h1>
      <p style="color:#64748b;font-size:13.5px;margin-top:4px">These values drive the public site's header, footer, contact details and branding.</p>
    </div>
  </div>

  <form class="card" method="post" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')

    @if($errors->any())
      <div class="notice" style="background:#fff0f0;color:#a52b2b;margin-bottom:20px">
        <strong>Please correct the highlighted fields.</strong>
      </div>
    @endif

    {{-- ── BRANDING ── --}}
    <h2 style="font-size:14px;font-weight:700;color:#6366f1;text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid #e8eaf6">
      Branding &amp; Identity
    </h2>

    <div class="grid" style="margin-bottom:24px">
      <div>
        <label>Website Name</label>
        <input name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
      </div>
      <div>
        <label>Site Tagline</label>
        <input name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" placeholder="e.g. Northeast India's Premier Car Rental">
      </div>
      <div>
        <label>Copyright Text</label>
        <input name="copyright" value="{{ old('copyright', $settings['copyright'] ?? '') }}" placeholder="e.g. © 2025 Cars on Rent. All rights reserved.">
      </div>
      <div>
        <label>Google Analytics ID</label>
        <input name="google_analytics_id" value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}" placeholder="G-XXXXXXXXXX">
      </div>
    </div>

    {{-- ── LOGO ── --}}
    <h2 style="font-size:14px;font-weight:700;color:#6366f1;text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid #e8eaf6">
      Logo
    </h2>

    @php
      $logoMediaId = old('logo_media_id', $settings['logo_media_id'] ?? '');
      $logoItem = $media->firstWhere('id', $logoMediaId);
    @endphp

    <div style="margin-bottom:24px">
      <label>Site Logo <span style="font-weight:400;color:#94a3b8">(select from Media Library)</span></label>

      {{-- Current logo preview --}}
      @if(!empty($settings['logo_path']))
        <div style="margin-bottom:12px;display:flex;align-items:center;gap:12px">
          <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['logo_path']) }}"
               alt="Current logo" style="height:50px;max-width:140px;object-fit:contain;border:1px solid #e2e8f0;border-radius:8px;padding:6px;background:#fff">
          <span style="font-size:12.5px;color:#64748b">Current logo</span>
        </div>
      @endif

      <input type="hidden" name="logo_media_id" id="logo_media_id" value="{{ $logoMediaId }}">

      {{-- Preview bar --}}
      <div id="pprev-logo_media_id" style="display:flex;align-items:center;gap:14px;padding:14px;border:1.5px solid #e2e8f0;border-radius:12px;background:#fafbff;margin-bottom:10px;min-height:68px">
        @if($logoItem)
          <img class="admin-image-preview-trigger" data-admin-image-preview src="{{ $logoItem->url() }}" alt="Current website logo" role="button" tabindex="0" aria-label="Preview current website logo" style="width:72px;height:56px;object-fit:contain;border-radius:8px;border:1px solid #e2e8f0;flex:0 0 72px;background:#fff;padding:4px">
          <div style="flex:1;min-width:0">
            <div style="font-weight:600;font-size:13px;color:#1e293b">{{ $logoItem->original_name }}</div>
            <div style="font-size:11px;color:#94a3b8">{{ $logoItem->mime_type }}</div>
          </div>
          <button type="button" onclick="clearPick('logo_media_id')" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:22px;line-height:1;padding:0 4px">×</button>
        @else
          <div style="width:72px;height:56px;border-radius:8px;border:2px dashed #c7d2fe;background:#eff0ff;display:grid;place-items:center;flex:0 0 72px">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </div>
          <span style="color:#94a3b8;font-size:13px">No logo selected — pick from media library</span>
        @endif
      </div>

      <button type="button" onclick="toggleGrid('logo_media_id')" class="btn btn--soft" style="font-size:13px;margin-bottom:10px">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        Browse Media Library
      </button>
      <input id="upload-logo_media_id" type="file" accept="image/jpeg,image/png,image/webp" data-upload-url="{{ route('admin.media.upload') }}" style="display:none" onchange="uploadMediaForPicker('logo_media_id', this)">
      <button id="upload-button-logo_media_id" type="button" class="btn btn--soft" style="font-size:13px;margin-bottom:10px" onclick="document.getElementById('upload-logo_media_id').click()">Upload image</button>
      <span id="upload-status-logo_media_id" role="status" style="margin-left:8px;color:#6b8086;font-size:12px"></span>
      <div id="upload-progress-logo_media_id" class="upload-progress" hidden>
        <div class="upload-progress__track" role="progressbar" aria-label="Image upload progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
          <div id="upload-progress-bar-logo_media_id" class="upload-progress__bar"></div>
        </div>
        <span id="upload-progress-percent-logo_media_id" class="upload-progress__percent">0%</span>
      </div>

      <div id="pgrid-logo_media_id" style="display:none;border:1.5px solid #e2e8f0;border-radius:12px;padding:14px;background:#fafbff;max-height:300px;overflow-y:auto">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px">
          <div onclick="pickMedia('logo_media_id','','','','')"
               style="border:2px dashed #c7d2fe;border-radius:10px;height:80px;display:grid;place-items:center;cursor:pointer;font-size:11px;color:#818cf8;transition:background .15s"
               onmouseover="this.style.background='#eff0ff'" onmouseout="this.style.background=''">None</div>
          @foreach($media as $item)
            @php
              $ext2 = strtolower(pathinfo($item->original_name ?? '', PATHINFO_EXTENSION));
              $isImg2 = in_array($ext2, ['jpg','jpeg','png','gif','webp','svg']);
            @endphp
            <div id="popt-logo_media_id-{{ $item->id }}"
                 onclick="pickMedia('logo_media_id','{{ $item->id }}','{{ $item->url() }}',{{ json_encode($item->original_name) }},{{ json_encode($item->mime_type) }})"
                 style="border:2px solid {{ $logoMediaId == $item->id ? '#6366f1' : '#e2e8f0' }};border-radius:10px;overflow:hidden;cursor:pointer;transition:border-color .15s;position:relative">
              @if($isImg2)
                <img src="{{ $item->url() }}" alt="{{ $item->original_name }}" style="width:100%;height:80px;object-fit:contain;display:block;background:#f8f9ff;padding:4px" loading="lazy">
              @else
                <div style="height:80px;background:#f0f2ff;display:grid;place-items:center">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
              @endif
              <div style="padding:3px 6px;font-size:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#374151">{{ $item->original_name }}</div>
              @if($logoMediaId == $item->id)
                <div class="pchk" style="position:absolute;top:4px;right:4px;background:#6366f1;color:#fff;border-radius:50%;width:18px;height:18px;display:grid;place-items:center;font-size:11px">✓</div>
              @endif
            </div>
          @endforeach
        </div>
      </div>
      <small style="color:#94a3b8;display:block;margin-top:6px">Upload an image here or choose one from the Media Library.</small>
    </div>

    {{-- ── CONTACT ── --}}
    <h2 style="font-size:14px;font-weight:700;color:#6366f1;text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid #e8eaf6">
      Contact &amp; Social
    </h2>

    <div class="grid" style="margin-bottom:16px">
      <div>
        <label>Phone Number</label>
        <input name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" placeholder="+91 70862 63505">
      </div>
      <div>
        <label>WhatsApp Number <small style="font-weight:400;color:#94a3b8">(digits only, international)</small></label>
        <input name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" inputmode="numeric" placeholder="917086263505">
      </div>
      <div>
        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}">
      </div>
      <div>
        <label>Facebook URL</label>
        <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://facebook.com/...">
      </div>
      <div>
        <label>Instagram URL</label>
        <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" placeholder="https://instagram.com/...">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label>Address</label>
      <textarea name="address" style="min-height:80px">{{ old('address', $settings['address'] ?? '') }}</textarea>
    </div>

    <div style="margin-bottom:24px">
      <label>Google Maps Embed URL</label>
      <textarea name="map_embed_url" style="min-height:70px">{{ old('map_embed_url', $settings['map_embed_url'] ?? '') }}</textarea>
    </div>

    <button class="btn" style="margin-top:4px">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13"/><polyline points="7 3 7 8 15 8"/></svg>
      Save Settings
    </button>
  </form>

  <script>
  function toggleGrid(f){var g=document.getElementById('pgrid-'+f);g.style.display=g.style.display==='none'?'block':'none';}
  function pickMedia(f,id,url,name,mime){
    document.getElementById(f).value=id;
    var p=document.getElementById('pprev-'+f);
    if(id){
      var image=document.createElement('img');
      image.className='admin-image-preview-trigger';
      image.setAttribute('data-admin-image-preview','');
      image.src=url;
      image.alt='Selected image';
      image.setAttribute('role','button');
      image.tabIndex=0;
      image.setAttribute('aria-label','Preview selected image');
      image.style.cssText='width:72px;height:56px;object-fit:contain;border-radius:8px;border:1px solid #e2e8f0;flex:0 0 72px;background:#fff;padding:4px';
      var details=document.createElement('div');
      details.style.cssText='flex:1;min-width:0';
      var title=document.createElement('div');
      title.style.cssText='font-weight:600;font-size:13px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis';
      title.textContent=name;
      var type=document.createElement('div');
      type.style.cssText='font-size:11px;color:#94a3b8';
      type.textContent=mime;
      details.append(title,type);
      var clear=document.createElement('button');
      clear.type='button';
      clear.style.cssText='margin-left:auto;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:22px;line-height:1;padding:0 4px';
      clear.textContent='×';
      clear.addEventListener('click',function(){clearPick(f);});
      p.replaceChildren(image,details,clear);
    } else {
      p.innerHTML='<div style="width:72px;height:56px;border-radius:8px;border:2px dashed #c7d2fe;background:#eff0ff;display:grid;place-items:center;flex:0 0 72px"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div><span style="color:#94a3b8;font-size:13px">No logo selected</span>';
    }
    document.querySelectorAll('[id^="popt-'+f+'-"]').forEach(function(el){
      el.style.borderColor='#e2e8f0';
      var c=el.querySelector('.pchk'); if(c) c.remove();
    });
    if(id){
      var o=document.getElementById('popt-'+f+'-'+id);
      if(o){
        o.style.borderColor='#6366f1';
        var c=document.createElement('div');
        c.className='pchk';
        c.style.cssText='position:absolute;top:4px;right:4px;background:#6366f1;color:#fff;border-radius:50%;width:18px;height:18px;display:grid;place-items:center;font-size:11px';
        c.textContent='✓';
        o.appendChild(c);
      }
    }
    document.getElementById('pgrid-'+f).style.display='none';
  }
  function clearPick(f){pickMedia(f,'','','','');}
  </script>

</x-admin-layout>
