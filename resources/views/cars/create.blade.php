@extends('cars.layout')

@section('content')
    <h3>Add New Car</h3>
    <form action="{{ route('cars.store') }}" method="POST">
        @csrf
        <p>Brand: <input type="text" name="brand" required></p>
        <p>Model: <input type="text" name="model" required></p>
        <p>Plate Number: <input type="text" name="plate_number" required></p>
        <p>Daily Rate: <input type="number" step="0.01" name="daily_rate" required></p>
        
        <button type="submit" class="btn">Save Car</button>
        <a href="{{ route('cars.index') }}">Cancel</a>
    </form>
@endsection 