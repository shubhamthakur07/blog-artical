<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuItemRequest;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MenuItemController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Menu/Index', [
            'items' => MenuItem::with(['category:id,name,slug', 'page:id,title,slug'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'categories' => Category::orderBy('name')->get(['id', 'name', 'slug']),
            'pages' => Page::orderBy('title')->get(['id', 'title', 'slug']),
        ]);
    }

    public function store(MenuItemRequest $request): RedirectResponse
    {
        $data = $this->normalizePayload($request->validated());
        if (!isset($data['sort_order'])) {
            $data['sort_order'] = (MenuItem::max('sort_order') ?? 0) + 1;
        }

        MenuItem::create($data);

        return back()->with('success', 'Menu item created.');
    }

    public function update(MenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update($this->normalizePayload($request->validated()));

        return back()->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return back()->with('success', 'Menu item deleted.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:menu_items,id'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['items'] as $entry) {
            MenuItem::where('id', $entry['id'])->update(['sort_order' => $entry['sort_order']]);
        }

        MenuItem::clearCache();

        return back()->with('success', 'Menu order saved.');
    }

    private function normalizePayload(array $data): array
    {
        if (in_array($data['type'], ['home'], true)) {
            $data['reference_id'] = null;
            $data['url'] = null;
        } elseif (in_array($data['type'], ['category', 'page'], true)) {
            $data['url'] = null;
        } else {
            $data['reference_id'] = null;
        }

        return $data;
    }
}
