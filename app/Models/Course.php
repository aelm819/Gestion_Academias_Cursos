<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'description', 'start_date', 'end_date', 'capacity'])]


class Course extends Model
{
    public function students() {
        return $this->belongsToMany(Student::class)
        ->withPivot('enrolled_at')->withTimestamps();

    }

    public function academy() {
        return $this->belongsTo(Academy::class);
    }
}
