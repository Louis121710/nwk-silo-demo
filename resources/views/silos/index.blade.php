@extends('layouts.app')

@section('content')
    <h1>Silos</h1>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Capacity (t)</th>
                <th>Current stock (t)</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($silos as $silo)
                <tr>
                    <td><a href="{{ route('silos.show', $silo) }}">{{ $silo->name }}</a></td>
                    <td>{{ $silo->capacity }}</td>
                    <td>{{ number_format($silo->current_stock ?? 0, 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('silos.destroy', $silo) }}"
                              onsubmit="return confirm('Delete this silo and all its deliveries?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No silos yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection