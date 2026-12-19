@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Orchestra Instrument Tracker</h1>
    <p>Keeps a record of each instrument, the section it belongs to, its condition, and who has it.</p>
    <p>Instruments on record: <strong>{{ $total }}</strong></p>
    <p><a href="{{ route('instruments.index') }}">See all instruments</a></p>
@endsection
