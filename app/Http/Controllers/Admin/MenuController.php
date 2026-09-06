<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('roles');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%")
                    ->orWhere('route_name', 'like', "%{$search}%");
            });
        }

        $menus = $query->orderBy('ordering')->paginate(10)->withQueryString();

        $stats = [
            'total' => Menu::count(),
            'active' => Menu::where('is_active', true)->count(),
            'inactive' => Menu::where('is_active', false)->count(),
            'parent' => Menu::whereNull('parent_id')->count(),
            'children' => Menu::whereNotNull('parent_id')->count(),
        ];

        return view('admin.menus.index', compact('menus', 'stats'));
    }

    public function create()
    {
        $roles = Role::all();
        $parentMenus = Menu::whereNull('parent_id')->orderBy('ordering')->get();

        return view('admin.menus.create', compact('roles', 'parentMenus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'route_name' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menus,id'],
            'ordering' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $menu = Menu::create($validated);

        $roleIds = Role::whereIn('name', $validated['roles'] ?? [])->pluck('id')->toArray();
        $menu->roles()->sync($roleIds);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('admin.menus.index')->with('success', 'Menu created successfully.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('roles');
        $roles = Role::all();
        $parentMenus = Menu::whereNull('parent_id')->where('id', '!=', $menu->id)->orderBy('ordering')->get();

        return view('admin.menus.edit', compact('menu', 'roles', 'parentMenus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'route_name' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menus,id'],
            'ordering' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $menu->update($validated);

        $roleIds = Role::whereIn('name', $validated['roles'] ?? [])->pluck('id')->toArray();
        $menu->roles()->sync($roleIds);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('admin.menus.index')->with('success', 'Menu deleted successfully.');
    }

    public function toggleVisibility(Menu $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json(['success' => true, 'is_active' => $menu->is_active]);
    }
}
