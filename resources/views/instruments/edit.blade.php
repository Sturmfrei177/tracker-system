@extends('layouts.app')

@section('title', 'Edit ' . $instrument->name)

@section('content')
    <h1>Edit {{ $instrument->name }}</h1>

    <form method="POST" action="{{ route('instruments.update', $instrument) }}">
        @method('PUT')
        @include('instruments.fields')
        <button type="submit">Save changes</button>
    </form>

    <p><a href="{{ route('instruments.show', $instrument) }}">Cancel</a></p>
@endsection
