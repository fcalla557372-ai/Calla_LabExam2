@extends('cars.layout')

@section('content')
    <h3>Edit Car</h3>
    <form action="{{ route('cars.update', $car->id) }}" method="POST">
        @csrf
        @method('PUT')
        <p>Brand: <input type="text" name="brand" value="{{ $car->brand }}" required></p>
        <p>Model: <input type="text" name="model" value="{{ $car->model }}" required></p>
        <p>Plate Number: <input type="text" name="plate_number" value="{{ $car->plate_number }}" required></p>
        <p>Daily Rate: <input type="number" step="0.01" name="daily_rate" value="{{ $car->daily_rate }}" required></p>
        
        <button type="submit" class="btn">Update Car</button>
        <a href="{{ route('cars.index') }}">Cancel</a>
    </form>
@endsection