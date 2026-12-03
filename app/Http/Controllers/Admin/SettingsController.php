<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'settings' => WebsiteSetting::query()->pluck('value', 'key'),
            'media'    => Media::query()->latest()->limit(300)->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name'          => ['required', 'string', 'max:120'],
            'site_tagline'       => ['nullable', 'string', 'max:255'],
            'phone'              => ['nullable', 'string', 'max:40'],
            'whatsapp_number'    => ['nullable', 'regex:/^[0-9]{8,16}$/'],
            'email'              => ['nullable', 'email', 'max:255'],
            'address'            => ['nullable', 'string', 'max:1000'],
            'map_embed_url'      => ['nullable', 'max:2000'],
            'facebook_url'       => ['nullable', 'url', 'max:2000'],
            'instagram_url'      => ['nullable', 'url', 'max:2000'],
            'google_analytics_id'=> ['nullable', 'string', 'max:80'],
            'copyright'          => ['nullable', 'string', 'max:255'],
            'logo_media_id'      => ['nullable', 'integer'],
        ]);

        // If a logo media ID is selected, resolve the path and store it
        if (!empty($data['logo_media_id'])) {
            $logoMedia = Media::find($data['logo_media_id']);
            if ($logoMedia) {
                WebsiteSetting::updateOrCreate(
                    ['key' => 'logo_path'],
                    ['value' => $logoMedia->path, 'type' => 'text']
                );
                WebsiteSetting::updateOrCreate(
                    ['key' => 'logo_media_id'],
                    ['value' => $data['logo_media_id'], 'type' => 'text']
                );
            }
        }
        unset($data['logo_media_id']);

        foreach ($data as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value ?? '', 'type' => 'text']);
        }

        Cache::forget('public.home');
        return back()->with('status', 'Website settings saved.');
    }
}
