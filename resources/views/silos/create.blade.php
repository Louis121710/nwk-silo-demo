@extends('layouts.app')

@section('content')
    <h1>New silo</h1>

    <form method="POST" action="{{ route('silos.store') }}">
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="capacity">Capacity (tonnes)</label>
        <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}">
        @error('capacity')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Create silo</button>
    </form>
@endsection