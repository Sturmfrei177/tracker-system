@extends('layouts.app')

@section('title', $section->name)

@section('content')
    <div class="page-title">
        <h1>{{ $section->name }}</h1>
    </div>

    <div class="panel overflow-auto">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Instrument</th>
                    <th>Condition</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($instruments as $instrument)
                    <tr>
                        <td class="code muted">{{ $instrument->code }}</td>
                        <td><a href="{{ route('instruments.show', $instrument) }}">{{ $instrument->name }}</a></td>
                        <td>@include('instruments.condition')</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No instruments in this section yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="actions">
        <a href="{{ route('sections.edit', $section) }}" role="button">Rename</a>

        <form method="POST" action="{{ route('sections.destroy', $section) }}"
              onsubmit="return confirm('Delete this section? This cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary outline">Delete</button>
        </form>
    </div>

    <p><a href="{{ route('sections.index') }}">Back to all sections</a></p>
@endsection
