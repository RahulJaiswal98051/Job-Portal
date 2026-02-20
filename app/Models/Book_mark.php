<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book_mark extends Model
{
    use HasFactory;

    
    protected $table = 'book_marks';

    protected $fillable = ['user_id', 'job_id'];
    protected $foreignkey = 'job_id';

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id', 'job_id');
    }
}
