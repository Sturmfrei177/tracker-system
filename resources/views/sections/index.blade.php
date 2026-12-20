@extends('layouts.app')

@section('title', 'Sections')

@section('content')
    <div class="page-title">
        <h1>Sections</h1>
        <a href="{{ route('sections.create') }}" role="button">Add section</a>
    </div>

    <div class="panel overflow-auto">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Instruments</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sections as $section)
                    <tr>
                        <td><a href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></td>
                        <td>{{ $section->instruments_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">No sections yet. Add the first one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
