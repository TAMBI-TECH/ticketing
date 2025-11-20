<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return response()->json([]);
    }

    public function store(Request $request)
    {
        return response()->json([], 201);
    }

    public function show($id)
    {
        return response()->json(['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['id' => $id]);
    }

    public function destroy($id)
    {
        return response()->json(['message' => 'deleted']);
    }

    public function assignToAthlete($taskId, $athleteId)
    {
        return response()->json(['task' => $taskId, 'athlete' => $athleteId]);
    }

    public function assignToUser($taskId, $userId)
    {
        return response()->json(['task' => $taskId, 'user' => $userId]);
    }
}
