<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'subject_id', 'marks_obtained', 'total_marks', 'grade'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    
    public static function calculateGrade($marks_obtained)
    {
        if ($marks_obtained >= 80) return 'A+';
        if ($marks_obtained >= 70) return 'A';
        if ($marks_obtained >= 60) return 'A-';
        if ($marks_obtained >= 50) return 'B';
        if ($marks_obtained >= 40) return 'C';
        if ($marks_obtained >= 33) return 'D';
        return 'F';
    }
    
    public static function calculatePoint($grade)
    {
        $points = [
            'A+' => 5.0,
            'A' => 4.0,
            'A-' => 3.5,
            'B' => 3.0,
            'C' => 2.0,
            'D' => 1.0,
            'F' => 0.0,
        ];
        return $points[$grade] ?? 0.0;
    }
}