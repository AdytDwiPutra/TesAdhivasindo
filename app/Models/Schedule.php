<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'module_id',
        'pemateri_id',
        'title',
        'start_time',
        'end_time',
        'location',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function pemateri()
    {
        return $this->belongsTo(User::class, 'pemateri_id');
    }
}