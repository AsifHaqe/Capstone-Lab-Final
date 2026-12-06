<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    /** Customer menu with name search, category and price filters. */
    public function index(Request $request): View
    {
        $query = MenuItem::query()->where('available', true);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('name', 'like', '%'.$search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        $items = $query->orderBy('category')->orderBy('name')->paginate(12)->withQueryString();
        $categories = MenuItem::query()
            ->where('available', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('menu.index', compact('items', 'categories'));
    }

    /** Admin list includes available and unavailable items. */
    public function adminIndex(): View
    {
        $items = MenuItem::query()->orderBy('created_at', 'desc')->paginate(15);

        return view('menu.admin.index', compact('items'));
    }

    public function create(): View
    {
        return view('menu.admin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'available' => ['nullable', 'boolean'],
        ]);

        $validated['available'] = $request->boolean('available');
        MenuItem::create($validated);

        return redirect()->route('admin.menu.index')->with('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('menu.admin.edit', compact('menuItem'));
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'available' => ['nullable', 'boolean'],
        ]);

        $validated['available'] = $request->boolean('available');
        $menuItem->update($validated);

        return redirect()->route('admin.menu.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted successfully.');
    }

    public function toggleAvailability(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update(['available' => !$menuItem->available]);

        return redirect()->route('admin.menu.index')->with('success', 'Availability updated.');
    }
}
