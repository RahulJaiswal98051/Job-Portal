<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resume extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'full_name', 'email', 'phone', 'location',
        'postal_code', 'professional_summary', 'linkedin',
        'github', 'portfolio', 'template_type','profile'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function educations()
    {
        return $this->hasMany(ResumeEducation::class)->orderBy('order');
    }

    public function experiences()
    {
        return $this->hasMany(ResumeExperience::class)->orderBy('order');
    }

    public function skills()
    {
        return $this->hasMany(ResumeSkill::class)->orderBy('order');
    }

    public function projects()
    {
        return $this->hasMany(ResumeProject::class)->orderBy('order');
    }
}


