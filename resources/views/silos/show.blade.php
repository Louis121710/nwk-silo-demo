@extends('layouts.app')

@section('content')
    <h1>{{ $silo->name }}</h1>
    <p>
        Capacity: {{ $silo->capacity }} t |
        Current stock: {{ number_format($currentStock, 2) }} t |
        Free space: {{ number_format($freeSpace, 2) }} t
    </p>

    <h2>Deliveries</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Farmer</th>
                <th>Tonnes</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($deliveries as $delivery)
                <tr>
                    <td>{{ $delivery->delivered_on->format('d M Y') }}</td>
                    <td>{{ $delivery->farmer_name }}</td>
                    <td>{{ number_format($delivery->tonnes, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No deliveries yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Record a delivery</h2>
    <form method="POST" action="{{ route('silos.deliveries.store', $silo) }}">
        @csrf

        <label for="farmer_name">Farmer name</label>
        <input type="text" id="farmer_name" name="farmer_name" value="{{ old('farmer_name') }}">
        @error('farmer_name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="tonnes">Tonnes</label>
        <input type="number" step="0.01" id="tonnes" name="tonnes" value="{{ old('tonnes') }}">
        @error('tonnes')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="delivered_on">Delivered on</label>
        <input type="date" id="delivered_on" name="delivered_on" value="{{ old('delivered_on') }}">
        @error('delivered_on')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Record delivery</button>
    </form>

    <p><a href="{{ route('silos.index') }}">&larr; Back to silos</a></p>
@endsection