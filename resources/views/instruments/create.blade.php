@extends('layouts.app')

@section('title', 'Add instrument')

@section('content')
    <div class="page-title">
        <h1>Add instrument</h1>
    </div>

    <form method="POST" class="panel padded narrow" action="{{ route('instruments.store') }}">
        @include('instruments.fields')
        <button type="submit">Add instrument</button>
    </form>

    <p><a href="{{ route('instruments.index') }}">Cancel</a></p>
@endsection
