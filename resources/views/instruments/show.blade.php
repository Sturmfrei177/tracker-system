@extends('layouts.app')

@section('title', $instrument['name'])

@section('content')
    <h1>{{ $instrument['name'] }}</h1>

    <ul>
        <li>Number: {{ $id }}</li>
        <li>Section: {{ $instrument['section'] }}</li>
        <li>Brand: {{ $instrument['brand'] }}</li>
        <li>Condition: {{ $instrument['condition'] }}</li>
        <li>Who has it: {{ $instrument['holder'] }}</li>
    </ul>

    <p><a href="{{ route('instruments.index') }}">Back to all instruments</a></p>
@endsection
