@extends('layouts.app')

@section('title', 'Add section')

@section('content')
    <div class="page-title">
        <h1>Add section</h1>
    </div>

    <form method="POST" class="panel padded narrow" action="{{ route('sections.store') }}">
        @include('sections.fields')
        <button type="submit">Add section</button>
    </form>

    <p><a href="{{ route('sections.index') }}">Cancel</a></p>
@endsection
