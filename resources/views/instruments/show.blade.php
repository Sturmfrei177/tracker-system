@extends('layouts.app')

@section('title', $instrument->name)

@section('content')
    <div class="page-title">
        <h1>{{ $instrument->name }}</h1>
    </div>

    <div class="panel padded narrow">
        <dl class="details">
            <dt>Code</dt>
            <dd>{{ $instrument->code }}</dd>
            <dt>Section</dt>
            <dd><a href="{{ route('sections.show', $instrument->section) }}">{{ $instrument->section->name }}</a></dd>
            <dt>Brand</dt>
            <dd>{{ $instrument->brand ?? 'Not recorded' }}</dd>
            <dt>Condition</dt>
            <dd>@include('instruments.condition')</dd>
        </dl>
    </div>

    <div class="actions">
        <a href="{{ route('instruments.edit', $instrument) }}" role="button">Edit</a>

        <form method="POST" action="{{ route('instruments.destroy', $instrument) }}"
              onsubmit="return confirm('Delete this instrument? This cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary outline">Delete</button>
        </form>
    </div>

    <p><a href="{{ route('instruments.index') }}">Back to all instruments</a></p>
@endsection
