<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_skill',
            'skill_id',
            'user_id'
        );
    }

    public function projectListings()
    {
        return $this->belongsToMany(
            ProjectListing::class,
            'project_skill',
            'skill_id',
            'project_listing_id'
        );
    }
}