@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="page-title">
        <h1>Orchestra Instrument Tracker</h1>
    </div>

    <div class="panel padded">
        <p>Keeps a record of each instrument, the section it belongs to, and its condition.</p>
        <p>Instruments on record: <strong>{{ $total }}</strong></p>
        <a href="{{ route('instruments.index') }}" role="button">See all instruments</a>
    </div>
@endsection
