<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Athlete extends Model
{
    use HasFactory;

    /**
     * Explicit table name (migration created "athlete" singular).
     */
    protected $table = 'athlete';

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'sport',
        'weight_class',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function taskAssignments()
    {
        return $this->hasMany(TaskAssignment::class);
    }
}