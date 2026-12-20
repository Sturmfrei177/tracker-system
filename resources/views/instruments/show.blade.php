@extends('layouts.app')

@section('title', $instrument->name)

@section('content')
    <h1>{{ $instrument->name }}</h1>

    <ul>
        <li>Code: {{ $instrument->code }}</li>
        <li>Section: {{ $instrument->section }}</li>
        <li>Brand: {{ $instrument->brand ?? 'Not recorded' }}</li>
        <li>Condition: {{ $instrument->condition }}</li>
    </ul>

    <p><a href="{{ route('instruments.edit', $instrument) }}" role="button">Edit</a></p>

    <form method="POST" action="{{ route('instruments.destroy', $instrument) }}"
          onsubmit="return confirm('Delete this instrument? This cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="secondary outline" style="width: auto">Delete</button>
    </form>

    <p><a href="{{ route('instruments.index') }}">Back to all instruments</a></p>
@endsection
