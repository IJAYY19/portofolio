<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ActivityLog;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|max:50',
            'percentage' => 'required|integer|min:1|max:100',
            'icon'       => 'required|image|mimes:svg,png,jpg,jpeg|max:2048',
        ]);

        $iconPath = $request->file('icon')->store('skills', 'public');

        Skill::create([
            'name'       => $request->name,
            'percentage' => $request->percentage,
            'icon'       => $iconPath
        ]);

        ActivityLog::record('Create Skill', 'Menambah skill: ' . $request->name);

        return redirect()->route('admin.skills.index')->with('success', 'Skill baru ditambahkan!');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name'       => 'required|max:50',
            'percentage' => 'required|integer|min:1|max:100',
            'icon'       => 'nullable|image|mimes:svg,png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            if ($skill->icon) Storage::disk('public')->delete($skill->icon);
            $iconPath = $request->file('icon')->store('skills', 'public');
        } else {
            $iconPath = $skill->icon;
        }

        $skill->update([
            'name'       => $request->name,
            'percentage' => $request->percentage,
            'icon'       => $iconPath
        ]);

        ActivityLog::record('Update Skill', 'Update skill: ' . $skill->name);

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil diperbarui!');
    }

    public function destroy(Skill $skill)
    {
        if ($skill->icon) Storage::disk('public')->delete($skill->icon);
        $skill->delete();
        ActivityLog::record('Delete Skill', 'Hapus skill: ' . $skill->name);
        return redirect()->route('admin.skills.index')->with('success', 'Skill dihapus!');
    }
}
