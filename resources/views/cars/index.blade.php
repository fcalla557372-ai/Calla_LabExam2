@extends('cars.layout')

@section('content')
    <a href="{{ route('cars.create') }}" class="btn">+ Add New Car</a>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Plate Number</th>
            <th>Daily Rate ($)</th>
            <th>Actions</th>
        </tr>
        @foreach ($cars as $car)
        <tr>
            <td>{{ $car->id }}</td>
            <td>{{ $car->brand }}</td>
            <td>{{ $car->model }}</td>
            <td>{{ $car->plate_number }}</td>
            <td>{{ $car->daily_rate }}</td>
            <td>
                <a href="{{ route('cars.edit', $car->id) }}" class="btn">Edit</a>
                <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection