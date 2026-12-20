@extends('layouts.app')

@section('title', 'Instruments')

@section('content')
    <h1>Instruments</h1>

    <p><a href="{{ route('instruments.create') }}" role="button">Add instrument</a></p>

    <div class="overflow-auto">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Section</th>
                    <th>Condition</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($instruments as $instrument)
                    <tr>
                        <td>{{ $instrument->code }}</td>
                        <td><a href="{{ route('instruments.show', $instrument) }}">{{ $instrument->name }}</a></td>
                        <td>{{ $instrument->section }}</td>
                        <td>{{ $instrument->condition }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No instruments yet. Add the first one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
