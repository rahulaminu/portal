<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $programs = StudyProgram::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('faculty', "%{$search}%")
                ->orWhereLike('code', "%{$search}%")
            ))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'editing' => null,
            'search' => $search,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();

        StudyProgram::create([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'slug' => StudyProgram::generateUniqueSlug($data['name']),
            'faculty' => $data['faculty'],
            'degree' => $data['degree'],
            'accreditation' => $data['accreditation'],
            'description' => $data['description'],
            'icon' => $data['icon'] ?? 'school',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Request $request, StudyProgram $studyProgram): View
    {
        $search = trim((string) $request->query('q', ''));
        $programs = StudyProgram::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'editing' => $studyProgram,
            'search' => $search,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();

        $studyProgram->update([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'slug' => $data['name'] === $studyProgram->name
                ? $studyProgram->slug
                : StudyProgram::generateUniqueSlug($data['name'], $studyProgram->id),
            'faculty' => $data['faculty'],
            'degree' => $data['degree'],
            'accreditation' => $data['accreditation'],
            'description' => $data['description'],
            'icon' => $data['icon'] ?? 'school',
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
