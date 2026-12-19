<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Profile extends Model
{
    use Searchable;

    protected $fillable = [
        'profile_id',
        'name',
        'bio',
        'likes',
        'revision',
        'last_attempt_at',
        'last_successful_refresh_at',
        'last_failure_at',
        'last_failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'likes' => 'integer',
            'revision' => 'integer',
            'last_attempt_at' => 'datetime',
            'last_successful_refresh_at' => 'datetime',
            'last_failure_at' => 'datetime',
        ];
    }

    public function toSearchableArray(): array
    {
        return [
            'profile_id' => $this->profile_id,
            'name' => $this->name ?? '',
            'bio' => $this->bio ?? '',
        ];
    }
}
