<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $students = Student::all();

        return response()->json([
            'message' => 'Students retrieved successfully',
            'data' => $students
        ], 200);


        if ($students->isEmpty()) {
            return response()->json([
                'message' => 'No students found',
                'data' => []
            ], 200);
        }



    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validator = Validator::make($request->all(), [
            'pname' => 'required',
            'pemail' => 'required|email|unique:students,email',
            'pphone' => 'required',
            'paddress' => 'required',
            'pcity' => 'required',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }


       $student = Student::create(
            [
                'name' => $request->pname,
                'email' => $request->pemail,
                'phone' => $request->pphone,
                'address' => $request->paddress,
                'city' => $request->pcity,
            ]
       );

        return response()->json([
            'message' => 'Student created successfully',
            'data' => $student
        ], 201);
        
    }

    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Student retrieved successfully',
            'data' => $student
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'pname' => 'required',
            'pemail' => 'required|email|unique:students,email,' . $student->id,
            'pphone' => 'required',
            'paddress' => 'required',
            'pcity' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student->update([
            'name' => $request->pname,
            'email' => $request->pemail,
            'phone' => $request->pphone,
            'address' => $request->paddress,
            'city' => $request->pcity,
        ]);

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ], 200);
    }
}
