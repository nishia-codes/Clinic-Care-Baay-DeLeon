<?php

namespace App\Http\Controllers;

use App\Services\StudentMapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentIntegrationController extends Controller
{
    public function store(Request $request, StudentMapper $mapper): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:255'],
            'email_address' => ['required', 'email', 'max:255'],
            'year_level' => ['required', 'integer', 'between:1,6'],
        ]);

        $mappedStudent = $mapper->map($validated);

        return response()->json([
            'message' => 'Student data validated and mapped successfully.',
            'data' => $mappedStudent,
        ], 201);
    }
}