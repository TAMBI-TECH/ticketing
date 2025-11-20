<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use Illuminate\Http\Request;

class AthleteController extends Controller
{
    public function index()
    {
        $athletes = Athlete::all();
        return response()->json($athletes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:athlete,email',
            'phone_number' => 'nullable|string|max:50',
            'sport' => 'nullable|string|max:100',
            'weight_class' => 'nullable|string|max:100',
        ]);

        $athlete = Athlete::create($validated);
        return response()->json($athlete, 201);
    }

    public function show($id)
    {
        $athlete = Athlete::find($id);
        if (!$athlete) {
            return response()->json(['message' => 'Athlete not found'], 404);
        }
        return response()->json($athlete);
    }

    public function update(Request $request, $id)
    {
        $athlete = Athlete::find($id);
        if (!$athlete) {
            return response()->json(['message' => 'Athlete not found'], 404);
        }
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => "sometimes|required|email|unique:athlete,email,{$id},id",
            'phone_number' => 'nullable|string|max:50',
            'sport' => 'nullable|string|max:100',
            'weight_class' => 'nullable|string|max:100',
        ]);

        $athlete->update($validated);
        return response()->json($athlete);
    } 

    public function destroy(Athlete $athlete)
    {
        $athlete->delete();
        return response()->json(['message' => 'Athlete deleted successfully']);
    }
}
