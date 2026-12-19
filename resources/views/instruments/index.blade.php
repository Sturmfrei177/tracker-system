@extends('layouts.app')

@section('title', 'Instruments')

@section('content')
    <h1>Instruments</h1>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Section</th>
                <th>Condition</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($instruments as $id => $instrument)
                <tr>
                    <td>{{ $id }}</td>
                    <td><a href="{{ route('instruments.show', $id) }}">{{ $instrument['name'] }}</a></td>
                    <td>{{ $instrument['section'] }}</td>
                    <td>{{ $instrument['condition'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
