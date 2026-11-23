<?php

namespace App\Http\Controllers;

use App\Models\Academy;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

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

        abort_unless(
            $academy->user_id === $request->user()->id,
            403,
            'No autorizado'
        );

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
    public function show(Course $course)
    {
        return response()->json($course);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        abort_unless($course->academy->user_id === $request->user()->id, 403, 'No autorizado');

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
    public function destroy(Request $request, Course $course)
    {
        abort_unless($course->academy->user_id === $request->user()->id, 403, 'No autorizado');
        $course->delete();
        return response()->json('Sin Contenido');
    }

    /**
     * ver los Estudiantes de una Curso
     */
    public function students(Course $course) {
        $course->students;
        return response()->json($course);
    }

    /**
     * Enrolar estudiantes en un curso
     */
    public function enroll(Request $request, Course $course, Student $student){
        // 1. Autorización: comprobamos que el curso pertenece a una academia del usuario autenticado
        abort_unless($course->academy->user_id === $request->user()->id, 403, 'No autorizado');
        
        // 2. Enrolamos usando attach() sobre la relación N:N
        $course->students()->attach($student->id);

        return response()->json(['message' => 'Estudiante enrolado correctamente']);
    }
    
    /**
     * Desenrolar estudiantes en un curso
    */
    public function desenroll(Request $request, Course $course, Student $student){
        // 1. Autorización: comprobamos que el curso pertenece a una academia del usuario autenticado
        abort_unless($course->academy->user_id === $request->user()->id, 403, 'No autorizado');
        
        // 2. Enrolamos usando attach() sobre la relación N:N
        $course->students()->detach($student->id);

        return response()->json(['message' => 'Estudiante desenrolado correctamente']);
    }
}
