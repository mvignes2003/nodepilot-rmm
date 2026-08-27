<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cluster extends Model
{
    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(Machine::class, 'cluster_machine')->withTimestamps();
    }

    public function getOnlineMachinesCountAttribute(): int
    {
        return $this->machines->filter(function ($machine) {
            return $machine->status === 'online';
        })->count();
    }

    public function getOfflineMachinesCountAttribute(): int
    {
        return $this->machines->filter(function ($machine) {
            return $machine->status === 'offline';
        })->count();
    }

    public function getConnectedAgentsCountAttribute(): int
    {
        return $this->machines->filter(function ($machine) {
            return $machine->is_agent_connected;
        })->count();
    }
}
