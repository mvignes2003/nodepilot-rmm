<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineCommand extends Model
{
    protected $fillable = [
        'machine_id',
        'command',
        'status',
        'output',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }
}
