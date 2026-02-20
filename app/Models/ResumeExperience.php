<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ResumeExperience extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'resume_experiences';
    protected $fillable = [
        'resume_id', 'job_title', 'company', 'location',
        'start_date', 'end_date', 'description',
        'is_current', 'order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean'
    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}



