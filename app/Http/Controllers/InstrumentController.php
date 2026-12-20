<?php

namespace App\Http\Controllers;

use App\Models\Instrument;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrumentController extends Controller
{
    // GET /
    public function home()
    {
        return view('home', ['total' => Instrument::count()]);
    }

    // GET /instruments
    public function index()
    {
        // with('section') loads all the sections in one query instead of one per row.
        return view('instruments.index', ['instruments' => Instrument::with('section')->orderBy('code')->get()]);
    }

    // GET /instruments/create
    public function create()
    {
        return view('instruments.create', [
            'instrument' => new Instrument,
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    // POST /instruments
    public function store(Request $request)
    {
        $instrument = Instrument::create($this->validated($request));

        return redirect()->route('instruments.show', $instrument)
            ->with('status', 'Instrument added.');
    }

    // GET /instruments/{instrument}
    public function show(Instrument $instrument)
    {
        return view('instruments.show', ['instrument' => $instrument]);
    }

    // GET /instruments/{instrument}/edit
    public function edit(Instrument $instrument)
    {
        return view('instruments.edit', [
            'instrument' => $instrument,
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    // PUT /instruments/{instrument}
    public function update(Request $request, Instrument $instrument)
    {
        $instrument->update($this->validated($request, $instrument));

        return redirect()->route('instruments.show', $instrument)
            ->with('status', 'Changes saved.');
    }

    // DELETE /instruments/{instrument}
    public function destroy(Instrument $instrument)
    {
        $instrument->delete();

        return redirect()->route('instruments.index')
            ->with('status', 'Instrument deleted.');
    }

    // The rules for both the add form and the edit form.
    private function validated(Request $request, ?Instrument $instrument = null): array
    {
        return $request->validate([
            // No two instruments may share a code. When editing, skip the instrument's own row.
            'code' => ['required', 'string', 'max:20', Rule::unique('instruments')->ignore($instrument)],
            'name' => ['required', 'string', 'max:100'],
            'section_id' => ['required', Rule::exists('sections', 'id')],
            'brand' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', Rule::in(Instrument::CONDITIONS)],
        ]);
    }
}
