<?php
namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller {
    
    // READ (All)
    public function index() {
        $cars = Car::all();
        return view('cars.index', compact('cars'));
    }

    // CREATE (Form)
    public function create() {
        return view('cars.create');
    }

    // CREATE (Save)
    public function store(Request $request) {
        $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'plate_number' => 'required|unique:cars',
            'daily_rate' => 'required|numeric'
        ]);

        Car::create($request->all());
        return redirect()->route('cars.index')->with('success', 'Car added successfully.');
    }

    // READ (Single - Optional for this exam, but good to have)
    public function show(Car $car) {
        return view('cars.show', compact('car'));
    }

    // UPDATE (Form)
    public function edit(Car $car) {
        return view('cars.edit', compact('car'));
    }

    // UPDATE (Save)
    public function update(Request $request, Car $car) {
        $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'plate_number' => 'required',
            'daily_rate' => 'required|numeric'
        ]);

        $car->update($request->all());
        return redirect()->route('cars.index')->with('success', 'Car updated successfully.');
    }

    // DELETE
    public function destroy(Car $car) {
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Car deleted successfully.');
    }
}