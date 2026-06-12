<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();

        return response()->json(
            [
                'success' => true,
                'message' => 'students retrieved successfully',
                'data' => $students
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email',
                'gender' => 'required|in:Male,Female,Other',
                'age' => 'required|integer|min:1',
                'phone' => 'required'
            ]
        );

        $student = Student::create($validated);

        return response()->json(
            [
                'success' => true,
                'message' => 'Student created successfully',
                'data' => $student
            ]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Student not found!'
                ],
                404
            );
        }

        return response()->json(
            [
                'success' => true,
                'message' => 'Student retrieved successfully',
                'data' => $student
            ]

        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Student not found!'
                ],
                404
            );
        }

        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email',
                'gender' => 'required|in:Male,Female,Other',
                'age' => 'required|integer|min:1',
                'phone' => 'required'
            ]
        );

        $student->update($validated);

        return response()->json(
            [
                'success' => true,
                'message' => 'Student updated successfully',
                'data' => $student
            ]
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Student not found!'
                ],
                404
            );
        }

        $student->delete();

        return response()->json(
            [
                'success' => true,
                'message' => 'Student deleted successfully'
            ]
        );
    }
}
