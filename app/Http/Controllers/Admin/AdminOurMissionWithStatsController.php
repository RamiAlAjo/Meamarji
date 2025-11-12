<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurMissionWithStats;
use Illuminate\Http\Request;

class AdminOurMissionWithStatsController extends Controller
{
    // === INDEX ===
    public function index()
    {
        $mission = OurMissionWithStats::first();
        return view('admin.our_mission_with_stats.index', compact('mission'));
    }

    // === CREATE ===
    public function create()
    {
        if (OurMissionWithStats::exists()) {
            $mission = OurMissionWithStats::first();
            return redirect()->route('admin.our_mission.edit', $mission)
                ->with('info', 'Only one mission allowed. Editing existing.');
        }

        return view('admin.our_mission_with_stats.create');
    }

    // === STORE ===
    public function store(Request $request)
    {
        if (OurMissionWithStats::exists()) {
            return redirect()->route('admin.our_mission.index')
                ->with('error', 'Only one mission is allowed.');
        }

        $validated = $request->validate([
            'title_en'        => 'nullable|string|max:255',
            'title_ar'        => 'nullable|string|max:255',
            'subtitle_en'     => 'nullable|string|max:255',
            'subtitle_ar'     => 'nullable|string|max:255',
            'description_en'  => 'nullable|string',
            'description_ar'  => 'nullable|string',
             'stats_title_en'  => 'nullable|string|max:255',
            'stats_title_ar'  => 'nullable|string|max:255',
            'years'           => 'required|integer|min:0',
            'image_left'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_right'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stats'           => 'required|array|min:1|max:4',
            'stats.*.value'   => 'required_with:stats.*|integer|min:0',
            'stats.*.en'      => 'required_with:stats.*|string|max:255',
            'stats.*.ar'      => 'required_with:stats.*|string|max:255',
        ]);

        // Create upload folder if missing
        $uploadPath = public_path('uploads/our_mission');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // Save images directly to /public/uploads/our_mission
        if ($request->hasFile('image_left')) {
            $fileName = time() . '_left_' . uniqid() . '.' . $request->file('image_left')->getClientOriginalExtension();
            $request->file('image_left')->move($uploadPath, $fileName);
            $validated['image_left'] = 'uploads/our_mission/' . $fileName;
        }

        if ($request->hasFile('image_right')) {
            $fileName = time() . '_right_' . uniqid() . '.' . $request->file('image_right')->getClientOriginalExtension();
            $request->file('image_right')->move($uploadPath, $fileName);
            $validated['image_right'] = 'uploads/our_mission/' . $fileName;
        }

        // Clean stats array
        $validated['stats'] = array_values(array_filter($validated['stats'], fn($s) =>
            !empty($s['value']) && !empty($s['en']) && !empty($s['ar'])
        ));

        $mission = OurMissionWithStats::create($validated);

        return redirect()->route('admin.our_mission.edit', $mission)
            ->with('success', 'Mission created successfully.');
    }

    // === EDIT ===
    public function edit($id)
    {
        // Always edit the only record — ignore $id
        $mission = OurMissionWithStats::firstOrFail();
        return view('admin.our_mission_with_stats.edit', compact('mission'));
    }

    // === UPDATE ===
    public function update(Request $request, $id)
    {
        $mission = OurMissionWithStats::firstOrFail();

        $validated = $request->validate([
            'title_en'        => 'nullable|string|max:255',
            'title_ar'        => 'nullable|string|max:255',
            'subtitle_en'     => 'nullable|string|max:255',
            'subtitle_ar'     => 'nullable|string|max:255',
            'description_en'  => 'nullable|string',
            'description_ar'  => 'nullable|string',
            'stats_title_en'  => 'nullable|string|max:255',
            'stats_title_ar'  => 'nullable|string|max:255',
            'years'           => 'required|integer|min:0',
            'image_left'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_right'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stats'           => 'nullable|array|max:4',
            'stats.*.value'   => 'nullable|integer|min:0',
            'stats.*.en'      => 'nullable|string|max:255',
            'stats.*.ar'      => 'nullable|string|max:255',
        ]);

        $uploadPath = public_path('uploads/our_mission');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // Replace image_left
        if ($request->hasFile('image_left')) {
            if ($mission->image_left && file_exists(public_path($mission->image_left))) {
                unlink(public_path($mission->image_left));
            }
            $fileName = time() . '_left_' . uniqid() . '.' . $request->file('image_left')->getClientOriginalExtension();
            $request->file('image_left')->move($uploadPath, $fileName);
            $validated['image_left'] = 'uploads/our_mission/' . $fileName;
        }

        // Replace image_right
        if ($request->hasFile('image_right')) {
            if ($mission->image_right && file_exists(public_path($mission->image_right))) {
                unlink(public_path($mission->image_right));
            }
            $fileName = time() . '_right_' . uniqid() . '.' . $request->file('image_right')->getClientOriginalExtension();
            $request->file('image_right')->move($uploadPath, $fileName);
            $validated['image_right'] = 'uploads/our_mission/' . $fileName;
        }

        // Clean up stats if provided
        if (isset($validated['stats'])) {
            $validated['stats'] = array_values(array_filter($validated['stats'], fn($s) =>
                !empty($s['value']) || !empty($s['en']) || !empty($s['ar'])
            ));
        }

        if (empty($validated['stats'])) {
            $validated['stats'] = null;
        }

        $mission->update($validated);

        return redirect()->route('admin.our_mission.index')
            ->with('success', 'Mission updated successfully.');
    }

    // === DESTROY ===
    public function destroy($id)
    {
        $mission = OurMissionWithStats::firstOrFail();

        if ($mission->image_left && file_exists(public_path($mission->image_left))) {
            unlink(public_path($mission->image_left));
        }
        if ($mission->image_right && file_exists(public_path($mission->image_right))) {
            unlink(public_path($mission->image_right));
        }

        $mission->delete();

        return redirect()->route('admin.our_mission.index')
            ->with('success', 'Mission deleted successfully.');
    }
}
