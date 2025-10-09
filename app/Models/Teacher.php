<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    public function menuSubject(){
        //kasih tau bahwa teacher hanya punya 1 subject => belongsTo
        return $this->belongsTo(MenuSubject::class, 'subject_id');
    }
}
