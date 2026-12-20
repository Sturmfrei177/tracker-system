@extends('layouts.app')

@section('title', 'Add instrument')

@section('content')
    <h1>Add instrument</h1>

    <form method="POST" action="{{ route('instruments.store') }}">
        @include('instruments.fields')
        <button type="submit">Add instrument</button>
    </form>

    <p><a href="{{ route('instruments.index') }}">Cancel</a></p>
@endsection
