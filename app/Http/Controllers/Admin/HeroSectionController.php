<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;

class HeroSectionController extends Controller
{
    public function index()
    {
        $slides = HeroSection::latest()->get();
        return view('admin.hero.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subtitle' => 'required',
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        $data = $request->only([
            'subtitle',
            'title',
            'description',
            'button_1_text',
            'button_1_link',
            'button_2_text',
            'button_2_link',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hero', 'public');
        }

        HeroSection::create($data);

        return redirect()->route('admin.hero.index')->with('success', 'Slide added.');
    }

    public function edit($id)
    {
        $hero = HeroSection::findOrFail($id);
        return view('admin.hero.edit', compact('hero'));
    }

    public function update(Request $request, $id)
    {
        $hero = HeroSection::findOrFail($id);

        $request->validate([
            'subtitle' => 'required',
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        $data = $request->only([
            'subtitle',
            'title',
            'description',
            'button_1_text',
            'button_1_link',
            'button_2_text',
            'button_2_link',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hero', 'public');
        }

        $hero->update($data);

        return redirect()->route('admin.hero.index')->with('success', 'Slide updated.');
    }

    public function destroy($id)
    {
        $hero = HeroSection::findOrFail($id);
        $hero->delete();

        return redirect()->back()->with('success', 'Slide deleted.');
    }
}
