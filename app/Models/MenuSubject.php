<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuSubject extends Model
{
    /** @use HasFactory<\Database\Factories\MenuSubjectFactory> */
    use HasFactory;
    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'subject_id');
    }
}
