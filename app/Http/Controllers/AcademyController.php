<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Academy;

class AcademyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Academy::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'address'     => 'required|string|max:255',
            'phone'       => 'required|string|max:255',
            'email'       => 'required|email|max:255',
        ]);

        $academy = $request->user()->academies()->create($validated);

        return response()->json($academy, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Academy $academy)
    {
        return response()->json($academy);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Academy $academy)
    {
        abort_unless($academy->user_id === $request->user()->id, 403, 'No autorizado');

        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'address'     => 'sometimes|required|string|max:255',
            'phone'       => 'sometimes|required|string|max:255',
            'email'       => 'sometimes|required|email|max:255',
        ]);
        $academy->update($validated);
        return response()->json($academy);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Academy $academy)
    {
        // Gate::autorize('delete', $academy);
        abort_unless($academy->user_id === $request->user()->id, 403, 'No autorizado');
        $academy->delete();
        return response()->json('Sin Contenido', 204);
        // return response()->noContent(204);
    }
}
