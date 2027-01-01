<x-admin-layout>
  @php
    $editing = $record->exists;
  @endphp

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <div>
      <h1 style="margin:0">{{ $editing ? 'Edit' : 'Add' }} {{ $module === 'categories' ? 'Category' : rtrim($definition['label'], 's') }}</h1>
      <p style="color:#6b8086">Changes are saved to the CMS database.</p>
    </div>
    <a class="btn btn--soft" href="{{ route('admin.module.index', $module) }}">← Back</a>
  </div>

  <form class="card" method="post" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.crud.update', [$module, $record->id]) : route('admin.crud.store', $module) }}">
    @csrf
    @if($editing) @method('PUT') @endif

    @if($errors->any())
      <div class="notice" style="background:#fff0f0;color:#a52b2b">
        <strong>Please correct the highlighted fields.</strong>
      </div>
    @endif

    <div class="grid">
      @foreach($definition['fields'] as $field => $type)
        @php $fullWidth = in_array($type, ['textarea','richtext','boolean','media','media-multiple']); @endphp
        <div style="{{ $fullWidth ? 'grid-column:1/-1' : '' }}">
          <label for="{{ $field }}">{{ $module === 'packages' && $field === 'price' ? 'Price (₹)' : ucwords(str_replace('_', ' ', $field)) }}</label>

          @if($type === 'textarea')
            @php
              $textareaValue = old($field, $module === 'fleet' && $field === 'features' ? $record->features->pluck('text')->implode("\n") : ($record->{$field} ?? ''));
              $textareaValue = is_array($textareaValue) ? implode("\n\n", $textareaValue) : $textareaValue;
            @endphp
            <textarea id="{{ $field }}" name="{{ $field }}" @required(in_array($field, ['name','title','body','description','price'] ) && in_array($module, ['blog','categories','fleet','packages','destinations','services','testimonials']))
                      @if($module === 'packages' && $field === 'itinerary') rows="18" class="package-itinerary-textarea" @endif>{{ $textareaValue }}</textarea>
            @if($module === 'fleet' && $field === 'features')
              <small style="display:block;color:#6b8086;margin-top:6px">Enter one feature per line. These appear in the fleet card on the website.</small>
            @endif

          @elseif($type === 'richtext')
            <textarea class="ckeditor-richtext" id="{{ $field }}" name="{{ $field }}" @required($module === 'blog' && $field === 'body')>{{ old($field, $record->{$field} ?? '') }}</textarea>

          @elseif($type === 'boolean')
            <label class="toggle-wrap" for="{{ $field }}">
              <input class="toggle-input" id="{{ $field }}" type="checkbox" name="{{ $field }}" value="1"
                     @checked(old($field, $record->{$field} ?? true))>
              <span class="toggle-track"><span class="toggle-thumb"></span></span>
              <span class="toggle-label-text">Enabled / active</span>
            </label>

          @elseif($type === 'media')
            @php
              $selectedId = old($field, $record->{$field} ?? '');
              $selectedItem = $media->firstWhere('id', $selectedId);
            @endphp
            {{-- Hidden value --}}
            <input type="hidden" name="{{ $field }}" id="{{ $field }}" value="{{ $selectedId }}">

            {{-- Preview bar --}}
            <div id="pprev-{{ $field }}" style="display:flex;align-items:center;gap:14px;padding:14px;border:1.5px solid #e2e8f0;border-radius:12px;background:#fafbff;margin-bottom:10px;min-height:68px">
              @if($selectedItem)
                <img class="admin-image-preview-trigger" data-admin-image-preview src="{{ $selectedItem->url() }}" alt="{{ $selectedItem->original_name }}" role="button" tabindex="0" aria-label="Preview {{ $selectedItem->original_name }}" style="width:72px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;flex:0 0 72px">
                <div style="flex:1;min-width:0">
                  <div style="font-weight:600;font-size:13px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $selectedItem->original_name }}</div>
                  <div style="font-size:11px;color:#94a3b8">{{ $selectedItem->mime_type }}</div>
                </div>
                <button type="button" onclick="clearPick('{{ $field }}')" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:22px;line-height:1;padding:0 4px" title="Clear">×</button>
              @else
                <div style="width:72px;height:56px;border-radius:8px;border:2px dashed #c7d2fe;background:#eff0ff;display:grid;place-items:center;flex:0 0 72px">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
                <span style="color:#94a3b8;font-size:13px">No image selected</span>
              @endif
            </div>

            <button type="button" onclick="toggleGrid('{{ $field }}')" class="btn btn--soft" style="font-size:13px;margin-bottom:10px">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              {{ $module === 'packages' ? 'Browse Main Image' : 'Browse Images' }}
            </button>
            <input id="upload-{{ $field }}" type="file" accept="image/jpeg,image/png,image/webp" data-upload-url="{{ route('admin.media.upload') }}" style="display:none" onchange="uploadMediaForPicker('{{ $field }}', this)">
            <button id="upload-button-{{ $field }}" type="button" class="btn btn--soft" style="font-size:13px;margin-bottom:10px" onclick="document.getElementById('upload-{{ $field }}').click()">Upload image</button>
            <span id="upload-status-{{ $field }}" role="status" style="margin-left:8px;color:#6b8086;font-size:12px"></span>
            <div id="upload-progress-{{ $field }}" class="upload-progress" hidden>
              <div class="upload-progress__track" role="progressbar" aria-label="Image upload progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <div id="upload-progress-bar-{{ $field }}" class="upload-progress__bar"></div>
              </div>
              <span id="upload-progress-percent-{{ $field }}" class="upload-progress__percent">0%</span>
            </div>

            <div id="pgrid-{{ $field }}" style="display:none;border:1.5px solid #e2e8f0;border-radius:12px;padding:14px;background:#fafbff;max-height:320px;overflow-y:auto">
              <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px">
                <div onclick="pickMedia('{{ $field }}','','','','')"
                     style="border:2px dashed #c7d2fe;border-radius:10px;height:80px;display:grid;place-items:center;cursor:pointer;font-size:11px;color:#818cf8;transition:background .15s"
                     onmouseover="this.style.background='#eff0ff'" onmouseout="this.style.background=''">None</div>
                @foreach($media as $item)
                  @php
                    $ext2 = strtolower(pathinfo($item->original_name ?? '', PATHINFO_EXTENSION));
                    $isImg2 = in_array($ext2, ['jpg','jpeg','png','gif','webp','svg']);
                  @endphp
                  <div id="popt-{{ $field }}-{{ $item->id }}"
                       onclick="pickMedia('{{ $field }}','{{ $item->id }}','{{ $item->url() }}',{{ json_encode($item->original_name) }},{{ json_encode($item->mime_type) }})"
                       style="border:2px solid {{ $selectedId == $item->id ? '#6366f1' : '#e2e8f0' }};border-radius:10px;overflow:hidden;cursor:pointer;transition:border-color .15s;position:relative">
                    @if($isImg2)
                      <img src="{{ $item->url() }}" alt="{{ $item->original_name }}" style="width:100%;height:80px;object-fit:cover;display:block" loading="lazy">
                    @else
                      <div style="height:80px;background:#f0f2ff;display:grid;place-items:center">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                      </div>
                    @endif
                    <div style="padding:3px 6px;font-size:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#374151">{{ $item->original_name }}</div>
                    @if($selectedId == $item->id)
                      <div class="pchk" style="position:absolute;top:4px;right:4px;background:#6366f1;color:#fff;border-radius:50%;width:18px;height:18px;display:grid;place-items:center;font-size:11px">✓</div>
                    @endif
                  </div>
                @endforeach
              </div>
            </div>

          @elseif($type === 'media-multiple')
            @php
              $selectedIds = old($field, $record->exists ? $record->images->pluck('id')->all() : []);
              $selectedIds = array_map('strval', (array) $selectedIds);
              $selectedMediaItems = $media->whereIn('id', $selectedIds);
            @endphp
            <div class="package-gallery-selected" id="pprev-{{ $field }}">
              @forelse($selectedMediaItems as $selectedItem)
                <div class="package-gallery-selected__item">
                  <img src="{{ $selectedItem->url() }}" alt="{{ $selectedItem->original_name }}">
                  <span>{{ $selectedItem->original_name }}</span>
                  <button type="button" onclick="removeMultipleMedia('{{ $field }}', {{ $selectedItem->id }})" aria-label="Remove {{ $selectedItem->original_name }}">×</button>
                  <input type="hidden" name="{{ $field }}[]" value="{{ $selectedItem->id }}">
                </div>
              @empty
                <span class="package-gallery-selected__empty">No extra photos selected</span>
              @endforelse
            </div>

            <button type="button" onclick="toggleGrid('{{ $field }}')" class="btn btn--soft" style="font-size:13px;margin:10px 0">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              Browse Gallery Images
            </button>
            <input id="upload-{{ $field }}" type="file" accept="image/jpeg,image/png,image/webp" data-upload-url="{{ route('admin.media.upload') }}" style="display:none" onchange="uploadMediaForPicker('{{ $field }}', this)">
            <button id="upload-button-{{ $field }}" type="button" class="btn btn--soft" style="font-size:13px;margin:10px 0" onclick="document.getElementById('upload-{{ $field }}').click()">Upload image</button>
            <span id="upload-status-{{ $field }}" role="status" style="margin-left:8px;color:#6b8086;font-size:12px"></span>
            <div id="upload-progress-{{ $field }}" class="upload-progress" hidden>
              <div class="upload-progress__track" role="progressbar" aria-label="Image upload progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <div id="upload-progress-bar-{{ $field }}" class="upload-progress__bar"></div>
              </div>
              <span id="upload-progress-percent-{{ $field }}" class="upload-progress__percent">0%</span>
            </div>

            <div id="pgrid-{{ $field }}" style="display:none;border:1.5px solid #e2e8f0;border-radius:12px;padding:14px;background:#fafbff;max-height:320px;overflow-y:auto">
              <div class="package-gallery-grid">
                @foreach($media as $item)
                  @php $isSelected = in_array((string) $item->id, $selectedIds, true); @endphp
                  <button type="button" class="package-gallery-option{{ $isSelected ? ' is-selected' : '' }}"
                          id="popt-{{ $field }}-{{ $item->id }}"
                          data-media-id="{{ $item->id }}" data-media-url="{{ $item->url() }}" data-media-name="{{ $item->original_name }}"
                          aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                          aria-label="Toggle {{ $item->original_name }}"
                          onclick="toggleMultipleMedia('{{ $field }}', {{ $item->id }})">
                    <img src="{{ $item->url() }}" alt="">
                    <span class="package-gallery-option__name">{{ $item->original_name }}</span>
                    <span class="package-gallery-option__check" @if(!$isSelected) hidden @endif>✓</span>
                  </button>
                @endforeach
              </div>
            </div>
            <small style="display:block;color:#6b8086;margin-top:6px">Select extra package photos from your media library. The main package image is included automatically.</small>

          @elseif($type === 'category')
            @php $selectedCategory = (string) old($field, $record->{$field} ?? ''); @endphp
            <select id="{{ $field }}" name="{{ $field }}">
              <option value="">No category</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected($selectedCategory === (string) $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>

          @elseif(str_starts_with($type, 'select:'))
            @php $selectedOption = (string) old($field, $record->{$field} ?? ($field === 'rating' ? '5' : '')); @endphp
            <select id="{{ $field }}" name="{{ $field }}" @required(in_array($module, ['services','users']) && in_array($field, ['icon','role']))>
              @foreach(explode(',', substr($type, 7)) as $option)
                <option value="{{ $option }}" @selected($selectedOption === (string) $option)>{{ $field === 'rating' ? $option.' star'.($option === '1' ? '' : 's') : ucfirst($option) }}</option>
              @endforeach
            </select>

          @elseif($type === 'upload')
            <input id="{{ $field }}" type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp">
            @if($editing)
              <small style="color:#6b8086">Leave empty to keep the current image.</small>
            @endif

          @else
            <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" @required(in_array($field, ['name','title','price']) && in_array($module, ['blog','categories','fleet','packages','services','testimonials']) || $module === 'users' && $field === 'email' || $module === 'users' && $field === 'password' && ! $editing)
                   value="{{ old($field, $type === 'password' ? '' : ($record->{$field} ?? '')) }}">
          @endif

          @if($module === 'banners' && $field === 'placement')
            <small style="display:block;color:#6b8086;margin-top:6px">Choose Blog to use this as the /blog hero. Set its eyebrow, title, description, and select a background image.</small>
          @endif
          @if($module === 'packages' && $field === 'itinerary')
            <small style="display:block;color:#6b8086;margin-top:6px">Start each day with Day N:. Add a description after a pipe, then place each description line below it. Example: Day 1: Guwahati → Dirang |<br>Pickup from Guwahati Airport.<br>Drive through beautiful landscapes.</small>
          @endif

          @error($field)
            <div style="color:#b42318;font-size:12px;margin-top:5px">{{ $message }}</div>
          @enderror
        </div>
      @endforeach
    </div>

    @if($module === 'media' && $editing)
      <div style="margin-top:20px">
        <label>Current image preview</label>
        <img class="admin-image-preview-trigger" data-admin-image-preview role="button" tabindex="0" aria-label="Preview {{ $record->original_name }}"
             style="max-width:300px;max-height:220px;border-radius:10px;border:1px solid #deeaec"
             src="{{ $record->url() }}" alt="{{ $record->alt_text }}">
      </div>
    @endif

    <button class="btn" style="margin-top:22px">{{ $editing ? 'Save changes' : 'Create record' }}</button>
  </form>

    <style>
      .ck-editor, .ck-editor__editable { width: 100%; }
      .ck-editor__editable_inline { min-height: 360px; }
      .package-gallery-selected { display:flex; flex-wrap:wrap; gap:10px; min-height:78px; padding:10px; border:1.5px solid #e2e8f0; border-radius:12px; background:#fafbff; }
      .package-itinerary-textarea { min-height:460px; padding:14px; line-height:1.65; white-space:pre-wrap; }
      .package-gallery-selected__item { position:relative; width:100px; overflow:hidden; border:1px solid #e2e8f0; border-radius:9px; background:#fff; }
      .package-gallery-selected__item img { display:block; width:100%; height:68px; object-fit:cover; }
      .package-gallery-selected__item span { display:block; padding:4px 20px 4px 6px; overflow:hidden; color:#374151; font-size:10px; text-overflow:ellipsis; white-space:nowrap; }
      .package-gallery-selected__item button { position:absolute; top:4px; right:4px; width:22px; height:22px; border:0; border-radius:50%; background:#fff; color:#374151; cursor:pointer; font-size:17px; line-height:1; }
      .package-gallery-selected__empty { align-self:center; color:#94a3b8; font-size:13px; }
      .package-gallery-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(110px,1fr)); gap:10px; }
      .package-gallery-option { position:relative; overflow:hidden; padding:0; border:2px solid #e2e8f0; border-radius:10px; background:#fff; cursor:pointer; text-align:left; }
      .package-gallery-option.is-selected { border-color:#6366f1; }
      .package-gallery-option img { display:block; width:100%; height:80px; object-fit:cover; }
      .package-gallery-option__name { display:block; overflow:hidden; padding:4px 6px; color:#374151; font-size:10px; text-overflow:ellipsis; white-space:nowrap; }
      .package-gallery-option__check { position:absolute; top:5px; right:5px; display:grid; width:20px; height:20px; place-items:center; border-radius:50%; background:#6366f1; color:#fff; font-size:12px; }
    </style>
    <script src="{{ asset('ckeditor5/ckeditor.js') }}?v=44.3.0"></script>
    <script>
    if (window.ClassicEditor) {
      function BlogImageUploadAdapter(loader) {
        this.loader = loader;
        this.controller = null;
      }
      BlogImageUploadAdapter.prototype.upload = function () {
        var self = this;
        return this.loader.file.then(function (file) {
          var formData = new FormData();
          formData.append('upload', file);
          self.controller = new AbortController();

          return fetch(@json(route('admin.media.upload')), {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Accept': 'application/json'
            },
            credentials: 'same-origin',
            body: formData,
            signal: self.controller.signal
          }).then(function (response) {
            return response.json().then(function (data) {
              if (!response.ok) {
                throw new Error(data.message || 'The image could not be uploaded.');
              }
              return { default: data.url };
            });
          });
        });
      };
      BlogImageUploadAdapter.prototype.abort = function () {
        if (this.controller) this.controller.abort();
      };

      document.querySelectorAll('.ckeditor-richtext').forEach(function (textarea) {
        ClassicEditor.create(textarea, {
          licenseKey: 'GPL',
          extraPlugins: [function (editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = function (loader) {
              return new BlogImageUploadAdapter(loader);
            };
          }],
          toolbar: {
            items: [
              'heading', '|',
              'bold', 'italic', 'underline', 'strikethrough', '|',
              'bulletedList', 'numberedList', 'blockQuote', '|',
              'alignment', 'link', 'uploadImage', '|',
              'insertTable', 'undo', 'redo'
            ]
          },
          image: {
            toolbar: ['imageStyle:inline', 'imageStyle:block', 'imageStyle:side', '|', 'toggleImageCaption', 'imageTextAlternative']
          }
        }).catch(function (error) {
          console.error('CKEditor 5 failed to initialize:', error);
        });
      });
    }
    </script>

  {{-- Media picker JS — placed outside @foreach to avoid Blade parser confusion --}}
  <script>
  function toggleGrid(f){
    var g=document.getElementById('pgrid-'+f);
    g.style.display=g.style.display==='none'?'block':'none';
  }
  function pickMedia(f,id,url,name,mime){
    document.getElementById(f).value=id;
    var p=document.getElementById('pprev-'+f);
    if(id){
      var image=document.createElement('img');
      image.className='admin-image-preview-trigger';
      image.setAttribute('data-admin-image-preview','');
      image.setAttribute('role','button');
      image.tabIndex=0;
      image.setAttribute('aria-label','Preview selected image');
      image.src=url;
      image.alt='';
      image.style.cssText='width:72px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;flex:0 0 72px';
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
      clear.title='Clear';
      clear.textContent='\u00d7';
      clear.addEventListener('click',function(){clearPick(f);});
      p.replaceChildren(image,details,clear);
    } else {
      p.innerHTML='<div style="width:72px;height:56px;border-radius:8px;border:2px dashed #c7d2fe;background:#eff0ff;display:grid;place-items:center;flex:0 0 72px">'
        +'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>'
        +'</div><span style="color:#94a3b8;font-size:13px">No image selected</span>';
    }
    document.querySelectorAll('[id^="popt-'+f+'-"]').forEach(function(el){
      el.style.borderColor='#e2e8f0';
      var c=el.querySelector('.pchk'); if(c) c.remove();
    });
    if(id){
      var o=document.getElementById('popt-'+f+'-'+id);
      if(o){
        o.style.borderColor='#6366f1';
        var chk=document.createElement('div');
        chk.className='pchk';
        chk.style.cssText='position:absolute;top:4px;right:4px;background:#6366f1;color:#fff;border-radius:50%;width:18px;height:18px;display:grid;place-items:center;font-size:11px';
        chk.textContent='\u2713';
        o.appendChild(chk);
      }
    }
    document.getElementById('pgrid-'+f).style.display='none';
  }
  function clearPick(f){pickMedia(f,'','','','');}
  function toggleMultipleMedia(f,id){
    var option=document.getElementById('popt-'+f+'-'+id);
    if(!option)return;
    var selected=!option.classList.contains('is-selected');
    option.classList.toggle('is-selected',selected);
    option.setAttribute('aria-pressed',String(selected));
    option.querySelector('.package-gallery-option__check').hidden=!selected;
    renderMultipleMedia(f);
  }
  function removeMultipleMedia(f,id){
    var option=document.getElementById('popt-'+f+'-'+id);
    if(option&&option.classList.contains('is-selected'))toggleMultipleMedia(f,id);
  }
  function renderMultipleMedia(f){
    var selected=document.getElementById('pprev-'+f);
    var options=document.querySelectorAll('#pgrid-'+f+' [data-media-id].is-selected');
    selected.replaceChildren();
    if(!options.length){
      var empty=document.createElement('span');
      empty.className='package-gallery-selected__empty';
      empty.textContent='No extra photos selected';
      selected.appendChild(empty);
      return;
    }
    options.forEach(function(option){
      var id=option.dataset.mediaId;
      var item=document.createElement('div');
      item.className='package-gallery-selected__item';
      var image=document.createElement('img');
      image.src=option.dataset.mediaUrl;
      image.alt=option.dataset.mediaName;
      var name=document.createElement('span');
      name.textContent=option.dataset.mediaName;
      var remove=document.createElement('button');
      remove.type='button';
      remove.setAttribute('aria-label','Remove '+option.dataset.mediaName);
      remove.textContent='×';
      remove.addEventListener('click',function(){removeMultipleMedia(f,id);});
      var input=document.createElement('input');
      input.type='hidden';
      input.name=f+'[]';
      input.value=id;
      item.append(image,name,remove,input);
      selected.appendChild(item);
    });
  }
  </script>

</x-admin-layout>
