<?php

namespace App\Http\Controllers;

use App\Models\Specialization;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpecializationNews extends Controller
{
    /* ================= Specializations ================= */
    public function specializations(): View
    {
        $specializations = Specialization::latest()->get();
        return view('admin.specialization.index', compact('specializations'));
    }

    public function specializationsCreate(): View
    {
        return view('admin.specialization.create');
    }

    public function specializationsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Specialization::create($validated);
        return redirect()->route('admin.specializations.index')->with('success', 'Specialization created successfully.');
    }

    public function specializationsEdit(Specialization $specialization): View
    {
        return view('admin.specialization.edit', compact('specialization'));
    }

    public function specializationsUpdate(Specialization $specialization, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $specialization->update($validated);
        return redirect()->route('admin.specializations.index')->with('success', 'Specialization updated successfully.');
    }

    public function specializationsDestroy(Specialization $specialization): RedirectResponse
    {
        $specialization->delete();
        return redirect()->route('admin.specializations.index')->with('success', 'Specialization deleted successfully.');
    }

    /* ================= News ================= */
    public function news(): View
    {
        $news = News::latest()->get();
        return view('admin.news.index', compact('news'));
    }

    public function newsCreate(): View
    {
        return view('admin.news.create');
    }

    public function newsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        News::create($validated);
        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }

    public function newsEdit(News $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function newsUpdate(News $news, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $news->update($validated);
        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function newsDestroy(News $news): RedirectResponse
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}