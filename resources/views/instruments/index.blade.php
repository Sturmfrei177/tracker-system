@extends('layouts.app')

@section('title', 'Instruments')

@section('content')
    <div class="page-title">
        <div>
            <h1>Instruments</h1>
            <p class="muted">{{ $instruments->count() }} on record</p>
        </div>
        <a href="{{ route('instruments.create') }}" role="button">Add instrument</a>
    </div>

    <div class="panel overflow-auto">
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
                        <td class="code muted">{{ $instrument->code }}</td>
                        <td><a href="{{ route('instruments.show', $instrument) }}">{{ $instrument->name }}</a></td>
                        <td>{{ $instrument->section->name }}</td>
                        <td>@include('instruments.condition')</td>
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
