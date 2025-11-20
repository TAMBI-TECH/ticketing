<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class task_assignment extends Model
{
    use HasFactory;
}

class TaskAssignment extends Model
{
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignToAthlete(Request $request, $taskId, $athleteId)
{
    $task = Task::find($taskId);
    $athlete = Athlete::find($athleteId);
    if (!$task || !$athlete) {
        return response()->json(['message' => 'Task or athlete not found'], 404);
    }
    // Assign task to athlete logic here
    return response()->json(['message' => 'Task assigned to athlete successfully']);
}

public function assignToUser(Request $request, $taskId, $userId)
{
    $task = Task::find($taskId);
    $user = User::find($userId);
    if (!$task || !$user) {
        return response()->json(['message' => 'Task or user not found'], 404);
    }
    // Assign task to user logic here
    return response()->json(['message' => 'Task assigned to user successfully']);
}

}
