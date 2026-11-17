<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    //
    protected $fillable = [
        'machine_name',
        'mac_address',
        'ip_address',
        'subnet_mask',
        'broadcast_address',
        'agent_token',
        'last_heartbeat',
        'status',
    ];

    protected $appends = [
        'is_agent_connected',
    ];

    public function commands()
    {
        return $this->hasMany(MachineCommand::class);
    }

    public function clusters()
    {
        return $this->belongsToMany(Cluster::class, 'cluster_machine')->withTimestamps();
    }

    public function getStatusAttribute($value)
    {
        if ($this->is_agent_connected) {
            return 'online';
        }

        return $value ?: 'offline';
    }

    public function getIsAgentConnectedAttribute()
    {
        if (!$this->agent_token || !$this->last_heartbeat) {
            return false;
        }

        return $this->last_heartbeat->diffInSeconds(now()) <= 20;
    }

    public function ping()
    {
        if ($this->ip_address && filter_var($this->ip_address, FILTER_VALIDATE_IP)) {
            exec("ping -c 1 -W 1 " . escapeshellarg($this->ip_address) . " 2>&1", $output, $result);
            return $result === 0;
        }
        return false;
    }

    protected $casts = [
        'last_heartbeat' => 'datetime',
    ];
}
