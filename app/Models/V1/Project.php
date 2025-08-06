<?php

namespace App\Models\V1;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\V1\User;

class Project extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $collection = 'projects';

    protected $fillable = [
        'name',
        'description',
        'status',
        'user_id',
        'tasks',
    ];

    protected $casts = [
        'tasks' => 'array',
    ];

    /**
     * Get the user that owns the project.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include active projects.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include projects owned by a specific user.
     */
    public function scopeOwnedBy($query, User $user)
    {
        return $query->where('user_id', $user->_id);
    }
} 