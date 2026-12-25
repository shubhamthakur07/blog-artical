<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SiteSettingController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('Admin/Settings', [
            'settings' => SiteSetting::getAllMap(),
        ]);
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['site_logo', 'remove_site_logo']);
        $current = SiteSetting::getAllMap();

        if ($request->boolean('remove_site_logo') && !empty($current['site_logo'])) {
            Storage::disk('public')->delete($current['site_logo']);
            $data['site_logo'] = null;
        }

        if ($request->hasFile('site_logo')) {
            if (!empty($current['site_logo'])) {
                Storage::disk('public')->delete($current['site_logo']);
            }
            $data['site_logo'] = $request->file('site_logo')->store('branding', 'public');
        }

        SiteSetting::setMany($data);

        return back()->with('success', 'Site settings updated successfully.');
    }
}
