<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Opinion;
use Illuminate\Http\Request;

class OpinionController extends Controller
{
    public function index()
    {
        $opinions = Opinion::all();
        return view('admin.opinions.index', compact('opinions'));
    }

    public function create()
    {
        return view('admin.opinions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Opinion::create($validated);

        return redirect()->route('dashboard.opinion.index')->with('success', 'Opinion added successfully');
    }

    public function edit(Opinion $opinion)
    {
        return view('admin.opinions.edit', compact('opinion'));
    }

    public function update(Request $request, Opinion $opinion)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $opinion->update($validated);

        return redirect()->route('dashboard.opinion.index')->with('success', 'Opinion updated successfully');
    }

    public function destroy(Opinion $opinion)
    {
        $opinion->delete();
        return redirect()->route('dashboard.opinion.index')->with('success', 'Opinion deleted successfully');
    }
}
