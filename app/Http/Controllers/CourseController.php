<?php

namespace App\Http\Controllers;

use App\Models\Academy;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Academy $academy)
    {

        return response()->json($academy->courses, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Academy $academy,)
    {
        Gate::authorize('update', $academy);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'capacity'    => 'required|integer|min:1',
        ]);

        $course = $academy->courses()->create($validated);
        return response()->json($course, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Academy $academy, Course $course)
    {
        return response()->json($course);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Academy $academy, Course $course)
    {
        Gate::authorize('update', $course->academy);

        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'sometimes|required|date',
            'end_date'    => 'sometimes|required|date|after_or_equal:start_date',
            'capacity'    => 'sometimes|required|integer|min:1',
        ]);
        $course->update($validated);
        return response()->json($course);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Academy $academy, Course $course)
    {
        Gate::authorize('update', $course->academy);
        $course->delete();
        return response()->noContent();
    }

    /**
     * ver los Estudiantes de una Curso
     */
    public function students(Course $course)
    {
        $course->students;
        return response()->json($course->students);
    }

    /**
     * Enrolar estudiantes en un curso
     */
    public function enroll(Request $request, Course $course, Student $student)
    {
        Gate::authorize('update', $course->academy);

        // 1. Comprobar si ya está matriculado
        if ($course->students()->where('student_id', $student->id)->exists()) {
            return response()->json([
                'message' => 'El estudiante ya está matriculado en este curso'
            ], 409);
        }

        // 2. Comprobar si el curso está lleno
        if ($course->students()->count() >= $course->capacity) {
            return response()->json([
                'message' => 'El curso ha alcanzado su capacidad máxima'
            ], 422);
        }

        // 3. Matricular y devolver 201 Created
        $course->students()->attach($student->id);

        return response()->json([
            'message' => 'Estudiante enrolado correctamente'
        ], 201);
    }

    /**
     * Desenrolar estudiantes en un curso
     */
    public function desenroll(Request $request, Course $course, Student $student)
    {
        Gate::authorize('update', $course->academy);

        $detached = $course->students()->detach($student->id);

        if ($detached === 0) {
            return response()->json([
                'message' => 'El estudiante no está matriculado en este curso'
            ], 404);
        }

        return response()->json([
            'message' => 'Estudiante desenrolado correctamente'
        ], 200);
    }
}
