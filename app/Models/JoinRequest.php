<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JoinRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'student_id',
        'message',
        'status',
    ];

    public function project()
    {
        return $this->belongsTo(ProjectListing::class, 'project_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}