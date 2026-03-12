<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Services\ImageService;


class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::with('image')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $partner = Partner::create(['name' => $validated['name']]);

        if ($request->hasFile('image')) {
            $path = ImageService::upload($request->file('image'), 'partners');
            $partner->image()->create(['image_path' => $path]);
        }

        return redirect()->route('dashboard.partner.index')->with('success', 'Partner created successfully');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $partner->update(['name' => $validated['name']]);

        if ($request->hasFile('image')) {
            $oldPath = $partner->image ? $partner->image->image_path : null;
            $newPath = ImageService::update($request->file('image'), 'partners', $oldPath);

            $partner->image()->updateOrCreate(
                ['imageable_id' => $partner->id, 'imageable_type' => Partner::class],
                ['image_path' => $newPath]
            );
        }

        return redirect()->route('dashboard.partner.index')->with('success', 'Partner updated successfully');
    }

    public function destroy(Partner $partner)
    {
        if ($partner->image) {
            ImageService::delete($partner->image->image_path);
            $partner->image->delete();
        }
        $partner->delete();
        return redirect()->route('dashboard.partner.index')->with('success', 'Partner deleted successfully');
    }

}
