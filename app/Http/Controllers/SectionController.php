<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SectionController extends Controller
{
    // GET /sections
    public function index()
    {
        // withCount adds instruments_count, so the page does not need a query per row.
        return view('sections.index', ['sections' => Section::withCount('instruments')->orderBy('name')->get()]);
    }

    // GET /sections/create
    public function create()
    {
        return view('sections.create', ['section' => new Section]);
    }

    // POST /sections
    public function store(Request $request)
    {
        $section = Section::create($this->validated($request));

        return redirect()->route('sections.show', $section)
            ->with('status', 'Section added.');
    }

    // GET /sections/{section}
    public function show(Section $section)
    {
        return view('sections.show', [
            'section' => $section,
            'instruments' => $section->instruments()->orderBy('code')->get(),
        ]);
    }

    // GET /sections/{section}/edit
    public function edit(Section $section)
    {
        return view('sections.edit', ['section' => $section]);
    }

    // PUT /sections/{section}
    public function update(Request $request, Section $section)
    {
        $section->update($this->validated($request, $section));

        return redirect()->route('sections.show', $section)
            ->with('status', 'Changes saved.');
    }

    // DELETE /sections/{section}
    public function destroy(Section $section)
    {
        // Deleting a section that is in use would leave its instruments without one.
        if ($section->instruments()->exists()) {
            return redirect()->route('sections.show', $section)
                ->with('error', 'This section still has instruments. Move or delete them first.');
        }

        $section->delete();

        return redirect()->route('sections.index')
            ->with('status', 'Section deleted.');
    }

    // The rules for both the add form and the edit form.
    private function validated(Request $request, ?Section $section = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('sections')->ignore($section)],
        ]);
    }
}
