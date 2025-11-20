<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
    use HasFactory;
}
class Task extends Model
{
    public function taskAssignments()
    {
        return $this->hasMany(TaskAssignment::class);
    }
}