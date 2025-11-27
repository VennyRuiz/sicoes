<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade',
        'group',
    ];

    public function student(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)->withPivot(['picture_path'])->withTimestamps();
    }
}
