<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use HasFactory;
    use SoftDeletes;
    // protected $table = 'organization';
    protected $primaryKey = 'organization_id';
    protected $foreignKey = 'department_id';
    protected $fillable = [
        'organization_name',
        'address',
        'website',
        'email',
        'contact',
        'logo',
        'description',
        'industry_category',
        'department_id',
        'status',
    ];
    public function department()
    {
        return $this->belongsTo('App\Models\department', 'department_id', 'department_id')->with('department');
    }
}
