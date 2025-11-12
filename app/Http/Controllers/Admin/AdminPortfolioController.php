<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminPortfolioController extends Controller
{
    public function index()
    {
        $portfolio = Portfolio::first();
        return view('admin.portfolios.index', compact('portfolio'));
    }

    public function create()
    {
        return view('admin.portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en'       => 'required|string|max:255',
            'title_ar'       => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'resume'         => 'required|file|mimes:pdf,doc,docx|max:25240',
        ]);

        $uploadDir = public_path('uploads/portfolios');
        File::makeDirectory($uploadDir, 0755, true, true);

        $file = $request->file('resume');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        $validated['resume'] = 'uploads/portfolios/' . $filename;
        $validated['sort_order'] = 0;

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio uploaded successfully.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title_en'       => 'required|string|max:255',
            'title_ar'       => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'resume'         => 'nullable|file|mimes:pdf,doc,docx|max:25240',
        ]);

        if ($request->hasFile('resume')) {
            // Delete old file
            if ($portfolio->resume && file_exists(public_path($portfolio->resume))) {
                unlink(public_path($portfolio->resume));
            }

            $uploadDir = public_path('uploads/portfolios');
            File::makeDirectory($uploadDir, 0755, true, true);

            $file = $request->file('resume');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);

            $validated['resume'] = 'uploads/portfolios/' . $filename;
        }

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->resume && file_exists(public_path($portfolio->resume))) {
            unlink(public_path($portfolio->resume));
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portfolio removed. You can upload a new one.');
    }
}
