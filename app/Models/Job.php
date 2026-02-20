<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class job extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = 'job_id';
    protected $fillable = [
        'member_id',
        'title',
        'company_name',
        'category',
        'job_type',
        'deadline',
        'description',
        'requirements',
        'salary',
        'job_status',
        'job_logo',
        'company_id',
    ];

    protected $casts = [
    'skills' => 'array',
    'education' => 'array',
    'experience' => 'array',
    'created_at' => 'datetime',
    'deadline' => 'datetime',
];

    
}
