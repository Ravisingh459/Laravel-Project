<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bug extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'project_name',
        'reported_by',
        'assigned_to',
        'category',
        'priority',
        'status',
        'screenshot',
        'reported_date',
        'expected_resolution_date',
    ];

    protected $casts = [
        'reported_date' => 'date',
        'expected_resolution_date' => 'date',
    ];

    /**
     * Get the user who reported this bug.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope bugs visible to the given user (admins see all; normal users see their own).
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($user): void {
            $q->where('user_id', $user->id)
                ->orWhere('reported_by', $user->name);
        });
    }

    /**
     * Determine whether the given user is allowed to view this bug.
     */
    public function isVisibleTo(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->user_id === $user->id || $this->reported_by === $user->name;
    }
}
