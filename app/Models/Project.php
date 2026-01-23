<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;
use App\Models\College;
use App\Models\User;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'abstract',
        'keywords',
        'project_type',
        'user_id',
        'researchers',
        'department_id',
        'college_id',
        'academic_year',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function department(){
        return $this->belongsTo(Department::class);//belongs to a department
    }
    public function college(){
        return $this->belongsTo(College::class);//belongs to a college 
    }

  public function student()
{
    return $this->belongsTo(User::class, 'student_id');
}
}
