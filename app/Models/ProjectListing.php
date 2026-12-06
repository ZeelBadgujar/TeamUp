<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'project_type',
        'team_size',
        'status',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function joinRequests()
    {
        return $this->hasMany(JoinRequest::class, 'project_id');
    }

    public function skills()
    {
        return $this->belongsToMany(
            Skill::class,
            'project_skill',
            'project_listing_id',
            'skill_id'
        );
    }
}