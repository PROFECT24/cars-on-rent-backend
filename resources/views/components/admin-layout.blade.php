@props([])
@php
  $adminLogoPath = \App\Models\WebsiteSetting::query()->where('key', 'logo_path')->value('value');
  $adminLogoUrl = $adminLogoPath
    ? \Illuminate\Support\Facades\Storage::disk('public')->url($adminLogoPath)
    : null;
@endphp
@include('admin.layout', ['slot' => $slot, 'adminLogoUrl' => $adminLogoUrl])
