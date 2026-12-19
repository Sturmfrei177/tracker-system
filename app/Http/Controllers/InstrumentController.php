<?php

namespace App\Http\Controllers;

class InstrumentController extends Controller
{
    // Address: /
    public function home()
    {
        return view('home', ['total' => count($this->sampleInstruments())]);
    }

    // Address: /instruments
    public function index()
    {
        return view('instruments.index', ['instruments' => $this->sampleInstruments()]);
    }

    // Address: /instruments/{id}
    public function show($id)
    {
        $instruments = $this->sampleInstruments();

        // No instrument has this number, so show the "404 Not Found" page.
        abort_unless(isset($instruments[$id]), 404);

        return view('instruments.show', ['id' => $id, 'instrument' => $instruments[$id]]);
    }

    // Sample data only. In Module III this is replaced by a real database table.
    private function sampleInstruments()
    {
        return [
            1 => ['name' => 'Flute', 'section' => 'Woodwind', 'brand' => 'Yamaha', 'condition' => 'Good', 'holder' => 'Member 1'],
            2 => ['name' => 'Trumpet', 'section' => 'Brass', 'brand' => 'Bach', 'condition' => 'Needs repair', 'holder' => 'Not assigned'],
            3 => ['name' => 'Violin', 'section' => 'Strings', 'brand' => 'Stentor', 'condition' => 'Good', 'holder' => 'Member 2'],
            4 => ['name' => 'Snare drum', 'section' => 'Percussion', 'brand' => 'Pearl', 'condition' => 'Fair', 'holder' => 'Member 3'],
        ];
    }
}
