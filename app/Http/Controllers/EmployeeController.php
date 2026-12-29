<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Display all employees (அனைத்து ஊழியர்களையும் காட்ட)
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    // Show add employee form (புதிய ஊழியர் சேர்க்கும் ஃபார்ம்)
    public function create()
    {
        return view('employees.create');
    }

    // Store employee (ஊழியர் விவரத்தை சேமிக்க)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'department' => 'required',
            'salary' => 'required|numeric'
        ]);

        Employee::create($request->all());

        return redirect('/employees')->with('success', 'Employee added successfully');
    }

    // Show edit form (ஊழியர் விவரத்தை திருத்தும் ஃபார்ம்)
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    // Update employee (மாற்றங்களை சேமிக்க)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'department' => 'required',
            'salary' => 'required|numeric'
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect('/employees')->with('success', 'Employee updated successfully');
    }

    // Delete employee (ஊழியர் விவரத்தை நீக்க)
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect('/employees')->with('success', 'Employee deleted successfully');
    }
}
