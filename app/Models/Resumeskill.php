<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResumeSkill extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'resume_skills';
    protected $fillable = [
        'resume_id', 'name', 'proficiency', 'category', 'order'
    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }
}
