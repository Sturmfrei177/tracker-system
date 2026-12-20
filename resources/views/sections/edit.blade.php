@extends('layouts.app')

@section('title', 'Rename ' . $section->name)

@section('content')
    <div class="page-title">
        <h1>Rename {{ $section->name }}</h1>
    </div>

    <form method="POST" class="panel padded narrow" action="{{ route('sections.update', $section) }}">
        @method('PUT')
        @include('sections.fields')
        <button type="submit">Save changes</button>
    </form>

    <p><a href="{{ route('sections.show', $section) }}">Cancel</a></p>
@endsection
