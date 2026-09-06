<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function index(Request $request)
    {
        $query = Level::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $levels = $query->orderBy('level')->paginate(15)->withQueryString();

        $stats = [
            'total' => Level::count(),
            'minExp' => Level::min('required_exp') ?? 0,
            'maxExp' => Level::max('required_exp') ?? 0,
            'avgExp' => round(Level::avg('required_exp') ?? 0),
        ];

        return view('admin.levels.index', compact('levels', 'stats'));
    }

    public function create()
    {
        return view('admin.levels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'level' => ['required', 'integer', 'unique:levels'],
            'name' => ['required', 'string', 'max:255'],
            'required_exp' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'badge' => ['nullable', 'string', 'max:255'],
        ]);

        Level::create($validated);

        return redirect()->route('admin.levels.index')->with('success', 'Level created successfully.');
    }

    public function edit(Level $level)
    {
        return view('admin.levels.edit', compact('level'));
    }

    public function update(Request $request, Level $level)
    {
        $validated = $request->validate([
            'level' => ['required', 'integer', 'unique:levels,level,' . $level->id],
            'name' => ['required', 'string', 'max:255'],
            'required_exp' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'badge' => ['nullable', 'string', 'max:255'],
        ]);

        $level->update($validated);

        return redirect()->route('admin.levels.index')->with('success', 'Level updated successfully.');
    }

    public function destroy(Level $level)
    {
        $level->delete();

        return redirect()->route('admin.levels.index')->with('success', 'Level deleted successfully.');
    }
}
