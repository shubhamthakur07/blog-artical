<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class SiteSettingController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUpload
    ) {
    }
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
            $this->imageUpload->delete($current['site_logo']);
            $data['site_logo'] = null;
        }

        if ($request->hasFile('site_logo')) {
            try {
                $newLogo = $this->imageUpload->upload($request->file('site_logo'), 'branding');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['site_logo' => $e->getMessage()]);
            }

            if (!empty($current['site_logo'])) {
                $this->imageUpload->delete($current['site_logo']);
            }
            $data['site_logo'] = $newLogo;
        }

        SiteSetting::setMany($data);

        return back()->with('success', 'Site settings updated successfully.');
    }
}
