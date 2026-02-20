<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ResumeEducation extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'resume_educations';
    protected $fillable = [
        'resume_id', 'degree', 'institution', 'location',
        'start_date', 'end_date', 'gpa', 'description',
        'is_current', 'order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'gpa' => 'decimal:2'
    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}
