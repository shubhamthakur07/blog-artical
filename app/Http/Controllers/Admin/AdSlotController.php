<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdSlotRequest;
use App\Models\AdSlot;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AdSlotController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/AdSlots/Index', [
            'adSlots' => AdSlot::orderBy('id')->get(),
        ]);
    }

    public function update(AdSlotRequest $request, AdSlot $adSlot): RedirectResponse
    {
        $adSlot->update($request->validated());

        return back()->with('success', "{$adSlot->name} updated.");
    }
}
